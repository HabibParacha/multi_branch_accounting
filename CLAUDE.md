# CLAUDE.md

Guidance for Claude Code (and humans) working in this repository.
**Read this before changing code.** The owner wants to keep full grip on the codebase, so
new code must look like the existing code. Do not refactor, rename or reformat things that
were not part of the task.

---

## 1. What this project is

**Tijarat ERP** (repo folder `shafaat_erp`) — a Laravel 11 accounting + tea-trading inventory ERP.

- **Accounting**: a party-ledger style debit/credit system. Every `journal_entries` row is
  *one side only* — `type` is `debit` or `credit`, and only the matching amount column is non-zero.
  There is no double-entry pairing and no chart-of-accounts table (the `ChartOfAccountSeeder`
  and `config/coa_codes.php` are legacy and unused — the `chart_of_accounts` table does not exist).
- **Balance convention** (used by Day Book, Party Balance, Party Ledger, dashboard):
  `balance = SUM(credit) - SUM(debit)`. Credit = money received from a party, debit = money paid/charged.
  ⚠ `CustomerLedgerController` / `SupplierLedgerController` use the opposite sign (`debit - credit`)
  and raw `DB::table()` queries — treat them as legacy.
- **Approval flow**: entries are created with `is_approved = false` unless the user has
  `journal_entries.auto_approve_entries`; approvers use the *Unapproved Entries* screen.
- **Sensitivity**: parties are `low | medium | high` (`App\Enums\Sensitivity`). Visibility is
  controlled by permissions `party_sensitivity.medium|high|all` through the `visibleTo($user)`
  scope (Party, JournalEntry, Invoice) and `PartyPolicy` / `JournalEntryPolicy`.
- **Inventory (tea lots)**: `Marka` (mark/brand) → `Purchase` (header) → `PurchaseDetail` (lots:
  qty, weight, rate, `sold_qty`, `balance_qty`) → sold through `Invoice` → `InvoiceDetail`.
  `InvoiceService` deducts/restores lot stock with `lockForUpdate()` inside transactions.
  `PurchaseTimeline` = status history notes for a purchase.
- **Multi-branch**: work in progress on git branch `multi-branch-seprate`, **accounting part only**
  (Branch, User, Party, JournalEntry). See **section 7** and `docs/multi-branch-plan.md`.

## 2. Stack

| Layer | What |
|---|---|
| Backend | PHP 8.2, Laravel 11.36, MySQL (XAMPP, db `shafaat_erp`) |
| Auth / roles | Laravel Breeze (session auth), `spatie/laravel-permission` v6 (teams **off**) |
| UI | Blade + jQuery + Bootstrap 5 **Skote** admin theme (static assets in `public/assets`), Boxicons (`bx`) + MDI (`mdi`) icons, toastr, select2 |
| Tables | `yajra/laravel-datatables` server-side (`if ($request->ajax())` in `index()`) |
| Files | `spatie/laravel-medialibrary` — **conversions disabled** (shared hosting has no `proc_open`) |
| PDF | `barryvdh/laravel-dompdf`, `mpdf/mpdf`, `simplesoftwareio/simple-qrcode` |
| Tests | Pest 3 (`tests/Feature`), sqlite `:memory:` via `phpunit.xml` |
| Installed but unused | Livewire, `spatie/laravel-activitylog` (table exists, no model logs) |

Vite/Tailwind is only used by the Breeze guest layout (`layouts/guest.blade.php`). The app
layout loads static Skote assets — do not add Vite/Tailwind to app pages.

Production runs on **shared hosting** — avoid anything needing `proc_open`, queues workers,
Redis, or image optimizers.

## 3. Commands

```bash
php artisan serve                      # or Apache via XAMPP
php artisan migrate                    # NEVER migrate:fresh against the real DB
php artisan migrate:fresh --seed       # local throwaway DB only
php artisan test                       # Pest, sqlite in-memory
php artisan test --filter=InvoiceFlow  # single file/group
php artisan permission:cache-reset     # after changing roles/permissions
php artisan branches:check             # read-only multi-branch data check (see docs/multi-branch-deploy.md)
php artisan optimize:clear             # after config/route changes
```

