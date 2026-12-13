<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('branches')->updateOrInsert(
            [
                'id' => 1,
            ],
            [
                'name' => 'Main Branch',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Second branch only for local development / multi-branch testing
        if (app()->isLocal()) {
            DB::table('branches')->updateOrInsert(
                [
                    'id' => 2,
                ],
                [
                    'name' => 'Second Branch',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
