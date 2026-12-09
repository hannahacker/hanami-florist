<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Akun petugas hanami florist (admin)
        User::create([
            'name'     => 'Admin Hanami Florist',
            'email'    => 'admin@hanami.test',
            'password' => 'password',   // otomatis di-hash oleh cast 'hashed' pada Model User
            'role'     => 'admin',
        ]);
 
        // Akun anggota hanami florist (user biasa)
        User::create([
            'name'     => 'Pembeli Hanami Florist',
            'email'    => 'user@hanami.test',
            'password' => 'password',
            'role'     => 'user',
        ]);
    }
}