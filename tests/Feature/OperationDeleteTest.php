<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Operation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OperationDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function testDeleteOwnOperationExpectSoftDelete(): void
    {
        $category = Category::factory()->create();
        $operation = Operation::factory()->for($category)->create();
        Sanctum::actingAs($category->user);

        $this->deleteJson("/api/operations/{$operation->id}")->assertNoContent();

        $this->assertSoftDeleted($operation);
        // Elle reste dans la liste, marquée comme supprimée.
        $response = $this->getJson('/api/operations')->assertJsonCount(1, 'data');
        $this->assertNotNull($response->json('data.0.deleted_at'));
    }

    public function testDeleteOperationOfAnotherUserExpectStatus404(): void
    {
        $operation = Operation::factory()->create();
        Sanctum::actingAs(User::factory()->create());

        $this->deleteJson("/api/operations/{$operation->id}")->assertNotFound();

        $this->assertNotSoftDeleted($operation);
    }
}