**Test baseline (2026-12-05):** 40 pass, 9 fail. The 9 failures are Breeze scaffold tests
(auth screens rendering, `ProfileTest` 403 because of `users.profile_update`) — they were failing
before multi-branch work. `tests/Feature/InvoiceFlowTest.php` is the reference for how to write tests here.

Seeded logins (`UserSeeder`, password `12345678`): `super_admin@tijaraterp.com` (no branch);
branch 1: `admin@tijaraterp.com`, `accountant@tijaraterp.com`; branch 2 (local env only):
`admin2@tijaraterp.com`, `accountant2@tijaraterp.com`. Default role permissions come from
`RolePermissionSeeder` (additive, never removes UI-assigned permissions).

Do **not** run `vendor/bin/pint` over the whole repo: the code is not Pint-formatted and it would
produce a giant unrelated diff. Format only the lines you touch.

Never print or commit `.env` (it holds real credentials).

## 4. Directory map

```
app/
  Enums/            PartyType, PurchaseStatus, Sensitivity, StatusType, UserRole (label()/options() helpers)
  Http/Controllers/ Resource controllers; AccountingReports/*, Reports/*, Api/* (Sanctum: cities, markas)
  Http/Requests/    FormRequests (authorize() returns true; auth is done by middleware/policies)
  Models/           Eloquent models; Models/Scopes/ for global scope classes
  Policies/         PartyPolicy, JournalEntryPolicy (auto-discovered)
  Services/         InvoiceService, JournalEntryService, MediaService (business logic)
  Traits/           HasUserstamps (created_by/updated_by), FilterByBranch (branch scoping — see §7)
  View/Components/  BranchSelect, BranchSwitcher, CitySelect, IsActiveSwitch, SensitivitySelector, SortBy
database/
  migrations/       dated 2026_* ; one migration per table; add_system_wide_indexes
  seeders/          Company, Branch, User(+roles), Permission, City, Status
resources/views/
  layouts/          app (main), partials/{head,header,sidebar,footer}, print_pdf, iframe, guest
  <module>/         index, create, edit, show, _form, _actions (snake_case folders)
  accounting_reports/<report>/{index,pdf}.blade.php
  components/       blade side of View/Components
lang/{en,ur}/messages.php   sidebar/menu labels (English + Urdu)
routes/web.php      everything inside one Route::middleware('auth')->group
routes/api.php      Sanctum-protected cities/markas + public demo-request
```

## 5. Roles & permissions

- Roles (`App\Enums\UserRole`): `super-admin`, `admin`, `manager`, `accountant`, `staff`.
  Roles are created in `UserSeeder`; suggested defaults per role are in `RolePermissionSeeder`,
  and are adjusted in the UI at `role-permissions/edit`.
- `AppServiceProvider` has `Gate::before(...)` → **super-admin passes every `can()` / `@can` / `permission:` check.**
  Because of this, a wrong permission name only shows up for non-super-admin users. Always test
  with a branch user too.
- Permission names: `module.action`, snake_case module, seeded from the array in `PermissionSeeder`
  (`'parties' => ['view','create','update','delete']` → `parties.view` …). When adding a feature,
  add its permissions there.
- Controllers guard actions in the constructor:
  ```php
  $this->middleware('permission:parties.view')->only(['index', 'show']);
  ```
  Views guard UI with `@can('parties.create')`. Record-level checks use policies:
  `$this->authorize('update', $party);`
- Accounting permission names were aligned with `PermissionSeeder` in Phase 0. Still unseeded
  (inventory, out of scope): `reports.inventory`; Status, LotInventory and InvoiceDetail
  controllers have no permission middleware.

## 6. Coding style — follow it exactly

### Controllers
- Resource controllers (`Route::resource`). Unused actions are kept and `abort(404);`.
- Permission middleware in `__construct()` (see above). Services are injected with
  constructor promotion: `public function __construct(private InvoiceService $invoiceService)`.
