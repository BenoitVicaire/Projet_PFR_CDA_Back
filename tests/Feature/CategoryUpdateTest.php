<?php

namespace Tests\Feature;

use App\Enums\SystemCode;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CategoryUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function testUpdateOwnCategoryExpectStatus200(): void
    {
        $category = Category::factory()->create(['name' => 'Cadeaux']);
        Sanctum::actingAs($category->user);

        $this->patchJson("/api/categories/{$category->id}", ['name' => 'Cadeaux', 'icon' => 'gift', 'type' => 'expense'])
            ->assertOk()
            ->assertJsonPath('data.icon', 'gift');
    }

    public function testUpdateCategoryTypeExpectStatus422(): void
    {
        $category = Category::factory()->create();
        Sanctum::actingAs($category->user);

        $this->patchJson("/api/categories/{$category->id}", ['type' => 'income'])->assertJsonValidationErrors('type');
    }

    public function testRenameFallbackCategoryExpectStatus422(): void
    {
        $category = Category::factory()->create(['name' => 'Divers', 'system_code' => SystemCode::Misc]);
        Sanctum::actingAs($category->user);

        $this->patchJson("/api/categories/{$category->id}", ['name' => 'Autre'])->assertJsonValidationErrors('name');
    }

    public function testUpdateCategoryWithNameAlreadyUsedExpectStatus422(): void
    {
        $category = Category::factory()->create();
        Category::factory()->for($category->user)->create(['name' => 'Cadeaux']);
        Sanctum::actingAs($category->user);

        $this->patchJson("/api/categories/{$category->id}", ['name' => 'Cadeaux'])->assertJsonValidationErrors('name');
    }

    public function testUpdateCategoryOfAnotherUserExpectStatus404(): void
    {
        $category = Category::factory()->create();
        Sanctum::actingAs(User::factory()->create());

        $this->patchJson("/api/categories/{$category->id}", ['name' => 'Cadeaux'])->assertNotFound();
    }
}
