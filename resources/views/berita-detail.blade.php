<x-layout>
    <div class="max-w-4xl mx-auto">
        <a href="/berita" class="inline-flex items-center font-mono text-xs text-gray-400 hover:text-neon-infohlata transition-colors mb-8 uppercase tracking-widest group" data-reveal>
            <span class="mr-2 group-hover:-translate-x-1 transition-transform inline-block"><</span> KEMBALI KE LOG KEGIATAN
        </a>

        <div class="border border-white/10 bg-[#050511]/80 backdrop-blur-xl relative overflow-hidden" data-reveal style="animation-delay:.1s">
            <!-- Dekorasi Sudut -->
            <div class="absolute top-0 left-0 w-8 h-8 border-t-2 border-l-2 border-neon-infohlata/50 z-20"></div>
            <div class="absolute top-0 right-0 w-8 h-8 border-t-2 border-r-2 border-neon-infohlata/50 z-20"></div>
            <div class="absolute bottom-0 left-0 w-8 h-8 border-b-2 border-l-2 border-neon-infohlata/50 z-20"></div>
            <div class="absolute bottom-0 right-0 w-8 h-8 border-b-2 border-r-2 border-neon-infohlata/50 z-20"></div>

            @if($berita->gambar_cover)
                <div class="relative border-b border-white/10 group overflow-hidden">
                     <div class="absolute inset-0 bg-[linear-gradient(transparent_50%,rgba(0,0,0,0.5)_50%)] bg-[length:100%_4px] opacity-20 pointer-events-none z-10"></div>
                    <img src="{{ asset('storage/' . $berita->gambar_cover) }}" alt="{{ $berita->judul_berita }}" class="w-full max-h-[500px] object-cover group-hover:scale-105 transition-transform duration-700">
                </div>
            @endif

            <div class="p-8 md:p-12 relative">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 pb-6 border-b border-white/10 gap-4">
                    <h1 class="text-3xl md:text-5xl font-black text-white uppercase tracking-tight flex-1">{{ $berita->judul_berita }}</h1>
                    <div class="font-mono text-xs text-gray-500 text-left md:text-right shrink-0">
                        TIMESTAMP:<br>
                        <span class="text-neon-infohlata">{{ \Carbon\Carbon::parse($berita->tanggal_kegiatan)->translatedFormat('l, d F Y') }}</span>
                    </div>
                </div>

                <div class="prose prose-invert prose-lg max-w-none text-gray-300 font-light marker:text-neon-infohlata selection:bg-neon-infohlata selection:text-black" data-reveal style="animation-delay:.2s">
                    {!! $berita->konten !!}
                </div>

                <div class="mt-12 pt-6 border-t border-white/5 font-mono text-[10px] text-gray-600 text-center uppercase tracking-widest">
                    --- AKHIR DARI LOG KEGIATAN ---
                </div>
            </div>
        </div>

        <div class="mt-10 text-center" data-reveal style="animation-delay:.3s">
            <a href="/berita" class="inline-block border border-neon-infohlata/50 text-neon-infohlata hover:bg-neon-infohlata hover:text-black hover:shadow-[0_0_15px_#b026ff] px-8 py-3 font-mono text-xs tracking-widest uppercase transition-all duration-300">
                > LIHAT LOG LAINNYA <
            </a>
        </div>
    </div>
</x-layout>