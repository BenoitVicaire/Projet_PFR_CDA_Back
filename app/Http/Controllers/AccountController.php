<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use Illuminate\Http\Request;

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
}
