<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    // Menentukan nama tabel secara spesifik agar Laravel tidak mencari tabel 'anggotas'
    protected $table = 'anggota';
    
    // Kolom-kolom yang diizinkan untuk diisi data (Mass Assignment)
    protected $fillable = [
        'nama_lengkap', 
        'nomor_induk', 
        'foto_profil', 
        'keahlian', 
        'jabatan', 
        'peran_website'
    ];
}