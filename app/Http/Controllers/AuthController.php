<?php

namespace App\Http\Controllers;

use App\Actions\CreateDefaultCategories;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterRequest $request, CreateDefaultCategories $createDefaultCategories): JsonResponse
	{
		// Tout ou rien : pas de compte sans ses catégories par défaut.
		$user = DB::transaction(function () use ($request, $createDefaultCategories) {
			$user = User::create([
				...$request->validated(),
				'consent_date' => now(),
			]);

			$createDefaultCategories($user);

			return $user;
		});

		$token = $user->createToken('auth')->plainTextToken;

		return response()->json(['token' => $token], 201);
	}

	public function login(LoginRequest $request): JsonResponse{

		// Récuperer l'objet user depuis le mail
		$user = User::where('email', $request->email)->first();
		
		// Verifier les identifiante de connexion
		if ($user === null || !Hash::check($request->password, $user->password)){
			return response()->json(['message' => 'Identifiant de connexion invalide'], 401);
		}

		// Durée du token : 30 jours si "se souvenir de moi", sinon 1 jour
		$expiresAt = $request->boolean('remember_me') ? now()->addDays(30) : now()->addDay();
		$token = $user->createToken('auth', ['*'], $expiresAt)->plainTextToken;
		// Return token et userRessource
		return response()->json([
			'token' => $token,
			'user' => $user
		]);
	}
}
