# Multi-Branch Implementation Plan — Accounting Module

> **Note (2026-12-13):** the inventory module was removed from the app after this plan was finished.
> The inventory parts below are kept as history only.

Branch: `multi-branch-seprate` · Updated: 2026-12-13 · Status: **Phase 0 done (`ee136a6`), Phase 1 done (`4394800`), Phase 2 done (`50ef877`), Phase 3 done (`2b5b78e`), Phase 4 done (`d90427b`), Phase 5 done (`9db036a`), Phase 6 checklist ready** — see `docs/multi-branch-deploy.md`

Goal: one installation, one database, many branches. A **super-admin** sees and manages every
branch. Each branch has its own **admin** and **users** (manager / accountant / staff — the roles
already seeded in `UserSeeder`) who only ever see their own branch's books.

## 0. Scope

**In scope — accounting only. Four models:**

| Model | Role in multi-branch |
|---|---|
| `Branch` | The branches themselves (super-admin manages) |
| `User` | Tied to a branch (`users.branch_id`); super-admin is not |
| `Party` | Branch-owned (`parties.branch_id`) |
| `JournalEntry` | Branch-owned (`journal_entries.branch_id`), always the branch of its party |

Plus everything that reads them: Unapproved Entries, Day Book, Party Balance, Party Ledger,
Customer/Supplier Balance & Ledger, the accounting cards on the dashboard, JE attachments (media),
Users screen, Branches screen, branch switcher, login.

**Out of scope — inventory is not touched:** `Purchase`, `PurchaseDetail`, `PurchaseTimeline`,
`Invoice`, `InvoiceDetail`, `Marka`, `Status`, `InvoiceService`, Lot Inventory report, purchase
metrics on the dashboard. These keep working exactly as today (not branch-filtered).
`tests/Feature/InvoiceFlowTest.php` must stay green — it uses `Party`, and already creates
parties with an explicit `branch_id`, so it is compatible.

Code style rules are in `CLAUDE.md` §6. Every snippet below is written in that style on purpose.

---

## 1. Role model

| Role | `users.branch_id` | Sees | Can do |
|---|---|---|---|
| super-admin | ignored (may be `NULL`) | All branches, or one branch picked in the header switcher | Everything. Only role that manages branches, roles/permissions, company, cities |
| admin | required | Own branch only | Everything its permissions allow inside its branch, incl. managing that branch's users (never super-admins, never other branches) |
| manager / accountant / staff | required | Own branch only | Whatever its permissions allow inside its branch |

Roles and permissions stay **global** (one permission set per role, shared by all branches). The
branch boundary comes from `users.branch_id`, not from the role. Spatie "teams" is **not** used.

## 2. What exists today (audit, accounting part)

### Already in place
- `branches` table + `Branch` model with a `currentBranch` global scope (non-super-admin only sees own branch).
- `branch_id` (nullable FK) on `users`, `parties`, `journal_entries`.
- Header **Branch Switcher** (`x-branch-switcher`, `BranchSwitcherController`) storing
  `session('current_branch_id' / 'current_branch_name')` for super-admin.
- `x-branch-select` component (hidden with `d-none` since commit `7786d6f "branch Hidden"`).
- `App\Traits\FilterByBranch` — removed from `Party` and `User` on 2026-08-31 (`323869c`, `bcd0446`),
  commented out on `JournalEntry`.

### Why `FilterByBranch` can't just be re-enabled
`app/Traits/FilterByBranch.php`
1. It reads `auth()->user()` / `session()` **once, when the model class boots** (once per PHP
   process). If the class boots before login, or with "All Branches" selected, the `creating`
   hook and the global scope are **never registered** for that request.
2. On `User` it recurses: resolving `auth()->user()` loads `User` → boots the trait → calls `auth()->user()`…
3. Super-admin with a branch selected is still not filtered on reads — only creates were tagged.

### Gaps

