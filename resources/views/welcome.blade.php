<x-layout>
    <!-- Hero Section -->
    <div class="relative z-10 text-center pt-16 pb-12">

        <!-- Boot sequence line -->
        <div class="flex justify-center items-center gap-4 mb-6 opacity-70" data-reveal>
            <div class="h-[1px] w-12 bg-gradient-to-r from-transparent to-neon-siber"></div>
            <div id="boot-line" class="font-mono text-[10px] tracking-[0.3em] text-neon-siber border border-neon-siber/30 px-3 py-1 bg-neon-siber/10 min-w-[220px]">&nbsp;</div>
            <div class="h-[1px] w-12 bg-gradient-to-l from-transparent to-neon-siber"></div>
        </div>

        <h1 class="text-6xl md:text-8xl font-black mb-4 tracking-tighter uppercase relative inline-block" data-reveal style="animation-delay:.1s">
            <span class="absolute -inset-1 blur-xl bg-gradient-to-r from-neon-siber via-neon-infohlata to-neon-penerangan opacity-30"></span>
            <span class="relative text-white drop-shadow-[0_0_10px_rgba(255,255,255,0.8)]">
                SINDIKAT <span class="text-transparent bg-clip-text bg-gradient-to-r from-neon-siber to-neon-infohlata">2</span>
            </span>
        </h1>

        <p class="text-lg md:text-xl text-gray-400 max-w-2xl mx-auto font-light leading-relaxed mt-4 border-l-2 border-r-2 border-white/10 px-6" data-reveal style="animation-delay:.2s">
            Pusat Komando Data & Dokumentasi Operasional. Diperkuat oleh spesialis siber, infrastruktur data, dan taktik penerangan.
        </p>

        <!-- Quick stats strip -->
        <div class="mt-10 flex flex-wrap justify-center gap-3 font-mono text-[10px] uppercase tracking-widest" data-reveal style="animation-delay:.3s">
            <div class="px-4 py-2 border border-neon-siber/30 bg-neon-siber/5 text-neon-siber">Personel Aktif: {{ $anggota->count() }}</div>
            @if($beritaTerbaru)
                <div class="px-4 py-2 border border-neon-infohlata/30 bg-neon-infohlata/5 text-neon-infohlata">Log Terbaru: {{ $beritaTerbaru->count() }}</div>
            @endif
            <div class="px-4 py-2 border border-neon-penerangan/30 bg-neon-penerangan/5 text-neon-penerangan">Status: Nominal</div>
        </div>
    </div>

    <!-- Section: Sejarah Singkat -->
    @if($sejarah)
    <div class="mt-8 relative z-10" data-reveal>
        <div class="flex items-center gap-4 mb-8">
            <div class="h-[2px] w-12 bg-gradient-to-r from-transparent to-neon-penerangan"></div>
            <h2 class="text-xl md:text-2xl font-black text-white tracking-widest uppercase font-mono">> ARSIP_SEJARAH</h2>
            <div class="h-[2px] flex-1 bg-gradient-to-l from-transparent to-white/10"></div>
        </div>

        <div class="p-[1px] bg-gradient-to-r from-neon-penerangan/50 to-transparent rounded-xl overflow-hidden relative group">
            <div class="absolute inset-0 bg-neon-penerangan/5 group-hover:bg-neon-penerangan/10 transition-colors"></div>
            <div class="bg-[#050511]/90 backdrop-blur-xl rounded-xl p-6 md:p-10 relative flex flex-col md:flex-row gap-8 items-center">
                @if($sejarah->foto_dokumentasi)
                <div class="w-full md:w-1/3 shrink-0 rounded-lg overflow-hidden border border-white/10 relative">
                    <!-- Scanline Overlay -->
                    <div class="absolute inset-0 bg-[linear-gradient(transparent_50%,rgba(0,0,0,0.5)_50%)] bg-[length:100%_4px] opacity-30 z-10 pointer-events-none"></div>
                    <img src="{{ asset('storage/' . $sejarah->foto_dokumentasi) }}" class="w-full h-48 object-cover grayscale group-hover:grayscale-0 transition-all duration-700">
                </div>
                @endif

                <div class="flex-1">
                    <h3 class="text-2xl font-bold text-white mb-3 uppercase">{{ $sejarah->judul }}</h3>
                    <!-- Menampilkan cuplikan teks sejarah (hilangkan tag HTML dan batasi karakter) -->
                    <div class="text-gray-400 font-light leading-relaxed mb-6 line-clamp-3">
                        {!! Str::limit(strip_tags($sejarah->konten_sejarah), 250) !!}
                    </div>
                    <a href="/sejarah" class="inline-flex items-center gap-2 font-mono text-xs font-bold text-black bg-neon-penerangan px-6 py-3 uppercase tracking-widest hover:bg-white hover:shadow-[0_0_20px_rgba(57,255,20,0.6)] hover:-translate-y-0.5 transition-all duration-300">
                        <span>DECRYPT FULL ARSIP</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Section: Berita Terbaru -->
    @if($beritaTerbaru && $beritaTerbaru->count() > 0)
    <div class="mt-20 relative z-10">
        <div class="flex items-center gap-4 mb-8" data-reveal>
            <div class="h-[2px] w-12 bg-gradient-to-r from-transparent to-neon-infohlata"></div>
            <h2 class="text-xl md:text-2xl font-black text-white tracking-widest uppercase font-mono flex items-center gap-3">
                <span class="w-2 h-2 bg-neon-infohlata rounded-full animate-pulse"></span>
                LOG_OPERASIONAL <span class="text-gray-500 font-light">TERBARU</span>
            </h2>
            <div class="h-[2px] flex-1 bg-gradient-to-l from-transparent to-white/10"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($beritaTerbaru as $item)
                <a href="/berita/{{ $item->slug }}" data-reveal style="animation-delay:{{ $loop->index * .1 }}s" data-tilt class="tilt-card group block relative p-[1px] bg-gradient-to-b from-white/10 to-transparent hover:from-neon-infohlata transition-all duration-500 rounded-lg overflow-hidden">
                    <div class="bg-[#050511]/90 backdrop-blur-md h-full relative flex flex-col">

                        <!-- Thumbnail Berita -->
                        <div class="relative h-40 overflow-hidden border-b border-white/10 shrink-0">
                            <div class="absolute inset-0 bg-gradient-to-b from-transparent via-white/20 to-transparent opacity-0 group-hover:animate-scan z-20"></div>
                            @if($item->gambar_cover)
                                <img src="{{ asset('storage/' . $item->gambar_cover) }}" class="w-full h-full object-cover grayscale-[60%] group-hover:grayscale-0 group-hover:scale-110 transition-all duration-700">
                            @else
                                <div class="w-full h-full bg-[#020208] flex items-center justify-center text-gray-600 font-mono text-[10px]">
                                    [ NO_VISUAL_DATA ]
                                </div>
                            @endif
                            <div class="absolute top-2 right-2 font-mono text-[9px] bg-black/80 backdrop-blur text-neon-infohlata px-2 py-1 border border-neon-infohlata/30 z-30">
                                {{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('y.m.d') }}
                            </div>
                        </div>

                        <!-- Judul Berita -->
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <h3 class="text-sm font-bold text-gray-200 group-hover:text-white transition-colors mb-3 uppercase line-clamp-2 leading-snug">{{ $item->judul_berita }}</h3>
                            <div class="flex items-center gap-2 font-mono text-[10px] text-gray-500 group-hover:text-neon-infohlata transition-colors">
                                <span>> DECRYPT_FILE</span>
                                <svg class="w-3 h-3 opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </div>
                        </div>

                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-10 text-center" data-reveal>
            <a href="/berita" class="inline-block border border-neon-infohlata/50 text-neon-infohlata hover:bg-neon-infohlata hover:text-black hover:shadow-[0_0_15px_#b026ff] px-8 py-3 font-mono text-xs tracking-widest uppercase transition-all duration-300">
                > LIHAT SELURUH LOG KEGIATAN <
            </a>
        </div>
    </div>
    @endif

    <!-- Section Paparan Peran Anggota -->
    <div class="mt-24 relative z-10">
        <div class="flex items-center justify-between mb-8 border-b border-white/10 pb-4" data-reveal>
            <h2 class="text-xl md:text-2xl font-bold tracking-widest uppercase text-white flex items-center gap-3">
                <span class="w-3 h-3 bg-neon-siber shadow-[0_0_10px_#00f3ff] animate-pulse"></span>
                PAPARAN PERAN <span class="text-gray-500 font-light">TIM PROFIL</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($anggota as $person)
                @php
                    $themeColor = match($person->keahlian) {
                        'SIBER' => 'from-neon-siber to-blue-600',
                        'INFOHLATA' => 'from-neon-infohlata to-purple-600',
                        'PENERANGAN' => 'from-neon-penerangan to-green-600',
                        default => 'from-gray-400 to-gray-600',
                    };
                    $glowColor = match($person->keahlian) {
                        'SIBER' => 'rgba(0,243,255,0.5)',
                        'INFOHLATA' => 'rgba(176,38,255,0.5)',
                        'PENERANGAN' => 'rgba(57,255,20,0.5)',
                        default => 'rgba(255,255,255,0.5)',
                    };
                @endphp

                <div data-reveal style="animation-delay:{{ ($loop->index % 3) * .1 }}s" data-tilt class="tilt-card group relative p-[1px] bg-gradient-to-br {{ $themeColor }} rounded-xl overflow-hidden shadow-lg hover:shadow-[0_0_30px_{{ $glowColor }}] transition-shadow duration-500 cursor-default">
                    <div class="relative h-full bg-[#050511]/90 backdrop-blur-2xl rounded-xl p-6 overflow-hidden">
                        <div class="absolute left-0 w-full h-[2px] bg-gradient-to-r from-transparent via-white to-transparent opacity-0 group-hover:animate-scan shadow-[0_0_15px_white] z-20"></div>

                        <div class="flex items-start gap-5 relative z-10">
                            <div class="relative shrink-0 w-20 h-24 flex items-center justify-center">
                                <div class="absolute inset-0 bg-gradient-to-b {{ $themeColor }} hex-clip opacity-50 group-hover:opacity-100 transition-opacity duration-500 scale-105"></div>
                                @if($person->foto_profil)
                                    <img src="{{ asset('storage/' . $person->foto_profil) }}" alt="{{ $person->nama_lengkap }}" class="absolute inset-0 w-full h-full object-cover hex-clip z-10">
                                @else
                                    <div class="absolute inset-0 w-full h-full bg-[#020208] hex-clip z-10 flex items-center justify-center border border-white/10">
                                        <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1">
                                <div class="font-mono text-[9px] text-gray-500 tracking-widest mb-1">
                                    ID.{{ str_pad($person->id, 4, '0', STR_PAD_LEFT) }} // {{ strtoupper($person->keahlian) }}_DIV
                                </div>
                                <h3 class="text-xl font-bold uppercase tracking-wide text-white group-hover:text-transparent group-hover:bg-clip-text group-hover:bg-gradient-to-r {{ $themeColor }} transition-all duration-300">
                                    {{ $person->nama_lengkap }}
                                </h3>
                                <div class="font-mono text-xs tracking-widest text-gray-400 uppercase mt-1 border-l border-white/20 pl-2">
                                    {{ $person->jabatan }}
                                </div>
                                <div class="mt-3 flex gap-1">
                                    <div class="h-1 w-4 bg-gradient-to-r {{ $themeColor }}"></div>
                                    <div class="h-1 w-2 bg-white/20"></div>
                                    <div class="h-1 w-1 bg-white/20"></div>
                                </div>
                            </div>
                        </div>

                        <div class="relative z-10 mt-6 bg-black/40 rounded-lg p-4 border border-white/5 group-hover:border-white/10 transition-colors">
                            <div class="font-mono text-[10px] text-gray-500 mb-2 flex justify-between">
                                <span>> SYSTEM_ROLE_DESCRIPTION</span>
                                <span class="animate-pulse">_</span>
                            </div>
                            <p class="text-sm text-gray-300 font-light leading-relaxed">
                                "{{ $person->peran_website ?? 'Akses data peran dibatasi.' }}"
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        // Terminal-style boot line typewriter in the hero
        (function(){
            const el = document.getElementById('boot-line');
            if(!el) return;
            const lines = ['INITIATING PROTOCOL...', 'AKSES DIBERIKAN', 'SINDIKAT_2 ONLINE'];
            let li = 0, ci = 0, deleting = false;

            function tick(){
                const current = lines[li];
                if(!deleting){
                    ci++;
                    el.textContent = current.slice(0, ci);
                    if(ci === current.length){
                        deleting = true;
                        return setTimeout(tick, 1400);
                    }
                } else {
                    ci--;
                    el.textContent = current.slice(0, ci) || '\u00A0';
                    if(ci === 0){
                        deleting = false;
                        li = (li + 1) % lines.length;
                    }
                }
                setTimeout(tick, deleting ? 30 : 55);
            }
            tick();
        })();
    </script>
</x-layout>