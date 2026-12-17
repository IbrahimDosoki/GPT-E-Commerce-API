<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\V1\BrandController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\ProductController;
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
//========================= product management routes 
Route::prefix('v1')->group(function () {

    // Public catalog
    Route::get('/catalog/products', [
        ProductController::class,
        'publicIndex'
    ]);

    Route::get('/catalog/products/{product}', [
        ProductController::class,
        'publicShow'
    ]);

    // Protected management endpoints
    Route::middleware('auth:sanctum')->group(function () {

        Route::middleware('permission:products.view')
            ->get('/products', [ProductController::class, 'index']);

        Route::middleware('permission:products.create')
            ->post('/products', [ProductController::class, 'store']);

        Route::middleware('permission:products.view')
            ->get('/products/{product}', [ProductController::class, 'show']);

        Route::middleware('permission:products.update')
            ->match(['put', 'patch'], '/products/{product}', [
                ProductController::class,
                'update'
            ]);

        Route::middleware('permission:products.delete')
            ->delete('/products/{product}', [
                ProductController::class,
                'destroy'
            ]);

        Route::middleware('permission:categories.manage')
            ->apiResource('categories', CategoryController::class);

        Route::middleware('permission:brands.manage')
            ->apiResource('brands', BrandController::class);
    });

    Route::middleware('permission:brands.manage')
        ->apiResource('brands', BrandController::class);

    Route::middleware('permission:categories.manage')
        ->apiResource('categories', CategoryController::class);

    Route::middleware('permission:brands.manage')
        ->apiResource('brands', BrandController::class);
});
