<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BeritaKegiatan extends Model
{
    // Menentukan nama tabel secara spesifik
    protected $table = 'berita_kegiatan';
    
    protected $fillable = [
        'judul_berita', 
        'slug', 
        'gambar_cover', 
        'konten', 
        'tanggal_kegiatan', 
        'status'
    ];
}