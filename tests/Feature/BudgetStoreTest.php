<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BudgetStoreTest extends TestCase
{
    use RefreshDatabase;

    public function testStoreBudgetExpectStatus201(): void
    {
        $category = Category::factory()->create();
        Sanctum::actingAs($category->user);

        $this->postJson('/api/budgets', ['category_id' => $category->id, 'month' => '2026-03', 'cap_cents' => 5000])
            ->assertCreated()
            ->assertJsonPath('data.recurring', false);

        $this->assertDatabaseHas('budgets', ['category_id' => $category->id, 'month' => '2026-03']);
    }

    public function testStoreSecondBudgetForSameMonthExpectStatus422(): void
    {
        $budget = Budget::factory()->create(['month' => '2026-03']);
        Sanctum::actingAs($budget->category->user);

        $this->postJson('/api/budgets', ['category_id' => $budget->category_id, 'month' => '2026-03', 'cap_cents' => 1])
            ->assertJsonValidationErrors('category_id');
    }

    public function testStoreBudgetForIncomeOrForeignCategoryExpectStatus422(): void
    {
        $income = Category::factory()->income()->create();
        $foreign = Category::factory()->create();
        Sanctum::actingAs($income->user);

        foreach ([$income->id, $foreign->id] as $categoryId) {
            $this->postJson('/api/budgets', ['category_id' => $categoryId, 'month' => '2026-03', 'cap_cents' => 1])
                ->assertJsonValidationErrors('category_id');
        }
    }
}
