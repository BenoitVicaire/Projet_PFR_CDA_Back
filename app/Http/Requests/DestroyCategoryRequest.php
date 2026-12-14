<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class DestroyCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('delete', $this->category());

        // EF-C02 : une catégorie par défaut reste seulement modifiable.
        return $this->category()->system_code === null;
    }

    public function rules(): array
    {
        return [
            // Catégorie de repli : à l'utilisateur, de même type, et différente de celle supprimée.
            'fallback_category_id' => [
                'required',
                'integer',
                Rule::notIn([$this->category()->id]),
                Rule::exists('categories', 'id')
                    ->where('user_id', $this->user()->id)
                    ->where('type', $this->category()->type->value),
            ],
        ];
    }

    private function category(): Category
    {
        return $this->route('category');
    }
}
