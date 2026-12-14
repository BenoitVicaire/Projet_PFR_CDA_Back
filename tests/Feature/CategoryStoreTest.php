<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CategoryStoreTest extends TestCase
{
    use RefreshDatabase;

    private const PAYLOAD = ['name' => 'Cadeaux', 'icon' => 'gift', 'color' => 'category-1', 'type' => 'expense'];

    public function testStoreCategoryExpectStatus201(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/categories', self::PAYLOAD)
            ->assertCreated()
            ->assertJsonPath('data.name', 'Cadeaux')
            ->assertJsonPath('data.is_default', false);

        $this->assertDatabaseHas('categories', ['name' => 'Cadeaux', 'user_id' => $user->id]);
    }

    public function testStoreCategoryWithNameAlreadyUsedExpectStatus422(): void
    {
        $category = Category::factory()->create(['name' => 'Cadeaux']);
        Sanctum::actingAs($category->user);

        $this->postJson('/api/categories', self::PAYLOAD)->assertUnprocessable()->assertJsonValidationErrors('name');
    }

    public function testStoreCategoryWithNameUsedByAnotherUserExpectStatus201(): void
    {
        Category::factory()->create(['name' => 'Cadeaux']);
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/categories', self::PAYLOAD)->assertCreated();
    }

    public function testStoreCategoryWithInvalidFieldsExpectStatus422(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/categories', ['name' => 'a', 'type' => 'autre'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'icon', 'color', 'type']);
    }

    public function testStoreCategoryWithoutTokenExpectStatus401(): void
    {
        $this->postJson('/api/categories', self::PAYLOAD)->assertUnauthorized();
    }
}