- **List pages**: `index()` returns the Blade view; the same action serves DataTables when
  `$request->ajax()`:
  ```php
  if ($request->ajax()) {
      $data = Party::query()
          ->with(['city', 'branch'])
          ->visibleTo(auth()->user())
          ->when($request->filled('city_id'), fn ($query) =>
              $query->where('city_id', $request->city_id)
          )
          ->latest();

      return DataTables::of($data)
          ->addIndexColumn()
          ->addColumn('action', function ($row) {
              return view('parties._actions', ['id' => $row->id])->render();
          })
          ->rawColumns(['action'])
          ->make(true);
  }
  ```
  Filters are chained with `->when($request->filled('x'), fn ($q) => ...)`.
- Views always get a `'title' => '...'` key.
- Two save styles exist — use the one the module already uses:
  1. Classic form POST → `redirect()->route('x.index')->with('success', 'X created successfully.')`
     (parties, branches, markas, purchases).
  2. AJAX modal → JSON (users, journal entries, invoices, purchase details/timelines).
     Prefer the base-controller helpers with named arguments:
     ```php
     return $this->successResponse(data: null, message: 'Journal entry deleted successfully!');
     return $this->errorResponse('Purchase cannot be deleted as it has been sold.', 400);
     ```
- Validation: FormRequest classes in `app/Http/Requests` (array rule syntax, `messages()` for
  custom text) or inline `$request->validate([...])` for small master-data controllers.
- Multi-table writes go in `DB::transaction(...)` or `DB::beginTransaction()/commit()/rollBack()`
  (InvoiceController). Business logic lives in `app/Services`, not in models.
- `try { ... } catch (\Exception $e) { return response()->json(['status' => 'error', 'message' => '...' . $e->getMessage()], 500); }`
  is the existing pattern around DataTables endpoints.

### Models
- `$fillable` arrays (one field per line, grouped with blank lines/comments), `$casts` or `casts()`.
- Local scopes: `scopeActive($query)`, `scopeCustomers`, `scopeVisibleTo($query, $user)`; the
  comment style `#Scope for Active` is used above them.
- Relations are plain methods (`belongsTo`, `hasMany`), return types optional.
- Cross-cutting behaviour goes in a trait in `app/Traits` with `boot{TraitName}()`
  (`HasUserstamps`) or a scope class in `app/Models/Scopes` implementing `Scope` (`SensitivityScope`).
- Aggregate totals are recalculated by model methods: `Purchase::syncTotal()`, `Invoice::syncTotals()`.
- Name-like attributes are normalised with `Attribute::make(set: ...)` (`ucwords(strtolower())`).

### Migrations
- One `Schema::create` per file; FKs as `$table->foreignId('branch_id')->nullable()->constrained();`,
  userstamps as `foreignId('created_by')->nullable()->constrained('users')`.
- Money: `decimal(15, 2)`; quantities `decimal(15, 2)` / `decimal(10, 2)`.
- Schema changes to existing tables → a **new** migration (never edit an old one — production
  already ran them).

### Enums
Backed string enums with `label()` and, when needed, `options()`, `badge()`, `color()`.
Compare roles with the enum: `$user->hasRole(UserRole::SUPER_ADMIN)`.

### Views (Blade + jQuery)
- `@extends('layouts.app')`, `@section('title', $title ?? env('APP_NAME'))`, `@section('content')`,
  page JS in `@push('scripts')`.
- Header row pattern: `<h4>{{ $title }} List</h4>` + `@can`-guarded *Add* button
  (`btn btn-primary mb-2`, icon `bx bx-list-plus`).
- Tables: `table table-bordered dt-responsive`, header row `table-dark`, DataTables init with
  `processing: true, serverSide: true, ajax: "{{ route('x.index') }}"`.
- Row actions live in `_actions.blade.php` partials: `btn btn-sm btn-outline-{info|primary|danger}`
  with `bx-show`, `bx-edit-alt`, `bx-trash`; deletes call the global `confirmDelete(url)` modal
  defined in `layouts/app.blade.php`.
