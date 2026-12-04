<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Workshop extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'slug', 'description', 'address',
        'city_id', 'district_id', 'phone', 'email',
        'latitude', 'longitude', 'image', 'gallery',
        'is_verified', 'is_active', 'opening_hours',
    ];

    protected $casts = [
        'gallery' => 'array',
        'opening_hours' => 'array',
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    protected static function booted(): void
    {
        static::creating(function (Workshop $workshop) {
            if (empty($workshop->slug)) {
                $workshop->slug = Str::slug($workshop->name);
            }
        });
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    // Accessors
    public function getAvgRatingAttribute(): float
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    public function getReviewCountAttribute(): int
    {
        return $this->reviews()->count();
    }

    public function getMinPriceAttribute(): ?int
    {
        return $this->services()->min('price');
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        // Unique workshop images based on ID
        $images = [
            'https://images.unsplash.com/photo-1625047509248-ec889cbff17f?q=80&w=600&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?q=80&w=600&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1599256871439-eb40a5325464?q=80&w=600&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1632823469850-1b7b1e8b7178?q=80&w=600&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=600&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1517524008697-84bbe3c3fd98?q=80&w=600&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1580273916550-e3df93c8e3db?q=80&w=600&auto=format&fit=crop',
        ];
        return $images[$this->id % count($images)];
    }

    public function getLocationAttribute(): string
    {
        $location = $this->district ? $this->district->name : '';
        if ($this->city) {
            $location .= ($location ? ', ' : '') . $this->city->name;
        }
        return $location;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    // Check if workshop is currently open
    public function isOpenNow(): bool
    {
        if (!$this->opening_hours || !is_array($this->opening_hours)) {
            return false;
        }

        $day = strtolower(now()->localeDayOfWeek);
        $hours = $this->opening_hours[$day] ?? null;

        if (!$hours || $hours === 'Tutup') {
            return false;
        }

        $parts = explode(' - ', $hours);
        if (count($parts) !== 2) {
            return false;
        }

        try {
            $open = \Carbon\Carbon::parse($parts[0]);
            $close = \Carbon\Carbon::parse($parts[1]);
            return now()->between($open, $close);
        } catch (\Exception $e) {
            return false;
        }
    }
}
