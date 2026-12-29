<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

// use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Petugas
        User::updateOrCreate(
            ['email' => 'petugas@perpus.test'],
            [
                'name' => 'Petugas Perpustakaan',
                'username' => 'petugas',
                'password' => Hash::make('password'),
                'role' => 'petugas',
                'email_verified_at' => now(),
            ]
        );

        // Tambah 10 member baru setiap seeding
        for ($i = 0; $i < 10; $i++) {
            $name = fake()->name();
            $words = explode(' ', strtolower($name));

            $base = preg_replace(
                '/[^a-z0-9]/',
                '',
                $words[0].end($words)
            );

            $base = substr($base, 0, 26);

            do {
                $username = $base.fake()->numberBetween(10, 9999);
            } while (User::where('username', $username)->exists());

            User::create([
                'name' => $name,
                'username' => $username,
                'email' => fake()->unique()->safeEmail(),
                'password' => Hash::make('password'),
                'role' => 'member',
                'email_verified_at' => now(),
            ]);
        }
    }
}
