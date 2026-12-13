<?php

use App\Enums\UserRole;
use App\Models\Branch;
use App\Models\JournalEntry;
use App\Models\Party;
use App\Models\Scopes\BranchScope;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

// ──────────────────────────────────────────────────────────────────
// Shared helpers
// ──────────────────────────────────────────────────────────────────

/**
 * Create a user with the given role, optionally tied to a branch.
 */
function makeBranchUser(UserRole $role, ?Branch $branch = null): User
{
    app()[PermissionRegistrar::class]->forgetCachedPermissions();

    Role::firstOrCreate(['name' => $role->value, 'guard_name' => 'web']);

    $user = User::factory()->create(['branch_id' => $branch?->id]);
    $user->assignRole($role->value);

    return $user;
}

/**
 * Party query with the branch scope applied (Party gets the trait in Phase 2).
 */
function scopedPartyIds(): array
{
    return Party::query()
        ->withGlobalScope('branch', new BranchScope)
        ->orderBy('id')
        ->pluck('id')
        ->all();
}

beforeEach(function () {
    $this->branch1 = Branch::factory()->create();
    $this->branch2 = Branch::factory()->create();

    $this->party1 = Party::factory()->create(['branch_id' => $this->branch1->id]);
    $this->party2 = Party::factory()->create(['branch_id' => $this->branch2->id]);
});

// ══════════════════════════════════════════════════════════════════
// GROUP 1 — User branch helpers
// ══════════════════════════════════════════════════════════════════

describe('User branch helpers', function () {

    it('returns own branch for a branch user', function () {
        $user = makeBranchUser(UserRole::ACCOUNTANT, $this->branch2);

        expect($user->isSuperAdmin())->toBeFalse()
            ->and($user->currentBranchId())->toBe($this->branch2->id);
    });

    it('returns the switcher branch for super admin', function () {
        $superAdmin = makeBranchUser(UserRole::SUPER_ADMIN);

        expect($superAdmin->currentBranchId())->toBeNull();

        session(['current_branch_id' => $this->branch1->id]);

        expect($superAdmin->currentBranchId())->toBe($this->branch1->id);
    });

    it('excludes super admins by role, not by id', function () {
        makeBranchUser(UserRole::SUPER_ADMIN);
        $admin = makeBranchUser(UserRole::ADMIN, $this->branch1);

        expect(User::withoutSuperAdmin()->pluck('id')->all())->toBe([$admin->id]);
    });
});

// ══════════════════════════════════════════════════════════════════
// GROUP 2 — BranchScope
// ══════════════════════════════════════════════════════════════════

describe('BranchScope', function () {

    it('limits a branch user to own branch', function () {
        $this->actingAs(makeBranchUser(UserRole::ACCOUNTANT, $this->branch1));

        expect(scopedPartyIds())->toBe([$this->party1->id]);
    });

    it('shows nothing to a branch user without a branch', function () {
        $this->actingAs(makeBranchUser(UserRole::ACCOUNTANT));

        expect(scopedPartyIds())->toBe([]);
    });

    it('shows all branches to super admin in All Branches mode', function () {
        $this->actingAs(makeBranchUser(UserRole::SUPER_ADMIN));

        expect(scopedPartyIds())->toBe([$this->party1->id, $this->party2->id]);
    });

    it('limits super admin to the branch picked in the switcher', function () {
        $this->actingAs(makeBranchUser(UserRole::SUPER_ADMIN));
        session(['current_branch_id' => $this->branch2->id]);

        expect(scopedPartyIds())->toBe([$this->party2->id]);
    });

    it('does not filter without an authenticated user', function () {
        expect(scopedPartyIds())->toBe([$this->party1->id, $this->party2->id]);
    });
});

// ══════════════════════════════════════════════════════════════════
// GROUP 3 — Journal entry follows its party
// ══════════════════════════════════════════════════════════════════

