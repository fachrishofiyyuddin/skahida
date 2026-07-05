<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SMK NU Al Hidayah — Digital Islamic Campus')</title>

    @yield('head')

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/logo/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/logo/logo.png') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@700;800&display=swap"
        rel="stylesheet">

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <style>
        :root {
            --brand-emerald: #10b981;
            --brand-dark: #0f172a;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
            color: #1e293b;
            -webkit-font-smoothing: antialiased;
        }

        /* High-End Glassmorphism Navbar */
        .glass-nav {
            background: rgba(255, 255, 255, 0.0);
            backdrop-filter: blur(0px);
            -webkit-backdrop-filter: blur(0px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.0);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Saat Navbar Scrolled (Background Putih) */
        .glass-nav.scrolled {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .brand-text {
            font-family: 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -0.05em;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--brand-emerald);
        }

        /* Logic Button WhatsApp */
        .btn-glass-wa {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            color: var(--brand-emerald);
            transition: all 0.4s ease;
        }

        /* Button berubah saat navbar putih */
        .scrolled .btn-glass-wa {
            background: var(--brand-emerald);
            color: white;
            border-color: transparent;
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.2);
        }

        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.8s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Styling Pagination Agar Terlihat Premium */
    .teacherSwiper .swiper-pagination-bullet {
        width: 8px;
        height: 8px;
        background: #334155; /* slate-700 */
        opacity: 1;
        transition: all 0.3s ease;
    }
    .teacherSwiper .swiper-pagination-bullet-active {
        width: 30px;
        background: #10b981; /* emerald-500 */
        border-radius: 4px;
    }

    /* Penyesuaian Swiper Grid */
    .teacherSwiper .swiper-grid-column .swiper-wrapper {
        flex-direction: row !important;
    }

    /* 1. Transisi Card Utama */
    #monitoring-prakerin .group {
        transition: all 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
        will-change: transform, box-shadow;
    }

    /* 2. Efek Floating Gambar */
    #monitoring-prakerin .group img {
        transition: transform 1.2s cubic-bezier(0.2, 0.8, 0.2, 1), 
                    filter 0.8s ease;
        will-change: transform;
    }

    /* 3. Animasi Background Glass (Layer Putar) */
    #monitoring-prakerin .bg-glass-layer {
        transition: transform 0.9s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    
    #monitoring-prakerin .group:hover .bg-glass-layer {
        transform: rotate(0deg) scale(1.02);
    }

  /* Mengaktifkan Hardware Acceleration agar smooth di Mobile */
    .swiper-slide {
        transform: translate3d(0,0,0);
        will-change: transform;
    }

    .monitoring-pagination .swiper-pagination-bullet {
        background: #334155;
        opacity: 1;
        width: 6px;
        height: 6px;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .monitoring-pagination .swiper-pagination-bullet-active {
        background: #10b981;
        width: 20px;
        border-radius: 10px;
    }
    </style>

    @stack('styles')
</head>

<body x-data="{
    scrolled: false,
    init() {
        this.scrolled = window.pageYOffset > 50;
    }
}" @scroll.window="scrolled = (window.pageYOffset > 50)">

    <nav id="navbar" :class="scrolled ? 'glass-nav scrolled py-3 shadow-xl shadow-slate-900/5' : 'glass-nav py-6'"
        class="fixed top-0 left-0 w-full z-[100] transition-all duration-500">

        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">

            <div class="flex items-center gap-4 group">
                <div class="relative">
                    <div
                        class="w-10 h-10 bg-emerald-500 rounded-xl flex items-center justify-center shadow-lg group-hover:rotate-12 transition-transform duration-500">
                        <span class="material-icons-round text-white text-2xl">dataset</span>
                    </div>
                    <div
                        class="absolute -bottom-1 -right-1 w-4 h-4 bg-white rounded-full flex items-center justify-center shadow-sm">
                        <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
                    </div>
                </div>

                <a href="/" class="flex flex-col">
                    <span :class="scrolled ? 'text-slate-900' : 'text-white'"
                        class="text-xl font-black brand-text transition-colors duration-500">
                        SMK AHA<span class="text-emerald-500">.</span>
                    </span>
                    <span :class="scrolled ? 'text-slate-500' : 'text-emerald-400'"
                        class="text-[9px] font-black uppercase tracking-[0.3em] transition-colors duration-500 leading-none">
                        TERA CORE
                    </span>
                </a>
            </div>

            <div class="flex items-center">
                <a href="https://wa.me/6282329672008" target="_blank"
                    class="btn-glass-wa flex items-center gap-3 px-6 py-2.5 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:scale-105 active:scale-95 transition-all">
                    <span class="material-icons-round text-base">forum</span>
                    <span class="hidden sm:inline">CHAT ADMIN</span>
                </a>

            </div>

        </div>
    </nav>

    <main class="relative">
        @yield('content')
    </main>

    <footer class="bg-slate-950 pt-24 pb-12 relative overflow-hidden">
        <div
            class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-px bg-gradient-to-r from-transparent via-emerald-500/50 to-transparent">
        </div>
        <div
            class="absolute -top-24 left-1/2 -translate-x-1/2 w-[600px] h-64 bg-emerald-500/10 blur-[120px] rounded-full">
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-20 items-center">
                <div class="text-center md:text-left">
                    <h3 class="text-white text-2xl font-black brand-text mb-2 uppercase tracking-tighter">SMK NU Al
                        Hidayah</h3>
                    <p class="text-slate-500 text-sm font-medium max-w-md">Eksplorasi potensi teknologi dalam bingkai
                        akhlakul karimah. Membentuk masa depan digital dari Kudus untuk dunia.</p>
                </div>

                <div class="flex flex-wrap justify-center md:justify-end gap-8">
                    <div class="text-center md:text-right">
                        <p class="text-[10px] font-black text-slate-600 uppercase tracking-widest mb-4">Official Manage
                            By</p>
                        <div class="flex items-center gap-3 justify-center md:justify-end group">
                            <span
                                class="text-white font-black text-lg tracking-tighter italic group-hover:text-emerald-500 transition-colors">Tera<span
                                    class="text-emerald-500 group-hover:text-white">DEV</span></span>
                            <div
                                class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center border border-emerald-500/20">
                                <span
                                    class="material-icons-round text-emerald-500 text-sm animate-pulse">favorite</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div
                class="pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6 text-center md:text-left">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.3em]">
                    © 2026 SMK AHA • ALL RIGHTS RESERVED
                </p>

                <div class="flex gap-6">
                    <a href="#"
                        class="text-[10px] font-bold text-slate-600 hover:text-emerald-500 uppercase tracking-widest transition">Privacy
                        Policy</a>
                    <a href="#"
                        class="text-[10px] font-bold text-slate-600 hover:text-emerald-500 uppercase tracking-widest transition">Academic
                        Terms</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Reveal Animation Engine
        document.addEventListener('DOMContentLoaded', () => {
            const observerOptions = {
                threshold: 0.1
            };
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, observerOptions);
            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
        });
    </script>

    @stack('scripts')
</body>

</html>
