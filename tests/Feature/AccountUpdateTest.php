<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AccountUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function testUpdateNameExpectStatus200(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->patchJson('/api/user', ['name' => 'Nouveau nom', 'email' => 'autre@example.test'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Nouveau nom')
            ->assertJsonPath('data.email', $user->email); // l'e-mail ne se modifie pas
    }

    public function testUpdateWithEmptyNameExpectStatus422(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->patchJson('/api/user', ['name' => ''])->assertJsonValidationErrors('name');
    }

    public function testUpdateWithoutTokenExpectStatus401(): void
    {
        $this->patchJson('/api/user', ['name' => 'x'])->assertUnauthorized();
    }
}
