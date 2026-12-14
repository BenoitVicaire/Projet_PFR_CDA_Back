<?php

namespace App\Http\Requests;

use App\Enums\CategoryType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/** Reconduction des budgets : des créations et des changements de plafond, en une fois (EF-D02). */
class SaveBudgetsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // La route est protégée par auth:sanctum.
    }

    public function rules(): array
    {
        $categoryIds = $this->user()->categories()->where('type', CategoryType::Expense)->pluck('id')->all();
        $budgetIds = $this->user()->budgets()->pluck('budgets.id')->all();

        return [
            'creations' => ['present', 'array', 'max:100'],
            'creations.*.category_id' => ['required', 'integer', Rule::in($categoryIds)],
            'creations.*.month' => ['required', 'date_format:Y-m'],
            'creations.*.cap_cents' => ['required', 'integer', 'min:0'],
            'updates' => ['present', 'array', 'max:100'],
            'updates.*.id' => ['required', 'integer', Rule::in($budgetIds)],
            'updates.*.cap_cents' => ['required', 'integer', 'min:0'],
        ];
    }

    /** RG-M04 : ni doublon dans le lot, ni budget déjà enregistré. */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $taken = $this->user()->budgets()->get()
                    ->mapWithKeys(fn ($budget) => [$budget->category_id.'/'.$budget->month => true])
                    ->all();

                foreach ($this->input('creations') as $index => $creation) {
                    $key = $creation['category_id'].'/'.$creation['month'];

                    if (isset($taken[$key])) {
                        $validator->errors()->add("creations.$index.category_id", 'Un budget existe déjà pour ce mois.');
                    }

                    $taken[$key] = true;
                }
            },
        ];
    }
}
