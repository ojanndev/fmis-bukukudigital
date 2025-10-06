<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessProfile;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a demo user
        $user = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'password' => bcrypt('password123'), // Demo password
        ]);

        // Create a business profile for the demo user
        BusinessProfile::create([
            'user_id' => $user->id,
            'business_name' => 'Warung Demo Jaya',
            'business_type' => 'Retail',
            'business_description' => 'Demo business for showcasing BukuKu Digital features',
            'business_address' => 'Jl. Demo No. 123, Jakarta',
            'personal_finance_account' => 'BCA - 1234567890',
            'business_finance_account' => 'BCA - 0987654321',
            'is_separated' => true,
            'setup_completed_at' => now(),
        ]);

        // Create additional sample users if needed
        User::factory(5)->create();
    }
}
