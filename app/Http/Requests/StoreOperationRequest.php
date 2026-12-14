<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOperationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // La route est protégée par auth:sanctum.
    }

    public function rules(): array
    {
        return [
            // RG-M06 : montant strictement positif, en centimes.
            'amount_cents' => ['required', 'integer', 'min:1'],
            // EF-B01 : date à 5 ans près.
            'date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:'.today()->subYears(5)->toDateString(),
                'before_or_equal:'.today()->addYears(5)->toDateString(),
            ],
            'label' => ['nullable', 'string', 'max:200'],
            // La catégorie doit appartenir à l'utilisateur connecté.
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('user_id', $this->user()->id),
            ],
        ];
    }

    /** Données validées, avec les noms de colonnes de la table. */
    public function toAttributes(): array
    {
        $data = $this->validated();

        if (array_key_exists('date', $data)) {
            $data['operation_date'] = $data['date'];
            unset($data['date']);
        }

        return $data;
    }
}
