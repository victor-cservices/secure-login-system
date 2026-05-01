<?php

use App\Http\Controllers\Api\ApiTokenController;
use App\Http\Controllers\Api\ProductPaymentController;
use App\Http\Controllers\Api\TaskApiController;
use Illuminate\Support\Facades\Route;

Route::post('/tokens', [ApiTokenController::class, 'store'])->name('api.tokens.store');

Route::middleware('auth:sanctum')->group(function () {
    Route::delete('/tokens/current', [ApiTokenController::class, 'destroy'])->name('api.tokens.destroy');
    Route::get('/tasks', [TaskApiController::class, 'index'])
        ->middleware(['ability:tasks:read', 'throttle:tasks-api'])
        ->name('api.tasks.index');
    Route::post('/products/{product}/payments', [ProductPaymentController::class, 'store'])
        ->middleware('ability:products:pay')
        ->name('api.products.payments.store');
});
