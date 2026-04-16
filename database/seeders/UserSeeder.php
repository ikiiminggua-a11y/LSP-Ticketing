<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus user yang ada untuk menghindari duplikasi
        User::where('email', 'admin@tiketpesawat.com')->delete();
        User::where('email', 'user@tiketpesawat.com')->delete();
        User::where('email', 'admin')->delete();
        User::where('email', 'user')->delete();

        // Buat user admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Buat user biasa
        User::create([
            'name' => 'User Biasa',
            'email' => 'user',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);
    }
}
