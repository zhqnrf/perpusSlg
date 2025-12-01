<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisDokumen extends Model
{
    use HasFactory;

    protected $table = 'tb_jenis';
    protected $primaryKey = 'noid_jenisdoc';
    public $timestamps = false; 

    protected $fillable = [
        'nama_jenis',
    ];

    public function dokumen()
    {
        return $this->hasMany(Dokumen::class, 'jenis', 'noid_jenisdoc');
    }
}