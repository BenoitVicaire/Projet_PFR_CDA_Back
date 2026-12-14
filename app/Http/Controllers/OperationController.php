<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOperationRequest;
use App\Http\Requests\UpdateOperationRequest;
use App\Http\Resources\OperationResource;
use App\Models\Operation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class OperationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        // Les opérations supprimées sont renvoyées avec leur deleted_at : l'export
        // des données les inclut, et le front les masque dans ses écrans.
        $operations = $request->user()->operations()
            ->withTrashed()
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

    public function destroy(Operation $operation): Response
    {
        Gate::authorize('delete', $operation);

        // Suppression logique : seul deleted_at est renseigné (EF-B02).
        $operation->delete();

        return response()->noContent();
    }
}
