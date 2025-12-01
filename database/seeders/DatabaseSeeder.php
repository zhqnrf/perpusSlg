<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            // AdminUserSeeder::class,
            JenisDokumenSeeder::class, 
                 UserSeeder::class,// Tambahkan data jenis dokumen
        ]);
    }
}