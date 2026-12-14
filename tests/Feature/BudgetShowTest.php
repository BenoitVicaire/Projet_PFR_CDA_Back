<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BudgetShowTest extends TestCase
{
    use RefreshDatabase;

    public function testShowOwnBudgetExpectStatus200(): void
    {
        $budget = Budget::factory()->create(['cap_cents' => 5000]);
        Sanctum::actingAs($budget->category->user);

        $this->getJson("/api/budgets/{$budget->id}")->assertOk()->assertJsonPath('data.cap_cents', 5000);
    }

    public function testShowBudgetOfAnotherUserExpectStatus404(): void
    {
        $budget = Budget::factory()->create();
        Sanctum::actingAs(User::factory()->create());

        $this->getJson("/api/budgets/{$budget->id}")->assertNotFound();
    }
}
