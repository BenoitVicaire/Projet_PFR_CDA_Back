<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveBudgetsRequest;
use App\Http\Requests\StoreBudgetRequest;
use App\Http\Requests\UpdateBudgetRequest;
use App\Http\Resources\BudgetResource;
use App\Models\Budget;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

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

    public function show(Budget $budget): BudgetResource
    {
        Gate::authorize('view', $budget);

        return new BudgetResource($budget);
    }

    public function store(StoreBudgetRequest $request): JsonResponse
    {
        // Sans « recurring », la valeur par défaut de la base (faux) doit apparaître dans la réponse.
        $budget = Budget::create(['recurring' => false, ...$request->validated()]);

        return (new BudgetResource($budget))->response()->setStatusCode(201);
    }

    public function update(UpdateBudgetRequest $request, Budget $budget): BudgetResource
    {
        $budget->update($request->validated());

        return new BudgetResource($budget);
    }

    public function destroy(Budget $budget): Response
    {
        Gate::authorize('delete', $budget);

        $budget->delete();

        return response()->noContent();
    }

    public function saveMany(SaveBudgetsRequest $request): Response
    {
        // Tout est écrit, ou rien.
        DB::transaction(function () use ($request) {
            foreach ($request->validated('updates') as $update) {
                Budget::whereKey($update['id'])->update(['cap_cents' => $update['cap_cents']]);
            }

            foreach ($request->validated('creations') as $creation) {
                Budget::create($creation);
            }
        });

        return response()->noContent();
    }
}
