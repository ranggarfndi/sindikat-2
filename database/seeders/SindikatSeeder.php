<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Anggota;
use App\Models\SejarahSindikat;
use App\Models\BeritaKegiatan;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class SindikatSeeder extends Seeder
{
    /**
     * Fungsi ajaib untuk menciptakan gambar vektor (SVG) murni lewat kode.
     * 100% lokal, tanpa perlu akses internet!
     */
    private function buatGambarSVG($folder, $namaFile, $teksUtama, $warnaNeonHex)
    {
        Storage::disk('public')->makeDirectory($folder);
        
        $svg = '<?xml version="1.0" encoding="UTF-8"?>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="100%" height="100%">
                    <!-- Background Gelap -->
                    <rect width="100%" height="100%" fill="#050511"/>
                    
                    <!-- Garis Frame Taktis -->
                    <rect x="20" y="20" width="760" height="560" fill="none" stroke="#'.$warnaNeonHex.'" stroke-width="2" stroke-dasharray="10 5" opacity="0.3"/>
                    
                    <!-- Teks Tengah -->
                    <text x="50%" y="50%" font-family="monospace" font-size="60" font-weight="bold" fill="#'.$warnaNeonHex.'" dominant-baseline="middle" text-anchor="middle" letter-spacing="5">
                        '.$teksUtama.'
                    </text>
                    
                    <!-- Efek Scanline Mini -->
                    <line x1="0" y1="580" x2="800" y2="580" stroke="#'.$warnaNeonHex.'" stroke-width="4" opacity="0.5"/>
                </svg>';
                
        $path = $folder . '/' . $namaFile;
        Storage::disk('public')->put($path, $svg);
        
        return $path;
    }

    public function run(): void
    {
        // ==========================================
        // 1. SEEDER ANGGOTA (TANPA GAMBAR)
        // ==========================================
        $anggota = [
            ['nama_lengkap' => '039 - MARFIN PRATANA GINTING', 'jabatan' => 'Operator', 'keahlian' => 'SIBER', 'peran_website' => 'Spesialis Penetrasi Jaringan dan Keamanan Siber.'],
            ['nama_lengkap' => '040 - SATRIA ZIKRI', 'jabatan' => 'Operator', 'keahlian' => 'SIBER', 'peran_website' => 'Analisa Data dan Pemantauan Ancaman Aktif.'],
            ['nama_lengkap' => '041 - HIQMA RIANG ANANTIMAR', 'jabatan' => 'Operator', 'keahlian' => 'SIBER', 'peran_website' => 'Pengamanan Enkripsi dan Komunikasi Taktis.'],
            ['nama_lengkap' => '042 - DANNY MAULANA', 'jabatan' => 'Operator', 'keahlian' => 'SIBER', 'peran_website' => 'Rekayasa Perangkat Lunak dan Jaringan.'],
            ['nama_lengkap' => '043 - RANGGA RAFANDI', 'jabatan' => 'Ketua Sindikat', 'keahlian' => 'SIBER', 'peran_website' => 'Pembuatan Website Sindikat 2 dan Komando Pusat.'],
            ['nama_lengkap' => '005 - PAULUS PASKAL ADITIA SINAGA', 'jabatan' => 'Fotografer/Editor', 'keahlian' => 'PENERANGAN', 'peran_website' => 'Dokumentasi Visual dan Pengolahan Media.'],
            ['nama_lengkap' => '006 - NAUFAL IZDIHAR', 'jabatan' => 'Fotografer/Editor', 'keahlian' => 'PENERANGAN', 'peran_website' => 'Produksi Aset 3D dan Pengarahan Visual.'],
            ['nama_lengkap' => '007 - MUHAMMAD SYAHRUL ROMADHON', 'jabatan' => 'Operator Publikasi', 'keahlian' => 'PENERANGAN', 'peran_website' => 'Publikasi Digital dan Manajemen Konten.'],
            ['nama_lengkap' => '008 - ILHAM FATHUR HAKIM', 'jabatan' => 'Desainer Grafis', 'keahlian' => 'PENERANGAN', 'peran_website' => 'Pembuatan Aset Grafis Taktis dan UI/UX.'],
            ['nama_lengkap' => '070 - ARDIANSYAH RAZAN MAULANA', 'jabatan' => 'Teknisi Data', 'keahlian' => 'INFOHLATA', 'peran_website' => 'Pemeliharaan Server dan Basis Data Operasional.'],
            ['nama_lengkap' => '071 - ALAN NICHOLAS PUTRA RINALDI', 'jabatan' => 'Administrator Jaringan', 'keahlian' => 'INFOHLATA', 'peran_website' => 'Manajemen Infrastruktur dan Arsitektur Jaringan.'],
        ];

        foreach ($anggota as $data) {
            // Kita hilangkan pemanggilan fungsi buatGambarSVG di sini.
            // Kolom foto_profil akan secara otomatis terisi NULL / kosong.
            Anggota::create($data);
        }

        // ==========================================
        // 2. SEEDER SEJARAH (TETAP MENGGUNAKAN GAMBAR)
        // ==========================================
        $pathSejarah = $this->buatGambarSVG('sejarah', 'cover-sejarah-' . time() . '.svg', 'ARSIP SEJARAH', '39ff14');

        SejarahSindikat::create([
            'judul' => 'Inisiasi Protokol SINDIKAT 2',
            'foto_dokumentasi' => $pathSejarah,
            'konten_sejarah' => '
                <p>SINDIKAT 2 dibentuk sebagai respons atas kebutuhan mendesak akan integrasi data, keamanan siber, dan taktik penerangan yang modern dalam operasi militer kontemporer.</p>
                <ul>
                    <li><strong>Fase 1:</strong> Konsolidasi personel dari berbagai kecabangan strategis.</li>
                    <li><strong>Fase 2:</strong> Pembangunan infrastruktur server lokal dan penggelaran <em>Command Center</em>.</li>
                    <li><strong>Fase 3:</strong> Operasional penuh untuk mendukung publikasi, enkripsi, dan visualisasi data taktis.</li>
                </ul>
            ',
        ]);

        // ==========================================
        // 3. SEEDER BERITA (TETAP MENGGUNAKAN GAMBAR)
        // ==========================================
        $berita = [
            [
                'judul_berita' => 'PAPARAN RENCANA GARIS BESAR GARLAT BERGANDA',
                'konten' => '<p>Presentasi strategis dan sinkronisasi data antar unit untuk persiapan Geladi Lapangan (Garlat) Berganda.</p>',
                'tanggal_kegiatan' => '2026-07-15',
            ],
            [
                'judul_berita' => 'ACARA TRADISI KORP LEPAS SAMBUT PERSONEL',
                'konten' => '<p>Dokumentasi resmi serah terima jabatan dan tradisi pelepasan personel inti.</p>',
                'tanggal_kegiatan' => '2026-07-20',
            ],
            [
                'judul_berita' => 'Modul Pelatihan: The Gateway of Honor',
                'konten' => '<p>Uji coba render modul simulasi 3D tahap pertama. Modul ini dirancang untuk melatih kedisiplinan rekrutmen baru.</p>',
                'tanggal_kegiatan' => '2026-07-25',
            ],
        ];

        foreach ($berita as $index => $item) {
            $item['slug'] = Str::slug($item['judul_berita']);
            $item['status'] = 'Published';
            
            $teksCover = "LOG 0" . ($index + 1);
            $item['gambar_cover'] = $this->buatGambarSVG('berita_cover', 'cover-berita-' . $index . '-' . time() . '.svg', $teksCover, '00f3ff');
            
            BeritaKegiatan::create($item);
        }
    }
}