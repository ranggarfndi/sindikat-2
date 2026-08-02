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
                        <button type="button"
                                onclick="openImageLightbox('{{ asset('storage/' . $sejarah->foto_dokumentasi) }}')"
                                class="relative rounded-xl overflow-hidden mb-10 border border-white/10 group block w-full cursor-zoom-in"
                                data-reveal style="animation-delay:.1s">
                            <!-- Overlay Scanline Gambar -->
                            <div class="absolute inset-0 bg-[linear-gradient(transparent_50%,rgba(0,0,0,0.5)_50%)] bg-[length:100%_4px] opacity-30 z-10 pointer-events-none"></div>
                            <div class="absolute inset-0 bg-gradient-to-b from-transparent via-white/10 to-transparent opacity-0 group-hover:animate-scan z-20"></div>
                            <img src="{{ asset('storage/' . $sejarah->foto_dokumentasi) }}" alt="Dokumentasi Sejarah" class="w-full object-cover max-h-[500px] grayscale-[30%] group-hover:grayscale-0 transition-all duration-700">
                            <div class="absolute bottom-3 left-3 font-mono text-[9px] bg-black/80 backdrop-blur text-neon-siber px-2 py-1 border border-neon-siber/30 z-30">
                                FOTO_DOKUMENTASI.ARC
                            </div>
                            <div class="absolute top-3 right-3 font-mono text-[9px] bg-black/80 backdrop-blur text-gray-300 px-2 py-1 border border-white/20 z-30 flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.65 4.65a7.5 7.5 0 0011.99 11.99z"/></svg>
                                PERBESAR
                            </div>
                        </button>
                    @endif

                    <div class="prose prose-invert prose-lg max-w-none text-gray-300 leading-relaxed font-light
                                prose-headings:text-white prose-headings:font-bold
                                prose-strong:text-white prose-strong:font-bold
                                prose-em:italic
                                prose-p:mb-4 prose-p:leading-relaxed
                                prose-ul:list-disc prose-ul:pl-6 prose-ul:mb-4
                                prose-ol:list-decimal prose-ol:pl-6 prose-ol:mb-4
                                prose-li:mb-1
                                prose-a:text-neon-siber prose-a:no-underline hover:prose-a:underline
                                marker:text-neon-siber selection:bg-neon-siber selection:text-black"
                         data-reveal style="animation-delay:.2s">
                        {!! $sejarah->konten_sejarah !!}
                    </div>

                    <div class="mt-12 pt-6 border-t border-white/5 font-mono text-[10px] text-gray-600 text-center uppercase tracking-widest">
                        --- AKHIR DARI LOG ARSIP ---
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= LIGHTBOX GAMBAR ================= -->
        <div id="imageLightboxBackdrop"
             class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/90 backdrop-blur-sm"
             onclick="if(event.target === this) closeImageLightbox()">
            <button type="button" onclick="closeImageLightbox()"
                    class="absolute top-5 right-5 w-10 h-10 flex items-center justify-center rounded-full bg-white/5 hover:bg-white/10 text-gray-300 hover:text-white transition-colors font-mono text-lg z-10">
                ✕
            </button>
            <img id="imageLightboxImg" src="" alt="Dokumentasi Sejarah"
                 class="max-w-full max-h-[90vh] object-contain rounded-lg border border-white/10 shadow-[0_0_40px_rgba(0,243,255,0.15)]">
        </div>

        <script>
            function openImageLightbox(src) {
                const backdrop = document.getElementById('imageLightboxBackdrop');
                const img = document.getElementById('imageLightboxImg');
                if (!backdrop || !img) return;

                img.src = src;
                backdrop.classList.remove('hidden');
                backdrop.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }

            function closeImageLightbox() {
                const backdrop = document.getElementById('imageLightboxBackdrop');
                if (!backdrop) return;

                backdrop.classList.add('hidden');
                backdrop.classList.remove('flex');
                document.body.style.overflow = '';
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeImageLightbox();
            });
        </script>
    @else
        <div class="flex flex-col items-center justify-center py-32 text-gray-500 font-mono" data-reveal>
            <svg class="w-16 h-16 mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <p>> KESALAHAN: DATA ARSIP TIDAK DITEMUKAN PADA SERVER.</p>
        </div>
    @endif
</x-layout>