<?php

namespace Tests\Feature;

use App\Models\Budget;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BudgetBatchTest extends TestCase
{
    use RefreshDatabase;

    public function testSaveManyExpectCreationsAndUpdates(): void
    {
        $budget = Budget::factory()->create(['month' => '2026-02', 'cap_cents' => 100]);
        Sanctum::actingAs($budget->category->user);

        $this->postJson('/api/budgets/batch', [
            'creations' => [['category_id' => $budget->category_id, 'month' => '2026-03', 'cap_cents' => 300]],
            'updates' => [['id' => $budget->id, 'cap_cents' => 200]],
        ])->assertNoContent();

        $this->assertDatabaseHas('budgets', ['month' => '2026-02', 'cap_cents' => 200]);
        $this->assertDatabaseHas('budgets', ['month' => '2026-03', 'cap_cents' => 300]);
    }

    public function testSaveManyWithOneInvalidEntryExpectNothingWritten(): void
    {
        $budget = Budget::factory()->create(['month' => '2026-02', 'cap_cents' => 100]);
        $foreign = Budget::factory()->create();
        Sanctum::actingAs($budget->category->user);
        $creation = ['category_id' => $budget->category_id, 'month' => '2026-03', 'cap_cents' => 300];

        // Budget d'un autre utilisateur, puis doublon dans le lot.
        $this->postJson('/api/budgets/batch', [
            'creations' => [$creation],
            'updates' => [['id' => $foreign->id, 'cap_cents' => 1]],
        ])->assertJsonValidationErrors('updates.0.id');

        $this->postJson('/api/budgets/batch', ['creations' => [$creation, $creation], 'updates' => []])
            ->assertJsonValidationErrors('creations.1.category_id');

        $this->assertDatabaseCount('budgets', 2);
    }
}