describe('JournalEntry branch', function () {

    it('takes the branch of its party, ignoring the given branch_id', function () {
        $entry = JournalEntry::create([
            'date' => now()->toDateString(),
            'party_id' => $this->party2->id,
            'narration' => 'Test',
            'type' => 'debit',
            'debit' => 100,
            'credit' => 0,
            'branch_id' => $this->branch1->id,
        ]);

        expect($entry->fresh()->branch_id)->toBe($this->branch2->id);
    });

    it('moves to the new party branch when the party changes', function () {
        $entry = JournalEntry::create([
            'date' => now()->toDateString(),
            'party_id' => $this->party1->id,
            'narration' => 'Test',
            'type' => 'credit',
            'debit' => 0,
            'credit' => 100,
        ]);

        $entry->update(['party_id' => $this->party2->id]);

        expect($entry->fresh()->branch_id)->toBe($this->branch2->id);
    });
});

// ══════════════════════════════════════════════════════════════════
// GROUP 4 — branch.selected middleware
// ══════════════════════════════════════════════════════════════════

describe('EnsureBranchSelected', function () {

    beforeEach(function () {
        Route::middleware(['web', 'auth', 'branch.selected'])
            ->post('/_test/branch-selected', fn () => response()->json(['status' => true]));
    });

    it('blocks super admin in All Branches mode', function () {
        $this->actingAs(makeBranchUser(UserRole::SUPER_ADMIN))
            ->postJson('/_test/branch-selected')
            ->assertStatus(422)
            ->assertJson(['status' => false]);
    });

    it('allows super admin with a branch selected', function () {
        $this->actingAs(makeBranchUser(UserRole::SUPER_ADMIN))
            ->withSession(['current_branch_id' => $this->branch1->id])
            ->postJson('/_test/branch-selected')
            ->assertOk();
    });

    it('allows a branch user', function () {
        $this->actingAs(makeBranchUser(UserRole::ACCOUNTANT, $this->branch1))
            ->postJson('/_test/branch-selected')
            ->assertOk();
    });
});

// ══════════════════════════════════════════════════════════════════
// GROUP 5 — Login and inactive branches
// ══════════════════════════════════════════════════════════════════

describe('Login', function () {

    it('blocks users of an inactive branch', function () {
        $this->branch1->update(['is_active' => false]);
        $user = makeBranchUser(UserRole::ACCOUNTANT, $this->branch1);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    });

    it('blocks branch users without a branch', function () {
        $user = makeBranchUser(UserRole::ACCOUNTANT);

        $this->post('/login', ['email' => $user->email, 'password' => 'password']);

        $this->assertGuest();
    });

    it('lets super admin in without a branch', function () {
        $user = makeBranchUser(UserRole::SUPER_ADMIN);

        $this->post('/login', ['email' => $user->email, 'password' => 'password']);

        $this->assertAuthenticatedAs($user);
    });
});

// ══════════════════════════════════════════════════════════════════
// GROUP 6 — Backfill migration
// ══════════════════════════════════════════════════════════════════

describe('Backfill migration', function () {

    it('puts parties without branch in the first branch and entries in their party branch', function () {
        $orphan = Party::factory()->create(['branch_id' => null]);

        DB::table('journal_entries')->insert([
            ['date' => now()->toDateString(), 'party_id' => $this->party2->id, 'type' => 'debit', 'debit' => 10, 'credit' => 0, 'branch_id' => null],
            ['date' => now()->toDateString(), 'party_id' => $orphan->id, 'type' => 'credit', 'debit' => 0, 'credit' => 10, 'branch_id' => null],
        ]);

        $migration = require database_path('migrations/2026_12_13_000001_backfill_branch_id_on_accounting_tables.php');
        $migration->up();

        expect($orphan->fresh()->branch_id)->toBe($this->branch1->id)
            ->and(DB::table('journal_entries')->where('party_id', $this->party2->id)->value('branch_id'))->toBe($this->branch2->id)
            ->and(DB::table('journal_entries')->where('party_id', $orphan->id)->value('branch_id'))->toBe($this->branch1->id)
            ->and(DB::table('journal_entries')->whereNull('branch_id')->count())->toBe(0);
    });
});

// ══════════════════════════════════════════════════════════════════
// Phase 2 — Party & JournalEntry isolation over HTTP
// ══════════════════════════════════════════════════════════════════

/**
 * Give a user direct permissions, creating them on the fly.
 */
function grantPermissions(User $user, array $permissions): User
{
    foreach ($permissions as $permission) {
        \Spatie\Permission\Models\Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
    }

    $user->givePermissionTo($permissions);
    app()[PermissionRegistrar::class]->forgetCachedPermissions();

    return $user;
}

