<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'username' => 'admin1',
            'email' => 'admin@example.com',
            'password' => Hash::make('pw12345'),
            'role' => 'admin',
        ]);

        // Atasan
        User::create([
            'username' => 'atasan1',
            'email' => 'atasan@example.com',
            'password' => Hash::make('pw12345'),
            'role' => 'atasan',
        ]);

        // Karyawan
        User::create([
            'username' => 'karyawan1',
            'email' => 'karyawan@example.com',
            'password' => Hash::make('pw12345'),
            'role' => 'karyawan',
        ]);
    }
}
