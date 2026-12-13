<?php

namespace Database\Factories;

use App\Models\Invoice;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        return [
            'party_id'     => \App\Models\Party::factory(),
            'invoice_date' => now()->toDateString(),
            'due_days'     => 15,
            'due_date'     => now()->addDays(15)->toDateString(),
            'branch_id'    => 1,
            'created_by'   => 1,
        ];
    }
}
