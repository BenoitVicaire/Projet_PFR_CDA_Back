<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CategoryListTest extends TestCase
{
    use RefreshDatabase;

    public function testListCategoriesExpectOnlyOwnCategories(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->for($user)->create();
        Category::factory()->create(); // un autre utilisateur

        Sanctum::actingAs($user);

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertExactJson(['data' => [[
                'id' => $category->id,
                'name' => $category->name,
                'icon' => $category->icon,
                'color' => $category->color,
                'type' => 'expense',
                'is_default' => false,
            ]]]);
    }

    public function testListCategoriesWithoutTokenExpectStatus401(): void
    {
        $this->getJson('/api/categories')->assertUnauthorized();
    }
}
