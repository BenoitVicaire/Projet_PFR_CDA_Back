<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Operation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OperationUpdateTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    private Operation $operation;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::factory()->create();
        $this->operation = Operation::factory()->for($this->category)->create([
            'amount_cents' => 1000,
            'label' => 'Avant',
        ]);
    }

    public function testUpdateOneFieldExpectOtherFieldsUnchanged(): void
    {
        Sanctum::actingAs($this->category->user);

        $this->patchJson("/api/operations/{$this->operation->id}", ['amount_cents' => 2000])
            ->assertOk()
            ->assertJsonPath('data.amount_cents', 2000)
            ->assertJsonPath('data.label', 'Avant');
    }

    public function testUpdateCategoryExpectNewType(): void
    {
        $income = Category::factory()->income()->for($this->category->user)->create();
        Sanctum::actingAs($this->category->user);

        $this->patchJson("/api/operations/{$this->operation->id}", ['category_id' => $income->id])
            ->assertOk()
            ->assertJsonPath('data.type', 'income');
    }

    public function testUpdateWithCategoryOfAnotherUserExpectStatus422(): void
    {
        $other = Category::factory()->create();
        Sanctum::actingAs($this->category->user);

        $this->patchJson("/api/operations/{$this->operation->id}", ['category_id' => $other->id])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['category_id']);
    }

    public function testUpdateInvalidAmountExpectStatus422(): void
    {
        Sanctum::actingAs($this->category->user);

        $this->patchJson("/api/operations/{$this->operation->id}", ['amount_cents' => 0])
            ->assertUnprocessable();
    }

    public function testUpdateOperationOfAnotherUserExpectStatus404(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->patchJson("/api/operations/{$this->operation->id}", ['amount_cents' => 0])
            ->assertNotFound();

        $this->assertSame(1000, $this->operation->fresh()->amount_cents);
    }
}
