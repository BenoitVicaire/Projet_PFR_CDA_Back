<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthLogoutTest extends TestCase
{
    use RefreshDatabase;

    public function testLogoutExpectOnlyCurrentTokenRevoked(): void
    {
        $user = User::factory()->create();
        $current = $user->createToken('auth')->plainTextToken;
        $other = $user->createToken('auth')->plainTextToken;

        $this->withToken($current)->postJson('/api/logout')->assertNoContent();

        $this->assertDatabaseCount('personal_access_tokens', 1);

        // L'utilisateur reste en mémoire entre deux requêtes d'un même test : on l'oublie.
        $this->app['auth']->forgetGuards();
        $this->withToken($current)->getJson('/api/user')->assertUnauthorized();

        $this->app['auth']->forgetGuards();
        $this->withToken($other)->getJson('/api/user')->assertOk();
    }

    public function testLogoutWithoutTokenExpectStatus401(): void
    {
        $this->postJson('/api/logout')->assertUnauthorized();
    }
}
