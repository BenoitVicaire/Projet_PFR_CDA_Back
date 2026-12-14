<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BudgetUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function testUpdateOwnBudgetExpectStatus200(): void
    {
        $budget = Budget::factory()->create();
        Sanctum::actingAs($budget->category->user);

        $this->patchJson("/api/budgets/{$budget->id}", ['cap_cents' => 1234])
            ->assertOk()
            ->assertJsonPath('data.cap_cents', 1234);
    }

    public function testUpdateBudgetOfAnotherUserExpectStatus404(): void
    {
        $budget = Budget::factory()->create();
        Sanctum::actingAs(User::factory()->create());

        $this->patchJson("/api/budgets/{$budget->id}", ['cap_cents' => 1])->assertNotFound();
    }
}
