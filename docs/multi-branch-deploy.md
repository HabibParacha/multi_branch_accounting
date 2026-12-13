# Multi-branch deploy checklist (shared hosting)

Branch: `multi-branch-seprate` · Written: 2026-12-13 · Plan: `docs/multi-branch-plan.md` (Phase 6)

This deploy changes **data** (one backfill migration) and **permissions**, and it **drops the
inventory tables**. It does not drop or rename any column of the accounting tables. Run every step
on the server from the project folder.

> ⚠ The inventory module was removed. The `2026_12_13_000002_drop_inventory_tables` migration
> **permanently deletes** the tables `invoice_details`, `invoices`, `purchase_timelines`,
> `purchase_details`, `purchases`, `statuses` and `markas`, the purchase attachment rows in `media`
> and the inventory permissions. Its `down()` restores nothing, so **a full database backup is
> required** before `php artisan migrate`. Never run it on a database that another project still
> uses for inventory. Uploaded purchase files stay in storage.

## 1. Before you start

- [ ] Pick a quiet time — nobody should be posting entries during the deploy.
- [ ] **Full database backup** (phpMyAdmin → Export → SQL, or `mysqldump`). Keep it until the
      new version has run for a few days. The backfill and `drop_inventory_tables` have no
      `down()`; the backup is the rollback.
- [ ] Backup of the current code folder (or note the deployed commit).

## 2. Check the current state (read only)

```bash
php artisan migrate:status        # expect: 2026_12_13_000001_backfill_branch_id_on_accounting_tables = Pending
                                  #         2026_12_13_000002_drop_inventory_tables = Pending
php artisan branches:check        # read only; exit code 1 means at least one FIX row
```

`branches:check` lists the branches and these checks:

| Check | Before migrate | Must be after migrate |
|---|---|---|
| Super admins | ≥ 1 | ≥ 1 |
| Parties without branch | may be > 0 | **0** |
| Journal entries without branch | may be > 0 | **0** |
| Journal entries in a different branch than their party | may be > 0 | **0** |
| Users (not super admin) without branch | **fix now** | **0** |
| Users (not super admin) in an inactive branch | **fix now** | **0** |

**Users without a branch cannot log in after the deploy** (the login now rejects them). Give each
one a branch *before* deploying — in the Users screen as super admin, or:

```sql
UPDATE users SET branch_id = 1 WHERE id IN (...);   -- ids printed by branches:check
```

There must be **at least one branch** in `branches`; the backfill puts every party without a
branch into the **lowest branch id**. If that is not the right branch for old data, fix it first.

## 3. Deploy

```bash
# upload the new code (git pull / file upload), then:
composer install --no-dev --optimize-autoloader   # only if vendor/ is not uploaded
php artisan migrate                               # NEVER migrate:fresh
php artisan db:seed --class=PermissionSeeder      # adds new permission names, safe to re-run
php artisan db:seed --class=RolePermissionSeeder  # optional: default permissions per role (additive)
php artisan permission:cache-reset
php artisan optimize:clear
```

- `PermissionSeeder` only creates missing permissions.
- `RolePermissionSeeder` only **adds** permissions to roles, it never removes what was set in the
  UI. Skip it if you prefer to set role permissions by hand in *Role & Permissions*.
- Do **not** run `UserSeeder` / `BranchSeeder` / `DatabaseSeeder` on production — they create the
  demo logins.

## 4. Verify

```bash
php artisan branches:check        # every row must say OK (exit code 0)
```

Then in the browser:

- [ ] **Super admin** logs in → header shows the branch switcher on *All Branches*; dashboard shows
      the *Branch Balances* card; Parties / Journal Entries lists have a *Branch* column and no
      *Add* button.
- [ ] Super admin picks a branch → *Add* buttons come back; a new journal entry is saved.
- [ ] **Branch admin** logs in → header shows their branch name; Users list shows only their
      branch; *Branches* and *Role & Permissions* are not in the sidebar.
- [ ] Day Book and Party Balance totals for the branch match what they showed before the deploy
      (with one branch they must be identical).
- [ ] A PDF report prints the branch name under the title.

## 5. Opening the second branch

1. Super admin → *Branches* → add the branch.
2. *Users* → add the branch admin (choose the new branch).
3. Log in as that admin → Parties, Journal Entries, Day Book and Dashboard must be **empty**.
4. Add a party and an entry, then log in as a branch-1 user and confirm they are not visible.

## 6. Rollback

1. Put the previous code back.
2. Restore the database backup from step 1 (the backfill and the dropped inventory tables cannot
   be undone by `migrate:rollback`).
3. `php artisan permission:cache-reset && php artisan optimize:clear`.
