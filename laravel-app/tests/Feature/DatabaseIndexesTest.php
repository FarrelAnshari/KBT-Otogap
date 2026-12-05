<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\City;
use App\Models\PaymentMethod;
use App\Models\Review;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseIndexesTest extends TestCase
{
    use RefreshDatabase;

    public function test_performance_indexes_exist_and_support_filtered_queries(): void
    {
        $this->assertTrue(Schema::hasIndex('bookings', 'idx_bookings_ws_date_status'));
        $this->assertTrue(Schema::hasIndex('bookings', 'idx_bookings_user_status'));
        $this->assertTrue(Schema::hasIndex('transactions', 'idx_tx_status_created'));
        $this->assertTrue(Schema::hasIndex('reviews', 'idx_reviews_ws_created'));
        $this->assertTrue(Schema::hasIndex('workshops', 'idx_workshops_city_active'));

        $city = City::create(['name' => 'Bandung']);
        $payment = PaymentMethod::create(['name' => 'Transfer Bank', 'is_active' => true]);

        $owner = User::create([
            'name' => 'Owner Bandung',
            'email' => 'owner-bdg@example.com',
            'password' => Hash::make('password123'),
            'role' => 'bengkel',
            'is_active' => true,
        ]);

        $customer = User::create([
            'name' => 'Customer Bandung',
            'email' => 'cust-bdg@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        $workshop = Workshop::create([
            'user_id' => $owner->id,
            'city_id' => $city->id,
            'name' => 'Bandung Motor',
            'slug' => 'bandung-motor',
            'address' => 'Jl. Asia Afrika No. 12',
            'is_active' => true,
        ]);

        $booking = Booking::create([
            'user_id' => $customer->id,
            'workshop_id' => $workshop->id,
            'booking_date' => now()->toDateString(),
            'booking_time' => '10:00',
            'status' => 'completed',
            'total_price' => 200000,
        ]);

        Transaction::create([
            'booking_id' => $booking->id,
            'payment_method_id' => $payment->id,
            'amount' => 200000,
            'status' => 'paid',
        ]);

        Review::create([
            'user_id' => $customer->id,
            'workshop_id' => $workshop->id,
            'booking_id' => $booking->id,
            'rating' => 5,
            'comment' => 'Mantap dan cepat.',
        ]);

        $this->assertSame(1, Workshop::where('city_id', $city->id)->where('is_active', true)->count());
        $this->assertSame(1, Booking::where('workshop_id', $workshop->id)->where('status', 'completed')->count());
        $this->assertSame(200000, (int) Transaction::where('status', 'paid')->sum('amount'));
    }
}
