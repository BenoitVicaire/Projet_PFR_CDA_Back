<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class UpdateBudgetRequest extends FormRequest
{
    // Vérifié avant la validation : le budget d'un autre répond 404, pas 422.
    public function authorize(): bool
    {
        Gate::authorize('update', $this->route('budget'));

        return true;
    }

    public function rules(): array
    {
        // La catégorie et le mois identifient le budget : seul son contenu change.
        return [
            'cap_cents' => ['sometimes', 'required', 'integer', 'min:0'],
            'recurring' => ['sometimes', 'boolean'],
        ];
    }
}
