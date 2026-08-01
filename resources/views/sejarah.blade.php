<x-layout>
    @if($sejarah)
        <div class="max-w-4xl mx-auto mt-8 relative">

            <!-- Dekorasi Garis Kiri -->
            <div class="absolute -left-12 top-0 bottom-0 w-[1px] bg-gradient-to-b from-neon-siber via-transparent to-neon-siber hidden lg:block opacity-50"></div>

            <div class="p-[1px] bg-gradient-to-b from-neon-siber/50 to-transparent rounded-2xl shadow-[0_0_40px_rgba(0,243,255,0.1)]" data-reveal>
                <div class="bg-[#020208]/95 backdrop-blur-3xl rounded-2xl p-8 md:p-12 relative overflow-hidden">

                    <!-- Header Terminal -->
                    <div class="border-b border-white/10 pb-6 mb-8 flex flex-col md:flex-row justify-between md:items-end gap-4">
                        <div>
                            <div class="font-mono text-xs text-neon-siber mb-2 flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-neon-siber rounded-full animate-pulse"></span>
                                > MENGAKSES ARSIP KLASIFIKASI: TINGKAT_1
                            </div>
                            <h1 class="text-4xl md:text-5xl font-black text-white uppercase tracking-tight">
                                {{ $sejarah->judul }}
                            </h1>
                        </div>
                        <div class="font-mono text-[10px] text-gray-600 md:text-right shrink-0">
                            LAST_UPDATE:<br>
                            <span class="text-gray-400">{{ $sejarah->updated_at->format('Y.m.d // H:i:s') }}</span>
                        </div>
                    </div>

                    @if($sejarah->foto_dokumentasi)
                        <div class="relative rounded-xl overflow-hidden mb-10 border border-white/10 group" data-reveal style="animation-delay:.1s">
                            <!-- Overlay Scanline Gambar -->
                            <div class="absolute inset-0 bg-[linear-gradient(transparent_50%,rgba(0,0,0,0.5)_50%)] bg-[length:100%_4px] opacity-30 z-10 pointer-events-none"></div>
                            <div class="absolute inset-0 bg-gradient-to-b from-transparent via-white/10 to-transparent opacity-0 group-hover:animate-scan z-20"></div>
                            <img src="{{ asset('storage/' . $sejarah->foto_dokumentasi) }}" alt="Dokumentasi Sejarah" class="w-full object-cover max-h-[500px] grayscale-[30%] group-hover:grayscale-0 transition-all duration-700">
                            <div class="absolute bottom-3 left-3 font-mono text-[9px] bg-black/80 backdrop-blur text-neon-siber px-2 py-1 border border-neon-siber/30 z-30">
                                FOTO_DOKUMENTASI.ARC
                            </div>
                        </div>
                    @endif

                    <div class="prose prose-invert prose-lg max-w-none text-gray-300 leading-relaxed font-light marker:text-neon-siber selection:bg-neon-siber selection:text-black" data-reveal style="animation-delay:.2s">
                        {!! $sejarah->konten_sejarah !!}
                    </div>

                    <div class="mt-12 pt-6 border-t border-white/5 font-mono text-[10px] text-gray-600 text-center uppercase tracking-widest">
                        --- AKHIR DARI LOG ARSIP ---
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="flex flex-col items-center justify-center py-32 text-gray-500 font-mono" data-reveal>
            <svg class="w-16 h-16 mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <p>> KESALAHAN: DATA ARSIP TIDAK DITEMUKAN PADA SERVER.</p>
        </div>
    @endif
</x-layout>