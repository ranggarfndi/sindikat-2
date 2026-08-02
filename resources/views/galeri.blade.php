<x-layout>

    @push('styles')
        <!-- GLightbox CSS (fitur zoom gambar) -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
        <style>
            /* Selaraskan skin GLightbox dengan tema gelap situs */
            .glightbox-clean .gclose, .glightbox-clean .gnext, .glightbox-clean .gprev{
                background-color: rgba(2,2,8,0.85);
                border: 1px solid rgba(0,243,255,0.2);
            }
            .gdesc-inner{ background: #050511 !important; }
            .gdesc-title{ color:#fff !important; font-family:'Chakra Petch', sans-serif; text-transform:uppercase; letter-spacing:.05em; }
            .gdesc-description{ color:#9ca3af !important; font-family:'Space Mono', monospace; font-size:.8rem; }
            .goverlay{ background: rgba(2,2,8,0.92) !important; }
        </style>
    @endpush

    <div class="text-center mb-14" data-reveal>
        <div class="inline-block mb-4 font-mono text-[10px] tracking-[0.3em] text-neon-penerangan border border-neon-penerangan/30 px-3 py-1 bg-neon-penerangan/10">
            ARSIP VISUAL TERKLASIFIKASI
        </div>
        <h1 class="text-4xl md:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-neon-penerangan to-neon-siber uppercase tracking-widest">
            Galeri Dokumentasi
        </h1>
        <p class="font-mono text-xs text-gray-500 mt-3 uppercase tracking-widest">> Kumpulan Aset Visual & Dokumentasi Kegiatan</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

        @forelse($galeris as $item)
            <!-- Memeriksa apakah data gambar adalah array (multiple upload) -->
            @if(is_array($item->gambar))
                
                @foreach($item->gambar as $path)
                    <div data-reveal style="animation-delay:{{ ($loop->parent->index % 6) * .08 }}s" data-tilt
                         class="tilt-card group relative p-[1px] bg-gradient-to-br from-white/10 to-transparent hover:from-neon-penerangan transition-all duration-500 rounded-lg overflow-hidden">
                        <div class="bg-[#050511]/90 backdrop-blur-md h-full relative">

                            <!-- Bingkai gambar + lightbox trigger -->
                            <a href="{{ asset('storage/' . $path) }}"
                               class="glightbox block relative h-64 overflow-hidden border-b border-white/10"
                               data-description="{{ $item->deskripsi }}"
                               data-gallery="dokumentasi">

                                <!-- Overlay scanline saat hover -->
                                <div class="absolute inset-0 bg-gradient-to-b from-transparent via-white/20 to-transparent opacity-0 group-hover:animate-scan z-20 pointer-events-none"></div>

                                <!-- Path memanggil $path dari array, bukan $item->gambar -->
                                <img src="{{ asset('storage/' . $path) }}" alt="Dokumentasi Siber"
                                     class="w-full h-full object-cover grayscale-[40%] group-hover:grayscale-0 group-hover:scale-110 transition-all duration-700 cursor-zoom-in">

                                <!-- Ikon zoom saat hover -->
                                <div class="absolute inset-0 flex items-center justify-center bg-black/0 group-hover:bg-black/30 transition-colors duration-500 z-10">
                                    <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 scale-75 group-hover:scale-100 transition-all duration-300 drop-shadow-[0_0_8px_rgba(0,0,0,0.8)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zM11 8v6M8 11h6"></path>
                                    </svg>
                                </div>

                                <div class="absolute top-2 right-2 font-mono text-[9px] bg-black/80 backdrop-blur text-neon-penerangan px-2 py-1 border border-neon-penerangan/30 z-30">
                                    IMG.{{ str_pad($loop->iteration, 3, '0', STR_PAD_LEFT) }}
                                </div>
                            </a>

                            <!-- Deskripsi (Judul sudah dihilangkan) -->
                            @if($item->deskripsi)
                                <div class="p-5">
                                    <p class="text-xs text-gray-400 font-light leading-relaxed">{{ Str::limit($item->deskripsi, 60) }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            
            @endif
        @empty
            <div class="col-span-full text-center py-24 font-mono text-xs text-gray-600 tracking-widest uppercase" data-reveal>
                [ ARSIP KOSONG: BELUM ADA DOKUMENTASI GAMBAR ]
            </div>
        @endforelse

    </div>

    @push('scripts')
        <!-- GLightbox JS -->
        <script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>
        <script>
            const lightbox = GLightbox({
                selector: '.glightbox',
                touchNavigation: true,
                loop: true,
                zoomable: true
            });
        </script>
    @endpush
</x-layout>