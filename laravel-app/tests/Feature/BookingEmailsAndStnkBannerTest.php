<?php

namespace Tests\Feature;

use App\Mail\BookingNotificationMail;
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
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BookingEmailsAndStnkBannerTest extends TestCase
{
    use RefreshDatabase;

    private function seedBookingScenario(): array
    {
        $city = City::create(['name' => 'Malang']);
        $category = ServiceCategory::create(['name' => 'Servis Berkala']);
        $payment = PaymentMethod::create(['name' => 'Bayar di Bengkel', 'is_active' => true]);

        $owner = User::create([
            'name' => 'Mitra Sinar',
            'email' => 'mitra-email@example.com',
            'password' => Hash::make('password123'),
            'role' => 'bengkel',
            'is_active' => true,
        ]);

        $customer = User::create([
            'name' => 'Pelanggan Email',
            'email' => 'pelanggan-email@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        $workshop = Workshop::create([
            'user_id' => $owner->id,
            'city_id' => $city->id,
            'name' => 'Bengkel Email Jaya',
            'slug' => 'bengkel-email-jaya',
            'address' => 'Jl. Merdeka No. 1',
            'is_verified' => true,
            'is_active' => true,
            'opening_hours' => [
                'senin' => '08:00 - 17:00',
                'selasa' => '08:00 - 17:00',
                'rabu' => '08:00 - 17:00',
                'kamis' => '08:00 - 17:00',
                'jumat' => '08:00 - 17:00',
                'sabtu' => '08:00 - 17:00',
                'minggu' => '08:00 - 17:00',
            ],
            'max_bookings_per_slot' => 2,
        ]);

        $service = Service::create([
            'workshop_id' => $workshop->id,
            'service_category_id' => $category->id,
            'name' => 'Ganti Oli Sintetik',
            'price' => 150000,
            'vehicle_type' => 'mobil',
            'is_active' => true,
        ]);

        $vehicle = Vehicle::create([
            'user_id' => $customer->id,
            'name' => 'Toyota Avanza',
            'brand' => 'Toyota',
            'type' => 'Avanza',
            'vehicle_category' => 'mobil',
            'year' => 2022,
            'license_plate' => 'N 777 XX',
        ]);

        return compact('owner', 'customer', 'workshop', 'service', 'vehicle', 'payment');
    }

    public function test_transactional_emails_are_sent_on_booking_creation_and_status_update(): void
    {
        Mail::fake();

        $data = $this->seedBookingScenario();
        $bookingDate = now()->addDays(2)->toDateString();

        $this->actingAs($data['customer'])
            ->post('/booking', [
                'workshop_id' => $data['workshop']->id,
                'vehicle_id' => $data['vehicle']->id,
                'booking_date' => $bookingDate,
                'booking_time' => '10:00',
                'payment_method_id' => $data['payment']->id,
                'services' => [$data['service']->id],
            ])
            ->assertRedirect('/customer/bookings');

        $booking = Booking::where('user_id', $data['customer']->id)->firstOrFail();

        Mail::assertSent(BookingNotificationMail::class, function (BookingNotificationMail $mail) use ($data, $booking) {
            return $mail->hasTo($data['customer']->email)
                && $mail->booking->id === $booking->id
                && $mail->kind === BookingNotificationMail::KIND_CREATED;
        });

        $rendered = (new BookingNotificationMail($booking, BookingNotificationMail::KIND_CREATED))->render();
        $this->assertStringContainsString((string) $booking->booking_code, $rendered);
        $this->assertStringContainsString('Ganti Oli Sintetik', $rendered);
        $this->assertStringContainsString('Rp150.000', $rendered);

        $this->app['auth']->forgetGuards();

        $this->actingAs($data['owner'])
            ->put('/workshop/bookings/' . $booking->id . '/status', [
                'status' => 'confirmed',
            ])
            ->assertRedirect('/workshop/bookings');

        Mail::assertSent(BookingNotificationMail::class, function (BookingNotificationMail $mail) use ($data, $booking) {
            return $mail->hasTo($data['customer']->email)
                && $mail->booking->id === $booking->id
                && $mail->kind === BookingNotificationMail::KIND_STATUS
                && $mail->booking->status === 'confirmed';
        });
    }

    public function test_customer_dashboard_shows_stnk_banner_for_due_soon_and_hides_for_far_dates(): void
    {
        $customer = User::create([
            'name' => 'Pelanggan STNK',
            'email' => 'stnk@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        $vehicle = Vehicle::create([
            'user_id' => $customer->id,
            'name' => 'Honda Vario',
            'brand' => 'Honda',
            'type' => 'Vario',
            'vehicle_category' => 'motor',
            'year' => 2023,
            'license_plate' => 'N 1234 ST',
            'tax_due_date' => now()->addDays(90)->toDateString(),
        ]);

        $this->actingAs($customer)
            ->get('/customer')
            ->assertStatus(200)
            ->assertDontSee('id="stnkTaxAlerts"', false);

        $vehicle->update(['tax_due_date' => now()->addDays(10)->toDateString()]);

        $this->actingAs($customer)
            ->get('/customer')
            ->assertStatus(200)
            ->assertSee('id="stnkTaxAlerts"', false)
            ->assertSee('Pengingat Pajak STNK')
            ->assertSee('N 1234 ST');
    }
}
