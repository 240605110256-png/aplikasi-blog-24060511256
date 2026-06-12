<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    protected $table = 'artikel';
    
    public $timestamps = false;

    protected $fillable = [
        'judul',
        'isi',
        'id_penulis',
        'id_kategori',
        'gambar',
        'hari_tanggal'
    ];

    // Relasi ke tabel KategoriArtikel
    public function kategori()
    {
        return $this->belongsTo(KategoriArtikel::class, 'id_kategori');
    }

    // Relasi ke tabel Penulis
    public function penulis()
    {
        return $this->belongsTo(Penulis::class, 'id_penulis');
    }
}