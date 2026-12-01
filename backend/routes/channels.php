<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('account.{userId}', function ($user, $userId): bool {
    return $user !== null && (int) $user->getAuthIdentifier() === (int) $userId;
});
