<?php

use App\Http\Middleware\EnsureAccountAccess;
use App\Http\Middleware\EnsureActiveAccount;
use App\Http\Middleware\EnsurePasswordChanged;
use App\Http\Middleware\EnsureUserRole;
use App\Support\ApiResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withCommands([
        __DIR__.'/../app/Console/Commands',
    ])
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->statefulApi();
        $middleware->alias([
            'account.access' => EnsureAccountAccess::class,
            'account.active' => EnsureActiveAccount::class,
            'password.changed' => EnsurePasswordChanged::class,
            'role' => EnsureUserRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request, Throwable $exception): bool => $request->is('api/*') || $request->expectsJson()
        );

        $exceptions->render(function (Throwable $exception, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            if ($exception instanceof ValidationException) {
                return ApiResponse::error(
                    'Data yang diberikan tidak valid.',
                    'VALIDATION_FAILED',
                    422,
                    $exception->errors(),
                );
            }

            if ($exception instanceof AuthenticationException) {
                return ApiResponse::error('Autentikasi diperlukan.', 'UNAUTHENTICATED', 401);
            }

            $status = $exception instanceof HttpExceptionInterface
                ? $exception->getStatusCode()
                : 500;

            [$code, $message] = match ($status) {
                400 => ['BAD_REQUEST', 'Permintaan tidak dapat diproses.'],
                401 => ['UNAUTHENTICATED', 'Autentikasi diperlukan.'],
                403 => ['FORBIDDEN', 'Akses ditolak.'],
                404 => ['NOT_FOUND', 'Resource tidak ditemukan.'],
                405 => ['BAD_REQUEST', 'Method request tidak didukung.'],
                419 => ['CSRF_TOKEN_MISMATCH', 'Sesi keamanan perlu dipulihkan.'],
                429 => ['RATE_LIMITED', 'Terlalu banyak permintaan.'],
                default => $status >= 500
                    ? ['INTERNAL_ERROR', 'Terjadi kesalahan pada server.']
                    : ['BAD_REQUEST', 'Permintaan tidak dapat diproses.'],
            };

            return ApiResponse::error($message, $code, $status);
        });
    })->create();
