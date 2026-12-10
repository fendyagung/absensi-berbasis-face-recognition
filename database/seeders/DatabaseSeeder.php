<?php

namespace Database\Seeders;

use App\Models\CompanyLocation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Lokasi Kedai Kopi Cara Kita (Condongcatur, Sleman, Yogyakarta)
        CompanyLocation::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Kopi CaraKita (Carakita) Condongcatur',
                'address' => 'Jl. Cendrawasih No.193b, Sanggrahan, Condongcatur, Kec. Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55283',
                'latitude' => -7.74679150,
                'longitude' => 110.40146900,
                'radius_meters' => 100, // Radius 100 meter
                'work_start_time' => '08:00:00',
                'work_end_time' => '17:00:00',
            ]
        );

        // 2. Akun Owner
        User::updateOrCreate(
            ['email' => 'owner@carakita.com'],
            [
                'name' => 'Fransiskus Herdyan',
                'role' => 'owner',
                'phone_number' => '081234567890',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'fransiskus_herdyan@gmail.com'],
            [
                'name' => 'Fransiskus Herdyan',
                'role' => 'owner',
                'phone_number' => '081234567890',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ]
        );

        // 3. Akun Finance
        User::updateOrCreate(
            ['email' => 'finance@carakita.com'],
            [
                'name' => 'Finance Carakita',
                'role' => 'finance',
                'phone_number' => '081234567891',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ]
        );

        // 4. Akun Staff (Barista)
        User::updateOrCreate(
            ['email' => 'staff@carakita.com'],
            [
                'name' => 'Diva Cahya',
                'role' => 'staff',
                'phone_number' => '081234567892',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'divacahya@gmail.com'],
            [
                'name' => 'Diva Cahya',
                'role' => 'staff',
                'phone_number' => '081234567892',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ]
        );
    }
}
