<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Notifications\AccountDeleted;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class AccountController extends Controller
{
    public function update(Request $request): UserResource
    {
        // EF-A03 : seul le nom d'affichage se modifie (1 à 50 caractères).
        $request->user()->update($request->validate([
            'name' => ['required', 'string', 'max:50'],
        ]));

        return new UserResource($request->user());
    }

    public function destroy(Request $request): Response
    {
        $request->validate(['password' => ['required', 'string']]);
        $user = $request->user();

        // 422 et non 401 : la session reste ouverte si le mot de passe est faux.
        if (! Hash::check($request->input('password'), $user->password)) {
            throw ValidationException::withMessages(['password' => 'Mot de passe incorrect.']);
        }

        DB::transaction(function () use ($user) {
            $user->tokens()->delete();
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            // RG-M09 : la base supprime en cascade catégories, opérations et budgets.
            $user->delete();
        });

        Notification::route('mail', $user->email)->notify((new AccountDeleted)->locale('fr'));

        return response()->noContent();
    }
}
