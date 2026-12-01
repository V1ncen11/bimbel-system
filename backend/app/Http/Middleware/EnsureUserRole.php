<?php

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        if (! in_array($request->user()?->role, $roles, true)) {
            return ApiResponse::error(
                'Akses ditolak.',
                'FORBIDDEN',
                Response::HTTP_FORBIDDEN,
            );
        }

        return $next($request);
    }
}
