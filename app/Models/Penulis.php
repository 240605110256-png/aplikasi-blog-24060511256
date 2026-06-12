<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Penulis extends Authenticatable
{
    protected $table = 'penulis';
    
    public $timestamps = false; 

    protected $fillable = [
        'nama_depan',
        'nama_belakang',
        'user_name',
        'password',
        'foto'
    ];

    // Relasi ke tabel artikel
    public function artikel()
    {
        return $this->hasMany(Artikel::class, 'penulis_id');
    }
}