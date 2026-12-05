<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'workshop_id', 'vehicle_id', 'booking_id',
        'service_name', 'description', 'cost', 'odometer_km', 'inspection_report',
        'mechanic_notes', 'service_date', 'next_service_date',
    ];

    protected $casts = [
        'cost' => 'integer',
        'odometer_km' => 'integer',
        'inspection_report' => 'array',
        'service_date' => 'date',
        'next_service_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function workshop()
    {
        return $this->belongsTo(Workshop::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}