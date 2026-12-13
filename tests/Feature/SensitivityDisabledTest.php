<?php

use App\Enums\UserRole;
use App\Models\Branch;
use App\Models\JournalEntry;
use App\Models\Party;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

// ──────────────────────────────────────────────────────────────────
// Shared helpers
// ──────────────────────────────────────────────────────────────────

/**
 * Create a user without any party_sensitivity.* permission.
 */
function makeUserWithoutSensitivity(UserRole $role, ?Branch $branch = null, array $permissions = []): User
{
    app()[PermissionRegistrar::class]->forgetCachedPermissions();

    Role::firstOrCreate(['name' => $role->value, 'guard_name' => 'web']);

    foreach ($permissions as $permission) {
        Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
    }

    $user = User::factory()->create(['branch_id' => $branch?->id]);
    $user->assignRole($role->value);
    $user->givePermissionTo($permissions);

    return $user;
}

function createCreditEntry(Party $party, float $amount): JournalEntry
{
    return JournalEntry::create([
        'date' => now()->toDateString(),
        'party_id' => $party->id,
        'narration' => 'Cash received',
        'type' => 'credit',
        'debit' => 0,
        'credit' => $amount,
    ]);
}

beforeEach(function () {
    $this->branch1 = Branch::factory()->create();
    $this->branch2 = Branch::factory()->create();

    $this->lowParty = Party::factory()->create(['branch_id' => $this->branch1->id, 'sensitivity' => 'low', 'full_name' => 'Charlie']);
    $this->highParty = Party::factory()->create(['branch_id' => $this->branch1->id, 'sensitivity' => 'high', 'full_name' => 'Alpha']);
    $this->otherBranchParty = Party::factory()->create(['branch_id' => $this->branch2->id, 'sensitivity' => 'high', 'full_name' => 'Bravo']);

    $this->accountant = makeUserWithoutSensitivity(UserRole::ACCOUNTANT, $this->branch1, [
        'parties.view', 'parties.create', 'parties.update', 'journal_entries.view', 'accounting_reports.party_balance',
    ]);
});

// ══════════════════════════════════════════════════════════════════
// GROUP 1 — Visibility
// ══════════════════════════════════════════════════════════════════

describe('Visibility without sensitivity permissions', function () {

    it('lists every party of the own branch but none of another branch', function () {
        $response = $this->actingAs($this->accountant)
            ->getJson('/parties', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk();

        expect(collect($response->json('data'))->pluck('id')->sort()->values()->all())
            ->toBe([$this->lowParty->id, $this->highParty->id]);
    });

    it('opens a high party of the own branch but not of another branch', function () {
        $this->actingAs($this->accountant);

        $this->get("/parties/{$this->highParty->id}")->assertOk();
        $this->get("/parties/{$this->highParty->id}/edit")->assertOk();
        $this->get("/parties/{$this->otherBranchParty->id}")->assertNotFound();
        $this->get("/parties/{$this->otherBranchParty->id}/edit")->assertNotFound();
    });

    it('shows journal entries of a high party only in the own branch', function () {
        $entry = createCreditEntry($this->highParty, 500);
        $otherEntry = createCreditEntry($this->otherBranchParty, 900);

        $this->actingAs($this->accountant);

        expect(JournalEntry::visibleTo($this->accountant)->pluck('id')->all())->toBe([$entry->id])
            ->and($this->accountant->can('view', $entry))->toBeTrue()
            ->and(JournalEntry::find($otherEntry->id))->toBeNull();
    });
});

// ══════════════════════════════════════════════════════════════════
// GROUP 2 — Party screens
// ══════════════════════════════════════════════════════════════════

describe('Party screens', function () {

    it('does not show sensitivity', function () {
        $this->actingAs($this->accountant);

        foreach (['/parties', '/parties/create', "/parties/{$this->highParty->id}", "/parties/{$this->highParty->id}/edit"] as $url) {
            $this->get($url)->assertOk()->assertDontSee('Sensitivity');
        }
    });

    it('saves a party and its opening balance without a sensitivity value', function () {
        $this->actingAs($this->accountant)
            ->post('/parties', [
                'code' => 9001,
                'first_name' => 'New',
                'opening_balance' => 1000,
                'opening_balance_type' => 'credit',
                'is_active' => 1,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('parties.index'));

        $party = Party::where('code', 9001)->first();

        expect($party->sensitivity)->toBe('low')
            ->and((float) JournalEntry::where('party_id', $party->id)->value('credit'))->toBe(1000.0);
    });

    it('keeps the stored sensitivity when a party is updated', function () {
        $this->actingAs($this->accountant)
            ->put("/parties/{$this->highParty->id}", [
                'code' => $this->highParty->code,
                'first_name' => 'Renamed',
                'opening_balance' => 0,
                'opening_balance_type' => 'credit',
                'is_active' => 1,
            ])
            ->assertSessionHasNoErrors();

        expect($this->highParty->fresh()->first_name)->toBe('Renamed')
            ->and($this->highParty->fresh()->sensitivity)->toBe('high');
    });
});

// ══════════════════════════════════════════════════════════════════
// GROUP 3 — Dashboards and Party Balance
// ══════════════════════════════════════════════════════════════════

describe('Dashboards and reports', function () {

    beforeEach(function () {
        createCreditEntry($this->lowParty, 100);
        createCreditEntry($this->highParty, 2000);
        createCreditEntry($this->otherBranchParty, 40000);
    });

    it('counts high parties of the own branch on the branch dashboard', function () {
        $this->actingAs($this->accountant)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewIs('dashboards.users')
            ->assertSee('Total Balance')
            ->assertSee('2,100.00')
            ->assertDontSee('42,100.00')
            ->assertDontSee('(Public)')
            ->assertDontSee('sensitivity');
    });

    it('has no sensitivity cards on the super admin dashboard', function () {
        $this->actingAs(makeUserWithoutSensitivity(UserRole::SUPER_ADMIN))
            ->get('/dashboard')
            ->assertOk()
            ->assertViewIs('dashboards.super_admin_v2')
            ->assertSee('42,100.00')
            ->assertDontSee('(Public)')
            ->assertDontSee('Balance Exposure')
            ->assertDontSee('sensitivity');
    });

    it('sorts the Party Balance PDF by the clicked column', function (int $column, array $order) {
        $this->actingAs($this->accountant)
            ->get("/accounting-reports/party-balances/pdf?dt_sort_col={$column}&dt_sort_dir=asc")
            ->assertOk()
            ->assertDontSee('Sensitivity')
            ->assertSeeInOrder($order);
    })->with([
        'name' => [1, ['Alpha', 'Charlie']],
        'balance' => [6, ['Charlie', 'Alpha']],
    ]);
});
