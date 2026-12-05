<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\City;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BookingMessageThreadTest extends TestCase
{
    use RefreshDatabase;

    private function createBookingFixture(): array
    {
        $city = City::create(['name' => 'Surabaya']);
        $category = ServiceCategory::create(['name' => 'Tune Up']);

        $owner = User::create([
            'name' => 'Mekanik Anwar',
            'email' => 'mekanik@example.com',
            'password' => Hash::make('password123'),
            'role' => 'bengkel',
            'is_active' => true,
        ]);

        $customer = User::create([
            'name' => 'Rafi Pelanggan',
            'email' => 'rafi@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        $intruder = User::create([
            'name' => 'Orang Lain',
            'email' => 'intruder@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        $workshop = Workshop::create([
            'user_id' => $owner->id,
            'city_id' => $city->id,
            'name' => 'Bengkel Anwar Jaya',
            'slug' => 'bengkel-anwar-jaya',
            'address' => 'Jl. Gubeng No. 5',
            'is_verified' => true,
            'is_active' => true,
        ]);

        Service::create([
            'workshop_id' => $workshop->id,
            'service_category_id' => $category->id,
            'name' => 'Tune Up',
            'price' => 180000,
            'vehicle_type' => 'mobil',
            'is_active' => true,
        ]);

        $booking = Booking::create([
            'user_id' => $customer->id,
            'workshop_id' => $workshop->id,
            'booking_date' => now()->addDay()->toDateString(),
            'booking_time' => '09:00',
            'status' => 'confirmed',
            'total_price' => 180000,
        ]);

        return compact('owner', 'customer', 'intruder', 'workshop', 'booking');
    }

    public function test_customer_and_workshop_owner_can_exchange_messages_and_trigger_notifications(): void
    {
        $data = $this->createBookingFixture();

        $this->actingAs($data['customer'])
            ->post('/booking/' . $data['booking']->id . '/messages', [
                'body' => 'Pak, kampas rem depan saya bunyi berdecit, sekalian dicek ya.',
            ])
            ->assertRedirect('/booking/' . $data['booking']->id . '/invoice#booking-messages');

        $this->assertDatabaseHas('booking_messages', [
            'booking_id' => $data['booking']->id,
            'user_id' => $data['customer']->id,
            'sender_role' => 'customer',
        ]);

        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $data['owner']->id,
            'type' => 'message',
        ]);

        $this->app['auth']->forgetGuards();

        $this->actingAs($data['owner'])
            ->post('/booking/' . $data['booking']->id . '/messages', [
                'body' => 'Siap Mas, nanti mekanik kami cek ketebalan kampas remnya dulu.',
            ])
            ->assertRedirect('/booking/' . $data['booking']->id . '/invoice#booking-messages');

        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $data['customer']->id,
            'type' => 'message',
        ]);

        $this->app['auth']->forgetGuards();

        $this->actingAs($data['customer'])
            ->get('/booking/' . $data['booking']->id . '/invoice')
            ->assertStatus(200)
            ->assertSee('Diskusi &amp; Tanya Mekanik', false)
            ->assertSee('kampas rem depan saya bunyi berdecit')
            ->assertSee('cek ketebalan kampas remnya dulu');
    }

    public function test_unrelated_user_cannot_post_to_booking_thread_and_empty_body_fails_validation(): void
    {
        $data = $this->createBookingFixture();

        $this->actingAs($data['intruder'])
            ->post('/booking/' . $data['booking']->id . '/messages', [
                'body' => 'Pesan nyasar',
            ])
            ->assertStatus(403);

        $this->app['auth']->forgetGuards();

        $this->actingAs($data['customer'])
            ->post('/booking/' . $data['booking']->id . '/messages', [
                'body' => '',
            ])
            ->assertSessionHasErrors('body');
    }
}
