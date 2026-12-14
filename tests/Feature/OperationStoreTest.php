<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class OperationStoreTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::factory()->create();
        Sanctum::actingAs($this->category->user);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'amount_cents' => 4590,
            'date' => today()->toDateString(),
            'label' => 'Courses',
            'category_id' => $this->category->id,
        ], $overrides);
    }

    public function testStoreValidOperationExpectStatus201(): void
    {
        $this->postJson('/api/operations', $this->payload())
            ->assertCreated()
            ->assertJsonPath('data.amount_cents', 4590)
            ->assertJsonPath('data.type', 'expense')
            ->assertJsonPath('data.date', today()->toDateString())
            ->assertJsonPath('data.deleted_at', null);

        $this->assertDatabaseHas('operations', [
            'category_id' => $this->category->id,
            'amount_cents' => 4590,
        ]);
    }

    public function testStoreWithoutLabelExpectStatus201(): void
    {
        $this->postJson('/api/operations', $this->payload(['label' => null]))->assertCreated();
    }

    public static function invalidFields(): array
    {
        return [
            'montant nul' => ['amount_cents', 0],
            'montant négatif' => ['amount_cents', -100],
            'montant décimal' => ['amount_cents', 12.5],
            'date mal formée' => ['date', '14/12/2026'],
            'date trop ancienne' => ['date', '2000-01-01'],
            'date trop lointaine' => ['date', '2100-01-01'],
            'libellé trop long' => ['label', str_repeat('a', 201)],
            'catégorie inexistante' => ['category_id', 999999],
        ];
    }

    #[DataProvider('invalidFields')]
    public function testStoreInvalidFieldExpectStatus422(string $field, mixed $value): void
    {
        $this->postJson('/api/operations', $this->payload([$field => $value]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors([$field]);

        $this->assertDatabaseCount('operations', 0);
    }

    public function testStoreInCategoryOfAnotherUserExpectStatus422(): void
    {
        $other = Category::factory()->for(User::factory())->create();

        $this->postJson('/api/operations', $this->payload(['category_id' => $other->id]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['category_id']);
    }
}
