<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AuthLoginTest extends TestCase
{
	use RefreshDatabase;
    // Bon Email + Bon password = 200 + token + user
	public function testLoginWithValidEmailAndValidPasswordExpectStatus200AndTokenAndUser():void
	{
		// Arrange
		$user = User::factory()->create([
			'password' => 'secret1234'
		]);

		// Act
		$response = $this->postJson('/api/login', [
			'email' => $user->email,
			'password' => 'secret1234',
		]);

		// Assert
		$response->assertOk();
		$response->assertJsonStructure(['token','user']);
		$response->assertJsonPath('user.email', $user->email);
		$response->assertJsonMissingPath('user.password');

	}
	
	// Bon Email + mauvais password = 401
	public function testLoginWithValidMailAndInvalidPasswordExpectStatus401():void
	{
		// Arrange
		$user = User::factory()->create([
			'password' => 'Goodpassword'
		]);
		// Act
		$response = $this->postJson('/api/login',[
			'email' => $user->email,
			'password' => 'BadPassword'
		]);

		// Assert
		$response->assertUnauthorized()
			->assertJson(['message' => 'Identifiant de connexion invalide']);
	}

	// Email inconnu = 401
	public function testLoginWithUnknowEmail():void
	{
		// Act
		$response = $this->postJson('/api/login', [
			'email' => 'unknown@mail.test',
			'password' => 'secret1234',
		]);
		// Assert
		$response->assertUnauthorized()
		->assertJson(['message' => 'Identifiant de connexion invalide']);
	}
	// Champ manquant/Email invalide = 422
	public function testLoginWithMissionEmail():void
	{
		// Act
		$response = $this->postJson('/api/login', [
			'password' => 'secret1234',
		]);

		// Assert
		$response->assertUnprocessable()
         ->assertJsonValidationErrors(['email']);
	}

	// 6e tentative en 15 minutes = 429
	public function testLoginIsBlockedAfterFiveAttemptsExpectStatus429():void
	{
		// Arrange
		$user = User::factory()->create([
			'password' => 'secret1234'
		]);
		$credentials = ['email' => $user->email, 'password' => 'BadPassword'];

		// Act + Assert : 5 essais refusés par les identifiants, pas par la limite
		for ($i = 0; $i < 5; $i++) {
			$this->postJson('/api/login', $credentials)->assertUnauthorized();
		}

		// La 6e tentative est bloquée, même avec le bon mot de passe
		$this->postJson('/api/login', [
			'email' => $user->email,
			'password' => 'secret1234',
		])->assertStatus(429)->assertHeader('Retry-After');
	}

	// Sans remember_me : token valable 1 jour
	public function testLoginWithoutRememberMeExpectTokenValidOneDay():void
	{
		// Arrange
		$user = User::factory()->create([
			'password' => 'secret1234'
		]);

		// Act
		$this->postJson('/api/login', [
			'email' => $user->email,
			'password' => 'secret1234',
		])->assertOk();

		// Assert
		$expiresAt = $user->tokens()->firstOrFail()->expires_at;
		$this->assertTrue($expiresAt->between(now()->addHours(23), now()->addHours(25)));
	}

	// Avec remember_me : token valable 30 jours
	public function testLoginWithRememberMeExpectTokenValidThirtyDays():void
	{
		// Arrange
		$user = User::factory()->create([
			'password' => 'secret1234'
		]);

		// Act
		$this->postJson('/api/login', [
			'email' => $user->email,
			'password' => 'secret1234',
			'remember_me' => true,
		])->assertOk();

		// Assert
		$expiresAt = $user->tokens()->firstOrFail()->expires_at;
		$this->assertTrue($expiresAt->between(now()->addDays(29), now()->addDays(31)));
	}

	// remember_me doit être un booléen = 422
	public function testLoginWithInvalidRememberMeExpectStatus422():void
	{
		// Act
		$response = $this->postJson('/api/login', [
			'email' => 'unknown@mail.test',
			'password' => 'secret1234',
			'remember_me' => 'peut-etre',
		]);

		// Assert
		$response->assertUnprocessable()
			->assertJsonValidationErrors(['remember_me']);
	}
}
