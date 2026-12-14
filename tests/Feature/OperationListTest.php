<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Operation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OperationListTest extends TestCase
{
    use RefreshDatabase;

    public function testListOperationsExpectOwnOperationsMostRecentFirst(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->income()->for($user)->create();
        $old = Operation::factory()->for($category)->create(['operation_date' => '2026-01-05']);
        $recent = Operation::factory()->for($category)->create(['operation_date' => '2026-03-05']);
        Operation::factory()->for($category)->create()->delete(); // supprimée
        Operation::factory()->create(); // un autre utilisateur

        Sanctum::actingAs($user);

        $this->getJson('/api/operations')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.id', $recent->id)
            ->assertJsonPath('data.1.id', $old->id)
            ->assertJsonPath('data.0.type', 'income')
            ->assertJsonPath('data.0.date', '2026-03-05');
    }

    public function testListOperationsWithoutTokenExpectStatus401(): void
    {
        $this->getJson('/api/operations')->assertUnauthorized();
    }
}
