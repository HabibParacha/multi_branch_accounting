<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PartySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('parties')->insert([
            [
                'code' => '1',
                'first_name' => 'Ali Khan - High',
                'full_name' => 'Ali Khan - High',
                'sensitivity' => 'high',
                'opening_balance' => 0,
                'opening_balance_type' => 'debit',
            ],
            [
                'code' => '2',
                'first_name' => 'Zeeshan - Medium',
                'full_name' => 'Zeeshan - Medium',
                'sensitivity' => 'medium',
                'opening_balance' => 0,
                'opening_balance_type' => 'debit',
            ],

            [
                'code' => '3',
                'first_name' => 'Fahad - Low',
                'full_name' => 'Fahad - Low',
                'sensitivity' => 'low',
                'opening_balance' => 0,
                'opening_balance_type' => 'credit',
            ],

        ]);
    }
}
