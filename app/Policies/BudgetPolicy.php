<?php

namespace App\Policies;

use App\Models\Budget;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BudgetPolicy
{
    public function view(User $user, Budget $budget): Response
    {
        return $this->owns($user, $budget);
    }

    public function update(User $user, Budget $budget): Response
    {
        return $this->owns($user, $budget);
    }

    public function delete(User $user, Budget $budget): Response
    {
        return $this->owns($user, $budget);
    }

    // 404 et non 403 : on ne révèle pas l'existence du budget d'un autre.
    private function owns(User $user, Budget $budget): Response
    {
        return $budget->category->user_id === $user->id
            ? Response::allow()
            : Response::denyAsNotFound();
    }
}
