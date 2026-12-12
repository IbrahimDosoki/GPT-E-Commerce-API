<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'E-Commerce API is running',
            'data' => [
                'application' => config('app.name'),
                'laravel_version' => app()->version(),
            ],
        ], 200);
    }
}
