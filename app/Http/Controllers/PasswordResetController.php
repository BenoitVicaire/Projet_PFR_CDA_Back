<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class PasswordResetController extends Controller
{
    public function sendLink(Request $request): JsonResponse
    {
        Password::sendResetLink($request->validate(['email' => ['required', 'email']]));

        // EF-A04 : même réponse que l'adresse soit connue ou non (anti-énumération).
        return response()->json([
            'message' => 'Si un compte existe pour cette adresse, un e-mail de réinitialisation a été envoyé.',
        ]);
    }
}
