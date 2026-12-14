<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Operation;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationsTest extends TestCase
{
    use RefreshDatabase;

    public function testUserReachesHisOperationsThroughCategories(): void
    {
        $category = Category::factory()->create();
        $operation = Operation::factory()->for($category)->create();
        Operation::factory()->create(); // un autre utilisateur

        $this->assertSame([$operation->id], $category->user->operations->pluck('id')->all());
    }

    public function testDeletingUserDeletesCategoriesOperationsAndBudgets(): void
    {
        $category = Category::factory()->create();
        Operation::factory()->for($category)->create();
        Budget::factory()->for($category)->create();

        User::findOrFail($category->user_id)->delete();

        $this->assertDatabaseCount('categories', 0);
        $this->assertDatabaseCount('operations', 0);
        $this->assertDatabaseCount('budgets', 0);
    }

    public function testCategoryNameIsUniquePerUser(): void
    {
        $category = Category::factory()->create(['name' => 'Courses']);

        $this->expectException(UniqueConstraintViolationException::class);

        Category::factory()->create(['name' => 'Courses', 'user_id' => $category->user_id]);
    }
}
