<?php

namespace App\Http\Controllers;

use App\Http\Resources\ApiResponse;
use App\Models\Organization;
use Illuminate\Http\JsonResponse;

class OrganizationController
{
    public function index(): JsonResponse
    {
        $items = Organization::query()
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->get(['id', 'organization_no', 'name', 'type', 'parent_id']);

        return ApiResponse::success($items);
    }
}
