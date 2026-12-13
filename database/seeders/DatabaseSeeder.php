<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        
        $this->call([
            CompanySeeder::class,
            BranchSeeder::class,
            UserSeeder::class,
            PermissionSeeder::class,
            RolePermissionSeeder::class,
            CitySeeder::class,
            StatusSeeder::class,
        ]);

        if(app()->isLocal())
        {
            $this->call([
                // PartySeeder::class,
                // JournalEntrySeeder::class,
                // MarkaSeeder::class,
            ]);
        }
    
    }
}
