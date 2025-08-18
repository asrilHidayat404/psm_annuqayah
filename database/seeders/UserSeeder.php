<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // // Admin
        // User::create([
        //     'name' => 'Admin Paduan Suara',
        //     'email' => 'admin@ukmps.com',
        //     'password' => Hash::make('admin1234'),
        //     'no_whatsapp' => '081234567890',
        //     'role' => 'admin',
        //     'status_aktif' => true,
        // ]);

        // // Anggota/User biasa
        // User::create([
        //     'name' => 'Anggota Pertama',
        //     'email' => 'anggota1@ukmps.com',
        //     'password' => Hash::make('anggota1234'),
        //     'no_whatsapp' => '089876543210',
        //     'role' => 'anggota',
        //     'status_aktif' => true,
        // ]);

        User::create([
            'name' => 'Person 1',
            'email' => 'person@ukmps.com',
            'password' => Hash::make('password'),
            'no_whatsapp' => '081249356051',
            'role' => 'anggota',
            'status_aktif' => true,
        ]);

        // Tambahan data anggota (opsional)
        // User::factory()->count(5)->create([
        //     'role' => 'anggota',
        // ]);
    }
}
