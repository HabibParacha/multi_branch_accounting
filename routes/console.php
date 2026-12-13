<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

/*
 * Multi-branch deploy check (read only). Run before and after `php artisan migrate`.
 * See docs/multi-branch-deploy.md.
 */
Artisan::command('branches:check', function () {
    $superAdminIds = DB::table('model_has_roles')
        ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
        ->where('roles.name', UserRole::SUPER_ADMIN->value)
        ->where('model_has_roles.model_type', User::class)
        ->pluck('model_has_roles.model_id');

    $this->table(['Branch', 'Name', 'Active'], DB::table('branches')->get(['id', 'name', 'is_active'])
        ->map(fn ($branch) => [$branch->id, $branch->name, $branch->is_active ? 'yes' : 'NO'])
        ->all());

    $checks = [
        'Super admins' => [$superAdminIds->count(), $superAdminIds->count() > 0],
        'Parties without branch' => [$count = DB::table('parties')->whereNull('branch_id')->count(), $count === 0],
        'Journal entries without branch' => [$count = DB::table('journal_entries')->whereNull('branch_id')->count(), $count === 0],
        'Journal entries in a different branch than their party' => [$count = DB::table('journal_entries')
            ->join('parties', 'parties.id', '=', 'journal_entries.party_id')
            ->whereColumn('journal_entries.branch_id', '!=', 'parties.branch_id')
            ->count(), $count === 0],
        'Users (not super admin) without branch - cannot log in' => [$count = DB::table('users')
            ->whereNotIn('id', $superAdminIds)
            ->whereNull('branch_id')
            ->count(), $count === 0],
        'Users (not super admin) in an inactive branch - cannot log in' => [$count = DB::table('users')
            ->join('branches', 'branches.id', '=', 'users.branch_id')
            ->whereNotIn('users.id', $superAdminIds)
            ->where('branches.is_active', false)
            ->count(), $count === 0],
    ];

    $this->table(['Check', 'Count', 'Result'], collect($checks)
        ->map(fn ($check, $label) => [$label, $check[0], $check[1] ? 'OK' : 'FIX'])
        ->values()
        ->all());

    $users = DB::table('users')->whereNotIn('id', $superAdminIds)->whereNull('branch_id')->get(['id', 'name']);
    if ($users->isNotEmpty()) {
        $this->warn('Users without branch: ' . $users->map(fn ($user) => "#{$user->id} {$user->name}")->implode(', '));
    }

    return collect($checks)->every(fn ($check) => $check[1]) ? 0 : 1;
})->purpose('Check branch data before/after the multi-branch deploy (read only)');
