<x-layout>
    @php
        // Gabungkan pejabat & anggota jadi satu daftar personel tunggal
        $personel = $pejabat->concat($anggotaBiasa);
    @endphp

    <div class="text-center mb-16" data-reveal>
        <div class="inline-block mb-4 font-mono text-[10px] tracking-[0.3em] text-neon-infohlata border border-neon-infohlata/30 px-3 py-1 bg-neon-infohlata/10">
            STRUKTUR KOMANDO
        </div>
        <h1 class="text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-neon-infohlata to-neon-siber uppercase tracking-widest">PERSONEL INTI</h1>
        <p class="mt-4 font-mono text-xs text-gray-500 tracking-widest uppercase">{{ $personel->count() }} Personel Terdaftar // Akses Basis Data Aktif</p>
    </div>

    <div class="flex items-center gap-4 mb-10" data-reveal>
        <div class="h-[2px] flex-1 bg-gradient-to-r from-transparent to-white/20"></div>
        <h2 class="text-lg font-black text-gray-300 tracking-widest uppercase font-mono">> DAFTAR_PERSONEL</h2>
        <div class="h-[2px] flex-1 bg-gradient-to-l from-transparent to-white/20"></div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($personel as $person)
            @php
                $themeColor = match($person->keahlian) {
                    'SIBER' => 'from-neon-siber to-blue-600',
                    'INFOHLATA' => 'from-neon-infohlata to-purple-600',
                    'PENERANGAN' => 'from-neon-penerangan to-green-600',
                    default => 'from-gray-400 to-gray-600',
                };
                $glowColor = match($person->keahlian) {
                    'SIBER' => 'rgba(0,243,255,0.4)',
                    'INFOHLATA' => 'rgba(176,38,255,0.4)',
                    'PENERANGAN' => 'rgba(57,255,20,0.4)',
                    default => 'rgba(255,255,255,0.3)',
                };
                $textColor = match($person->keahlian) {
                    'SIBER' => 'text-neon-siber',
                    'INFOHLATA' => 'text-neon-infohlata',
                    'PENERANGAN' => 'text-neon-penerangan',
                    default => 'text-gray-300',
                };
            @endphp

            <div data-reveal style="animation-delay:{{ ($loop->index % 4) * .08 }}s" data-tilt
                 class="tilt-card group relative p-[1px] bg-gradient-to-br {{ $themeColor }} rounded-xl overflow-hidden shadow-lg hover:shadow-[0_0_25px_{{ $glowColor }}] transition-shadow duration-500 cursor-default">
                <div class="h-full bg-[#050511]/90 backdrop-blur-xl rounded-xl p-6 text-center relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-[1px] bg-gradient-to-r from-transparent via-white to-transparent opacity-0 group-hover:animate-scan z-20"></div>

                    <div class="font-mono text-[9px] text-gray-500 tracking-widest mb-3 flex justify-between items-center">
                        <span>ID.{{ str_pad($person->id, 4, '0', STR_PAD_LEFT) }}</span>
                        <span class="{{ $textColor }}">{{ strtoupper($person->keahlian ?? '—') }}</span>
                    </div>

                    <div class="relative w-24 h-28 mx-auto mb-4">
                        <div class="absolute inset-0 bg-gradient-to-b {{ $themeColor }} hex-clip opacity-40 group-hover:opacity-100 transition-opacity duration-500 scale-105"></div>
                        @if($person->foto_profil)
                            <img src="{{ asset('storage/' . $person->foto_profil) }}" alt="{{ $person->nama_lengkap }}" class="absolute inset-0 w-full h-full object-cover hex-clip z-10 grayscale group-hover:grayscale-0 transition-all duration-500">
                        @else
                            <div class="absolute inset-0 w-full h-full bg-[#020208] hex-clip z-10 flex items-center justify-center border border-white/10">
                                <span class="text-2xl text-gray-600 font-bold">{{ substr($person->nama_lengkap, 0, 1) }}</span>
                            </div>
                        @endif
                    </div>

                    <h3 class="text-lg font-bold text-white uppercase leading-snug group-hover:text-transparent group-hover:bg-clip-text group-hover:bg-gradient-to-r {{ $themeColor }} transition-all duration-300">
                        {{ $person->nama_lengkap }}
                    </h3>
                    <div class="mt-3 inline-block font-mono text-[10px] text-[#050511] font-bold px-3 py-1 bg-gradient-to-r {{ $themeColor }} uppercase tracking-widest">
                        {{ $person->jabatan }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if($personel->isEmpty())
        <div class="text-center py-20 font-mono text-xs text-gray-600 tracking-widest uppercase" data-reveal>
            [ TIDAK ADA DATA PERSONEL PADA BASIS DATA ]
        </div>
    @endif
</x-layout>