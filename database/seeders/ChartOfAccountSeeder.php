<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ChartOfAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $assets = [
            ['id' => 100000, 'type' => 'asset', 'parent_id' => null, 'level' => 1, 'name' => 'Asset'],

            ['id' => 110000, 'type' => 'asset', 'parent_id' => 100000, 'level' => 2, 'name' => 'Current Assets'],

            ['id' => 111000, 'type' => 'asset', 'parent_id' => 110000, 'level' => 3, 'name' => 'Cash & Cash Equivalents'],
            ['id' => 111100, 'type' => 'asset', 'parent_id' => 111000, 'level' => 4, 'name' => 'Cash in Hand'],
            ['id' => 111101, 'type' => 'asset', 'parent_id' => 111000, 'level' => 4, 'name' => 'Petty Cash'],

            ['id' => 112000, 'type' => 'asset', 'parent_id' => 110000, 'level' => 3, 'name' => 'Account Receivable'],
            ['id' => 112100, 'type' => 'asset', 'parent_id' => 112000, 'level' => 4, 'name' => 'AR-Customer'],

            ['id' => 113000, 'type' => 'asset', 'parent_id' => 110000, 'level' => 3, 'name' => 'Banks'],
            ['id' => 113100, 'type' => 'asset', 'parent_id' => 113000, 'level' => 4, 'name' => 'Meezan Bank'],
            ['id' => 113101, 'type' => 'asset', 'parent_id' => 113000, 'level' => 4, 'name' => 'Allied Bank'],

            ['id' => 114000, 'type' => 'asset', 'parent_id' => 110000, 'level' => 3, 'name' => 'Inventory'],
            ['id' => 114100, 'type' => 'asset', 'parent_id' => 114000, 'level' => 4, 'name' => 'Common Stock - Inventory'],
            ['id' => 114101, 'type' => 'asset', 'parent_id' => 114000, 'level' => 4, 'name' => 'Black Tea - Inventory'],
            ['id' => 114102, 'type' => 'asset', 'parent_id' => 114000, 'level' => 4, 'name' => 'Green Tea - Inventory'],
            ['id' => 114103, 'type' => 'asset', 'parent_id' => 114000, 'level' => 4, 'name' => 'Other Stock - Inventory'],

            ['id' => 120000, 'type' => 'asset', 'parent_id' => 100000, 'level' => 2, 'name' => 'Fixed Assets'],

            ['id' => 121000, 'type' => 'asset', 'parent_id' => 120000, 'level' => 3, 'name' => 'Property, Plant & Equipment'],
            ['id' => 121100, 'type' => 'asset', 'parent_id' => 121000, 'level' => 4, 'name' => 'Land & Buildings'],
            ['id' => 121101, 'type' => 'asset', 'parent_id' => 121000, 'level' => 4, 'name' => 'Machinery & Equipment'],
            ['id' => 121102, 'type' => 'asset', 'parent_id' => 121000, 'level' => 4, 'name' => 'Office Furniture'],
        ];

        DB::table('chart_of_accounts')->insert($assets);

        $libilities = [
            ['id' => 200000, 'type' => 'liability', 'parent_id' => null, 'level' => 1, 'name' => 'Liabilities'],
            ['id' => 210000, 'type' => 'liability', 'parent_id' => 200000, 'level' => 2, 'name' => 'Current Liabilities'],
            ['id' => 211000, 'type' => 'liability', 'parent_id' => 210000, 'level' => 3, 'name' => 'Accounts Payable'],
            ['id' => 211100, 'type' => 'liability', 'parent_id' => 211000, 'level' => 4, 'name' => 'AP - Suppliers'],
        ];
        DB::table('chart_of_accounts')->insert($libilities);


        $equity = [
            ['id' => 300000, 'type' => 'equity', 'parent_id' => null, 'level' => 1, 'name' => 'Equity'],
            ['id' => 310000, 'type' => 'equity', 'parent_id' => 300000, 'level' => 2, 'name' => 'Owner’s Equity'],
            ['id' => 311000, 'type' => 'equity', 'parent_id' => 310000, 'level' => 3, 'name' => 'Capital'],
            ['id' => 312000, 'type' => 'equity', 'parent_id' => 310000, 'level' => 3, 'name' => 'Retained Earnings'],
        ];
        DB::table('chart_of_accounts')->insert($equity);

        $revenue = [


            ['id' => 400000, 'type' => 'revenue', 'parent_id' => null, 'level' => 1, 'name' => 'Revenue'],

            ['id' => 410000, 'type' => 'revenue', 'parent_id' => 400000, 'level' => 2, 'name' => 'Sales Revenue'],
            ['id' => 411000, 'type' => 'revenue', 'parent_id' => 410000, 'level' => 3, 'name' => 'Sales'],
            ['id' => 411100, 'type' => 'revenue', 'parent_id' => 411000, 'level' => 4, 'name' => 'Common Sales - Revenue'],
            ['id' => 411101, 'type' => 'revenue', 'parent_id' => 411000, 'level' => 4, 'name' => 'Retail Sales - Revenue'],
            ['id' => 411102, 'type' => 'revenue', 'parent_id' => 411000, 'level' => 4, 'name' => 'Wholesale Sales - Revenue'],
            ['id' => 411103, 'type' => 'revenue', 'parent_id' => 411000, 'level' => 4, 'name' => 'Online Sales - Revenue'],

            // ['id' => 411000, 'type' => 'revenue', 'parent_id' => 410000, 'level' => 3, 'name' => 'Product Sales'],
            // ['id' => 411100, 'type' => 'revenue', 'parent_id' => 411000, 'level' => 4, 'name' => 'Retail Sales'],
            // ['id' => 411101, 'type' => 'revenue', 'parent_id' => 411000, 'level' => 4, 'name' => 'Wholesale Sales'],

            // ['id' => 412000, 'type' => 'revenue', 'parent_id' => 410000, 'level' => 3, 'name' => 'Service Revenue'],
            // ['id' => 412100, 'type' => 'revenue', 'parent_id' => 412000, 'level' => 4, 'name' => 'Consulting Services'],
            // ['id' => 412101, 'type' => 'revenue', 'parent_id' => 412000, 'level' => 4, 'name' => 'Support Services'],

            // ['id' => 413000, 'type' => 'revenue', 'parent_id' => 410000, 'level' => 3, 'name' => 'Other Revenue'],
            // ['id' => 413100, 'type' => 'revenue', 'parent_id' => 413000, 'level' => 4, 'name' => 'Interest Income'],
            // ['id' => 413101, 'type' => 'revenue', 'parent_id' => 413000, 'level' => 4, 'name' => 'Commission Income'],

            // ['id' => 411000, 'type' => 'revenue', 'parent_id' => 410000, 'level' => 3, 'name' => 'Tea Sales Revenue'],

            // ['id' => 411100, 'type' => 'revenue', 'parent_id' => 411000, 'level' => 4, 'name' => 'Black Tea Sales Revenue'],
            // ['id' => 411101, 'type' => 'revenue', 'parent_id' => 411000, 'level' => 4, 'name' => 'Green Tea Sales Revenue'],
            // ['id' => 411102, 'type' => 'revenue', 'parent_id' => 411000, 'level' => 4, 'name' => 'Other Sales Revenue'],
        ];

        DB::table('chart_of_accounts')->insert($revenue);

        $expenses = [

            ['id' => 500000, 'type' => 'expense', 'parent_id' => null, 'level' => 1, 'name' => 'Expenses'],

            ['id' => 510000, 'type' => 'expense', 'parent_id' => 500000, 'level' => 2, 'name' => 'Salaries & Wages'],
            ['id' => 511000, 'type' => 'expense', 'parent_id' => 510000, 'level' => 3, 'name' => 'Staff Salaries'],
            ['id' => 511100, 'type' => 'expense', 'parent_id' => 511000, 'level' => 4, 'name' => 'Staff 01'],
            ['id' => 511101, 'type' => 'expense', 'parent_id' => 511000, 'level' => 4, 'name' => 'Staff 02'],

            ['id' => 520000, 'type' => 'expense', 'parent_id' => 500000, 'level' => 2, 'name' => 'Office Expenses'],

            ['id' => 521000, 'type' => 'expense', 'parent_id' => 520000, 'level' => 3, 'name' => 'Rent Expense'],
            ['id' => 521100, 'type' => 'expense', 'parent_id' => 521000, 'level' => 4, 'name' => 'Office Rent'],
            ['id' => 521101, 'type' => 'expense', 'parent_id' => 521000, 'level' => 4, 'name' => 'Warehouse Rent'],
            ['id' => 521102, 'type' => 'expense', 'parent_id' => 521000, 'level' => 4, 'name' => 'Factory Rent'],

            ['id' => 522000, 'type' => 'expense', 'parent_id' => 520000, 'level' => 3, 'name' => 'Utility Bills'],
            ['id' => 522100, 'type' => 'expense', 'parent_id' => 522000, 'level' => 4, 'name' => 'Electricity Bill'],
            ['id' => 522101, 'type' => 'expense', 'parent_id' => 522000, 'level' => 4, 'name' => 'Telephone Bill'],
        ];
        DB::table('chart_of_accounts')->insert($expenses);




        DB::table('chart_of_accounts')->whereIn('id',[111100])->update([
            'category' => 'cash'
        ]);

        DB::table('chart_of_accounts')->whereIn('id',[113100,113101])->update([
            'category' => 'bank'
        ]);
    }
}
