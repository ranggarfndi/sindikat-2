<?php

use Illuminate\Support\Facades\Route;
use App\Models\Anggota;
use App\Models\SejarahSindikat;
use App\Models\BeritaKegiatan;
use App\Models\Galeri;
use App\Http\Controllers\GaleriController;

// Halaman Home
Route::get('/', function () {
    $anggota = Anggota::all();
    $sejarah = SejarahSindikat::first(); 
    
    // Ambil 3 berita terbaru yang statusnya Published
    $beritaTerbaru = BeritaKegiatan::where('status', 'Published')
                        ->orderBy('tanggal_kegiatan', 'desc')
                        ->take(3)
                        ->get();

    // Ambil 4 foto galeri terbaru untuk pratinjau di halaman utama
    $galeriTerbaru = Galeri::latest()->take(4)->get();

    return view('welcome', compact('anggota', 'sejarah', 'beritaTerbaru', 'galeriTerbaru'));
});

// Halaman Profil & Pejabat
Route::get('/profil', function () {
    $pejabat = Anggota::whereIn('jabatan', ['Ketua', 'Wakil Ketua', 'Sekretaris', 'Bendahara'])->get();
    $anggotaBiasa = Anggota::whereNotIn('jabatan', ['Ketua', 'Wakil Ketua', 'Sekretaris', 'Bendahara'])->get();
    return view('profil', compact('pejabat', 'anggotaBiasa'));
});

// Halaman Sejarah
Route::get('/sejarah', function () {
    $sejarah = SejarahSindikat::first(); 
    return view('sejarah', compact('sejarah'));
});

// Halaman Daftar Berita
Route::get('/berita', function () {
    $berita = BeritaKegiatan::where('status', 'Published')
                ->orderBy('tanggal_kegiatan', 'desc')
                ->get();
    return view('berita', compact('berita'));
});

// Halaman Detail Berita
Route::get('/berita/{slug}', function ($slug) {
    $berita = BeritaKegiatan::where('slug', $slug)->firstOrFail();
    return view('berita-detail', compact('berita'));
});

Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');


Route::get('/thp1', function () {
    return view('components.thp1');
})->name('thp1');

Route::get('/thp2', function () {
    return view('layouts.thp2.thp2');
})->name('thp2');

Route::get('/7f3b91d2c8e4a6', function () {
    return response()->json([
        'flag' => 'yaudaIyaIniFlagSindikat2'
    ]);
});