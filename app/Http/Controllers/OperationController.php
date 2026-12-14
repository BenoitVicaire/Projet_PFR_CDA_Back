<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOperationRequest;
use App\Http\Requests\UpdateOperationRequest;
use App\Http\Resources\OperationResource;
use App\Models\Operation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class OperationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        // Les opérations supprimées sont exclues par SoftDeletes.
        $operations = $request->user()->operations()
            ->with('category')
            ->latest('operation_date')
            ->latest('operations.id')
            ->get();

        return OperationResource::collection($operations);
    }

    public function store(StoreOperationRequest $request): JsonResponse
    {
        $operation = Operation::create($request->toAttributes());

        return (new OperationResource($operation))->response()->setStatusCode(201);
    }

    public function show(Operation $operation): OperationResource
    {
        Gate::authorize('view', $operation);

        return new OperationResource($operation);
    }

    public function update(UpdateOperationRequest $request, Operation $operation): OperationResource
    {
        $operation->update($request->toAttributes());

        // La catégorie a pu changer : on la recharge pour renvoyer le bon type.
        return new OperationResource($operation->load('category'));
    }
}
