<?php

namespace App\Http\Resources;

use App\Models\Operation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Operation */
class OperationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            // Le sens (revenu / dépense) est porté par la catégorie (H-MCD-01).
            'type' => $this->category->type,
            'amount_cents' => $this->amount_cents,
            'date' => $this->operation_date->format('Y-m-d'),
            'label' => $this->label,
            'category_id' => $this->category_id,
            'deleted_at' => $this->deleted_at,
        ];
    }
}
