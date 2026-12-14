<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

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

    public function reset(Request $request): Response
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:12'],
        ]);

        $status = Password::reset($data, function (User $user, string $password) {
            $user->forceFill(['password' => $password])->save();
            // Les sessions ouvertes avec l'ancien mot de passe sont fermées.
            $user->tokens()->delete();
        });

        if ($status !== Password::PasswordReset) {
            throw ValidationException::withMessages(['token' => 'Ce lien est invalide ou a expiré.']);
        }

        return response()->noContent();
    }
}
