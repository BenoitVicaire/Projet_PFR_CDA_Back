<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordForgotTest extends TestCase
{
    use RefreshDatabase;

    public function testForgotPasswordExpectLinkToFront(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->postJson('/api/forgot-password', ['email' => $user->email])->assertOk();

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
            $url = $notification->toMail($user)->actionUrl;

            return str_starts_with($url, config('app.frontend_url').'/mot-de-passe-reset/'.$notification->token);
        });
    }

    public function testForgotPasswordWithUnknownEmailExpectSameAnswer(): void
    {
        Notification::fake();

        $this->postJson('/api/forgot-password', ['email' => 'inconnu@example.test'])->assertOk();

        Notification::assertNothingSent();
    }
}