| # | Where | Problem |
|---|---|---|
| G1 | `Party`, `JournalEntry` | No branch scope → every user sees every branch |
| G2 | `JournalEntryController@store`, `JournalEntryRequest` | `branch_id` never set → JEs saved with `NULL` branch (opening-balance JEs from `PartyController` do get the party's branch) |
| G3 | `StorePartyRequest` / `UpdatePartyRequest` | `branch_id` comes from the hidden request field → a user can post any branch; super-admin with 2+ branches gets "branch required" because the select is hidden and empty |
| G4 | `CustomerLedgerController`, `SupplierLedgerController`, `Party::getFirstAvailablePartyCode()` | `DB::table(...)` bypasses Eloquent scopes |
| G5 | `JournalEntryRequest`, `PartyLedgerController::rules()`, `UnapprovedJournalEntryController@bulkApprove` | `exists:parties,id` / `exists:journal_entries,id` ignore scopes → a branch-2 party can be attached to an entry |
| G6 | `parties.code` unique globally, `parties.email` unique (validation) | Branch B can't reuse codes; `first-available-code` reveals other branches' codes |
| G7 | `UserController` | Lists users of all branches; `store()` uses `updateOrCreate(['id' => $request->id])` → admin can overwrite **any** user by id; can assign `super-admin`; can put a user in any branch; `edit`/`destroy` bind any user |
| G8 | `User::scopeWithoutSuperAdmin()` | Hard-coded `id != 1` instead of the role |
| G9 | `JournalEntryController@index`, `UnapprovedJournalEntryController@index` | "Created by / Updated by" filters list users of every branch |
| G10 | `MediaController@destroy` | No permission and no ownership check — any logged-in user can delete any JE attachment by id |
| G11 | `SuperAdminDashboardController` | `User::active()->count()` is global; no per-branch breakdown for super-admin |
| G12 | `BranchController`, `RolePermissionController`, `CompanyController`, `CityController` | Shared data editable by non-super-admins. `CityController` has `__constructor()` typo → no middleware; `CompanyController` has none |
| G13 | Permission names | Used but never seeded: `users.edit`, `cities.edit`, `company.show`, `journal_entries.approve_entries`, `journal_entries.auto_approve_entries`, `role.permissions.view|update`, `accounting_reports.customer_balance|supplier_balance|customer_ledger|supplier_ledger`. Invisible today because only super-admin is used (Gate::before) |
| G14 | Login | Users of an inactive branch can still log in |
| G15 | Seeders | One branch; super-admin tied to branch 1; no default role→permission sets |
| G16 | Report PDFs | No branch name printed |

Pre-existing bugs noticed (not branch-related, fix only if you want):
`bulkApprove` doesn't set `approved_by`; `JournalEntryController@destroy` has no policy check;
`PartyLedgerController@index` uses `Party::find()` then `->full_name` (null error on a bad id).

## 3. Design decisions

**D1 — Branch context in one place.** `User::currentBranchId()` decides the working branch;
scope, hooks, controllers and views all call it.

**D2 — Fail closed.** A non-super-admin without a branch sees nothing. Creating a party without a
resolvable branch throws.

**D3 — Super-admin modes.**
- *All Branches* (no session branch): reads are consolidated, lists show a *Branch* column,
  **create screens are blocked** by a `branch.selected` middleware ("Select a branch from the
  header first"). Editing existing records is allowed — the record keeps its own branch.
- *One branch selected*: behaves exactly like a user of that branch.

**D4 — Tables.**
- Own column, global-scoped: `parties`, `journal_entries`.
- `media` (JE attachments) → checked through `$media->model` (morphTo applies the owner's scope).
- `users` → filtered explicitly (no global scope on `User`).
- Shared: `branches`, `companies`, `cities`, `roles`, `permissions`.

**D5 — Journal entry follows its party.** A `saving` hook copies `party->branch_id` onto the
entry. The ledger can never mix branches, even when super-admin edits from "All Branches".

**D6 — `branch_id` is never taken from the request** for parties/entries. Rules drop `branch_id`;
the model sets it. (Exception: the Users screen, where super-admin picks the new user's branch.)

**D7 — Party code / email stay unique company-wide** (decided 2026-12-13, Q1). No index change;
`unique:parties,code` stays global and `Party::getFirstAvailablePartyCode()` keeps using
`DB::table('parties')` on purpose so it finds codes free in every branch.

**D8 — Shared data is super-admin only** (branches, roles/permissions, company, cities).

## 4. Phased implementation

Each phase = one commit, keeps `InvoiceFlowTest` green, adds its own tests.

### Phase 0 — Groundwork (no behaviour change for the current single-branch use)

1. **Permission names (G13).** Code uses the seeded names; genuinely new ones get seeded:
   - `resources/views/users/_actions.blade.php`: `users.edit` → `users.update`
   - `resources/views/cities/index.blade.php`: `cities.edit` → `cities.update`
   - `resources/views/layouts/partials/sidebar.blade.php`: `company.show` → `company.view`,
     `journal_entries.approve_entries` → `unapproved_journal_entries.view`
   - `RolePermissionController`: `role.permissions.view|update` → `roles_permissions.view|update`
   - `CityController`: rename `__constructor` → `__construct`
   - `PermissionSeeder`:
     ```php
     'journal_entries' => [
         'view', 'create', 'update', 'delete',
         'media_view', 'media_upload', 'media_delete',
         'auto_approve_entries',
     ],
     'accounting_reports' => [
         'day_book',
         'party_balance',
         'party_ledger',
         'customer_balance', 'supplier_balance',
         'customer_ledger', 'supplier_ledger',
     ],
     'roles_permissions' => [
         'view', 'update',
     ],
     ```
   - `CompanyController`: `permission:company.view|update`; `MediaController@destroy`: `permission:journal_entries.media_delete`.
2. **User helpers** (`app/Models/User.php`):
   ```php
   public function isSuperAdmin(): bool
   {
       return $this->hasRole(UserRole::SUPER_ADMIN);
   }

   /**
    * Branch the user is working in right now.
    * Super admin -> branch picked in the header switcher (null = All Branches).
    * Everyone else -> their own branch.
    */
   public function currentBranchId(): ?int
   {
       if ($this->isSuperAdmin()) {
           return session('current_branch_id');
       }

       return $this->branch_id;
   }

   public function currentBranch(): ?Branch
   {
       return $this->currentBranchId()
           ? Branch::find($this->currentBranchId())
           : null;
   }

   #Scope for users of the branch currently being worked in
   public function scopeOfCurrentBranch($query)
   {
       $branchId = auth()->user()?->currentBranchId();

       return $query->when($branchId, fn ($query) => $query->where('branch_id', $branchId));
   }
   ```
   and `scopeWithoutSuperAdmin` (G8):
   ```php
   $query->whereDoesntHave('roles', fn ($query) => $query->where('name', UserRole::SUPER_ADMIN->value));
   ```
3. **Seeders (G15)** — fresh/local installs only:
   - `BranchSeeder`: keep `Main Branch` (id 1); when `app()->isLocal()` also `Second Branch` (id 2).
   - `UserSeeder`: super-admin `branch_id => null`; per branch an `admin` and an `accountant`
     (branch 1 keeps today's emails; branch 2 `admin2@tijaraterp.com`, `accountant2@tijaraterp.com`).
     `Role::create` → `Role::firstOrCreate`.
   - New `RolePermissionSeeder` (after `PermissionSeeder`) with **suggested** defaults, additive
     `givePermissionTo` only (never `syncPermissions`, so UI settings are not wiped):

     | Role | Suggested permissions |
     |---|---|
     | admin | `parties.*`, `party_sensitivity.*`, `journal_entries.*`, `unapproved_journal_entries.*`, `accounting_reports.*`, `users.*`, `cities.view`, `company.view` |
     | manager | `parties.*`, `party_sensitivity.medium`, `journal_entries.view/create/update`, `unapproved_journal_entries.*`, `accounting_reports.*` |
     | accountant | `parties.view/create/update`, `party_sensitivity.medium`, `journal_entries.view/create/update/media_*`, `accounting_reports.*` |
     | staff | `parties.view`, `journal_entries.view/create` |

### Phase 1 — Scoping core

1. **`app/Models/Scopes/BranchScope.php`** (same shape as `SensitivityScope`):
   ```php
   class BranchScope implements Scope
   {
       public function apply(Builder $builder, Model $model): void
       {
           $user = auth()->user();

           // Console, seeders and signed links (party-ledger download) run without a user
           if (! $user) {
               return;
           }

           // Super admin in "All Branches" mode
           if ($user->isSuperAdmin() && ! $user->currentBranchId()) {
               return;
           }

           // Fail closed: a branch user without a branch sees nothing
           if (! $user->currentBranchId()) {
               $builder->whereRaw('1 = 0');
               return;
           }

           $builder->where($model->qualifyColumn('branch_id'), $user->currentBranchId());
       }
   }
   ```
2. **Rewrite `app/Traits/FilterByBranch.php`** — hooks registered at boot, branch resolved **inside** them:
   ```php
   trait FilterByBranch
   {
       /**
        * Laravel automatically runs boot[TraitName] when the model boots.
        * The branch is resolved inside the closures on every query/insert,
        * never at boot time.
        */
       protected static function bootFilterByBranch(): void
       {
           static::addGlobalScope(new BranchScope);

           static::creating(function (Model $model) {
               $user = auth()->user();

               // Console / seeders: caller must set branch_id itself
               if (! $user) {
                   return;
               }

               $model->branch_id ??= $user->currentBranchId();

               if (! $model->branch_id) {
                   throw new \RuntimeException('Select a branch before creating ' . class_basename($model) . '.');
               }
           });
       }

       public function branch(): BelongsTo
       {
           return $this->belongsTo(Branch::class);
       }
   }
   ```
   Used by `Party` and `JournalEntry` only. (Remove the duplicate `branch()` relation from `Party`.)
   `PurchaseTimeline` also uses this trait today — after the rewrite it will start filtering
   timelines by branch. Since inventory is out of scope, **remove `FilterByBranch` from
   `PurchaseTimeline`** in the same commit so inventory behaviour stays unchanged.
3. **JE follows party (D5)** — `JournalEntry`:
   ```php
   protected static function booted(): void
   {
       // An entry always lives in its party's branch
       static::saving(function (JournalEntry $journalEntry) {
           $journalEntry->branch_id = Party::withoutGlobalScopes()
               ->whereKey($journalEntry->party_id)
               ->value('branch_id');
       });
   }
   ```
   (`saving` fires before the trait's `creating`, so `??=` keeps the party's branch.)
4. **Middleware `app/Http/Middleware/EnsureBranchSelected.php`** (D3):
   ```php
   public function handle(Request $request, Closure $next): Response
   {
       if (! $request->user()?->currentBranchId()) {
           $message = 'Please select a branch from the header before adding records.';

           return $request->expectsJson()
               ? response()->json(['status' => false, 'message' => $message], 422)
               : redirect()->back()->withErrors(['branch' => $message]);
       }

       return $next($request);
   }
   ```
   Alias in `bootstrap/app.php` next to the Spatie aliases:
   `'branch.selected' => \App\Http\Middleware\EnsureBranchSelected::class`.
5. **Backfill migration** `2026_12_xx_000001_backfill_branch_id_on_accounting_tables.php`:
   ```php
   public function up(): void
   {
       $defaultBranchId = DB::table('branches')->orderBy('id')->value('id');

       DB::table('parties')->whereNull('branch_id')->update(['branch_id' => $defaultBranchId]);

       // Entries follow their party
       DB::table('journal_entries')->update([
           'branch_id' => DB::raw('(select branch_id from parties where parties.id = journal_entries.party_id)'),
       ]);
   }
   ```
   (Works on MySQL and the sqlite test DB.) Columns stay nullable for now.
6. **Login (G14)** — `LoginRequest::authenticate()` after the successful `Auth::attempt`:
   ```php
   $user = Auth::user();

   if (! $user->isSuperAdmin() && ! $user->branch?->is_active) {
       Auth::guard('web')->logout();

       throw ValidationException::withMessages([
           'email' => 'Your branch is inactive. Please contact the administrator.',
       ]);
   }
   ```

### Phase 2 — Party & JournalEntry

| Where | Change |
|---|---|
| `Party` | `use HasFactory, HasUserstamps, FilterByBranch;` · `getFirstAvailablePartyCode()` → `Party::query()->orderBy('code')->pluck('code')` |
| `StorePartyRequest` / `UpdatePartyRequest` | drop `branch_id` rule (D6) · `code` + `email` stay unique company-wide (D7) |
| `PartyController` | `branch.selected` on `create`, `store` |
| `parties/_form.blade.php` | remove `<x-branch-select>` |
| `JournalEntry` | `use InteractsWithMedia, FilterByBranch, HasUserstamps;` + D5 hook |
| `JournalEntryRequest` | scoped `party_id` rule |
| `JournalEntryController` | `branch.selected` on `create`, `store`; users filter → `User::ofCurrentBranch()` |
| `UnapprovedJournalEntryController` | list/approve scoped automatically; users filter → `User::ofCurrentBranch()`; `ids.*` rule scoped |
| `MediaController@destroy` | `abort_if(! $media \|\| ! $media->model, 404);` (owner's scope hides other branches) |
| Day Book / Party Balance / Party Ledger | scoped automatically via the models. `PartyLedgerController`: `Party::findOrFail()`, scoped `party_id` rule |
| Customer / Supplier Ledger | `DB::table('journal_entries')` → `JournalEntry::query()` (G4) |
| `SuperAdminDashboardController` | JE/party cards scoped automatically; `User::active()->ofCurrentBranch()->count()`; super-admin All Branches gets a per-branch balance table: `JournalEntry::selectRaw('branch_id, COALESCE(SUM(credit),0) - COALESCE(SUM(debit),0) as balance')->groupBy('branch_id')`. Purchase metrics untouched |

Scoped validation pattern (`Exists` / `Unique` are `Conditionable`):
```php
'party_id' => [
    'required',
    Rule::exists('parties', 'id')->when(
        $this->user()->currentBranchId(),
        fn ($rule, $branchId) => $rule->where('branch_id', $branchId)
    ),
],
```
Party `code` / `email` keep their existing global `unique:` rules (D7 — company-wide).

### Phase 3 — User & Branch management

- **`app/Policies/UserPolicy.php`** (auto-discovered; super-admin passes via `Gate::before`):
  ```php
  class UserPolicy
  {
      private function canManage(User $authUser, User $user): bool
      {
          return ! $user->isSuperAdmin()
              && (int) $user->branch_id === (int) $authUser->branch_id;
      }

      public function update(User $authUser, User $user): bool
      {
          return $this->canManage($authUser, $user);
      }

      public function delete(User $authUser, User $user): bool
      {
          return $this->canManage($authUser, $user);
      }
  }
  ```
- `UserController`
  - `index`: `User::query()->withoutSuperAdmin()->ofCurrentBranch()->with(['roles', 'branch'])`;
    roles dropdown hides `super-admin` unless the viewer is super-admin.
  - `store`: when `id` is present → `$this->authorize('update', User::findOrFail($userId));`
    and force `'branch_id' => auth()->user()->isSuperAdmin() ? $data['branch_id'] : auth()->user()->branch_id`.
  - `edit` / `destroy`: `$this->authorize('update' | 'delete', $user);`
- `UserRequest`:
  ```php
  'role' => [
      'required', 'string', 'exists:roles,name',
      Rule::when(! $this->user()->isSuperAdmin(), [Rule::notIn([UserRole::SUPER_ADMIN->value])]),
  ],
  'branch_id' => [
      Rule::requiredIf(fn () => $this->user()->isSuperAdmin() && $this->input('role') !== UserRole::SUPER_ADMIN->value),
      'nullable', 'integer', Rule::exists('branches', 'id'),
  ],
  ```
- `users/index.blade.php`: `<x-branch-select>` **visible** for super-admin only.
- `BranchController`: `$this->middleware('role:super-admin');` · `destroy` refuses while the branch
  still has users or parties (`redirect()->back()->withErrors(...)`).
- `RolePermissionController`, `CompanyController@update`, `CityController` writes: `role:super-admin`.
- Sidebar: re-enable the commented **Branches** item for super-admin.

### Phase 4 — UI

- Branch switcher: "All Branches (read only)" hint; hide *Add* buttons on parties/JEs when
  `! auth()->user()->currentBranchId()`.
- Header: non-clickable badge with the branch name for branch users.
- Parties, journal entries, unapproved entries, users lists: *Branch* column, shown only for
  super-admin in All Branches mode.
- Accounting report PDFs: print `auth()->user()->currentBranch()?->name ?? 'All Branches'` under the company name.
- DataTables pages may define `window.onBranchSwitched = () => table.ajax.reload();` (hook already in `layouts/app.blade.php`).
- New labels → `lang/en/messages.php` **and** `lang/ur/messages.php`.

### Phase 5 — Tests (`tests/Feature/MultiBranchTest.php`, same style as `InvoiceFlowTest`)

Setup: two branches, branch-1 accountant, branch-2 accountant, branch-1 admin, super-admin.

- Branch-1 user: parties / JE / unapproved lists return only branch-1 rows.
- Branch-1 user: `GET/PATCH/DELETE parties/{branch2Party}` and `journal-entries/{branch2Entry}` → 404.
- Branch-1 user posting a JE with a branch-2 `party_id` → 422.
- Branch-1 user posting `branch_id = 2` on party create → saved in branch 1.
- JE gets its party's `branch_id` (never `NULL`), including opening-balance entries.
- Day Book / Party Balance for branch 1 exclude branch-2 entries.
- Super-admin All Branches: sees both; `POST journal-entries` → 422 "select a branch".
- Super-admin with branch 2 selected: sees only branch 2; new party tagged branch 2.
- Branch admin: users list = own branch only; cannot create a super-admin; cannot edit/delete a branch-2 user (403); cannot set `branch_id = 2`.
- User of an inactive branch cannot log in.
- Branch-1 user cannot delete a branch-2 JE attachment.
- `InvoiceFlowTest` stays green.

### Phase 6 — Deploy (shared hosting)

Full step-by-step checklist: **`docs/multi-branch-deploy.md`**. Read-only data check:
`php artisan branches:check` (in `routes/console.php`).

1. Full DB backup before migrating.
2. `php artisan migrate` (backfill + optional unique-index change).
3. `php artisan db:seed --class=PermissionSeeder` (idempotent), then review role permissions in the UI.
4. `php artisan permission:cache-reset && php artisan optimize:clear`.
5. Verify `select count(*) from parties where branch_id is null` and the same for `journal_entries` = 0.
6. Create the second branch + its admin, log in as that admin, confirm an empty book.

## 5. File checklist

| File | Phase | Change |
|---|---|---|
| `app/Models/User.php` | 0 | helpers, `scopeOfCurrentBranch`, fix `scopeWithoutSuperAdmin` |
| `database/seeders/{Permission,Branch,User}Seeder.php`, new `RolePermissionSeeder.php`, `DatabaseSeeder.php` | 0 | names, 2nd branch, per-branch users, defaults |
| `resources/views/{users/_actions,cities/index,layouts/partials/sidebar}.blade.php` | 0 | permission names |
| `app/Http/Controllers/{City,RolePermission,Company,Media}Controller.php` | 0 / 3 | middleware |
| `app/Models/Scopes/BranchScope.php` (new) | 1 | scope |
| `app/Traits/FilterByBranch.php`, `app/Models/PurchaseTimeline.php` | 1 | rewrite trait; drop it from timeline |
| `app/Http/Middleware/EnsureBranchSelected.php` (new), `bootstrap/app.php` | 1 | middleware + alias |
| `database/migrations/2026_12_xx_*_backfill_branch_id_on_accounting_tables.php` (new) | 1 | backfill |
| `app/Http/Requests/Auth/LoginRequest.php` | 1 | inactive branch |
| `app/Models/{Party,JournalEntry}.php` | 1–2 | trait, D5 hook |
| `app/Http/Requests/{StoreParty,UpdateParty,JournalEntry}Request.php` | 2 | scoped rules, drop `branch_id` |
| `app/Http/Controllers/{Party,JournalEntry,UnapprovedJournalEntry}Controller.php`, `parties/_form.blade.php` | 2 | `branch.selected`, user filters, remove branch select |
| `app/Http/Controllers/AccountingReports/{Customer,Supplier,Party}LedgerController.php` | 2 | Eloquent, `findOrFail`, scoped rules |
| `app/Http/Controllers/SuperAdminDashboardController.php` + `dashboards/super_admin_v2.blade.php` | 2 | user count, per-branch table |
| `app/Policies/UserPolicy.php` (new), `UserController.php`, `UserRequest.php`, `users/index.blade.php` | 3 | user management |
| `app/Http/Controllers/BranchController.php`, sidebar | 3 | super-admin only, safe delete, menu |
| branch switcher, header, list views, report PDFs, `lang/*/messages.php` | 4 | UI |
| `tests/Feature/MultiBranchTest.php` (new) | 5 | isolation tests |

## 6. Open questions (answer before Phase 2)

- ~~**Q1 — Party code**~~ — **decided: unique company-wide** (see D7).
- **Q2 — Same party in two branches:** separate party record per branch (recommended), or one
  shared party with per-branch ledgers (much bigger change)?
- ~~**Q3 — Branch admin creating admins**~~ — **decided: yes**, a branch admin may create other
  admins in their own branch (any role except super-admin).
- **Q4 — Super-admin "All Branches" writes:** OK to block creates until a branch is picked (D3)?
  The alternative is a visible branch dropdown on the party and JE forms.
- **Q5 — Cities:** confirm they stay shared and only super-admin edits them.
