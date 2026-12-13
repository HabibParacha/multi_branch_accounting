<?php

use App\Enums\UserRole;
use App\Models\Branch;
use App\Models\JournalEntry;
use App\Models\Party;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

// ──────────────────────────────────────────────────────────────────
// Shared helpers
// ──────────────────────────────────────────────────────────────────

/**
 * Create a user with the given role, optionally tied to a branch.
 */
function makeAccountingUser(UserRole $role, ?Branch $branch = null): User
{
    app()[PermissionRegistrar::class]->forgetCachedPermissions();

    Role::firstOrCreate(['name' => $role->value, 'guard_name' => 'web']);

    $user = User::factory()->create(['branch_id' => $branch?->id]);
    $user->assignRole($role->value);

    return $user;
}

/**
 * The inventory tables as an old database has them (only keys, the columns don't matter here).
 */
function createOldInventoryTables(): void
{
    Schema::create('markas', fn (Blueprint $table) => $table->id());
    Schema::create('statuses', fn (Blueprint $table) => $table->id());
    Schema::create('purchases', function (Blueprint $table) {
        $table->id();
        $table->foreignId('marka_id')->nullable()->constrained();
        $table->foreignId('status_id')->nullable()->constrained();
        $table->foreignId('branch_id')->nullable()->constrained();
    });
    Schema::create('purchase_details', function (Blueprint $table) {
        $table->id();
        $table->foreignId('purchase_id')->constrained('purchases');
    });
    Schema::create('purchase_timelines', function (Blueprint $table) {
        $table->id();
        $table->foreignId('purchase_id')->nullable()->constrained('purchases');
    });
    Schema::create('invoices', function (Blueprint $table) {
        $table->id();
        $table->foreignId('party_id')->constrained('parties');
        $table->foreignId('status_id')->nullable()->constrained();
    });
    Schema::create('invoice_details', function (Blueprint $table) {
        $table->id();
        $table->foreignId('invoice_id')->constrained('invoices');
        $table->foreignId('purchase_detail_id')->constrained('purchase_details');
    });
}

function runDropInventoryMigration(): void
{
    $migration = require database_path('migrations/2026_12_13_000002_drop_inventory_tables.php');
    $migration->up();
}

const INVENTORY_TABLES = [
    'markas', 'statuses', 'purchases', 'purchase_details', 'purchase_timelines', 'invoices', 'invoice_details',
];

beforeEach(function () {
    $this->branch = Branch::factory()->create();
    $this->party = Party::factory()->create(['branch_id' => $this->branch->id]);
});

// ══════════════════════════════════════════════════════════════════
// GROUP 1 — Routes
// ══════════════════════════════════════════════════════════════════

describe('Inventory routes', function () {

    it('returns 404 for super admin', function (string $url) {
        $this->actingAs(makeAccountingUser(UserRole::SUPER_ADMIN))
            ->get($url)
            ->assertNotFound();
    })->with(['/purchases', '/invoices', '/markas', '/statuses', '/reports/lot-inventory']);
});

// ══════════════════════════════════════════════════════════════════
// GROUP 2 — Dashboard
// ══════════════════════════════════════════════════════════════════

describe('Dashboard without inventory', function () {

    it('loads for super admin without the stock cards', function () {
        $this->actingAs(makeAccountingUser(UserRole::SUPER_ADMIN))
            ->get('/dashboard')
            ->assertOk()
            ->assertViewIs('dashboards.super_admin_v2')
            ->assertSee('Total Balance (Public)')
            ->assertSee('Balance Trend (6 Days)')
            ->assertDontSee('Current Month Stock In')
            ->assertDontSee('Current Month Stock Out')
            ->assertDontSee('Available Stock');
    });

    it('loads for a branch user', function () {
        $this->actingAs(makeAccountingUser(UserRole::ADMIN, $this->branch))
            ->get('/dashboard')
            ->assertOk()
            ->assertViewIs('dashboards.users');
    });
});

// ══════════════════════════════════════════════════════════════════
// GROUP 3 — Permissions
// ══════════════════════════════════════════════════════════════════

describe('PermissionSeeder', function () {

    it('creates no inventory permissions', function () {
        $this->seed(PermissionSeeder::class);

        $modules = Permission::pluck('name')->map(fn ($name) => explode('.', $name)[0])->unique();

        expect($modules->intersect(['purchases', 'invoices', 'markas', 'statuses', 'reports'])->all())->toBe([])
            ->and($modules)->toContain('parties', 'journal_entries', 'accounting_reports');
    });
});

// ══════════════════════════════════════════════════════════════════
// GROUP 4 — drop_inventory_tables migration
// ══════════════════════════════════════════════════════════════════

describe('Drop inventory migration', function () {

    it('leaves no inventory tables on a fresh database and can run again', function () {
        runDropInventoryMigration();

        foreach (INVENTORY_TABLES as $table) {
            expect(Schema::hasTable($table))->toBeFalse();
        }
    });

    it('drops the tables of an old database and keeps the accounting data', function () {
        createOldInventoryTables();

        DB::table('markas')->insert(['id' => 1]);
        DB::table('statuses')->insert(['id' => 1]);
        DB::table('purchases')->insert(['id' => 1, 'marka_id' => 1, 'status_id' => 1, 'branch_id' => $this->branch->id]);
        DB::table('purchase_details')->insert(['id' => 1, 'purchase_id' => 1]);
        DB::table('purchase_timelines')->insert(['id' => 1, 'purchase_id' => 1]);
        DB::table('invoices')->insert(['id' => 1, 'party_id' => $this->party->id, 'status_id' => 1]);
        DB::table('invoice_details')->insert(['id' => 1, 'invoice_id' => 1, 'purchase_detail_id' => 1]);

        JournalEntry::create([
            'date' => now()->toDateString(),
            'party_id' => $this->party->id,
            'narration' => 'Test',
            'type' => 'debit',
            'debit' => 100,
            'credit' => 0,
        ]);

        foreach (['App\Models\Purchase', JournalEntry::class] as $modelType) {
            DB::table('media')->insert([
                'model_type' => $modelType, 'model_id' => 1, 'collection_name' => 'default',
                'name' => 'file', 'file_name' => 'file.pdf', 'disk' => 'public', 'size' => 1,
                'manipulations' => '[]', 'custom_properties' => '[]',
                'generated_conversions' => '[]', 'responsive_images' => '[]',
            ]);
        }

        $role = Role::firstOrCreate(['name' => UserRole::ADMIN->value, 'guard_name' => 'web']);
        foreach (['purchases.view', 'invoices.create', 'markas.update', 'statuses.delete', 'reports.inventory', 'parties.view', 'accounting_reports.day_book'] as $name) {
            $role->givePermissionTo(Permission::create(['name' => $name, 'guard_name' => 'web']));
        }

        runDropInventoryMigration();

        foreach (INVENTORY_TABLES as $table) {
            expect(Schema::hasTable($table))->toBeFalse();
        }

        expect(DB::table('media')->pluck('model_type')->all())->toBe([JournalEntry::class])
            ->and($role->fresh()->permissions->pluck('name')->sort()->values()->all())->toBe(['accounting_reports.day_book', 'parties.view'])
            ->and(Permission::count())->toBe(2)
            ->and(DB::table('parties')->count())->toBe(1)
            ->and(DB::table('journal_entries')->count())->toBe(1)
            ->and(DB::table('branches')->count())->toBe(1);
    });
});
