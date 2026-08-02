<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SINDIKAT 2 - Pusat Komando Operasional</title>
    @vite('resources/css/app.css')

    <!-- Display / mono type pairing: Chakra Petch (angular, technical) for headings,
         Space Mono for HUD labels & data readouts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    @stack('styles')

    <style>
        :root{ --hud-x: 50%; --hud-y: 50%; }

        body{ font-family: 'Chakra Petch', ui-sans-serif, system-ui, sans-serif; }
        .font-mono, .font-hud{ font-family: 'Space Mono', ui-monospace, monospace; }

        .hex-clip { clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%); }

        @keyframes scan {
            0% { top: -10%; opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { top: 110%; opacity: 0; }
        }
        .animate-scan { animation: scan 3s linear infinite; }

        @keyframes pulse-slow {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.05); }
        }
        .animate-pulse-slow { animation: pulse-slow 4s ease-in-out infinite; }

        @keyframes ticker {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .animate-ticker { animation: ticker 28s linear infinite; }

        @keyframes flicker {
            0%, 100% { opacity: 1; }
            92% { opacity: 1; }
            93% { opacity: 0.4; }
            94% { opacity: 1; }
            96% { opacity: 0.6; }
            97% { opacity: 1; }
        }
        .animate-flicker { animation: flicker 6s infinite; }

        @keyframes reveal-up {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        [data-reveal]{ opacity: 0; }
        [data-reveal].is-visible{ animation: reveal-up .7s cubic-bezier(.16,1,.3,1) forwards; }

        /* Cursor-follow spotlight, desktop only */
        .hud-spotlight{
            background: radial-gradient(600px circle at var(--hud-x) var(--hud-y), rgba(0,243,255,0.06), transparent 40%);
        }

        /* Tilt cards */
        .tilt-card{ transform-style: preserve-3d; transition: transform .15s ease-out; will-change: transform; }

        @media (prefers-reduced-motion: reduce){
            .animate-scan, .animate-pulse-slow, .animate-ticker, .animate-flicker { animation: none !important; }
            [data-reveal]{ opacity: 1; animation: none !important; }
            .tilt-card{ transition: none !important; }
        }

        ::selection{ background: #00f3ff; color: #000; }

        /* Visible keyboard focus, tactical style */
        a:focus-visible, button:focus-visible {
            outline: 2px solid #00f3ff;
            outline-offset: 3px;
        }

        ::-webkit-scrollbar{ width: 8px; }
        ::-webkit-scrollbar-track{ background: #020208; }
        ::-webkit-scrollbar-thumb{ background: linear-gradient(#00f3ff,#b026ff); }
    </style>
</head>
<body class="bg-[#020208] text-white min-h-screen flex flex-col font-sans selection:bg-neon-siber selection:text-black relative z-0">

    <!-- Tactical Grid Background -->
    <div class="fixed inset-0 z-[-3] bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:40px_40px]">
        <div class="absolute inset-0 bg-[#020208] [mask-image:radial-gradient(ellipse_70%_70%_at_50%_50%,transparent_10%,black_100%)]"></div>
    </div>

    <!-- Cursor spotlight layer -->
    <div id="hud-spotlight" class="hud-spotlight fixed inset-0 z-[-2] pointer-events-none hidden md:block"></div>

    <!-- Floating Ambient Light Global -->
    <div class="fixed inset-0 z-[-1] overflow-hidden pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-neon-siber/10 rounded-full blur-[120px] mix-blend-screen animate-pulse-slow"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[500px] h-[500px] bg-neon-infohlata/10 rounded-full blur-[120px] mix-blend-screen animate-pulse-slow" style="animation-delay: 2s;"></div>
    </div>

    <!-- HUD status ticker -->
    <div class="fixed top-0 w-full z-50 bg-black/90 border-b border-neon-siber/20 overflow-hidden h-6 flex items-center">
        <div class="flex whitespace-nowrap animate-ticker font-mono text-[10px] tracking-widest text-neon-siber/70 uppercase">
            <span class="mx-6">// UPLINK STABIL</span>
            <span class="mx-6">SEKTOR SIBER : AKTIF</span>
            <span class="mx-6">SEKTOR INFOHLATA : AKTIF</span>
            <span class="mx-6">SEKTOR PENERANGAN : AKTIF</span>
            <span class="mx-6">ENKRIPSI : AES-256</span>
            <span class="mx-6">STATUS SISTEM : NOMINAL</span>
            <span class="mx-6">// UPLINK STABIL</span>
            <span class="mx-6">SEKTOR SIBER : AKTIF</span>
            <span class="mx-6">SEKTOR INFOHLATA : AKTIF</span>
            <span class="mx-6">SEKTOR PENERANGAN : AKTIF</span>
            <span class="mx-6">ENKRIPSI : AES-256</span>
            <span class="mx-6">STATUS SISTEM : NOMINAL</span>
        </div>
    </div>

    <!-- Navbar Tactical Glassmorphism -->
    <nav class="fixed w-full top-6 z-50 bg-[#020208]/80 backdrop-blur-md border-b border-white/10">
        <div class="absolute bottom-0 left-0 w-full h-[1px] bg-gradient-to-r from-transparent via-neon-siber/50 to-transparent"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="/" class="flex items-center gap-3 group">
                    <div class="w-2 h-2 bg-neon-siber animate-pulse-slow animate-flicker"></div>
                    <div class="font-black text-2xl tracking-widest text-transparent bg-clip-text bg-gradient-to-r from-neon-siber to-neon-infohlata drop-shadow-[0_0_10px_rgba(0,243,255,0.5)] group-hover:drop-shadow-[0_0_18px_rgba(0,243,255,0.8)] transition-all">
                        SINDIKAT_2
                    </div>
                </a>

                <!-- Desktop nav -->
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8 font-mono text-xs tracking-widest uppercase">
                        <a href="/" class="relative pb-1 hover:text-neon-siber hover:drop-shadow-[0_0_8px_#00f3ff] transition-all duration-300 after:content-[''] after:absolute after:left-0 after:-bottom-1 after:h-[1px] after:w-0 after:bg-neon-siber hover:after:w-full after:transition-all">Home</a>
                        <a href="/profil" class="relative pb-1 hover:text-neon-infohlata hover:drop-shadow-[0_0_8px_#b026ff] transition-all duration-300 after:content-[''] after:absolute after:left-0 after:-bottom-1 after:h-[1px] after:w-0 after:bg-neon-infohlata hover:after:w-full after:transition-all">Profil & Pejabat</a>
                        <a href="/sejarah" class="relative pb-1 hover:text-neon-penerangan hover:drop-shadow-[0_0_8px_#39ff14] transition-all duration-300 after:content-[''] after:absolute after:left-0 after:-bottom-1 after:h-[1px] after:w-0 after:bg-neon-penerangan hover:after:w-full after:transition-all">Sejarah</a>
                        <a href="/berita" class="relative pb-1 hover:text-neon-siber hover:drop-shadow-[0_0_8px_#00f3ff] transition-all duration-300 after:content-[''] after:absolute after:left-0 after:-bottom-1 after:h-[1px] after:w-0 after:bg-neon-siber hover:after:w-full after:transition-all">Berita</a>
                        <a href="/galeri" class="relative pb-1 hover:text-neon-penerangan hover:drop-shadow-[0_0_8px_#39ff14] transition-all duration-300 after:content-[''] after:absolute after:left-0 after:-bottom-1 after:h-[1px] after:w-0 after:bg-neon-penerangan hover:after:w-full after:transition-all">Galeri</a>
                    </div>
                </div>

                <!-- Mobile menu button -->
                <button id="mobile-menu-btn" aria-label="Buka menu" aria-expanded="false" class="md:hidden flex flex-col gap-1.5 w-8 h-8 items-center justify-center">
                    <span class="block w-6 h-[2px] bg-neon-siber transition-transform" id="bar1"></span>
                    <span class="block w-6 h-[2px] bg-neon-siber transition-opacity" id="bar2"></span>
                    <span class="block w-6 h-[2px] bg-neon-siber transition-transform" id="bar3"></span>
                </button>
            </div>

            <!-- Mobile nav -->
            <div id="mobile-menu" class="md:hidden max-h-0 overflow-hidden transition-[max-height] duration-300 ease-in-out">
                <div class="flex flex-col gap-1 pb-4 font-mono text-xs tracking-widest uppercase">
                    <a href="/" class="py-2 px-2 hover:text-neon-siber hover:bg-white/5 transition-colors">> Home</a>
                    <a href="/profil" class="py-2 px-2 hover:text-neon-infohlata hover:bg-white/5 transition-colors">> Profil & Pejabat</a>
                    <a href="/sejarah" class="py-2 px-2 hover:text-neon-penerangan hover:bg-white/5 transition-colors">> Sejarah</a>
                    <a href="/berita" class="py-2 px-2 hover:text-neon-siber hover:bg-white/5 transition-colors">> Berita</a>
                    <a href="/galeri" class="py-2 px-2 hover:text-neon-penerangan hover:bg-white/5 transition-colors">> Galeri</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Konten Halaman -->
    <main class="flex-grow pt-32 pb-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-[#020208]/90 backdrop-blur-md border-t border-white/10 py-6 text-center">
        <div class="font-mono text-[10px] text-gray-500 tracking-widest uppercase">
            <span class="text-neon-siber">></span> PROTOKOL ENKRIPSI AKTIF &copy; 2026 TIM PROFIL SINDIKAT 2.
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        (function(){
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            const bar1 = document.getElementById('bar1');
            const bar2 = document.getElementById('bar2');
            const bar3 = document.getElementById('bar3');
            if(!btn || !menu) return;
            let open = false;
            btn.addEventListener('click', () => {
                open = !open;
                btn.setAttribute('aria-expanded', open);
                menu.style.maxHeight = open ? menu.scrollHeight + 'px' : '0px';
                bar1.style.transform = open ? 'translateY(6px) rotate(45deg)' : '';
                bar3.style.transform = open ? 'translateY(-6px) rotate(-45deg)' : '';
                bar2.style.opacity = open ? '0' : '1';
            });
        })();

        // Cursor-follow spotlight (desktop)
        (function(){
            const el = document.getElementById('hud-spotlight');
            if(!el || window.matchMedia('(pointer: coarse)').matches) return;
            window.addEventListener('mousemove', (e) => {
                el.style.setProperty('--hud-x', e.clientX + 'px');
                el.style.setProperty('--hud-y', e.clientY + 'px');
            }, { passive: true });
        })();

        // Scroll-reveal for anything with [data-reveal]
        (function(){
            const items = document.querySelectorAll('[data-reveal]');
            if(!items.length) return;
            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if(entry.isIntersecting){
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15 });
            items.forEach(el => io.observe(el));
        })();

        // Subtle 3D tilt for [data-tilt] cards
        (function(){
            const cards = document.querySelectorAll('[data-tilt]');
            if(window.matchMedia('(pointer: coarse)').matches) return;
            cards.forEach(card => {
                card.addEventListener('mousemove', (e) => {
                    const r = card.getBoundingClientRect();
                    const x = (e.clientX - r.left) / r.width - 0.5;
                    const y = (e.clientY - r.top) / r.height - 0.5;
                    card.style.transform = `perspective(700px) rotateY(${x * 8}deg) rotateX(${-y * 8}deg) translateY(-4px)`;
                });
                card.addEventListener('mouseleave', () => {
                    card.style.transform = '';
                });
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>