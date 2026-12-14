<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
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

	public function update(UpdateCategoryRequest $request, Category $category): CategoryResource
	{
		$category->update($request->validated());

		return new CategoryResource($category);
	}
}
