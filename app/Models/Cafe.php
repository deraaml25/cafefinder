<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Cafe extends Model
{
    protected $fillable = [
        'name',
        'address',
        'city',
        'latitude',
        'longitude',
        'phone',
        'description',
        'average_rating',
        'review_count',
        'price_range',
        'vibe',
        'opening_hours',
        'image',
        'status',
    ];

    protected $casts = [
        'average_rating' => 'decimal:2',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class)->orderBy('category')->orderBy('name');
    }

    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function getVibeArrayAttribute(): array
    {
        return $this->vibe ? array_map('trim', explode(',', $this->vibe)) : [];
    }

    public function getFormattedPriceRangeAttribute(): string
    {
        return match ($this->price_range) {
            '$', '<Rp25.000' => 'Rp. 10rb - 25rb',
            '$$', 'Rp25.000-Rp50.000' => 'Rp. 25rb - 50rb',
            '$$$', 'Rp50.000-Rp100.000' => 'Rp. 50rb - 100rb',
            '$$$$', '>Rp100.000' => '> Rp. 100rb',
            default => $this->price_range ?? 'Rp. 25rb - 50rb',
        };
    }

    public function calculateRating(): void
    {
        $reviews = $this->reviews()->where('status', 'approved')->get();
        if ($reviews->count() > 0) {
            $this->average_rating = $reviews->avg('rating');
            $this->review_count = $reviews->count();
        } else {
            $this->average_rating = 0;
            $this->review_count = 0;
        }
        $this->save();
    }
}