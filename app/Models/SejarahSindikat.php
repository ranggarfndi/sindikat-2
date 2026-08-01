<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SejarahSindikat extends Model
{
    // Menentukan nama tabel secara spesifik
    protected $table = 'sejarah_sindikat';
    
    protected $fillable = [
        'judul', 
        'konten_sejarah', 
        'foto_dokumentasi'
    ];
}