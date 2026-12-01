<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\AuthUserResource;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

final class AuthController
{
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();
        $user = User::query()->where('email', $credentials['email'])->first();

        if ($user === null || ! Hash::check($credentials['password'], $user->password)) {
            return ApiResponse::error(
                'Email atau password tidak valid.',
                'INVALID_CREDENTIALS',
                Response::HTTP_UNAUTHORIZED,
            );
        }

        if ($user->status === User::STATUS_INACTIVE) {
            return ApiResponse::error(
                'Akun tidak aktif.',
                'ACCOUNT_NOT_ACTIVE',
                Response::HTTP_FORBIDDEN,
            );
        }

        if ($this->temporaryPasswordHasExpired($user)) {
            return ApiResponse::error(
                'Password sementara sudah kedaluwarsa. Hubungi admin untuk bantuan.',
                'TEMPORARY_PASSWORD_EXPIRED',
                Response::HTTP_FORBIDDEN,
            );
        }

        Auth::guard('web')->login($user, false);

        return ApiResponse::success(
            AuthUserResource::make($user->load('student'))->resolve($request),
            'Login berhasil.',
        );
    }

    public function me(Request $request): JsonResponse
    {
        return ApiResponse::success(
            AuthUserResource::make($request->user()->load('student'))->resolve($request),
        );
    }

    public function logout(Request $request): Response
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->noContent();
    }

    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($this->temporaryPasswordHasExpired($user)) {
            return ApiResponse::error(
                'Password sementara sudah kedaluwarsa. Hubungi admin untuk bantuan.',
                'TEMPORARY_PASSWORD_EXPIRED',
                Response::HTTP_FORBIDDEN,
            );
        }

        $data = $request->validated();

        if (! Hash::check($data['current_password'], $user->password)) {
            return ApiResponse::error(
                'Password saat ini tidak sesuai.',
                'INVALID_CURRENT_PASSWORD',
                Response::HTTP_UNPROCESSABLE_ENTITY,
            );
        }

        $newPassword = $data['password'];

        DB::transaction(function () use ($user, $newPassword): void {
            $user->forceFill([
                'password' => $newPassword,
                'must_change_password' => false,
                'temporary_password_issued_at' => null,
                'temporary_password_expires_at' => null,
            ])->save();
        });

        $user->refresh();
        Auth::guard('web')->setUser($user);
        Auth::guard('web')->logoutOtherDevices($newPassword);
        $this->revokeOtherDatabaseSessions($request, $user);
        $request->session()->regenerate();

        return ApiResponse::success(
            AuthUserResource::make($user->load('student'))->resolve($request),
            'Password berhasil diubah.',
        );
    }

    private function temporaryPasswordHasExpired(User $user): bool
    {
        return $user->must_change_password
            && $user->temporary_password_expires_at !== null
            && $user->temporary_password_expires_at->isPast();
    }

    private function revokeOtherDatabaseSessions(Request $request, User $user): void
    {
        if (config('session.driver') !== 'database' || ! $request->hasSession()) {
            return;
        }

        DB::table(config('session.table', 'sessions'))
            ->where('user_id', $user->getKey())
            ->where('id', '!=', $request->session()->getId())
            ->delete();
    }
}
