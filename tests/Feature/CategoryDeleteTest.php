<?php

namespace Tests\Feature;

use App\Enums\SystemCode;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Operation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CategoryDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function testDeleteCategoryExpectOperationsMovedAndBudgetsDeleted(): void
    {
        $category = Category::factory()->create();
        $fallback = Category::factory()->for($category->user)->create();
        $operation = Operation::factory()->for($category)->create();
        $deleted = Operation::factory()->for($category)->create();
        $deleted->delete();
        $budget = Budget::factory()->for($category)->create();
        Sanctum::actingAs($category->user);

        $this->deleteJson("/api/categories/{$category->id}", ['fallback_category_id' => $fallback->id])
            ->assertNoContent();

        $this->assertModelMissing($category);
        $this->assertModelMissing($budget);
        $this->assertDatabaseHas('operations', ['id' => $operation->id, 'category_id' => $fallback->id]);
        $this->assertDatabaseHas('operations', ['id' => $deleted->id, 'category_id' => $fallback->id]);
    }

    public function testDeleteDefaultCategoryExpectStatus403(): void
    {
        $category = Category::factory()->create(['system_code' => SystemCode::Food]);
        $fallback = Category::factory()->for($category->user)->create();
        Sanctum::actingAs($category->user);

        $this->deleteJson("/api/categories/{$category->id}", ['fallback_category_id' => $fallback->id])
            ->assertForbidden();

        $this->assertModelExists($category);
    }

    public function testDeleteCategoryWithInvalidFallbackExpectStatus422(): void
    {
        $category = Category::factory()->create();
        $income = Category::factory()->income()->for($category->user)->create();
        $others = Category::factory()->create();
        Sanctum::actingAs($category->user);

        foreach ([$category->id, $income->id, $others->id, null] as $fallbackId) {
            $this->deleteJson("/api/categories/{$category->id}", ['fallback_category_id' => $fallbackId])
                ->assertJsonValidationErrors('fallback_category_id');
        }

        $this->assertModelExists($category);
    }

    public function testDeleteCategoryOfAnotherUserExpectStatus404(): void
    {
        $category = Category::factory()->create();
        Sanctum::actingAs(User::factory()->create());

        $this->deleteJson("/api/categories/{$category->id}")->assertNotFound();
    }
}
