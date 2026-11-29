<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Business extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'city',
        'category',
        'slug',
        'description',
        'phone',
        'email',
        'address',
        'website_url',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($business) {
            if (empty($business->slug)) {
                $baseSlug = Str::slug($business->name . '-' . $business->city);
                $slug = $baseSlug;
                $counter = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }
                $business->slug = $slug;
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sources(): HasMany
    {
        return $this->hasMany(Source::class);
    }

    public function facts(): HasMany
    {
        return $this->hasMany(BusinessFact::class);
    }

    public function website(): HasOne
    {
        return $this->hasOne(Website::class);
    }

    public function verifiedFacts(): HasMany
    {
        return $this->facts()->where('verification_status', 'verified');
    }

    public function conflictingFacts(): HasMany
    {
        return $this->facts()->where('verification_status', 'conflicting');
    }

    public function unverifiedFacts(): HasMany
    {
        return $this->facts()->where('verification_status', 'unverified');
    }

    public function hasConflicts(): bool
    {
        return $this->conflictingFacts()->exists();
    }
}
