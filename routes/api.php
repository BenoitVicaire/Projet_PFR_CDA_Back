<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OperationController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register',[AuthController::class,'register']);

// 5 tentatives par fenêtre de 15 minutes, puis 429 (issue #5)
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,15');

Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:5,15');

Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:5,15');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => new UserResource($request->user()));

    Route::patch('/user', [AccountController::class, 'update']);
    Route::delete('/user', [AccountController::class, 'destroy']);

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/categories', [CategoryController::class, 'index']);

	Route::post('/categories', [CategoryController::class, 'store']);
    Route::patch('/categories/{category}', [CategoryController::class, 'update']);
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

    Route::apiResource('operations', OperationController::class);

    Route::get('/budgets', [BudgetController::class, 'index']);
    Route::post('/budgets', [BudgetController::class, 'store']);
    Route::post('/budgets/batch', [BudgetController::class, 'saveMany']);
    Route::get('/budgets/{budget}', [BudgetController::class, 'show']);
    Route::patch('/budgets/{budget}', [BudgetController::class, 'update']);
    Route::delete('/budgets/{budget}', [BudgetController::class, 'destroy']);

});
