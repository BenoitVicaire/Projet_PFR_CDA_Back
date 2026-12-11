<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
	{
		$user = User::create([
			...$request->validated(),
			'consent_date' => now(),
		]);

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

		// Emettre un token ?
		$token = $user->createToken('auth')->plainTextToken;
		// Return token et userRessource
		return response()->json([
			'token' => $token,
			'user' => $user
		]);
	}
}
