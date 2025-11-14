<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Menghapus user yang sudah ada untuk menghindari duplikasi saat seeding ulang
        User::where('email', 'admin@example.com')->delete();

        // Buat satu user admin dengan role 'admin'
        User::create([
            'name' => 'Admin User',
            'email' => 'superadmin@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('superadmin@gmail.com'), // Pastikan menggunakan Hash::make() untuk enkripsi
            'remember_token' => Str::random(10),
            'role' => 'admin',
        ]);
    }
}
