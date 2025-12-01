<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInitialTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Tetap menggunakan tabel users default Laravel untuk admin login
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        // Tabel untuk Jenis Dokumen (sesuai tb_jenis)
        Schema::create('tb_jenis', function (Blueprint $table) {
            $table->integer('noid_jenisdoc')->autoIncrement();
            $table->string('nama_jenis', 255)->nullable();
        });

        // Tabel untuk Dokumen (sesuai tb_dokumen)
        Schema::create('tb_dokumen', function (Blueprint $table) {
            $table->integer('noid_dokumen')->autoIncrement();
            $table->text('nama_dokumen')->nullable();
            // Kolom 'jenis' adalah foreign key ke tb_jenis.noid_jenisdoc
            $table->integer('jenis')->nullable(); 
            $table->text('deskripsi')->nullable();
            $table->text('file')->nullable(); // Path file di storage
            $table->string('user', 255)->nullable();
            $table->dateTime('tgl_upd')->nullable();

            // Foreign Key Constraint
            $table->foreign('jenis')
                  ->references('noid_jenisdoc')
                  ->on('tb_jenis')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tb_dokumen');
        Schema::dropIfExists('tb_jenis');
        Schema::dropIfExists('users');
    }
}