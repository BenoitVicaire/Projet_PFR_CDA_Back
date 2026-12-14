<?php

namespace App\Policies;

use App\Models\Operation;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OperationPolicy
{
    public function view(User $user, Operation $operation): Response
    {
        return $this->owns($user, $operation);
    }

    public function update(User $user, Operation $operation): Response
    {
        return $this->owns($user, $operation);
    }

    public function delete(User $user, Operation $operation): Response
    {
        return $this->owns($user, $operation);
    }

    // 404 et non 403 : on ne révèle pas l'existence de l'opération d'un autre.
    private function owns(User $user, Operation $operation): Response
    {
        return $operation->category->user_id === $user->id
            ? Response::allow()
            : Response::denyAsNotFound();
    }
}
