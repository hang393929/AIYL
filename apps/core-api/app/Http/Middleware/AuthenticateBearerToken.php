<?php

namespace App\Http\Middleware;

use App\Http\Resources\ApiResponse;
use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateBearerToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $plainToken = $request->bearerToken();

        if (!$plainToken) {
            return ApiResponse::fail('请先登录', 'UNAUTHENTICATED', [], 401);
        }

        $token = ApiToken::query()
            ->with('user.organization')
            ->where('token_hash', hash('sha256', $plainToken))
            ->first();

        if (!$token || ($token->expires_at && $token->expires_at->isPast()) || $token->user->status !== 'active') {
            return ApiResponse::fail('登录状态已失效', 'UNAUTHENTICATED', [], 401);
        }

        $token->forceFill(['last_used_at' => now()])->save();
        $request->attributes->set('api_token', $token);
        $request->setUserResolver(fn () => $token->user);

        return $next($request);
    }
}

