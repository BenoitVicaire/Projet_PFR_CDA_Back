<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Operation;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Operation> */
class OperationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'amount_cents' => fake()->numberBetween(100, 100_000),
            'operation_date' => now()->toDateString(),
            'label' => fake()->words(2, true),
        ];
    }
}
