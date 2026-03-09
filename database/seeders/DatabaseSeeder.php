<?php

namespace Database\Seeders;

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
        // Buat Admin Default
        User::create([
            'name' => 'Administrator Bank Sampah',
            'email' => 'admin@banksampah.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Buat Warga Contoh
        User::create([
            'name' => 'Yusep',
            'email' => 'yusep@gmail.com',
            'password' => Hash::make('yusep123'),
            'role' => 'warga',
        ]);
    }
}
