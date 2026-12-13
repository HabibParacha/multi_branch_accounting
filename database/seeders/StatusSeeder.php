<?php

namespace Database\Seeders;

use App\Enums\StatusType;
use App\Models\Status;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;


class StatusSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
        'Draft',
        'Confirmed',
        'Shipping Instructions',
        'Target Vessel',
        'Draft Approval',
        'Final Documents',
        'Documents Received',
        'Cargo Received',
        'Cancelled',
        'Closed',
        ] as $name) {
            Status::create([
                'type' => StatusType::PURCHASE->value,
                'name' => $name,
                'slug' => Str::slug($name),
                'is_active' => true,
            ]);
        }

    }
}