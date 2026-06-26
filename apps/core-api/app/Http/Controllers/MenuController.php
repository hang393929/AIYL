<?php

namespace App\Http\Controllers;

use App\Http\Resources\ApiResponse;
use App\Services\MenuService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MenuController
{
    public function __construct(private readonly MenuService $menuService)
    {
    }

    public function __invoke(Request $request): JsonResponse
    {
        return ApiResponse::success($this->menuService->menusFor($request->user()));
    }
}

