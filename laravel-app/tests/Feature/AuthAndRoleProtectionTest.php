<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRoleProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_protected_routes(): void
    {
        foreach (['/dashboard', '/admin', '/workshop', '/customer', '/profile'] as $path) {
            $this->get($path)->assertRedirect('/login');
        }
    }

    public function test_customer_can_login_with_valid_credentials_and_fails_with_wrong_password(): void
    {
        $user = User::create([
            'name' => 'Budi Pelanggan',
            'email' => 'budi@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        $this->post('/login', [
            'email' => 'budi@example.com',
            'password' => 'salah-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post('/login', [
            'email' => 'budi@example.com',
            'password' => 'password123',
        ])->assertRedirect('/customer');

        $this->assertAuthenticatedAs($user);
    }

    public function test_inactive_user_cannot_access_role_protected_dashboard(): void
    {
        $inactive = User::create([
            'name' => 'Akun Nonaktif',
            'email' => 'nonaktif@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => false,
        ]);

        $this->actingAs($inactive)
            ->get('/customer')
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_role_middleware_enforces_admin_workshop_and_customer_boundaries(): void
    {
        $customer = User::create([
            'name' => 'Customer Biasa',
            'email' => 'cust@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        $workshopOwner = User::create([
            'name' => 'Pemilik Bengkel',
            'email' => 'bengkel@example.com',
            'password' => Hash::make('password123'),
            'role' => 'bengkel',
            'is_active' => true,
        ]);

        $admin = User::create([
            'name' => 'Admin OtoGap',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($customer)->get('/admin')->assertStatus(403);
        $this->actingAs($customer)->get('/workshop')->assertStatus(403);
        $this->actingAs($workshopOwner)->get('/admin')->assertStatus(403);
        $this->actingAs($admin)->get('/admin')->assertStatus(200);
    }
}
