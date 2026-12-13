<?php

namespace Database\Factories;

use App\Models\Purchase;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseFactory extends Factory
{
    protected $model = Purchase::class;

    public function definition(): array
    {
        return [
            'marka_id'      => \App\Models\Marka::factory(),
            'purchase_date' => now()->toDateString(),
            'bill_no'       => 'BILL-' . $this->faker->unique()->numberBetween(1000, 9999),
            'remarks'       => $this->faker->sentence(),
            // branch_id and created_by must be supplied by the test via create([...])
            // to satisfy FK constraints (branch and user must already exist)
        ];
    }
}
