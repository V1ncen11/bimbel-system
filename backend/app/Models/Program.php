<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'slug',
    'description',
    'image_path',
    'price',
    'billing_type',
    'total_meetings',
    'validity_days',
    'is_active',
    'is_published',
])]
class Program extends Model
{
    public const BILLING_MEETING = 'meeting';

    public const BILLING_MONTHLY = 'monthly';

    public const BILLING_PACKAGE = 'package';

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'total_meetings' => 'integer',
            'validity_days' => 'integer',
            'is_active' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'requested_program_id');
    }
}
