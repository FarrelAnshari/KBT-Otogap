<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'user_id',
        'sender_role',
        'body',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->sender_role) {
            'bengkel' => 'Mitra Bengkel',
            'admin' => 'Admin',
            default => 'Pelanggan',
        };
    }

    public function getRoleBadgeColorAttribute(): string
    {
        return match ($this->sender_role) {
            'bengkel' => 'orange',
            'admin' => 'blue',
            default => 'gray',
        };
    }
}
