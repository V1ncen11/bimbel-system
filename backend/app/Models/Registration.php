<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'requested_program_id',
    'source',
    'status',
    'profile_data',
    'privacy_consent_at',
    'privacy_policy_version',
    'guardian_consent_at',
    'guardian_consent_method',
    'guardian_consent_verified_by',
    'guardian_consent_policy_version',
    'guardian_consent_note',
    'resubmission_count',
    'reviewed_by',
    'reviewed_at',
    'review_note',
])]
class Registration extends Model
{
    public const SOURCE_SELF = 'self';

    public const SOURCE_ADMIN = 'admin';

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    protected function casts(): array
    {
        return [
            'profile_data' => 'array',
            'privacy_consent_at' => 'datetime',
            'guardian_consent_at' => 'datetime',
            'resubmission_count' => 'integer',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function requestedProgram(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'requested_program_id');
    }

    public function guardianConsentVerifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guardian_consent_verified_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
