<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Operation;
use App\Models\User;
use App\Notifications\AccountDeleted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AccountDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function testDeleteAccountExpectAllDataDeletedAndEmailSent(): void
    {
        Notification::fake();
        $operation = Operation::factory()->create();
        Budget::factory()->for($operation->category)->create();
        $user = $operation->category->user;
        Sanctum::actingAs($user);

        // « password » est le mot de passe des utilisateurs de la factory.
        $this->deleteJson('/api/user', ['password' => 'password'])->assertNoContent();

        foreach (['users', 'categories', 'operations', 'budgets'] as $table) {
            $this->assertDatabaseCount($table, 0);
        }
        Notification::assertSentOnDemand(AccountDeleted::class);
    }

    public function testDeleteAccountWithWrongPasswordExpectStatus422(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->deleteJson('/api/user', ['password' => 'faux'])->assertJsonValidationErrors('password');

        $this->assertModelExists($user);
    }
}
