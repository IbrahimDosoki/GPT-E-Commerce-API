<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HealthController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/health', HealthController::class);

Route::prefix('auth')->group(function () {

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    // Authenticated
    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/me', [AuthController::class, 'me']);

        Route::get('/tokens', [AuthController::class, 'tokens']);

        Route::delete('/tokens/{id}', [
            AuthController::class,
            'destroyToken'
        ]);
    });
});

// Customer and Admin
Route::middleware('auth:sanctum')->group(function () {

    // Admin only
    Route::prefix('admin')
        ->middleware('role:admin')
        ->group(function () {

            Route::get('/dashboard', function () {
                return response()->json([
                    'message' => 'Admin Dashboard',
                ]);
            });
        });

    // Permission based
    Route::get('/admin/products/create', function () {
        return response()->json([
            'message' => 'You can create products',
        ]);
    })->middleware('permission:products.create');
});
