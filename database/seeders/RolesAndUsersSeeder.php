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
        // 1. Buat Data Franchisee Cabang (Jika diperlukan, pastikan Franchisee dibuat sebelum User)
        $franchisee = Franchisee::firstOrCreate(
            ['name' => 'Cabang Utama Jakarta'],
            ['location' => 'Jakarta Pusat', 'phone' => '08123456789']
        );

        // 2. Buat User Admin (role: 'admin')
        User::updateOrCreate(
            ['email' => 'admin@pisangtanduk.com'],
            [
                'role' => 'admin', // PERBAIKAN: Menggunakan kolom 'role' (string)
                'name' => 'Admin Franchisor',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // 3. Buat User Franchisee (role: 'franchisee')
        User::updateOrCreate(
            ['email' => 'cabang@pisangtanduk.com'],
            [
                'role' => 'franchisee', // PERBAIKAN: Menggunakan kolom 'role' (string)
                'franchisee_id' => $franchisee->id,
                'name' => 'Franchisee Cabang',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
    }
}