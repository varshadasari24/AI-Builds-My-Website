<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Source extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id',
        'type',
        'path_or_url',
        'original_filename',
        'mime_type',
        'file_size',
        'extraction_status',
        'extracted_text',
        'metadata',
        'error_message',
    ];

    protected $casts = [
        'metadata' => 'array',
        'file_size' => 'integer',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function facts(): HasMany
    {
        return $this->hasMany(BusinessFact::class);
    }

    public function isPending(): bool
    {
        return $this->extraction_status === 'pending';
    }

    public function isCompleted(): bool
    {
        return $this->extraction_status === 'completed';
    }

    public function isFailed(): bool
    {
        return $this->extraction_status === 'failed';
    }

    public function getPublicUrlAttribute(): ?string
    {
        if (in_array($this->type, ['pdf', 'image']) && !empty($this->path_or_url)) {
            return Storage::disk('public')->url($this->path_or_url);
        }
        return $this->path_or_url;
    }

    public function getFormattedFileSizeAttribute(): string
    {
        if (!$this->file_size) {
            return 'N/A';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($this->file_size, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= pow(1024, $pow);

        return round($bytes, 1) . ' ' . $units[$pow];
    }
}
