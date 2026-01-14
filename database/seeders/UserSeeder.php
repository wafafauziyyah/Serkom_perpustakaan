<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun STAFF (Untuk Login Admin)
        // Password default: 'password'
        DB::table('users')->insert([
            [
                
                'nama_lengkap' => 'Administrator',
                'email' => 'admin@mylibrary.id',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'photo' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Pustakawan Budi',
                'email' => 'staff@mylibrary.id',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'photo' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 2. Akun ANGGOTA (Peminjam - Nama Indonesia)
        // Password default: 'password'
        $anggota = [
            ['Aris Setiawan', 'aris.setiawan@email.com'],
            ['Siti Aminah', 'siti.aminah@email.com'],
            ['Budi Santoso', 'budi.santoso@email.com'],
            ['Dewi Sartika', 'dewi.sartika@email.com'],
            ['Rudi Hartono', 'rudi.hartono@email.com'],
            ['Ratna Sari', 'ratna.sari@email.com'],
            ['Eko Prasetyo', 'eko.prasetyo@email.com'],
            ['Nurul Hidayah', 'nurul.hidayah@email.com'],
            ['Agus Salim', 'agus.salim@email.com'],
            ['Linda Wijaya', 'linda.wijaya@email.com'],
        ];

        foreach ($anggota as $orang) {
            DB::table('users')->insert([
                'nama_lengkap' => $orang[0],
                'email' => $orang[1],
                'password' => Hash::make('password'),
                'role' => 'anggota',
                'photo' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
