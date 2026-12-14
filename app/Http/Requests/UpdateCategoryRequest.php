<?php

namespace App\Http\Requests;

use App\Enums\SystemCode;
use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    // Vérifié avant la validation : la catégorie d'un autre répond 404, pas 422.
    public function authorize(): bool
    {
        Gate::authorize('update', $this->category());

        return true;
    }

    public function rules(): array
    {
        $category = $this->category();

        $name = [
            'sometimes', 'required', 'string', 'min:2', 'max:30',
            Rule::unique('categories', 'name')->where('user_id', $this->user()->id)->ignore($category),
        ];

        // « Divers » et « Autre revenu » recueillent les opérations réaffectées : nom réservé.
        if (in_array($category->system_code, [SystemCode::Misc, SystemCode::OtherIncome], true)) {
            $name[] = Rule::in([$category->name]);
        }

        return [
            'name' => $name,
            'icon' => ['sometimes', 'required', 'string'],
            'color' => ['sometimes', 'required', 'string'],
            // Changer le type rendrait incohérentes les opérations déjà classées.
            'type' => ['sometimes', Rule::in([$category->type->value])],
        ];
    }

    private function category(): Category
    {
        return $this->route('category');
    }
}
