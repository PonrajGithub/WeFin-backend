<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SyncController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    // Existing sync routes (keeping for reverse compat if needed)
    Route::get('/sync', [SyncController::class, 'pull']);
    Route::post('/sync', [SyncController::class, 'push']);

    // New Online-Only REST Endpoints
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index']);
    Route::apiResource('customers', \App\Http\Controllers\CustomerController::class);
    Route::apiResource('loans', \App\Http\Controllers\LoanController::class);
    Route::apiResource('payments', \App\Http\Controllers\PaymentController::class);
});
