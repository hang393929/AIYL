<?php

namespace App\Http\Controllers;

use App\Http\Resources\ApiResponse;
use Illuminate\Http\JsonResponse;

class HealthController
{
    public function __invoke(): JsonResponse
    {
        return ApiResponse::success([
            'service' => 'core-api',
            'status' => 'ok',
            'time' => now()->toISOString(),
        ]);
    }
}

