<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
}
