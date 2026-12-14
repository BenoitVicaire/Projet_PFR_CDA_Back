<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Operation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OperationShowTest extends TestCase
{
    use RefreshDatabase;

    public function testShowOwnOperationExpectStatus200(): void
    {
        $category = Category::factory()->create();
        $operation = Operation::factory()->for($category)->create(['amount_cents' => 1250]);

        Sanctum::actingAs($category->user);

        $this->getJson("/api/operations/{$operation->id}")
            ->assertOk()
            ->assertJsonPath('data.amount_cents', 1250)
            ->assertJsonPath('data.category_id', $category->id);
    }

    public function testShowOperationOfAnotherUserExpectStatus404(): void
    {
        $operation = Operation::factory()->create();

        Sanctum::actingAs(User::factory()->create());

        $this->getJson("/api/operations/{$operation->id}")->assertNotFound();
    }

    public function testShowDeletedOperationExpectStatus404(): void
    {
        $category = Category::factory()->create();
        $operation = Operation::factory()->for($category)->create();
        $operation->delete();

        Sanctum::actingAs($category->user);

        $this->getJson("/api/operations/{$operation->id}")->assertNotFound();
    }
}
