<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Test user credentials (development only):
     * - Email: test@example.com
     * - Password: password
     *
     * This test user is ONLY created in local/development environments.
     * Production environments will not have this test user.
     */
    public function run(): void
    {
        // Only seed test user in non-production environments
        if (app()->environment('local', 'testing')) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]);
        }

        // Additional test users can be added below:
        // User::factory(10)->create();
    }
}
