<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Resources\ApiResponse;
use App\Http\Resources\UserResource;
use App\Models\ApiToken;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController
{
    public function __construct(private readonly AuthService $authService)
    {
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $token = $this->authService->login(
            $request->string('email')->toString(),
            $request->string('password')->toString(),
            $request,
        );

        return ApiResponse::success([
            ...$token,
            'user' => UserResource::make($request->user() ?? $this->resolveUser($request->string('email')->toString())),
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return ApiResponse::success(UserResource::make($request->user()));
    }

    public function logout(Request $request): JsonResponse
    {
        /** @var ApiToken $token */
        $token = $request->attributes->get('api_token');
        $this->authService->logout($token);

        return ApiResponse::success(null, '退出成功');
    }

    private function resolveUser(string $email)
    {
        return \App\Models\User::query()->where('email', $email)->firstOrFail();
    }
}

