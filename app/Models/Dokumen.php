<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    use HasFactory;

    protected $table = 'tb_dokumen';
    protected $primaryKey = 'noid_dokumen';
    public $timestamps = false; 

  protected $fillable = [
    'nama_dokumen',
    'penulis',
    'tahun_terbit',
    'file',
    'deskripsi',
    'jenis',
    'user',
    'tgl_upd',
    'user_id', 
];

 public function uploader()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function jenisRelasi()
    {
        return $this->belongsTo(JenisDokumen::class, 'jenis', 'noid_jenisdoc');
    }

    // Helper untuk mengecek apakah dokumen adalah PDF
    public function isPdf()
    {
        if (!$this->file) return false;
        return strtolower(pathinfo($this->file, PATHINFO_EXTENSION)) === 'pdf';
    }
}