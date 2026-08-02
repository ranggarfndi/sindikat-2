<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function index()
    {
        // Mengambil semua data galeri dari database, diurutkan dari yang paling baru diupload (latest)
        $galeris = Galeri::latest()->get();

        // Memanggil file view 'galeri.blade.php' dan mengirimkan data '$galeris' ke dalamnya
        return view('galeri', compact('galeris'));
    }
}