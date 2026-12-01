<?php

namespace App\Console\Commands;

use App\Events\RealtimeSignal;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class EmitRealtimeSignal extends Command
{
    protected $signature = 'realtime:emit {userId : User ID that owns the private account channel} {--event-id= : Non-sensitive correlation ID}';

    protected $description = 'Dispatch a minimal private-channel signal after a database transaction commits';

    public function handle(): int
    {
        $userId = (int) $this->argument('userId');
        $eventId = (string) ($this->option('event-id') ?: Str::uuid());

        if (! User::query()->whereKey($userId)->exists()) {
            $this->error('User tidak ditemukan.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($userId, $eventId): void {
            RealtimeSignal::dispatch($userId, $eventId);
        });

        $this->info("Signal queued untuk user {$userId} dengan event_id {$eventId}.");

        return self::SUCCESS;
    }
}
