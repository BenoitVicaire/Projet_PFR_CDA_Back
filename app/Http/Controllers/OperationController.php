<?php

namespace App\Http\Controllers;

use App\Http\Resources\OperationResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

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
}
