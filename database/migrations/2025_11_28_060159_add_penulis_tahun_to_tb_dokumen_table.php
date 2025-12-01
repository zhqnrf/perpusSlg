<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPenulisTahunToTbDokumenTable extends Migration
{
    public function up()
    {
        Schema::table('tb_dokumen', function (Blueprint $table) {
            $table->string('penulis')->nullable()->after('nama_dokumen');
            $table->string('tahun_terbit', 4)->nullable()->after('penulis');
        });
    }

    public function down()
    {
        Schema::table('tb_dokumen', function (Blueprint $table) {
            $table->dropColumn(['penulis', 'tahun_terbit']);
        });
    }
}
