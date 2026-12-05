<?php

namespace App\Models;

use App\Support\VehicleTaxReminder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'brand', 'type', 'vehicle_category', 'year', 'license_plate', 'color', 'tax_due_date',
    ];

    protected $casts = [
        'year' => 'integer',
        'tax_due_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function serviceHistories()
    {
        return $this->hasMany(ServiceHistory::class);
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->brand . ' ' . $this->type . ' ' . $this->year;
    }

    public function getCategoryLabelAttribute(): string
    {
        return ($this->vehicle_category ?? 'mobil') === 'motor' ? 'Motor' : 'Mobil';
    }

    /**
     * @return array{status: string, days: ?int, badge: string, label: string}
     */
    public function getTaxReminderAttribute(): array
    {
        return VehicleTaxReminder::classify($this->tax_due_date);
    }
}