function journalEntryPayload(Party $party): array
{
    return [
        'date' => now()->toDateString(),
        'party_id' => $party->id,
        'narration' => 'Cash received',
        'type' => 'credit',
        'credit' => 500,
    ];
}

function partyPayload(array $overrides = []): array
{
    return array_merge([
        'code' => 9001,
        'first_name' => 'New',
        'last_name' => 'Party',
        'opening_balance' => 0,
        'opening_balance_type' => 'debit',
        'sensitivity' => 'low',
        'is_active' => 1,
    ], $overrides);
}

describe('Party isolation', function () {

    beforeEach(function () {
        $this->accountant = grantPermissions(
            makeBranchUser(UserRole::ACCOUNTANT, $this->branch1),
            ['parties.view', 'parties.create', 'parties.update', 'parties.delete', 'party_sensitivity.all']
        );
    });

    it('lists only own branch parties', function () {
        $response = $this->actingAs($this->accountant)
            ->getJson('/parties', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk();

        expect(collect($response->json('data'))->pluck('id')->all())->toBe([$this->party1->id]);
    });

    it('returns 404 for another branch party', function () {
        $this->actingAs($this->accountant);

        $this->get("/parties/{$this->party2->id}")->assertNotFound();
        $this->get("/parties/{$this->party2->id}/edit")->assertNotFound();
        $this->delete("/parties/{$this->party2->id}")->assertNotFound();

        expect(Party::withoutGlobalScopes()->find($this->party2->id))->not->toBeNull();
    });

    it('saves a new party in own branch even if another branch_id is posted', function () {
        $this->actingAs($this->accountant)
            ->post('/parties', partyPayload(['branch_id' => $this->branch2->id]))
            ->assertRedirect(route('parties.index'));

        expect(Party::withoutGlobalScopes()->where('code', 9001)->value('branch_id'))->toBe($this->branch1->id);
    });

    it('keeps party codes unique across branches', function () {
        $this->actingAs($this->accountant)
            ->post('/parties', partyPayload(['code' => $this->party2->code]))
            ->assertSessionHasErrors('code');
    });

    it('puts the opening balance entry in the party branch', function () {
        $this->actingAs($this->accountant)
            ->post('/parties', partyPayload(['opening_balance' => 1000]));

        $party = Party::withoutGlobalScopes()->where('code', 9001)->first();

        expect(JournalEntry::withoutGlobalScopes()->where('party_id', $party->id)->value('branch_id'))
            ->toBe($this->branch1->id);
    });
});

describe('JournalEntry isolation', function () {

    beforeEach(function () {
        $this->accountant = grantPermissions(
            makeBranchUser(UserRole::ACCOUNTANT, $this->branch1),
            ['journal_entries.view', 'journal_entries.create', 'journal_entries.update', 'party_sensitivity.all']
        );

        $this->entry1 = JournalEntry::create(journalEntryPayload($this->party1) + ['debit' => 0]);
        $this->entry2 = JournalEntry::create(journalEntryPayload($this->party2) + ['debit' => 0]);
    });

    it('counts only own branch entries', function () {
        $this->actingAs($this->accountant);

        expect(JournalEntry::pluck('id')->all())->toBe([$this->entry1->id]);
    });

    it('creates an entry in the party branch', function () {
        $this->actingAs($this->accountant)
            ->postJson('/journal-entries', journalEntryPayload($this->party1))
            ->assertOk();

        expect(JournalEntry::withoutGlobalScopes()->latest('id')->value('branch_id'))->toBe($this->branch1->id);
    });

    it('rejects a party from another branch', function () {
        $this->actingAs($this->accountant)
            ->postJson('/journal-entries', journalEntryPayload($this->party2))
            ->assertStatus(422)
            ->assertJsonValidationErrors('party_id');
    });

    it('returns 404 for another branch entry', function () {
        $this->actingAs($this->accountant);

        $this->get("/journal-entries/{$this->entry2->id}")->assertNotFound();
        $this->putJson("/journal-entries/{$this->entry2->id}", journalEntryPayload($this->party1))->assertNotFound();
    });

    it('blocks super admin from creating in All Branches mode', function () {
        $this->actingAs(makeBranchUser(UserRole::SUPER_ADMIN))
            ->postJson('/journal-entries', journalEntryPayload($this->party1))
            ->assertStatus(422)
            ->assertJson(['status' => false]);
    });

    it('lets super admin create in the selected branch', function () {
        $this->actingAs(makeBranchUser(UserRole::SUPER_ADMIN))
            ->withSession(['current_branch_id' => $this->branch2->id])
            ->postJson('/journal-entries', journalEntryPayload($this->party2))
            ->assertOk();

        expect(JournalEntry::withoutGlobalScopes()->latest('id')->value('branch_id'))->toBe($this->branch2->id);
    });

    it('cannot bulk approve another branch entry', function () {
        grantPermissions($this->accountant, ['unapproved_journal_entries.approve']);

        $this->actingAs($this->accountant)
            ->patchJson('/journal-entries/bulk-approve', ['ids' => [$this->entry2->id]])
            ->assertStatus(422);

        expect($this->entry2->fresh()->is_approved)->toBeFalse();
    });

    it('cannot delete another branch attachment', function () {
        \Illuminate\Support\Facades\Storage::fake(config('media-library.disk_name'));
        grantPermissions($this->accountant, ['journal_entries.media_delete']);

        $media = $this->entry2
            ->addMedia(\Illuminate\Http\UploadedFile::fake()->create('receipt.pdf', 10, 'application/pdf'))
            ->toMediaCollection('credit');

        $this->actingAs($this->accountant)
            ->deleteJson("/media/{$media->id}")
            ->assertNotFound();

        expect(\Spatie\MediaLibrary\MediaCollections\Models\Media::find($media->id))->not->toBeNull();
    });
});

describe('Dashboard', function () {

    it('shows branch balances to super admin in All Branches mode only', function () {
        $superAdmin = makeBranchUser(UserRole::SUPER_ADMIN);

        $this->actingAs($superAdmin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Branch Balances');

        $this->actingAs($superAdmin)
            ->withSession(['current_branch_id' => $this->branch1->id])
            ->get('/dashboard')
            ->assertOk()
            ->assertDontSee('Branch Balances');
    });
});

// ══════════════════════════════════════════════════════════════════
// Phase 3 — User & Branch management
// ══════════════════════════════════════════════════════════════════

function userPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'New User',
        'email' => 'new.user@example.com',
        'password' => 'secret123',
        'role' => UserRole::ACCOUNTANT->value,
        'is_active' => 1,
    ], $overrides);
}

