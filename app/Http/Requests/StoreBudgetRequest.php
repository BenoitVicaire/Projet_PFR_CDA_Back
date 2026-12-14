<?php

namespace App\Http\Requests;

use App\Enums\CategoryType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBudgetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // La route est protégée par auth:sanctum.
    }

    public function rules(): array
    {
        return [
            // RG-M05 : seule une catégorie de dépense, à l'utilisateur, peut avoir un budget.
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('user_id', $this->user()->id)
                    ->where('type', CategoryType::Expense->value),
                // RG-M04 : un seul budget par catégorie et par mois.
                Rule::unique('budgets', 'category_id')->where('month', $this->input('month')),
            ],
            'month' => ['required', 'date_format:Y-m'],
            'cap_cents' => ['required', 'integer', 'min:0'],
            'recurring' => ['sometimes', 'boolean'],
        ];
    }
}
