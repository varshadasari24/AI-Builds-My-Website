<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebsiteSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'website_id',
        'section_type',
        'order_index',
        'is_visible',
        'title',
        'subtitle',
        'content',
        'regeneration_prompt',
    ];

    protected $casts = [
        'content' => 'array',
        'is_visible' => 'boolean',
        'order_index' => 'integer',
    ];

    public function website(): BelongsTo
    {
        return $this->belongsTo(Website::class);
    }
}
