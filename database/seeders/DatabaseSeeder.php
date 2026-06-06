<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Super Admin
        \App\Models\User::create([
            'name' => 'PCM Super Admin',
            'username' => 'admin',
            'email' => 'admin@pcm.com',
            'password' => bcrypt('12345678'),
            'role' => 'super-admin',
            'status' => 'active',
        ]);

        // Seed initial system settings
        \DB::table('system_settings')->insert([
            ['key' => 'system_name', 'value' => 'PCM Inventory System', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'system_logo', 'value' => '/images/logo-default.png', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'system_favicon', 'value' => '/favicon.ico', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'system_expiry_days', 'value' => '30', 'created_at' => now(), 'updated_at' => now()], // default 30 days countdown from installation
            ['key' => 'system_installed_at', 'value' => now()->toDateString(), 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
