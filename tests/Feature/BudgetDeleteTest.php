<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BudgetDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function testDeleteOwnBudgetExpectStatus204(): void
    {
        $budget = Budget::factory()->create();
        Sanctum::actingAs($budget->category->user);

        $this->deleteJson("/api/budgets/{$budget->id}")->assertNoContent();

        $this->assertModelMissing($budget);
    }

    public function testDeleteBudgetOfAnotherUserExpectStatus404(): void
    {
        $budget = Budget::factory()->create();
        Sanctum::actingAs(User::factory()->create());

        $this->deleteJson("/api/budgets/{$budget->id}")->assertNotFound();

        $this->assertModelExists($budget);
    }
}
