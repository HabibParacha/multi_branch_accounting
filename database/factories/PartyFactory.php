<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Party>
 */
class PartyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [ 
            'code' => (string) $this->faker->unique()->numberBetween(1, 999999), 
            'first_name' => $this->faker->firstName(), 
            'full_name' => $this->faker->name(), 
            'sensitivity' => $this->faker->randomElement([ 'high', 'medium', 'low', ]), 
            'opening_balance' => 0, 
            'opening_balance_type' => $this->faker->randomElement([ 'debit', 'credit', ]), 
            'branch_id' => 1, 
        ];
    }
}
