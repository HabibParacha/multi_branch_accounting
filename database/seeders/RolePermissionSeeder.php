<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Suggested default permissions per role (accounting module).
     *
     * Additive only (givePermissionTo) - it never removes permissions that
     * were assigned from the Roles & Permissions screen.
     * Super admin needs none: Gate::before allows everything.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $defaults = [
            UserRole::ADMIN->value => [
                'parties.*',
                // 'party_sensitivity.*',
                'journal_entries.*',
                'unapproved_journal_entries.*',
                'accounting_reports.*',
                'users.*',
                'cities.view',
                'company.view',
            ],
            UserRole::MANAGER->value => [
                'parties.*',
                // 'party_sensitivity.medium',
                'journal_entries.view', 'journal_entries.create', 'journal_entries.update',
                'unapproved_journal_entries.*',
                'accounting_reports.*',
            ],
            UserRole::ACCOUNTANT->value => [
                'parties.view', 'parties.create', 'parties.update',
                // 'party_sensitivity.medium',
                'journal_entries.view', 'journal_entries.create', 'journal_entries.update',
                'journal_entries.media_view', 'journal_entries.media_upload', 'journal_entries.media_delete',
                'accounting_reports.*',
            ],
            UserRole::STAFF->value => [
                'parties.view',
                'journal_entries.view', 'journal_entries.create',
            ],
        ];

        foreach ($defaults as $roleName => $patterns) {
            $role = Role::where('name', $roleName)->where('guard_name', 'web')->first();

            if (! $role) {
                continue;
            }

            $permissions = collect($patterns)->flatMap(function ($pattern) {
                // 'module.*' -> every permission of that module
                if (str_ends_with($pattern, '.*')) {
                    return Permission::where('name', 'like', substr($pattern, 0, -1) . '%')->get();
                }

                return Permission::where('name', $pattern)->get();
            });

            $role->givePermissionTo($permissions);
        }
    }
}
