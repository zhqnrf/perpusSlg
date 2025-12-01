<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $admin = User::where('email', 'admin@rsudslg.com')->first();

        if (!$admin) {
            User::create([
                'name'     => 'Admin RSUD SLG',
                'email'    => 'admin@rsudslg.com',
                'password' => Hash::make('admin123'),
            ]);
        }
    }
}