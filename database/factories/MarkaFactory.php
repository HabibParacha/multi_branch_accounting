<?php

namespace Database\Factories;

use App\Models\Marka;
use Illuminate\Database\Eloquent\Factories\Factory;

class MarkaFactory extends Factory
{
    protected $model = Marka::class;

    public function definition(): array
    {
        return [
            'name'       => $this->faker->unique()->word() . ' Tea',
            'start_date' => now()->subYear()->toDateString(),
            'end_date'   => now()->addYear()->toDateString(),
            'is_active'  => 1,
        ];
    }
}
