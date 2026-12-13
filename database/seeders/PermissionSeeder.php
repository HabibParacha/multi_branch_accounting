<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Core
            'parties' => [
                'view', 'create', 'update', 'delete',
            ],
            'party_sensitivity' => [
                'high', 'medium', 'all',
            ],

            // Accounting
            'journal_entries' => [
                'view', 'create', 'update', 'delete',
                'media_view', 'media_upload', 'media_delete',
                'auto_approve_entries',
            ],
            'unapproved_journal_entries' => [
                'view', 'approve'
            ],
            'accounting_reports' => [
                'day_book',
                'party_balance',
                'party_ledger',
                'customer_balance', 'supplier_balance',
                'customer_ledger', 'supplier_ledger',
            ],

            // Purchases & Sales
            'purchases' => [
                'view', 'create', 'update', 'delete',
                'media_view', 'media_upload', 'media_delete',
            ],
            'invoices' => [
                'view', 'create', 'update', 'delete',
            ],

            // Master Data
            'cities' => [
                'view', 'create', 'update', 'delete',
            ],
            'branches' => [
                'view', 'create', 'update', 'delete',
            ],
            'markas' => [
                'view', 'create', 'update', 'delete',
            ],
            'statuses' => [
                'view', 'create', 'update', 'delete',
            ],

            // System
            'users' => [
                'view', 'create', 'update', 'delete','profile_update'
            ],
            'roles_permissions' => [
                'view', 'update',
            ],
            'company' => [
                'view', 'update',
            ],
        ];

        foreach ($permissions as $module => $actions) {
            foreach ($actions as $action) {
                Permission::updateOrCreate(
                    [
                        'name'       => "{$module}.{$action}",
                        'guard_name' => 'web',
                    ]
                );
            }
        }
    }
}