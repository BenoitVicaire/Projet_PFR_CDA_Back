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
        $deleted = Operation::factory()->for($category)->create(['operation_date' => '2026-02-05']);
        $deleted->delete();
        Operation::factory()->create(); // un autre utilisateur

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/operations')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonPath('data.0.id', $recent->id)
            ->assertJsonPath('data.1.id', $deleted->id)
            ->assertJsonPath('data.2.id', $old->id)
            ->assertJsonPath('data.0.type', 'income')
            ->assertJsonPath('data.0.date', '2026-03-05')
            ->assertJsonPath('data.0.deleted_at', null);

        $this->assertNotNull($response->json('data.1.deleted_at'));
    }

    public function testListOperationsWithoutTokenExpectStatus401(): void
    {
        $this->getJson('/api/operations')->assertUnauthorized();
    }
}
