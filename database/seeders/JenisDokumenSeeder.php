<?php

namespace Database\Seeders;

use App\Models\JenisDokumen;
use Illuminate\Database\Seeder;

class JenisDokumenSeeder extends Seeder
{
    public function run()
    {
        $jenis = [
            ['nama_jenis' => 'Panduan'],
            ['nama_jenis' => 'SPO'],
            ['nama_jenis' => 'Materi'],
            ['nama_jenis' => 'Lainnya'],
        ];

        foreach ($jenis as $item) {
            JenisDokumen::firstOrCreate($item);
        }
    }
}