<?php

namespace Database\Factories;

use App\Enums\CategoryType;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Category> */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->unique()->lexify('Catégorie ??????'),
            'icon' => 'utensils',
            'color' => 'category-1',
            'type' => CategoryType::Expense,
        ];
    }

    public function income(): static
    {
        return $this->state(['type' => CategoryType::Income]);
    }
}
