<?php

namespace App\Http\Controllers;

use App\Http\Requests\DestroyCategoryRequest;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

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

	public function destroy(DestroyCategoryRequest $request, Category $category): Response
	{
		DB::transaction(function () use ($request, $category) {
			// Les opérations (supprimées comprises) sont déplacées avant la suppression,
			// sinon la cascade de la base les effacerait. Les budgets, eux, partent avec la catégorie.
			$category->operations()->withTrashed()->update([
				'category_id' => $request->validated('fallback_category_id'),
			]);
			$category->delete();
		});

		return response()->noContent();
	}
}
