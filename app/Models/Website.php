<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Website extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id',
        'theme',
        'primary_color',
        'font_family',
        'status',
        'clarification_questions',
    ];

    protected $casts = [
        'clarification_questions' => 'array',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(WebsiteSection::class)->orderBy('order_index');
    }

    public function visibleSections(): HasMany
    {
        return $this->hasMany(WebsiteSection::class)->where('is_visible', true)->orderBy('order_index');
    }

    public function publication(): HasOne
    {
        return $this->hasOne(Publication::class);
    }

    public function isPublished(): bool
    {
        return $this->status === 'published' && $this->publication && $this->publication->is_active;
    }

    public function getSection(string $type): ?WebsiteSection
    {
        return $this->sections->firstWhere('section_type', $type);
    }
}
