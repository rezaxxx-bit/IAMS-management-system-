<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@iams.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
        
        User::create([
            'name' => 'Manager',
            'email' => 'manager@iams.com',
            'password' => Hash::make('password123'),
            'role' => 'manager',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
        
        User::create([
            'name' => 'Staff',
            'email' => 'staff@iams.com',
            'password' => Hash::make('password123'),
            'role' => 'staff',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
        
        // Generate additional users
        User::factory(10)->create();
    }
}