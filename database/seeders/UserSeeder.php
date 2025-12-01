<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // ADMIN
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name'     => 'Admin',
                'role'     => 'admin',
                'password' => Hash::make('password'), // Ubah di produksi ya
            ]
        );

        // USER BIASA
        User::updateOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name'     => 'User',
                'role'     => 'user',
                'password' => Hash::make('password'),
            ]
        );
    }
}
