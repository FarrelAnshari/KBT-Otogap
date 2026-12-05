<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\City;
use App\Models\PaymentMethod;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BookingAndPublicRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_successfully(): void
    {
        foreach (['/', '/bengkel', '/layanan', '/promo', '/tentang', '/darurat', '/lacak-booking', '/kontak', '/sitemap.xml'] as $uri) {
            $this->get($uri)->assertStatus(200);
        }
    }

    public function test_customer_can_create_vehicle_and_submit_booking_for_available_slot(): void
    {
        $city = City::create(['name' => 'Malang']);
        $category = ServiceCategory::create(['name' => 'Servis Berkala']);
        $payment = PaymentMethod::create(['name' => 'Bayar di Bengkel', 'is_active' => true]);

        $owner = User::create([
            'name' => 'Mitra Sinar Jaya',
            'email' => 'mitra@example.com',
            'password' => Hash::make('password123'),
            'role' => 'bengkel',
            'is_active' => true,
        ]);

        $customer = User::create([
            'name' => 'Pelanggan Uji',
            'email' => 'pelanggan@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        $workshop = Workshop::create([
            'user_id' => $owner->id,
            'city_id' => $city->id,
            'name' => 'Bengkel Sinar Jaya',
            'slug' => 'bengkel-sinar-jaya',
            'address' => 'Jl. Merdeka No. 10, Malang',
            'is_verified' => true,
            'is_active' => true,
            'opening_hours' => ['senin' => '08:00 - 17:00', 'selasa' => '08:00 - 17:00', 'rabu' => '08:00 - 17:00', 'kamis' => '08:00 - 17:00', 'jumat' => '08:00 - 17:00', 'sabtu' => '08:00 - 17:00', 'minggu' => '08:00 - 17:00'],
            'max_bookings_per_slot' => 2,
            'closed_dates' => [now()->addDays(5)->toDateString()],
        ]);

        $service = Service::create([
            'workshop_id' => $workshop->id,
            'service_category_id' => $category->id,
            'name' => 'Ganti Oli Mesin',
            'price' => 125000,
            'vehicle_type' => 'mobil',
            'is_active' => true,
        ]);

        $this->actingAs($customer)
            ->post('/customer/vehicles', [
                'brand' => 'Toyota',
                'type' => 'Avanza',
                'year' => 2022,
                'license_plate' => 'N 1234 AB',
                'color' => 'Hitam',
            ])
            ->assertRedirect('/customer/vehicles');

        $vehicle = Vehicle::where('user_id', $customer->id)->firstOrFail();

        $this->actingAs($customer)
            ->get('/booking/create?workshop_id=' . $workshop->id)
            ->assertStatus(200)
            ->assertSee('Bengkel Sinar Jaya');

        $bookingDate = now()->addDays(2)->toDateString();

        $response = $this->actingAs($customer)
            ->post('/booking', [
                'workshop_id' => $workshop->id,
                'vehicle_id' => $vehicle->id,
                'booking_date' => $bookingDate,
                'booking_time' => '10:00',
                'payment_method_id' => $payment->id,
                'services' => [$service->id],
                'notes' => 'Cek rem depan juga',
            ]);

        $booking = Booking::where('user_id', $customer->id)->firstOrFail();
        $response->assertRedirect('/customer/bookings');

        $this->assertSame(125000, $booking->total_price);
        $this->assertDatabaseHas('booking_details', [
            'booking_id' => $booking->id,
            'service_id' => $service->id,
        ]);
        $this->assertDatabaseHas('transactions', [
            'booking_id' => $booking->id,
            'amount' => 125000,
        ]);

        $closedDate = now()->addDays(5)->toDateString();
        $this->actingAs($customer)
            ->post('/booking', [
                'workshop_id' => $workshop->id,
                'vehicle_id' => $vehicle->id,
                'booking_date' => $closedDate,
                'booking_time' => '10:00',
                'payment_method_id' => $payment->id,
                'services' => [$service->id],
            ])
            ->assertSessionHas('error');

        $this->assertSame(1, Booking::where('user_id', $customer->id)->count());
    }
}
