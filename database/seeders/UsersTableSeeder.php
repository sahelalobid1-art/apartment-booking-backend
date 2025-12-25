<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::create([
            'phone' => '0999000001',
            'user_type' => 'admin',
            'first_name' => 'Admin',
            'last_name' => 'User',
            'birth_date' => '1990-01-01',
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
            'status' => 'approved',
        ]);

        // Owner
        User::create([
            'phone' => '0999000002',
            'user_type' => 'owner',
            'first_name' => 'Owner',
            'last_name' => 'User',
            'birth_date' => '1985-05-15',
            'email' => 'owner@example.com',
            'password' => bcrypt('password123'),
            'status' => 'approved',
        ]);

        // Tenant
        User::create([
            'phone' => '0999000003',
            'user_type' => 'tenant',
            'first_name' => 'Tenant',
            'last_name' => 'User',
            'birth_date' => '1995-07-20',
            'email' => 'tenant@example.com',
            'password' => bcrypt('password123'),
            'status' => 'approved',
        ]);
    }
}
