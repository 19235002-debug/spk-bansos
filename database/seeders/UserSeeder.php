<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed User accounts (Admin RT & 25 Akun Warga).
     */
    public function run(): void
    {
        // 1. Admin RT User
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Pengurus RT (Admin SPK)',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // 2. 25 Warga User Accounts (sesuai WargaSeeder A01-A25)
        $wargaUsers = [
            ['name' => 'Suparno', 'email' => 'suparno@gmail.com'],
            ['name' => 'Sumarni', 'email' => 'sumarni@gmail.com'],
            ['name' => 'Maimunah', 'email' => 'maimunah@gmail.com'],
            ['name' => 'Rukmini', 'email' => 'rukmini@gmail.com'],
            ['name' => 'Bambang Sutrisno', 'email' => 'bambang@gmail.com'],
            ['name' => 'Siti Aminah', 'email' => 'sitiaminah@gmail.com'],
            ['name' => 'Dedi Kurniawan', 'email' => 'dedi@gmail.com'],
            ['name' => 'Sri Wahyuni', 'email' => 'sriwahyuni@gmail.com'],
            ['name' => 'Agus Santoso', 'email' => 'agussantoso@gmail.com'],
            ['name' => 'Wagiman', 'email' => 'wagiman@gmail.com'],
            ['name' => 'Tukiyem', 'email' => 'tukiyem@gmail.com'],
            ['name' => 'Sugeng Priyanto', 'email' => 'sugeng@gmail.com'],
            ['name' => 'Parto Suwito', 'email' => 'partosuwito@gmail.com'],
            ['name' => 'Wartini', 'email' => 'wartini@gmail.com'],
            ['name' => 'Joko Purwanto', 'email' => 'jokopurwanto@gmail.com'],
            ['name' => 'Ngatimin', 'email' => 'ngatimin@gmail.com'],
            ['name' => 'Darmi', 'email' => 'darmi@gmail.com'],
            ['name' => 'Suwandi', 'email' => 'suwandi@gmail.com'],
            ['name' => 'Endang Lestari', 'email' => 'endanglestari@gmail.com'],
            ['name' => 'Paijo', 'email' => 'paijo@gmail.com'],
            ['name' => 'Karsiman', 'email' => 'karsiman@gmail.com'],
            ['name' => 'Yatmi', 'email' => 'yatmi@gmail.com'],
            ['name' => 'Hartono', 'email' => 'hartono@gmail.com'],
            ['name' => 'Sutrisno Hadi', 'email' => 'sutrisnohadi@gmail.com'],
            ['name' => 'Gunawan', 'email' => 'gunawan@gmail.com'],
        ];

        foreach ($wargaUsers as $u) {
            User::firstOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => Hash::make('password'),
                    'role' => 'warga', // Role user warga
                ]
            );
        }
    }
}
