<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat akun admin (tidak duplikat)
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Lyra',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        // Buat akun user biasa (tidak duplikat)
        User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User Biasa',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ]
        );

        // Jalankan seeder kategori dan produk
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);
    }
}