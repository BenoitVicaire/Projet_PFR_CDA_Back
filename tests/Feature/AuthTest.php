<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests de l'authentification (US-001 inscription, US-002 connexion).
 */
class AuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Données valides d'inscription, surchargeables par test.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function registerPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Marc Dupont',
            'email' => 'marc@example.com',
            'password' => 'MonMotDePasse12!',
        ], $overrides);
    }

    // ---------------------------------------------------------------
    // POST /api/register (US-001)
    // ---------------------------------------------------------------

    public function test_user_can_register(): void
    {
        $response = $this->postJson('/api/register', $this->registerPayload());

        $response
            ->assertCreated()
            ->assertJsonStructure(['token']);

        $this->assertDatabaseHas('users', [
            'name' => 'Marc Dupont',
            'email' => 'marc@example.com',
        ]);
    }

    public function test_register_does_not_store_password_in_clear(): void
    {
        $this->postJson('/api/register', $this->registerPayload());

        $user = User::where('email', 'marc@example.com')->firstOrFail();

        $this->assertNotSame('MonMotDePasse12!', $user->password);
    }

    public function test_register_response_does_not_expose_password(): void
    {
        $response = $this->postJson('/api/register', $this->registerPayload());

        $response->assertJsonMissingPath('user.password');
    }

    public function test_register_fails_when_email_is_already_used(): void
    {
        User::factory()->create(['email' => 'marc@example.com']);

        $response = $this->postJson('/api/register', $this->registerPayload());

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }

    public function test_register_fails_when_password_is_too_short(): void
    {
        $response = $this->postJson('/api/register', $this->registerPayload([
            'password' => 'Court1!',
        ]));

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['password']);
    }

    public function test_register_fails_when_required_fields_are_missing(): void
    {
        $response = $this->postJson('/api/register', []);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    public function test_register_fails_when_email_is_invalid(): void
    {
        $response = $this->postJson('/api/register', $this->registerPayload([
            'email' => 'pas-un-email',
        ]));

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }
}
