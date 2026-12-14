<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BudgetListTest extends TestCase
{
    use RefreshDatabase;

    public function testListBudgetsExpectOwnBudgetsFilteredByMonth(): void
    {
        $category = Category::factory()->create();
        Budget::factory()->for($category)->create(['month' => '2026-01']);
        $march = Budget::factory()->for($category)->create(['month' => '2026-03']);
        Budget::factory()->create(['month' => '2026-03']); // un autre utilisateur
        Sanctum::actingAs($category->user);

        $this->getJson('/api/budgets')->assertOk()->assertJsonCount(2, 'data');
        $this->getJson('/api/budgets?month=2026-03')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $march->id);
    }

    public function testListBudgetsWithoutTokenExpectStatus401(): void
    {
        $this->getJson('/api/budgets')->assertUnauthorized();
    }
}
