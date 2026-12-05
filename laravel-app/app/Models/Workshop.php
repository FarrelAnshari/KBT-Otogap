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
        'max_bookings_per_slot', 'closed_dates',
    ];

    protected $casts = [
        'gallery' => 'array',
        'opening_hours' => 'array',
        'closed_dates' => 'array',
        'max_bookings_per_slot' => 'integer',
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

    // Accessors (read preloaded aggregates or eager-loaded relations first to avoid N+1 queries)
    public function getAvgRatingAttribute(): float
    {
        if (array_key_exists('reviews_avg_rating', $this->attributes)) {
            return round((float) ($this->attributes['reviews_avg_rating'] ?? 0), 1);
        }
        if ($this->relationLoaded('reviews')) {
            return round((float) ($this->reviews->avg('rating') ?? 0), 1);
        }
        return round((float) ($this->reviews()->avg('rating') ?? 0), 1);
    }

    public function getReviewCountAttribute(): int
    {
        if (array_key_exists('reviews_count', $this->attributes)) {
            return (int) $this->attributes['reviews_count'];
        }
        if ($this->relationLoaded('reviews')) {
            return $this->reviews->count();
        }
        return $this->reviews()->count();
    }

    public function getMinPriceAttribute(): ?int
    {
        if (array_key_exists('services_min_price', $this->attributes)) {
            $val = $this->attributes['services_min_price'];
            return $val !== null ? (int) $val : null;
        }
        if ($this->relationLoaded('services')) {
            $min = $this->services->min('price');
            return $min !== null ? (int) $min : null;
        }
        $min = $this->services()->min('price');
        return $min !== null ? (int) $min : null;
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            if (str_starts_with((string) $this->image, 'http://') || str_starts_with((string) $this->image, 'https://')) {
                return (string) $this->image;
            }
            return asset('storage/' . ltrim((string) $this->image, '/'));
        }
        $images = self::verifiedPlaceholderImages();
        return $images[$this->id % count($images)];
    }

    public function getGoogleMapsSearchUrlAttribute(): string
    {
        $query = trim($this->name . ' ' . ($this->city?->name ?? '') . ' ' . $this->address);
        return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($query);
    }

    public function slotCapacity(): int
    {
        return max(1, min(10, (int) ($this->max_bookings_per_slot ?? 2)));
    }

    public function isClosedOnDate(string $ymd): bool
    {
        $dates = is_array($this->closed_dates) ? $this->closed_dates : [];
        return in_array($ymd, $dates, true);
    }

    public function getGalleryUrlsAttribute(): array
    {
        $pool = self::verifiedPlaceholderImages();
        $primary = $this->image_url;
        $gallery = [$primary];

        if (is_array($this->gallery)) {
            foreach ($this->gallery as $path) {
                if (empty($path)) {
                    continue;
                }
                $url = str_starts_with((string) $path, 'http')
                    ? (string) $path
                    : asset('storage/' . ltrim((string) $path, '/'));
                if (!in_array($url, $gallery, true)) {
                    $gallery[] = $url;
                }
                if (count($gallery) >= 3) {
                    return $gallery;
                }
            }
        }

        foreach ($pool as $url) {
            if (count($gallery) >= 3) {
                break;
            }
            if (!in_array($url, $gallery, true)) {
                $gallery[] = $url;
            }
        }

        return $gallery;
    }

    public static function verifiedPlaceholderImages(): array
    {
        return [
            'https://images.unsplash.com/photo-1625047509248-ec889cbff17f?q=80&w=800&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?q=80&w=800&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=800&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1517524008697-84bbe3c3fd98?q=80&w=800&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?q=80&w=800&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1530046339160-ce3e530c7d2f?q=80&w=800&auto=format&fit=crop',
        ];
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

    public function scopeWithDistance($query, float $lat, float $lng)
    {
        $haversine = self::haversineSql();

        return $query->selectRaw(
            "workshops.*, CASE WHEN latitude IS NOT NULL AND longitude IS NOT NULL THEN {$haversine} ELSE NULL END AS distance_km",
            [$lat, $lng, $lat]
        );
    }

    public static function haversineSql(): string
    {
        return '(6371 * acos(GREATEST(-1, LEAST(1, cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))))))';
    }

    public function getTodayHoursAttribute(): ?string
    {
        if (!$this->opening_hours || !is_array($this->opening_hours)) {
            return null;
        }

        $dayAliases = [
            0 => ['sunday', 'minggu'],
            1 => ['monday', 'senin'],
            2 => ['tuesday', 'selasa'],
            3 => ['wednesday', 'rabu'],
            4 => ['thursday', 'kamis'],
            5 => ['friday', 'jumat'],
            6 => ['saturday', 'sabtu'],
        ];

        $normalized = [];
        foreach ($this->opening_hours as $key => $val) {
            $normalized[strtolower(trim((string) $key))] = $val;
        }

        $aliases = $dayAliases[now()->dayOfWeek] ?? [];
        foreach ($aliases as $alias) {
            if (array_key_exists($alias, $normalized) && !empty($normalized[$alias])) {
                return trim((string) $normalized[$alias]);
            }
        }

        return null;
    }

    // Check if workshop is currently open
    public function isOpenNow(): bool
    {
        $hours = $this->today_hours;

        if (!$hours || strcasecmp($hours, 'Tutup') === 0) {
            return false;
        }

        $parts = array_map('trim', explode('-', $hours));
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
