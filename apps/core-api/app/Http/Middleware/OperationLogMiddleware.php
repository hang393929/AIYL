<?php

namespace App\Http\Middleware;

use App\Models\OperationLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OperationLogMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $startedAt = microtime(true);

        /** @var Response $response */
        $response = $next($request);

        if (!$request->is('api/v1/health')) {
            OperationLog::query()->create([
                'request_id' => $request->headers->get('X-Request-Id', ''),
                'user_id' => $request->user()?->id,
                'method' => $request->method(),
                'path' => $request->path(),
                'ip' => $request->ip(),
                'status_code' => $response->getStatusCode(),
                'duration_ms' => (int) ((microtime(true) - $startedAt) * 1000),
                'metadata' => [
                    'query' => $request->query(),
                    'route' => optional($request->route())->getName(),
                ],
                'operated_at' => now(),
            ]);
        }

        return $response;
    }
}

