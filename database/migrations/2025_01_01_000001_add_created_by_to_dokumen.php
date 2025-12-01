<?php
// database/migrations/2025_01_01_000001_add_created_by_to_dokumen.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('tb_dokumen', function (Blueprint $table) {
            $table->unsignedBigInteger('created_by')->nullable()->after('user'); 
            // sesuaikan nama tabel + kolom 'user' dengan punyamu
        });
    }

    public function down()
    {
        Schema::table('tb_dokumen', function (Blueprint $table) {
            $table->dropColumn('created_by');
        });
    }
};
