<?php

namespace Tests\Feature;

use App\Enums\CategoryType;
use App\Enums\SystemCode;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class DefaultCategoriesTest extends TestCase
{
    use RefreshDatabase;

    private array $payload = [
        'name' => 'Marc',
        'email' => 'marc@example.com',
        'password' => 'MonMotDePasse12!',
    ];

    public function testRegisterExpectTwelveDefaultCategories(): void
    {
        $this->postJson('/api/register', $this->payload)->assertCreated();

        $categories = User::firstOrFail()->categories;

        $this->assertCount(12, $categories);
        $this->assertEqualsCanonicalizing(SystemCode::cases(), $categories->pluck('system_code')->all());
        $this->assertSame(
            CategoryType::Income,
            $categories->firstWhere('system_code', SystemCode::Salary)->type,
        );
        $this->assertSame(3, $categories->where('type', CategoryType::Income)->count());
    }

    public function testRegisterExpectNoAccountWhenCategoryCreationFails(): void
    {
        Category::creating(fn () => throw new RuntimeException('échec simulé'));

        $this->postJson('/api/register', $this->payload)->assertServerError();

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('categories', 0);
    }
}
