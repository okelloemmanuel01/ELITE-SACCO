<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.test',
            'phone' => '0700000000',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // Create Member User
        User::create([
            'name' => 'Test Member',
            'email' => 'member@test.test',
            'phone' => '0701234567',
            'password' => Hash::make('password'),
            'role' => 'member',
            'status' => 'inactive',
        ]);

        // Create additional test members
        User::factory(3)->create([
            'role' => 'member',
            'status' => 'inactive',
        ]);
    }
}

