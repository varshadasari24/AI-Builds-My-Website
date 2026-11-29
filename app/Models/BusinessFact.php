<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessFact extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id',
        'source_id',
        'category',
        'fact_name',
        'fact_value',
        'source_reference',
        'verification_status',
        'conflict_group_id',
        'confidence_score',
        'user_confirmed_at',
    ];

    protected $casts = [
        'confidence_score' => 'float',
        'user_confirmed_at' => 'datetime',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class);
    }

    public function isVerified(): bool
    {
        return $this->verification_status === 'verified';
    }

    public function isConflicting(): bool
    {
        return $this->verification_status === 'conflicting';
    }

    public function isUnverified(): bool
    {
        return $this->verification_status === 'unverified';
    }

    public function requiresConfirmation(): bool
    {
        return $this->verification_status === 'requires_user_confirmation';
    }

    public function scopeVerified($query)
    {
        return $query->where('verification_status', 'verified');
    }

    public function scopeConflicting($query)
    {
        return $query->where('verification_status', 'conflicting');
    }

    public function scopeUnverified($query)
    {
        return $query->where('verification_status', 'unverified');
    }
}
