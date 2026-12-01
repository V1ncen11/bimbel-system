<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('account.{userId}', function ($user, $userId): bool {
    return $user instanceof User
        && $user->status !== User::STATUS_INACTIVE
        && (int) $user->getAuthIdentifier() === (int) $userId;
});
