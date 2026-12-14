<?php

namespace App\Http\Requests;

use Illuminate\Support\Facades\Gate;

/** Mêmes règles qu'à la création, mais chaque champ est facultatif (PATCH). */
class UpdateOperationRequest extends StoreOperationRequest
{
    // Vérifié avant la validation : l'opération d'un autre répond 404, pas 422.
    public function authorize(): bool
    {
        Gate::authorize('update', $this->route('operation'));

        return true;
    }

    public function rules(): array
    {
        return array_map(
            fn (array $rules) => ['sometimes', ...$rules],
            parent::rules(),
        );
    }
}
