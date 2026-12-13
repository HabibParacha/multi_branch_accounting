<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JournalEntrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $entries = [];

        // Last 3 months including the current month
        $startDate = Carbon::today()->subMonths(2)->startOfMonth();

        $reference = 1;

        for ($month = 0; $month < 3; $month++) {

            $monthStart = $startDate->copy()->addMonths($month)->startOfMonth();
            $monthEnd = $monthStart->copy()->endOfMonth();

            // Generate 10 entries within this month
            for ($i = 1; $i <= 10; $i++) {

                // Spread 10 transactions across the month
                $date = $monthStart->copy()
                    ->addDays(($i - 1) * floor($monthStart->diffInDays($monthEnd) / 9))
                    ->format('Y-m-d');

                $amount = match ($i) {
                    1 => 5000,
                    2 => 7500,
                    3 => 3000,
                    4 => 4500,
                    5 => 6000,
                    6 => 3500,
                    7 => 8200,
                    8 => 4200,
                    9 => 6800,
                    10 => 5500,
                };

                $narration = match ($i) {
                    1 => 'Cash sale',
                    2 => 'Purchase inventory',
                    3 => 'Office expense payment',
                    4 => 'Customer payment received',
                    5 => 'Supplier payment',
                    6 => 'Service income',
                    7 => 'Customer invoice payment',
                    8 => 'Office supplies purchase',
                    9 => 'Cash received',
                    10 => 'General business expense',
                };

                // Debit entry
                $entries[] = [
                    'date' => $date,
                    'party_id' => 1,
                    'reference_no' => 'REF-' . $reference,
                    'narration' => $narration . ' (Debit)',
                    'debit' => $amount,
                    'credit' => 0,
                    'type' => 'debit',
                    'sensitivity' => 'low',
                    'created_by' => 1,
                    'updated_by' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                // Credit entry
                $entries[] = [
                    'date' => $date,
                    'party_id' => 1,
                    'reference_no' => 'REF-' . $reference,
                    'narration' => $narration . ' (Credit)',
                    'debit' => 0,
                    'credit' => $amount,
                    'type' => 'credit',
                    'sensitivity' => 'low',
                    'created_by' => 1,
                    'updated_by' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                $reference++;
            }
        }

        DB::table('journal_entries')->insert($entries);
    }
}
