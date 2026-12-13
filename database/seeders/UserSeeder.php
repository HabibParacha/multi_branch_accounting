<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //1) Roles Created
        foreach (UserRole::cases() as $role) {
            Role::firstOrCreate([
                'name' => $role->value,
                'guard_name' => 'web',
            ]);
        }

        //2) Super admin is not tied to any branch
        $superAdmin = User::firstOrCreate(
            ['email' => 'super_admin@tijaraterp.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('12345678'),
                'branch_id' => null,
            ]
        );
        $superAdmin->assignRole(UserRole::SUPER_ADMIN);

        //3) Each branch gets its own admin and accountant
        // Branch 1 keeps the original emails, other branches get the branch id as suffix
        $branchIds = DB::table('branches')->orderBy('id')->pluck('id');

        foreach ($branchIds as $branchId) {
            $suffix = $branchId == 1 ? '' : $branchId;

            $admin = User::firstOrCreate(
                ['email' => "admin{$suffix}@tijaraterp.com"],
                [
                    'name' => trim("Admin {$suffix}"),
                    'password' => Hash::make('12345678'),
                    'branch_id' => $branchId,
                ]
            );
            $admin->assignRole(UserRole::ADMIN);

            // $accountant = User::firstOrCreate(
            //     ['email' => "accountant{$suffix}@tijaraterp.com"],
            //     [
            //         'name' => trim("Accountant {$suffix}"),
            //         'password' => Hash::make('12345678'),
            //         'branch_id' => $branchId,
            //     ]
            // );
            // $accountant->assignRole(UserRole::ACCOUNTANT);
        }
    }
}
