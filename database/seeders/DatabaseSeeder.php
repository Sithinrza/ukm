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
        // Membuat 1 akun Admin tunggal
        User::create([
            'name' => 'Admin UKM',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'), // Passwordnya: password123
        ]);
    }
}
