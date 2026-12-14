<?php

namespace App\Http\Controllers;

use App\Http\Resources\BudgetResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BudgetController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate(['month' => ['sometimes', 'date_format:Y-m']]);

        $budgets = $request->user()->budgets()
            ->when(isset($filters['month']), fn ($query) => $query->where('month', $filters['month']))
            ->orderBy('month')
            ->orderBy('budgets.id')
            ->get();

        return BudgetResource::collection($budgets);
    }
}