- AJAX: `$.ajax` + `FormData`, CSRF from `meta[name="csrf-token"]`, success → `toastr.success(response.message)`,
  validation errors → loop `xhr.responseJSON.errors` and `toastr.error(value[0])`.
- Flash messages: controllers use `->with('success', ...)`; errors via `withErrors()` —
  the layout only renders `session('success')` and `$errors`.
- Sidebar labels go through `__('messages.key')` and must be added to **both** `lang/en` and `lang/ur`.
- Partials are prefixed with `_` (`_form`, `_actions`, `_ledger_entries`).

### Routes
- URLs kebab-case (`journal-entries`, `accounting-reports/day-book`), names dotted
  (`accounting-reports.day-book.index`). Custom routes are declared **before** the matching
  `Route::resource(...)`.
- Everything app-related sits inside the single `Route::middleware('auth')->group(...)` in `web.php`.

### Tests
Pest, `uses(RefreshDatabase::class)`, helper functions at top of file, `describe()` groups,
factories for Branch/Party/Purchase/PurchaseDetail/Invoice/User. Roles and permissions are
created on the fly inside the test (`Role::firstOrCreate`, `forgetCachedPermissions()`).

### General
- 4 spaces, LF, final newline (`.editorconfig`).
- Leave commented-out code and `* copy.blade.php` files alone unless the task is about them.
- Don't introduce new packages, repositories, DTOs, action classes, or Livewire components.
  Use controller + FormRequest + Service + Blade/jQuery like the rest of the app.

## 7. Multi-branch rules (target design)

Full plan, audit and file checklist: **`docs/multi-branch-plan.md`**.

**Model:** one database, one Laravel app, rows separated by a `branch_id` column.
- **super-admin** — not tied to a branch. Uses the header *Branch Switcher*
  (`session('current_branch_id')`). "All Branches" = read-only consolidated view; to create
  records a branch must be selected. Only super-admin manages branches, roles/permissions,
  company settings and shared master data.
- **admin** — tied to `users.branch_id`; manages users of *their* branch only (cannot create
  super-admins or users in another branch).
- **manager / accountant / staff** — tied to one branch, permission-driven.

**Scope: accounting only.** Multi-branch work covers the models `Branch`, `User`, `Party`,
`JournalEntry` and the screens/reports built on them. **The inventory module is out of scope —
do not touch** `Purchase`, `PurchaseDetail`, `PurchaseTimeline`, `Invoice`, `InvoiceDetail`,
`Marka`, `Status`, `InvoiceService` or the Lot Inventory report. They stay unscoped and
`InvoiceFlowTest` must stay green.

**Branch-owned tables** (`branch_id` column, scoped by `FilterByBranch` / `BranchScope`):
`parties`, `journal_entries`. A journal entry always takes its party's `branch_id`.
Party `code` and `email` are unique **company-wide** (not per branch) — keep the global
`unique:` rules and the `DB::table` lookup in `getFirstAvailablePartyCode()`.
JE attachments (`media`) are checked through their owning journal entry.
**Users** are filtered explicitly in `UserController` (never put a global scope on `User`, it
recurses during authentication).
**Shared (global) data:** `branches`, `companies`, `cities`, roles & permissions.

**Rules for every change from now on:**
1. Resolve the working branch only through `auth()->user()->currentBranchId()` — never read
   `session('current_branch_id')` or `auth()->user()->branch_id` directly in controllers.
2. Never accept `branch_id` from the request for branch users. It is set by the model
   (`creating` hook) — or, for journal entries, copied from the party.
3. `DB::table(...)`, raw SQL and `exists:` / `unique:` validation rules **bypass global scopes**.
   Use Eloquent, or add `->where('branch_id', ...)` / `Rule::exists(...)->where(...)` explicitly.
4. New branch-owned table → `foreignId('branch_id')->constrained()` + index, `use FilterByBranch`
   on the model, add it to the backfill/test checklist.
5. Lists shown to super-admin in "All Branches" mode get a *Branch* column.
6. Every new feature gets a Pest test proving a branch-1 user cannot see or modify branch-2 data.
