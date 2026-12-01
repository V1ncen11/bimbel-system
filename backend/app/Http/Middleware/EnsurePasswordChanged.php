<?php

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    public function handle(Request $request, Closure $next): mixed
    {
        if ($request->user()?->must_change_password) {
            return ApiResponse::error(
                'Password wajib diganti sebelum mengakses fitur ini.',
                'PASSWORD_CHANGE_REQUIRED',
                Response::HTTP_FORBIDDEN,
            );
        }

        return $next($request);
    }
}
