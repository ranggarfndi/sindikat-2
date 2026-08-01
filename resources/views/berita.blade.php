<x-layout>
    <div class="mb-12 flex justify-between items-end border-b border-white/10 pb-4" data-reveal>
        <div>
            <h1 class="text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-500 uppercase tracking-widest flex items-center gap-4">
                <span class="w-2 h-8 bg-neon-infohlata shadow-[0_0_15px_#b026ff]"></span>
                LOG KEGIATAN
            </h1>
            <p class="font-mono text-xs text-gray-500 mt-3 pl-6 uppercase tracking-widest">> Dokumentasi Operasional Terklasifikasi</p>
        </div>
        <div class="hidden md:block font-mono text-xs text-neon-infohlata border border-neon-infohlata/30 px-3 py-1 bg-neon-infohlata/10 animate-pulse">
            LIVE_FEED: ACTIVE
        </div>
    </div>

    @if($berita->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($berita as $item)
                <a href="/berita/{{ $item->slug }}" data-reveal style="animation-delay:{{ ($loop->index % 6) * .08 }}s" data-tilt
                   class="tilt-card group block relative p-[1px] bg-gradient-to-b from-white/20 to-transparent hover:from-neon-infohlata transition-all duration-500 rounded-none overflow-hidden">
                    <div class="bg-[#050511] h-full relative">
                        <!-- Image Container -->
                        <div class="relative h-48 overflow-hidden border-b border-white/10">
                            <!-- Scanline Overlay on Image -->
                            <div class="absolute inset-0 bg-gradient-to-b from-transparent via-white/30 to-transparent opacity-0 group-hover:animate-scan z-20"></div>
                            @if($item->gambar_cover)
                                <img src="{{ asset('storage/' . $item->gambar_cover) }}" alt="{{ $item->judul_berita }}" class="w-full h-full object-cover grayscale-[50%] group-hover:grayscale-0 group-hover:scale-110 transition-all duration-700">
                            @else
                                <div class="w-full h-full bg-[#020208] flex items-center justify-center text-gray-600 font-mono text-xs">
                                    [ NO_VISUAL_DATA ]
                                </div>
                            @endif
                            <!-- Date Badge -->
                            <div class="absolute top-3 right-3 font-mono text-[10px] bg-black/80 backdrop-blur text-neon-infohlata px-2 py-1 border border-neon-infohlata/30 z-30">
                                {{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('y.m.d') }}
                            </div>
                        </div>

                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-200 group-hover:text-white transition-colors mb-4 uppercase line-clamp-2">{{ $item->judul_berita }}</h3>

                            <div class="flex items-center gap-2 font-mono text-xs text-gray-500 group-hover:text-neon-infohlata transition-colors">
                                <span>> DECRYPT_FILE</span>
                                <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 group-hover:translate-x-2 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        @if(method_exists($berita, 'links'))
            <div class="mt-12 font-mono text-xs text-gray-400">
                {{ $berita->links() }}
            </div>
        @endif
    @else
        <div class="flex flex-col items-center justify-center py-32 text-gray-500 font-mono" data-reveal>
            <svg class="w-16 h-16 mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.75 17L15 12l-5.25-5M15 5v14"></path></svg>
            <p>> LOG KOSONG: BELUM ADA DATA KEGIATAN TERCATAT.</p>
        </div>
    @endif
</x-layout>