describe('User management', function () {

    beforeEach(function () {
        Role::firstOrCreate(['name' => UserRole::SUPER_ADMIN->value, 'guard_name' => 'web']);

        $this->admin = grantPermissions(
            makeBranchUser(UserRole::ADMIN, $this->branch1),
            ['users.view', 'users.create', 'users.update', 'users.delete']
        );
        $this->branch1User = makeBranchUser(UserRole::ACCOUNTANT, $this->branch1);
        $this->branch2User = makeBranchUser(UserRole::ACCOUNTANT, $this->branch2);
    });

    it('lists only own branch users for a branch admin', function () {
        $response = $this->actingAs($this->admin)
            ->getJson('/users', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk();

        expect(collect($response->json('data'))->pluck('id')->sort()->values()->all())
            ->toBe([$this->admin->id, $this->branch1User->id]);
    });

    it('creates users in the admin branch even if another branch is posted', function () {
        $this->actingAs($this->admin)
            ->postJson('/users', userPayload(['branch_id' => $this->branch2->id]))
            ->assertOk();

        expect(User::where('email', 'new.user@example.com')->value('branch_id'))->toBe($this->branch1->id);
    });

    it('lets a branch admin create another admin', function () {
        $this->actingAs($this->admin)
            ->postJson('/users', userPayload(['role' => UserRole::ADMIN->value]))
            ->assertOk();

        expect(User::where('email', 'new.user@example.com')->first()->hasRole(UserRole::ADMIN))->toBeTrue();
    });

    it('does not let a branch admin create a super admin', function () {
        $this->actingAs($this->admin)
            ->postJson('/users', userPayload(['role' => UserRole::SUPER_ADMIN->value]))
            ->assertStatus(422)
            ->assertJsonValidationErrors('role');
    });

    it('does not let a branch admin edit or delete another branch user', function () {
        $this->actingAs($this->admin);

        $this->getJson("/users/{$this->branch2User->id}/edit")->assertForbidden();
        $this->deleteJson("/users/{$this->branch2User->id}")->assertForbidden();
        $this->postJson('/users', userPayload([
            'id' => $this->branch2User->id,
            'email' => $this->branch2User->email,
            'name' => 'Hacked',
        ]))->assertForbidden();

        expect($this->branch2User->fresh()->name)->not->toBe('Hacked');
    });

    it('does not let a branch admin edit a super admin', function () {
        $superAdmin = makeBranchUser(UserRole::SUPER_ADMIN, $this->branch1);

        $this->actingAs($this->admin)
            ->getJson("/users/{$superAdmin->id}/edit")
            ->assertForbidden();
    });

    it('lets super admin create a user in any branch', function () {
        $this->actingAs(makeBranchUser(UserRole::SUPER_ADMIN))
            ->postJson('/users', userPayload(['branch_id' => $this->branch2->id]))
            ->assertOk();

        expect(User::where('email', 'new.user@example.com')->value('branch_id'))->toBe($this->branch2->id);
    });

    it('requires a branch when super admin creates a branch user', function () {
        $this->actingAs(makeBranchUser(UserRole::SUPER_ADMIN))
            ->postJson('/users', userPayload())
            ->assertStatus(422)
            ->assertJsonValidationErrors('branch_id');
    });
});

describe('Branch management', function () {

    it('is super admin only', function () {
        $admin = grantPermissions(
            makeBranchUser(UserRole::ADMIN, $this->branch1),
            ['branches.view', 'branches.create', 'branches.update', 'branches.delete']
        );

        $this->actingAs($admin);

        $this->get('/branches')->assertForbidden();
        $this->post('/branches', ['name' => 'Rogue Branch', 'is_active' => 1])->assertForbidden();
        $this->get('/role-permissions/show')->assertForbidden();
    });

    it('refuses to delete a branch that has parties', function () {
        $this->actingAs(makeBranchUser(UserRole::SUPER_ADMIN))
            ->delete("/branches/{$this->branch2->id}")
            ->assertSessionHasErrors('branch');

        expect(Branch::find($this->branch2->id))->not->toBeNull();
    });

    it('deletes an empty branch', function () {
        $empty = Branch::factory()->create();

        $this->actingAs(makeBranchUser(UserRole::SUPER_ADMIN))
            ->delete("/branches/{$empty->id}")
            ->assertRedirect(route('branches.index'));

        expect(Branch::find($empty->id))->toBeNull();
    });
});

// ══════════════════════════════════════════════════════════════════
// Phase 4 — Branch UI
// ══════════════════════════════════════════════════════════════════

describe('Branch UI', function () {

    it('reports All Branches mode only for super admin without a branch', function () {
        $superAdmin = makeBranchUser(UserRole::SUPER_ADMIN);
        $accountant = makeBranchUser(UserRole::ACCOUNTANT, $this->branch1);

        expect($superAdmin->isAllBranchesMode())->toBeTrue()
            ->and($superAdmin->currentBranchName())->toBe('All Branches')
            ->and($accountant->isAllBranchesMode())->toBeFalse()
            ->and($accountant->currentBranchName())->toBe($this->branch1->name);

        session(['current_branch_id' => $this->branch2->id]);
        expect($superAdmin->isAllBranchesMode())->toBeFalse()
            ->and($superAdmin->currentBranchName())->toBe($this->branch2->name);
    });

    it('shows the Branch column and hides Add in All Branches mode', function () {
        $this->actingAs(makeBranchUser(UserRole::SUPER_ADMIN))
            ->get('/parties')
            ->assertOk()
            ->assertSee('<th>Branch</th>', false)
            ->assertDontSee(route('parties.create'));
    });

    it('hides the Branch column and shows Add for branch users', function () {
        $accountant = grantPermissions(
            makeBranchUser(UserRole::ACCOUNTANT, $this->branch1),
            ['parties.view', 'parties.create']
        );

        $this->actingAs($accountant)
            ->get('/parties')
            ->assertOk()
            ->assertDontSee('<th>Branch</th>', false)
            ->assertSee(route('parties.create'))
            ->assertSee($this->branch1->name);
    });

    it('shows the branch name or Super Admin in the logo box', function () {
        $this->actingAs(makeBranchUser(UserRole::ADMIN, $this->branch1))
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('<span class="brand-name" title="' . e($this->branch1->name) . '">', false);

        // Stays "Super Admin" even when a branch is picked in the switcher
        $this->actingAs(makeBranchUser(UserRole::SUPER_ADMIN))
            ->withSession(['current_branch_id' => $this->branch2->id])
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('<span class="brand-name" title="Super Admin">', false);
    });

    it('returns branch names in the list data', function () {
        $response = $this->actingAs(makeBranchUser(UserRole::SUPER_ADMIN))
            ->getJson('/parties', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk();

        expect(collect($response->json('data'))->pluck('branch_name')->sort()->values()->all())
            ->toBe(collect([$this->branch1->name, $this->branch2->name])->sort()->values()->all());
    });
});

// ══════════════════════════════════════════════════════════════════
// Phase 5 — Reports & super admin branch selection
// ══════════════════════════════════════════════════════════════════

describe('Report isolation', function () {

    beforeEach(function () {
        $this->accountant = grantPermissions(
            makeBranchUser(UserRole::ACCOUNTANT, $this->branch1),
            ['accounting_reports.day_book', 'accounting_reports.party_balance', 'party_sensitivity.all']
        );

        // Yesterday: opening balance; today: day book rows
        foreach ([[$this->party1, 100, 300], [$this->party2, 1000, 5000]] as [$party, $opening, $today]) {
            JournalEntry::create(array_merge(journalEntryPayload($party), ['debit' => 0, 'credit' => $opening, 'date' => now()->subDay()->toDateString()]));
            JournalEntry::create(array_merge(journalEntryPayload($party), ['debit' => 0, 'credit' => $today]));
        }
    });

    it('scopes the Day Book to the user branch', function () {
        $this->actingAs($this->accountant)
            ->get('/accounting-reports/day-book')
            ->assertOk()
            ->assertViewHas('openingBalance', fn ($value) => (float) $value === 100.0)
            ->assertViewHas('totalCredit', fn ($value) => (float) $value === 300.0)
            ->assertViewHas('creditJournalEntries', fn ($entries) =>
                $entries->pluck('branch_id')->unique()->all() === [$this->branch1->id]
            );
    });

    it('consolidates the Day Book for super admin in All Branches mode', function () {
        $this->actingAs(makeBranchUser(UserRole::SUPER_ADMIN))
            ->get('/accounting-reports/day-book')
            ->assertOk()
            ->assertViewHas('openingBalance', fn ($value) => (float) $value === 1100.0)
            ->assertViewHas('totalCredit', fn ($value) => (float) $value === 5300.0);
    });

    it('scopes Party Balance to the user branch', function () {
        $this->actingAs($this->accountant)
            ->get('/accounting-reports/party-balances')
            ->assertOk()
            ->assertViewHas('data', fn ($data) =>
                $data->pluck('id')->all() === [$this->party1->id]
                && (float) $data->first()->balance === 400.0
            );
    });
});

describe('Super admin with a branch selected', function () {

    it('sees only that branch and creates parties in it', function () {
        $superAdmin = makeBranchUser(UserRole::SUPER_ADMIN);

        $this->actingAs($superAdmin)
            ->withSession(['current_branch_id' => $this->branch2->id]);

        $response = $this->getJson('/parties', ['X-Requested-With' => 'XMLHttpRequest'])->assertOk();
        expect(collect($response->json('data'))->pluck('id')->all())->toBe([$this->party2->id]);

        $this->post('/parties', partyPayload())->assertRedirect(route('parties.index'));

        expect(Party::withoutGlobalScopes()->where('code', 9001)->value('branch_id'))->toBe($this->branch2->id);
    });

    it('is blocked from creating parties in All Branches mode', function () {
        $this->actingAs(makeBranchUser(UserRole::SUPER_ADMIN))
            ->from('/parties')
            ->post('/parties', partyPayload())
            ->assertRedirect('/parties')
            ->assertSessionHasErrors('branch');

        expect(Party::withoutGlobalScopes()->where('code', 9001)->exists())->toBeFalse();
    });
});
