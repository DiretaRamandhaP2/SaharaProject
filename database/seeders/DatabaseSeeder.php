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
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        User::create([
            'full_name' => 'Admin User',
            'identification_number' => '1234567890',
            'date_of_birth' => '1990-01-01',
            'address' => '123 Main St, Anytown, USA',
            'email' => 'admin@example.com',
            'password' => bcrypt('Admin_1234'),
        ]);
    }
}
