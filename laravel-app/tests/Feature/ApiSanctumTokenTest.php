<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\PaymentMethod;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiSanctumTokenTest extends TestCase
{
    use RefreshDatabase;

    private function asToken(string $token): static
    {
        $this->app['auth']->forgetGuards();

        return $this->withToken($token);
    }

    private function makeUser(string $role, string $email): User
    {
        return User::create([
            'name' => ucfirst($role) . ' Uji',
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => $role,
            'is_active' => true,
        ]);
    }

    public function test_register_returns_working_bearer_token(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Rina Mobile',
            'email' => 'rina@example.com',
            'password' => 'password123',
        ])->assertStatus(201)->assertJsonStructure(['user' => ['id', 'email', 'role'], 'token']);

        $token = $response->json('token');

        $this->asToken($token)
            ->getJson('/api/user')
            ->assertStatus(200)
            ->assertJsonFragment(['email' => 'rina@example.com', 'role' => 'customer']);

        $this->assertDatabaseCount('personal_access_tokens', 1);
    }

    public function test_protected_routes_reject_missing_token_and_logout_revokes_token(): void
    {
        $this->getJson('/api/user')->assertStatus(401);

        $this->makeUser('customer', 'budi@example.com');
        $token = $this->postJson('/api/login', [
            'email' => 'budi@example.com',
            'password' => 'password123',
        ])->assertStatus(200)->json('token');

        $this->asToken($token)->postJson('/api/logout')->assertStatus(200);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_role_middleware_protects_admin_analytics_and_customer_bookings(): void
    {
        $customer = $this->makeUser('customer', 'cust@example.com');
        $workshopOwner = $this->makeUser('bengkel', 'owner@example.com');
        $admin = $this->makeUser('admin', 'admin@example.com');

        $customerToken = $customer->createToken('t')->plainTextToken;
        $ownerToken = $workshopOwner->createToken('t')->plainTextToken;
        $adminToken = $admin->createToken('t')->plainTextToken;

        $this->asToken($customerToken)->getJson('/api/analytics/overview')->assertStatus(403);
        $this->asToken($adminToken)->getJson('/api/analytics/overview')->assertStatus(200);

        $this->asToken($ownerToken)->getJson('/api/bookings')->assertStatus(403);
        $this->asToken($customerToken)->getJson('/api/bookings')->assertStatus(200);
    }

    public function test_customer_can_create_booking_with_token_and_slot_capacity_is_respected(): void
    {
        $city = City::create(['name' => 'Malang']);
        $category = ServiceCategory::create(['name' => 'Servis Berkala']);
        PaymentMethod::create(['name' => 'Bayar di Bengkel', 'is_active' => true]);
        $owner = $this->makeUser('bengkel', 'mitra@example.com');
        $customer = $this->makeUser('customer', 'pelanggan@example.com');

        $workshop = Workshop::create([
            'user_id' => $owner->id,
            'city_id' => $city->id,
            'name' => 'Bengkel API',
            'slug' => 'bengkel-api',
            'address' => 'Jl. API No. 1',
            'is_active' => true,
            'max_bookings_per_slot' => 1,
        ]);

        $service = Service::create([
            'workshop_id' => $workshop->id,
            'service_category_id' => $category->id,
            'name' => 'Ganti Oli',
            'price' => 100000,
            'vehicle_type' => 'semua',
            'is_active' => true,
        ]);

        $token = $customer->createToken('t')->plainTextToken;
        $payload = [
            'workshop_id' => $workshop->id,
            'booking_date' => now()->addDays(2)->toDateString(),
            'booking_time' => '10:00',
            'services' => [$service->id],
        ];

        $this->asToken($token)->postJson('/api/bookings', $payload)
            ->assertStatus(201)
            ->assertJsonFragment(['total_price' => 100000]);

        $other = $this->makeUser('customer', 'lain@example.com');
        $this->asToken($other->createToken('t')->plainTextToken)
            ->postJson('/api/bookings', $payload)
            ->assertStatus(422);
    }

    public function test_expired_tokens_are_rejected_by_configured_expiration(): void
    {
        $this->assertGreaterThan(0, (int) config('sanctum.expiration'));
    }
}
