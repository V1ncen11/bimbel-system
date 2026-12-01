<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'user_id',
    'gender',
    'birth_date',
    'school_name',
    'education_status',
    'education_level',
    'address',
    'phone',
    'guardian_name',
    'guardian_phone',
    'guardian_consent_at',
    'guardian_consent_method',
    'guardian_consent_verified_by',
    'guardian_consent_policy_version',
    'guardian_consent_note',
])]
class Student extends Model
{
    protected static function booted(): void
    {
        static::creating(function (Student $student): void {
            $student->student_number ??= 'STU-'.(string) Str::ulid();
        });
    }

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'guardian_consent_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function guardianConsentVerifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guardian_consent_verified_by');
    }
}
