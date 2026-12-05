<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiEndpointsTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_api_endpoints_return_expected_json_payloads(): void
    {
        $city = City::create(['name' => 'Surabaya']);
        $category = ServiceCategory::create(['name' => 'Tune Up']);
        $owner = User::create([
            'name' => 'Owner Surabaya',
            'email' => 'owner-sby@example.com',
            'password' => Hash::make('password123'),
            'role' => 'bengkel',
            'is_active' => true,
        ]);

        $workshop = Workshop::create([
            'user_id' => $owner->id,
            'city_id' => $city->id,
            'name' => 'Anwar Jaya Motor',
            'slug' => 'anwar-jaya-motor',
            'address' => 'Jl. Gubeng No. 5',
            'is_verified' => true,
            'is_active' => true,
        ]);

        Service::create([
            'workshop_id' => $workshop->id,
            'service_category_id' => $category->id,
            'name' => 'Tune Up Lengkap',
            'price' => 150000,
            'vehicle_type' => 'semua',
            'is_active' => true,
        ]);

        $this->getJson('/api/workshops')
            ->assertStatus(200)
            ->assertJsonFragment(['slug' => 'anwar-jaya-motor']);

        $this->getJson('/api/categories')
            ->assertStatus(200)
            ->assertJsonFragment(['name' => 'Tune Up']);

        $this->getJson('/api/stats')
            ->assertStatus(200)
            ->assertJsonStructure([
                'total_workshops',
                'total_customers',
                'completed_bookings',
                'avg_rating',
                'total_cities',
            ]);

        $this->postJson('/api/login', [
            'email' => 'nobody@example.com',
            'password' => 'wrongpass',
        ])->assertStatus(401);
    }
}
