<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Admin;
use App\Models\Posyandu;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Data Posyandu Dummy
        $posyandu = Posyandu::create([
            'nama_posyandu' => 'Posyandu Melati 01',
            'lokasi' => 'Balai RW 05',
            'rw' => '05'
        ]);

        // 2. Buat Akun KADER
        User::create([
            'name' => 'Ibu Siti (Kader)',
            'email' => 'kader@posyandu.com',
            'password' => Hash::make('password'), // Password: password
        ]);

        // 3. Buat Akun ADMIN KELURAHAN
        Admin::create([
            'name' => 'Pak Lurah',
            'username' => 'admin',
            'password' => Hash::make('password'), // Password: password
            'role' => 'admin_kelurahan',
        ]);
    }
}
