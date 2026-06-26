<?php

namespace App\Services;

use App\Models\ApiToken;
use App\Models\LoginLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function login(string $email, string $password, Request $request): array
    {
        $user = User::query()->where('email', $email)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            $this->logAttempt($user, $email, $request, false, '账号或密码错误');
            throw ValidationException::withMessages(['email' => ['账号或密码错误']]);
        }

        if ($user->status !== 'active') {
            $this->logAttempt($user, $email, $request, false, '账号已禁用');
            throw ValidationException::withMessages(['email' => ['账号已禁用']]);
        }

        $plainToken = bin2hex(random_bytes(40));
        $token = $user->apiTokens()->create([
            'token_hash' => hash('sha256', $plainToken),
            'name' => 'admin-web',
            'expires_at' => now()->addHours(12),
        ]);

        $user->forceFill([
            'last_login_at' => now(),
            'failed_login_count' => 0,
        ])->save();

        $this->logAttempt($user, $email, $request, true);

        return [
            'access_token' => $plainToken,
            'token_type' => 'Bearer',
            'expires_in' => now()->diffInSeconds($token->expires_at),
        ];
    }

    public function logout(ApiToken $token): void
    {
        $token->delete();
    }

    private function logAttempt(?User $user, string $email, Request $request, bool $success, ?string $reason = null): void
    {
        LoginLog::query()->create([
            'user_id' => $user?->id,
            'email' => $email,
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'success' => $success,
            'failure_reason' => $reason,
            'logged_at' => now(),
        ]);
    }
}

