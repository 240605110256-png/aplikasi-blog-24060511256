<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriArtikel extends Model
{
    // Merujuk ke tabel kategori_artikel di database
    protected $table = 'kategori_artikel';
    
    // Matikan timestamps jika tabelmu tidak punya kolom created_at & updated_at
    public $timestamps = false; 

    protected $fillable = [
        'nama_kategori'
    ];

    // Relasi ke tabel artikel
    public function artikel()
    {
        return $this->hasMany(Artikel::class, 'id_kategori');
    }
}