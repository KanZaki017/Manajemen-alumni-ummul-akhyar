<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'nama' => 'Dhea Amanda Januareta',
            'username' => '22183207032',
            'password' => \Illuminate\Support\Facades\Hash::make('207032'),
            'role' => 'super_admin',
            'jabatan' => 'Pembuat Sistem',
        ]);

        User::create([
            'nama' => 'Budi Santoso',
            'username' => '2233445566',
            'password' => \Illuminate\Support\Facades\Hash::make('445566'),
            'role' => 'alumni',
        ]);

        \App\Models\Alumni::create([
            'nama' => 'Budi Santoso',
            'jenis_kelamin' => 'Laki-laki',
            'angkatan' => '2022/2023',
        ]);

        \App\Models\Alumni::create([
            'nama' => 'Siti Aminah',
            'jenis_kelamin' => 'Perempuan',
            'angkatan' => '2023/2024',
        ]);

        \App\Models\Alumni::create([
            'nama' => 'Ahmad Fauzi',
            'jenis_kelamin' => 'Laki-laki',
            'angkatan' => '2021/2022',
        ]);
    }
}
