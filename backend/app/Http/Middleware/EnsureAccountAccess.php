<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountAccess
{
    public function handle(Request $request, Closure $next): mixed
    {
        /** @var User|null $user */
        $user = $request->user();

        if ($user?->status === User::STATUS_INACTIVE) {
            return ApiResponse::error(
                'Akun tidak aktif.',
                'ACCOUNT_NOT_ACTIVE',
                Response::HTTP_FORBIDDEN,
            );
        }

        return $next($request);
    }
}
