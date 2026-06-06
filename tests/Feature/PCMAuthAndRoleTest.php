<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PCMAuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed data needed
        \DB::table('system_settings')->insert([
            ['key' => 'system_name', 'value' => 'PCM Inventory System', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'system_logo', 'value' => '/images/logo-default.png', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'system_favicon', 'value' => '/favicon.ico', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'system_expiry_days', 'value' => '30', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'system_installed_at', 'value' => now()->toDateString(), 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function test_guest_is_redirected_from_dashboard(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::create([
            'name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@pcm.com',
            'password' => bcrypt('12345678'),
            'role' => 'super-admin',
            'status' => 'active',
        ]);

        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => '12345678',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::create([
            'name' => 'Inactive Cashier',
            'username' => 'cashier1',
            'password' => bcrypt('12345678'),
            'role' => 'cashier',
            'status' => 'inactive',
        ]);

        $response = $this->post('/login', [
            'username' => 'cashier1',
            'password' => '12345678',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }
}
