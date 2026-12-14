<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CategoryPolicy
{
    public function update(User $user, Category $category): Response
    {
        return $this->owns($user, $category);
    }

    public function delete(User $user, Category $category): Response
    {
        return $this->owns($user, $category);
    }

    // 404 et non 403 : on ne révèle pas l'existence de la catégorie d'un autre.
    private function owns(User $user, Category $category): Response
    {
        return $category->user_id === $user->id
            ? Response::allow()
            : Response::denyAsNotFound();
    }
}
