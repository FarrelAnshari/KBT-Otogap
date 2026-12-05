<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'title',
        'discount_type',
        'discount_value',
        'max_discount',
        'min_subtotal',
        'first_booking_only',
        'usage_limit',
        'used_count',
        'is_active',
        'expires_at',
    ];

    protected $casts = [
        'discount_value' => 'integer',
        'max_discount' => 'integer',
        'min_subtotal' => 'integer',
        'first_booking_only' => 'boolean',
        'usage_limit' => 'integer',
        'used_count' => 'integer',
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function isUsableNow(): bool
    {
        if (!$this->is_active) {
            return false;
        }
        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }
        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return false;
        }
        return true;
    }

    public function calculateDiscount(int $subtotal): int
    {
        if ($subtotal <= 0) {
            return 0;
        }

        if ($this->discount_type === 'fixed') {
            return min($subtotal, max(0, (int) $this->discount_value));
        }

        $percent = max(0, min(100, (int) $this->discount_value));
        $discount = (int) round($subtotal * ($percent / 100));

        if ($this->max_discount !== null && $this->max_discount > 0) {
            $discount = min($discount, (int) $this->max_discount);
        }

        return min($subtotal, $discount);
    }
}
