<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function testResetPasswordExpectNewPasswordAndTokensRevoked(): void
    {
        $user = User::factory()->create();
        $user->createToken('auth');

        $this->postJson('/api/reset-password', [
            'token' => Password::createToken($user),
            'email' => $user->email,
            'password' => 'Nouveau-mdp-123',
        ])->assertNoContent();

        $this->assertTrue(Hash::check('Nouveau-mdp-123', $user->fresh()->password));
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function testResetPasswordWithWrongTokenExpectStatus422(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/reset-password', [
            'token' => 'faux',
            'email' => $user->email,
            'password' => 'Nouveau-mdp-123',
        ])->assertJsonValidationErrors('token');
    }
}
