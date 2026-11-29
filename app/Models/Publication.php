<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Publication extends Model
{
    use HasFactory;

    protected $fillable = [
        'website_id',
        'slug',
        'published_at',
        'is_active',
        'view_count',
        'snapshot_data',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_active' => 'boolean',
        'view_count' => 'integer',
        'snapshot_data' => 'array',
    ];

    public function website(): BelongsTo
    {
        return $this->belongsTo(Website::class);
    }

    public function getPublicUrlAttribute(): string
    {
        return url('/sites/' . $this->slug);
    }
}
