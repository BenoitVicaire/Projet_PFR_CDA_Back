<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryController extends Controller
{
	public function index(Request $request): AnonymousResourceCollection
	{
		return CategoryResource::collection(
			$request->user()->categories()->orderBy('name')->get(),
		);
	}

	public function store(StoreCategoryRequest $request): JsonResponse
	{
		$category = $request->user()->categories()->create($request->validated());

		return (new CategoryResource($category))->response()->setStatusCode(201);
	}
}
