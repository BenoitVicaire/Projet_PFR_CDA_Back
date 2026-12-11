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
}
