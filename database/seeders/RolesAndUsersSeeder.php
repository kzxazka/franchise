<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Franchisee;

class RolesAndUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat Data Franchisee Cabang
        $franchisee = Franchisee::create([
            'name' => 'Cabang Utama Jakarta',
            'location' => 'Jakarta Pusat',
            'phone' => '08123456789',
        ]);

        // 2. Buat User Admin (role_id = 1)
        User::create([
            'role_id' => 1, // Admin
            'name' => 'Admin Franchisor',
            'email' => 'admin@pisangtanduk.com',
            'password' => Hash::make('password'), // password
            'email_verified_at' => now(),
        ]);

        // 3. Buat User Franchisee (role_id = 2)
        User::create([
            'role_id' => 2, // Franchisee
            'franchisee_id' => $franchisee->id,
            'name' => 'Franchisee Cabang',
            'email' => 'cabang@pisangtanduk.com',
            'password' => Hash::make('password'), // password
            'email_verified_at' => now(),
        ]);
    }
}