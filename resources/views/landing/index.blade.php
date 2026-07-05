@extends('layouts.landing')

@section('title', 'SMK NU Al Hidayah — Pinter Teknologi Ora Lali Ngaji')

@section('content')
    <section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden bg-slate-950">
        <div class="absolute inset-0 z-0">
            <video autoplay muted loop playsinline class="w-full h-full object-cover opacity-50">
                <source src="{{ asset('storage/video/teaser.mp4') }}" type="video/mp4">
            </video>
            <div class="absolute inset-0 bg-gradient-to-b from-slate-950/80 via-transparent to-slate-950"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-transparent to-slate-950/40"></div>
        </div>

        <div class="absolute top-1/4 left-10 w-96 h-96 bg-emerald-500/10 blur-[120px] rounded-full animate-pulse"></div>
        <div class="absolute bottom-1/4 right-10 w-96 h-96 bg-blue-500/10 blur-[120px] rounded-full animate-pulse"></div>

        <div class="relative z-10 px-6 max-w-5xl text-center">
            <div
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-[10px] md:text-xs font-black uppercase tracking-[0.3em] mb-8 animate-bounce mt-10 md:mt-0">
                <span class="relative flex h-2 w-2">
                    <span
                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                Admission Open 2026/2027
            </div>

            <h1 class="text-4xl md:text-7xl font-black text-white leading-[1.1] tracking-tighter mb-6">
                Pinter <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-blue-500">Teknologi</span><br>
                Ora Lali Ngaji.
            </h1>

            <p class="text-lg md:text-xl text-slate-300 max-w-2xl mx-auto mb-12 font-medium leading-relaxed">
                MENJADI SMK YANG UNGGUL DALAM MEMBENTUK LULUSAN BERKARAKTER SANTRI (SIAP KERJA, AKHLAK MULIA, NASIONALIS,
                TERAMPIL, RESPONSIF, INOVATIF)
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-5">
                <a href="https://spmb.skahida.sch.id/"
                    class="group relative px-8 py-4 bg-emerald-500 text-slate-950 font-black rounded-2xl transition-all hover:scale-105 hover:shadow-[0_0_40px_rgba(16,185,129,0.4)] overflow-hidden">
                    <div
                        class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                    </div>
                    <span class="relative flex items-center gap-2 uppercase tracking-widest text-sm">
                        <span class="material-icons-round">how_to_reg</span> Daftar Sekarang
                    </span>
                </a>

                <a href="#aplikasi"
                    class="px-8 py-4 bg-white/5 backdrop-blur-xl border border-white/10 text-white font-bold rounded-2xl hover:bg-white/10 transition-all uppercase tracking-widest text-sm flex items-center gap-2">
                    <span class="material-icons-round text-emerald-400">explore</span> Jelajahi Ekosistem
                </a>
            </div>

            <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-4 opacity-60">
                <a href="/login"
                    class="flex items-center justify-center gap-2 text-white text-[10px] font-black uppercase tracking-widest hover:opacity-100 transition"><span
                        class="material-icons-round text-sm">login</span> Login</a>
                <a href="https://cbt.skahida.sch.id/"
                    class="flex items-center justify-center gap-2 text-white text-[10px] font-black uppercase tracking-widest hover:opacity-100 transition"><span
                        class="material-icons-round text-sm">psychology</span> UJIAN CBT</a>
                <a href="#berita"
                    class="flex items-center justify-center gap-2 text-white text-[10px] font-black uppercase tracking-widest hover:opacity-100 transition"><span
                        class="material-icons-round text-sm">newspaper</span> Berita Terbaru</a>
                <a href="#pengumuman"
                    class="flex items-center justify-center gap-2 text-white text-[10px] font-black uppercase tracking-widest hover:opacity-100 transition"><span
                        class="material-icons-round text-sm">campaign</span> Kelulusan</a>
            </div>
        </div>
    </section>

    <section id="aplikasi" class="py-24 bg-slate-950 relative overflow-hidden">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-emerald-500/10 blur-[120px] rounded-full"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-indigo-500/10 blur-[120px] rounded-full"></div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-8">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="h-[2px] w-12 bg-emerald-500"></span>
                        <span class="text-emerald-500 font-bold tracking-[0.2em] text-xs uppercase">Integrated
                            Ecosystem</span>
                    </div>
                    <h2 class="text-5xl font-black text-white tracking-tighter italic">
                        TERA<span class="text-slate-600 not-italic">APP</span>
                    </h2>
                    <p class="text-slate-400 mt-4 max-w-md leading-relaxed">
                        Akses pintu tunggal untuk seluruh layanan digital <span class="text-white font-medium">SMK NU Al
                            Hidayah</span>. Efisien, transparan, dan terintegrasi.
                    </p>
                </div>

                <div class="flex gap-3">
                    <button
                        class="swiper-prev w-12 h-12 rounded-full bg-slate-900/50 border border-slate-800 text-slate-400 hover:text-white hover:border-emerald-500/50 hover:bg-emerald-500/10 transition-all duration-300 flex items-center justify-center backdrop-blur-sm">
                        <span class="material-icons-round">west</span>
                    </button>
                    <button
                        class="swiper-next w-12 h-12 rounded-full bg-slate-900/50 border border-slate-800 text-slate-400 hover:text-white hover:border-emerald-500/50 hover:bg-emerald-500/10 transition-all duration-300 flex items-center justify-center backdrop-blur-sm">
                        <span class="material-icons-round">east</span>
                    </button>
                </div>
            </div>

            <div class="swiper appSlider !overflow-visible">
                <div class="swiper-wrapper">
                    @php
                        $apps = [
                            [
                                'name' => 'SPMB',
                                'title' => 'Admission',
                                'icon' => 'person_add',
                                'color' => 'emerald',
                                'desc' => 'Gerbang pendaftaran siswa baru yang praktis dan sistematis.',
                                'link' => 'https://spmb.skahida.sch.id/login',
                            ],
                            [
                                'name' => 'CBT',
                                'title' => 'Examination',
                                'icon' => 'quiz',
                                'color' => 'blue',
                                'desc' => 'Ujian berbasis komputer dengan sistem keamanan tinggi.',
                                'link' => 'https://cbt.skahida.sch.id/login',
                            ],
                            [
                                'name' => 'PORTAL',
                                'title' => 'Core System',
                                'icon' => 'grid_view',
                                'color' => 'indigo',
                                'desc' => 'Dashboard utama manajemen data dan profil sekolah.',
                                'link' => 'https://portal.skahida.sch.id/',
                            ],
                            [
                                'name' => 'RAPOR',
                                'title' => 'Assessment',
                                'icon' => 'assignment',
                                'color' => 'amber',
                                'desc' => 'Pengolahan nilai, capaian kompetensi, dan cetak laporan hasil belajar.',
                                'link' => 'https://rapor.skahida.sch.id/',
                            ],
                            [
                                'name' => 'PRAKERIN',
                                'title' => 'Internship',
                                'icon' => 'apartment',
                                'color' => 'orange',
                                'desc' => 'Monitoring aktivitas praktik kerja industri secara real-time.',
                                'link' => 'https://prakerin.skahida.sch.id/login',
                            ],
                            [
                                'name' => 'PAY',
                                'title' => 'Finance',
                                'icon' => 'account_balance_wallet',
                                'color' => 'teal',
                                'desc' => 'Kemudahan pengelolaan administrasi dan biaya pendidikan.',
                                'link' => 'https://pay.skahida.sch.id',
                            ],
                            [
                                'name' => 'SINAU',
                                'title' => 'Learning',
                                'icon' => 'auto_stories',
                                'color' => 'rose',
                                'desc' => 'Pusat pembelajaran digital, materi, dan tugas interaktif.',
                                'link' => 'https://sinau.skahida.sch.id',
                            ],
                        ];
                    @endphp

                    @foreach ($apps as $app)
                        <div class="swiper-slide h-auto group">
                            <!-- href sekarang mengambil data dari array dynamic -->
                            <a href="{{ $app['link'] ?? '#' }}"
                                {{ isset($app['link']) && $app['link'] !== '#' ? 'target="_blank" rel="noopener noreferrer"' : '' }}
                                class="relative block h-full bg-slate-900/40 border border-slate-800 rounded-3xl p-8 transition-all duration-500 hover:-translate-y-2 hover:border-{{ $app['color'] }}-500/30 backdrop-blur-md overflow-hidden">

                                <div
                                    class="absolute -right-10 -top-10 w-32 h-32 bg-{{ $app['color'] }}-500/10 blur-3xl group-hover:bg-{{ $app['color'] }}-500/20 transition-all duration-500">
                                </div>

                                <div class="flex items-center justify-between mb-10">
                                    <div
                                        class="w-14 h-14 rounded-2xl bg-{{ $app['color'] }}-500/10 flex items-center justify-center text-{{ $app['color'] }}-500 group-hover:bg-{{ $app['color'] }}-500 group-hover:text-white transition-all duration-500 shadow-lg shadow-{{ $app['color'] }}-500/5">
                                        <span class="material-icons-round text-3xl">{{ $app['icon'] }}</span>
                                    </div>
                                    <div class="text-right">
                                        <span
                                            class="block text-[10px] font-black text-slate-600 uppercase tracking-widest">Module</span>
                                        <span
                                            class="text-[10px] font-bold text-{{ $app['color'] }}-500/80 uppercase tracking-tighter italic">v2.0.4</span>
                                    </div>
                                </div>

                                <div class="mb-8">
                                    <p
                                        class="text-{{ $app['color'] }}-500 font-bold text-xs uppercase tracking-[0.2em] mb-2">
                                        {{ $app['title'] }}</p>
                                    <h3 class="text-white font-bold text-2xl tracking-tight">
                                        TERA <span
                                            class="text-slate-400 group-hover:text-white transition-colors">{{ $app['name'] }}</span>
                                    </h3>
                                    <p
                                        class="text-slate-500 text-sm mt-3 leading-relaxed group-hover:text-slate-400 transition-colors">
                                        {{ $app['desc'] }}
                                    </p>
                                </div>

                                <div
                                    class="flex items-center text-white text-xs font-bold uppercase tracking-widest translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                                    <span class="mr-2">Explore System</span>
                                    <div class="w-6 h-[2px] bg-{{ $app['color'] }}-500"></div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section id="jurusan" class="py-24 bg-slate-950 relative overflow-hidden">
        <div
            class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full bg-[radial-gradient(circle_at_center,rgba(16,185,129,0.05)_0%,transparent_70%)]">
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="mb-16 flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-8 h-[2px] bg-emerald-500"></span>
                        <p class="text-emerald-500 font-black uppercase tracking-[0.3em] text-[10px]">Academic Learning Unit
                        </p>
                    </div>
                    <h2 class="text-4xl font-black text-white tracking-tight uppercase">
                        PROGRAM <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-teal-500">KEAHLIAN.</span>
                    </h2>
                </div>
                <p class="text-slate-500 text-sm max-w-xs border-l-2 border-slate-800 pl-4">
                    Kurikulum berbasis industri untuk mencetak tenaga ahli di era transformasi digital.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div
                    class="group relative p-8 bg-slate-900/50 border border-slate-800 rounded-[2rem] hover:border-rose-500/30 transition-all duration-500 hover:-translate-y-2 backdrop-blur-sm">
                    <div class="absolute top-6 right-8 text-rose-500/5 group-hover:text-rose-500/10 transition-colors">
                        <span class="material-icons-round text-8xl">checkroom</span>
                    </div>

                    <div
                        class="w-14 h-14 bg-rose-500/10 border border-rose-500/20 rounded-2xl flex items-center justify-center text-rose-500 mb-8 group-hover:bg-rose-500 group-hover:text-white transition-all duration-500 shadow-lg shadow-rose-500/5">
                        <span class="material-icons-round text-3xl">styler</span>
                    </div>

                    <h3 class="text-2xl font-bold text-white mb-1">BUSANA</h3>
                    <p class="text-[11px] text-rose-500 font-black uppercase tracking-widest mb-6">Fashion Design &
                        Production</p>

                    <div class="flex flex-wrap gap-2 mb-8">
                        @foreach (['Fashion Design', 'Pattern Making', 'Digital', 'Couture', 'MUA'] as $skill)
                            <span
                                class="px-3 py-1 bg-slate-950 border border-slate-800 rounded-lg text-[10px] font-bold text-slate-500 group-hover:text-rose-400 group-hover:border-rose-500/30 transition-all uppercase">
                                {{ $skill }}
                            </span>
                        @endforeach
                    </div>

                    <div class="pt-6 border-t border-slate-800 flex items-center justify-between">
                        <span
                            class="text-[10px] font-bold text-slate-600 uppercase tracking-tighter italic group-hover:text-rose-400 transition-colors">Industrial
                            Standard</span>
                        <span
                            class="material-icons-round text-slate-700 group-hover:text-rose-500 transition-colors">north_east</span>
                    </div>
                </div>

                <div
                    class="group relative p-8 bg-slate-900/50 border border-slate-800 rounded-[2rem] hover:border-emerald-500/30 transition-all duration-500 hover:-translate-y-2 backdrop-blur-sm">
                    <div
                        class="absolute top-6 right-8 text-emerald-500/5 group-hover:text-emerald-500/10 transition-colors">
                        <span class="material-icons-round text-8xl">router</span>
                    </div>

                    <div
                        class="w-14 h-14 bg-emerald-500/10 border border-emerald-500/20 rounded-2xl flex items-center justify-center text-emerald-500 mb-8 group-hover:bg-emerald-500 group-hover:text-white transition-all duration-500 shadow-lg shadow-emerald-500/5">
                        <span class="material-icons-round text-3xl">lan</span>
                    </div>

                    <h3 class="text-2xl font-bold text-white mb-1">KOMPUTER</h3>
                    <p class="text-[11px] text-emerald-500 font-black uppercase tracking-widest mb-6">Network &
                        Telecommunication</p>

                    <div class="flex flex-wrap gap-2 mb-8">
                        @foreach (['Cisco', 'Mikrotik', 'Cloud', 'Fiber Optic', 'Security'] as $skill)
                            <span
                                class="px-3 py-1 bg-slate-950 border border-slate-800 rounded-lg text-[10px] font-bold text-slate-500 group-hover:text-emerald-400 group-hover:border-emerald-500/30 transition-all uppercase">
                                {{ $skill }}
                            </span>
                        @endforeach
                    </div>

                    <div class="pt-6 border-t border-slate-800 flex items-center justify-between">
                        <span
                            class="text-[10px] font-bold text-slate-600 uppercase tracking-tighter italic group-hover:text-emerald-400 transition-colors">Academy
                            Partner</span>
                        <span
                            class="material-icons-round text-slate-700 group-hover:text-emerald-500 transition-colors">north_east</span>
                    </div>
                </div>

                <div
                    class="group relative p-8 bg-slate-900/50 border border-slate-800 rounded-[2rem] hover:border-orange-500/30 transition-all duration-500 hover:-translate-y-2 backdrop-blur-sm">
                    <div class="absolute top-6 right-8 text-orange-500/5 group-hover:text-orange-500/10 transition-colors">
                        <span class="material-icons-round text-8xl">precision_manufacturing</span>
                    </div>

                    <div
                        class="w-14 h-14 bg-orange-500/10 border border-orange-500/20 rounded-2xl flex items-center justify-center text-orange-500 mb-8 group-hover:bg-orange-500 group-hover:text-white transition-all duration-500 shadow-lg shadow-orange-500/5">
                        <span class="material-icons-round text-3xl">settings_input_component</span>
                    </div>

                    <h3 class="text-2xl font-bold text-white mb-1">OTOMOTIF</h3>
                    <p class="text-[11px] text-orange-500 font-black uppercase tracking-widest mb-6">Light Vehicle
                        Engineering</p>

                    <div class="flex flex-wrap gap-2 mb-8">
                        @foreach (['Engine', 'EFI System', 'AutoCAD', 'Braking', 'Chassis'] as $skill)
                            <span
                                class="px-3 py-1 bg-slate-950 border border-slate-800 rounded-lg text-[10px] font-bold text-slate-500 group-hover:text-orange-400 group-hover:border-orange-500/30 transition-all uppercase">
                                {{ $skill }}
                            </span>
                        @endforeach
                    </div>

                    <div class="pt-6 border-t border-slate-800 flex items-center justify-between">
                        <span
                            class="text-[10px] font-bold text-slate-600 uppercase tracking-tighter italic group-hover:text-orange-400 transition-colors">Practical
                            Training</span>
                        <span
                            class="material-icons-round text-slate-700 group-hover:text-orange-500 transition-colors">north_east</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="alumni-feedback" class="py-20 bg-slate-950 relative overflow-hidden" x-data="{ openForm: false }">
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="text-center mb-16">
                <p class="text-emerald-400 font-bold uppercase tracking-[0.3em] text-[10px] mb-3">Community Voices</p>
                <h2 class="text-4xl font-black text-white tracking-tighter">ALUMNI <span
                        class="text-slate-500">STORY.</span></h2>
                <p class="text-slate-400 mt-4 max-w-xl mx-auto text-sm italic">"Dari sekolah untuk dunia. Bagikan motto,
                    kesan, atau saran untuk pengembangan Tera App."</p>

                <button @click="openForm = !openForm"
                    class="mt-8 px-6 py-3 bg-white/5 border border-white/10 hover:border-emerald-500/50 text-white text-xs font-black rounded-xl uppercase tracking-widest transition-all flex items-center gap-2 mx-auto group">
                    <span class="material-icons-round text-emerald-400 group-hover:rotate-12 transition-transform"
                        x-text="openForm ? 'close' : 'auto_awesome'">auto_awesome</span>
                    <span x-text="openForm ? 'Tutup Form' : 'Bagikan Ceritamu'">Bagikan Ceritamu</span>
                </button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                <div class="lg:col-span-5" x-show="openForm" x-transition ... x-cloak>
                    <div class="bg-white/5 backdrop-blur-xl border border-emerald-500/20 p-8 rounded-[2rem]">
                        <form action="#" method="POST" class="space-y-5">
                            @csrf
                            <div>
                                <label
                                    class="text-[10px] font-black text-emerald-400 uppercase tracking-widest ml-1 mb-2 block">Kategori
                                    Pesan</label>
                                <select name="type"
                                    class="w-full bg-slate-900 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-emerald-500 outline-none">
                                    <option value="motto">Motto Hidup / Motivasi</option>
                                    <option value="kesan">Kesan & Pesan Sekolah</option>
                                    <option value="saran">Saran Pengembangan Tera</option>
                                </select>
                            </div>

                            <div>
                                <label
                                    class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 mb-2 block">Nama
                                    Alumni & Angkatan</label>
                                <input type="text" placeholder="Ahmad - Angkatan 2024"
                                    class="w-full bg-slate-900 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>

                            <div>
                                <label
                                    class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 mb-2 block">Isi
                                    Cerita / Motto</label>
                                <textarea rows="4" placeholder="Tuliskan pengalaman, motto, atau saran Anda..."
                                    class="w-full bg-slate-900 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-emerald-500 outline-none resize-none"></textarea>
                            </div>

                            <button type="submit"
                                class="w-full py-4 bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-black rounded-xl transition-all flex items-center justify-center gap-2 uppercase tracking-widest text-[10px]">
                                <span class="material-icons-round text-sm">celebration</span> Kirim Cerita
                            </button>
                        </form>
                    </div>
                </div>

                <div :class="openForm ? 'lg:col-span-7' : 'lg:col-span-12 max-w-4xl mx-auto w-full'"
                    class="transition-all duration-500 space-y-4" x-data="{
                        active: 0,
                        stories: [
                            { name: 'Riana Hanum', year: '2022', type: 'Motto Hidup', initial: 'RH', text: 'Pinter teknologi itu wajib, tapi adab tetap yang utama. Teruslah belajar tanpa melupakan akar religi.' },
                            { name: 'Ahmad Ma\'ruf', year: '2023', type: 'Kesan Pesan', initial: 'AM', text: 'Fasilitas di SMK ini bener-bener ngebantu saya siap kerja di industri software house.' },
                            { name: 'Siti Lathifah', year: '2021', type: 'Saran App', initial: 'SL', text: 'Semoga Tera App kedepannya punya fitur mentoring alumni ke adik kelas.' },
                            { name: 'Fahri Khoirul', year: '2024', type: 'Motto Hidup', initial: 'FK', text: 'Coding itu seni, jangan cuma terpaku pada syntax, tapi pahami logikanya.' },
                            { name: 'Dwi Wahyuni', year: '2020', type: 'Kesan Pesan', initial: 'DW', text: 'SMK NU Al Hidayah bukan cuma tempat belajar IT, tapi juga tempat belajar akhlak.' }
                        ],
                        init() {
                            // Interval otomatis
                            setInterval(() => {
                                this.next();
                            }, 5000);
                        },
                        next() {
                            this.active = (this.active + 1) % this.stories.length;
                        }
                    }">

                    <div class="flex items-center gap-4 mb-6 overflow-x-auto pb-2 no-scrollbar">
                        <button
                            class="px-5 py-2 bg-emerald-500 text-slate-950 text-[10px] font-black rounded-full uppercase tracking-widest shrink-0">Discovery</button>
                        <div class="h-4 w-px bg-white/10 mx-2"></div>
                        <p class="text-[9px] text-slate-500 font-bold uppercase tracking-widest italic animate-pulse">
                            Auto-switching stories...</p>
                    </div>

                    <div class="relative min-h-[220px] md:min-h-[180px] overflow-hidden">
                        <template x-for="(story, index) in stories" :key="index">
                            <div x-show="active === index" x-transition:enter="transition ease-out duration-500 delay-200"
                                x-transition:enter-start="opacity-0 translate-x-full"
                                x-transition:enter-end="opacity-100 translate-x-0"
                                x-transition:leave="transition ease-in duration-500 absolute"
                                x-transition:leave-start="opacity-100 translate-x-0"
                                x-transition:leave-end="opacity-0 -translate-x-full" class="inset-0 w-full">
                                <div
                                    class="p-8 bg-white/5 border border-white/10 rounded-[2.5rem] hover:bg-white/[0.07] transition-all relative group overflow-hidden shadow-2xl shadow-emerald-500/5">
                                    <span
                                        class="absolute top-4 right-8 text-7xl font-serif text-emerald-500/10 group-hover:text-emerald-500/20 transition-colors">“</span>

                                    <div class="flex justify-between items-start mb-6 relative z-10">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-blue-600 rounded-2xl flex items-center justify-center text-sm font-black text-white shadow-lg shadow-emerald-500/20"
                                                x-text="story.initial"></div>
                                            <div>
                                                <h4 class="text-white text-base font-bold" x-text="story.name"></h4>
                                                <p
                                                    class="text-[10px] text-emerald-400 font-bold uppercase tracking-widest">
                                                    Alumni <span x-text="story.year"></span></p>
                                            </div>
                                        </div>
                                        <span
                                            class="px-3 py-1 bg-white/5 border border-white/10 text-slate-400 text-[8px] font-black rounded-md uppercase tracking-tighter"
                                            x-text="story.type"></span>
                                    </div>

                                    <p class="text-slate-300 text-base leading-relaxed font-medium italic relative z-10"
                                        x-text="'&quot;' + story.text + '&quot;'"></p>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="flex justify-center gap-2 pt-4">
                        <template x-for="(story, index) in stories" :key="index">
                            <button @click="active = index"
                                :class="active === index ? 'w-10 bg-emerald-500' : 'w-2 bg-white/10 hover:bg-emerald-500/40'"
                                class="h-1.5 rounded-full transition-all duration-500">
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="monitoring-prakerin" class="py-12 md:py-20 bg-[#020617] font-sans text-slate-200 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 md:px-6">

            <div
                class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 border-b border-white/5 pb-8 md:pb-10 gap-6">
                <div class="w-full">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full rounded-full bg-emerald-500 opacity-20"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </div>
                        <span class="text-[10px] font-bold tracking-[0.3em] text-emerald-500 uppercase">Live Update</span>
                    </div>
                    <h2 class="text-3xl md:text-5xl font-light tracking-tight text-white leading-tight italic">
                        Aktivitas <span class="font-bold not-italic text-emerald-400">Prakerin</span>
                    </h2>
                </div>

                <div class="grid grid-cols-2 w-full md:w-auto gap-4 md:gap-12">
                    <div class="border-l border-emerald-500/30 pl-4">
                        <p class="text-[9px] text-slate-500 uppercase font-black tracking-widest mb-3">Partners</p>

                        <div class="flex items-center">
                            <div class="flex -space-x-3 mr-4">
                                @foreach (range(1, 4) as $i)
                                    <div class="inline-block h-9 w-9 rounded-full ring-2 ring-[#020617] overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:z-20 group"
                                        style="transform: rotate({{ $i % 2 == 0 ? '-8deg' : '12deg' }})">
                                        {{-- Menggunakan random avatar dari i-pravatar.cc --}}
                                        <img src="https://i.pravatar.cc/100?img={{ $i + 10 }}"
                                            class="h-full w-full object-cover grayscale group-hover:grayscale-0 transition-all shadow-lg"
                                            alt="Partner">
                                    </div>
                                @endforeach

                                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-500 ring-2 ring-[#020617] shadow-[0_0_15px_rgba(16,185,129,0.3)] z-10"
                                    style="transform: rotate(-15deg) translateY(-2px);">
                                    <span class="text-[10px] font-black text-slate-950">{{ $totalMitra }} +</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border-l border-emerald-500/30 pl-4">
                        <p class="text-[9px] text-slate-500 uppercase font-black tracking-widest mb-3">Active</p>
                        <div class="flex items-baseline gap-1">
                            <p class="text-2xl font-bold text-white tracking-tighter">{{ $totalSesi }}</p>
                            <span class="text-[10px] text-slate-600 font-bold uppercase italic">Sesi</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="swiper monitoringSwiper overflow-hidden">
                <div class="swiper-wrapper">
                    {{-- Gunakan take(15) agar tidak merender ribuan data yang bikin crash --}}
                    @forelse(collect($monitoringData['data'] ?? [])->take(15) as $m)
                        <div class="swiper-slide !h-auto">
                            <div
                                class="group h-full bg-[#0f172a]/50 backdrop-blur-sm border border-white/5 rounded-2xl p-4 transition-all duration-500 hover:bg-[#0f172a] hover:border-emerald-500/30">
                                <div class="relative aspect-[4/3] rounded-xl overflow-hidden mb-5 bg-slate-800">
                                    <img src="{{ $m['photo'] ?? '...' }}" loading="lazy"
                                        class="w-full h-full object-cover opacity-70 group-hover:opacity-100 group-hover:scale-105 transition-all duration-700"
                                        alt="Activity">
                                    <div
                                        class="absolute inset-0 bg-gradient-to-t from-[#0f172a] via-transparent to-transparent">
                                    </div>

                                    <div
                                        class="absolute bottom-3 left-3 px-2 py-1 bg-black/60 backdrop-blur-md rounded-md text-[9px] font-bold text-white uppercase tracking-tighter border border-white/10">
                                        {{ $m['time_ago'] }}
                                    </div>
                                </div>

                                <div class="space-y-4">
                                    <h3
                                        class="text-sm md:text-base font-bold text-white leading-snug group-hover:text-emerald-400 transition-colors line-clamp-2 uppercase tracking-tight">
                                        {{ $m['place'] }}
                                    </h3>

                                    <div class="flex items-center justify-between pt-4 border-t border-white/5">
                                        <div class="flex flex-col">
                                            <span
                                                class="text-[8px] text-slate-500 uppercase font-black tracking-widest">Mentor</span>
                                            <span
                                                class="text-[11px] text-slate-300 font-medium max-w-[100px]">{{ $m['mentor'] }}</span>
                                        </div>
                                        <div
                                            class="w-8 h-8 rounded-full border border-white/10 flex items-center justify-center text-slate-500 group-hover:bg-emerald-500 group-hover:text-slate-950 transition-all">
                                            <span class="material-icons-round text-sm">north_east</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                </div>
            </div>

            <div class="mt-12 flex flex-col md:flex-row items-center justify-between gap-8 border-t border-white/5 pt-10">
                <div class="monitoring-pagination flex gap-2"></div>

                <a href="https://prakerin.skahida.sch.id" target="_blank"
                    class="flex items-center gap-4 text-slate-400 hover:text-white transition-all group">
                    <span class="text-[10px] font-black uppercase tracking-[0.3em]">Tera Prakerin</span>
                    <span class="w-10 h-[1px] bg-slate-800 group-hover:bg-emerald-500 transition-all"></span>
                    <span class="material-icons-round text-base">sensors</span>
                </a>
            </div>
        </div>
    </section>
    <section id="guru" class="py-32 bg-slate-950 text-white relative overflow-hidden">
        <div
            class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-4xl h-full bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-slate-800/40 via-slate-950 to-slate-950 pointer-events-none">
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="text-center mb-20">
                <p class="text-emerald-500 font-black uppercase tracking-[0.4em] text-[10px] mb-4">Academic Learning Unit
                </p>
                <h2 class="text-4xl md:text-5xl font-black text-white tracking-tighter mb-4">Tenaga <span
                        class="text-slate-500">Profesional.</span></h2>
                <p class="text-slate-400 max-w-2xl mx-auto font-medium">Dedikasi para tenaga pendidik dan instruktur
                    profesional dalam membentuk talenta ahli yang kompeten dan siap industri.</p>
            </div>

            @if ($teachers->isEmpty())
                <div class="text-center py-10 border border-dashed border-slate-700 rounded-3xl">
                    <span class="material-icons-round text-4xl text-slate-600 mb-2">engineering</span>
                    <p class="text-slate-500 font-bold text-xs uppercase tracking-widest">Data Akademik Sedang
                        Disinkronisasi</p>
                </div>
            @else
                <div class="swiper teacherSwiper !pb-20">
                    <div class="swiper-wrapper">
                        @foreach ($teachers as $teacher)
                            <div class="swiper-slide !h-auto">
                                <div
                                    class="group relative bg-white/5 border border-white/10 rounded-[2rem] overflow-hidden hover:bg-white/10 transition-all duration-500 h-full">
                                    <div class="aspect-[3/4] overflow-hidden relative">
                                        <img src="{{ $teacher->photo ? asset('storage/' . $teacher->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($teacher->name) . '&background=020617&color=10b981&size=512' }}"
                                            alt="{{ $teacher->name }}"
                                            class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 group-hover:scale-105">

                                        <div
                                            class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent opacity-90 group-hover:opacity-70 transition-opacity">
                                        </div>

                                        <div
                                            class="absolute bottom-0 left-0 w-full p-5 translate-y-2 group-hover:translate-y-0 transition-transform">
                                            <h3 class="text-sm md:text-base font-bold text-white mb-1 leading-tight">
                                                {{ $teacher->name }}</h3>
                                            <p class="text-[9px] font-black uppercase tracking-widest text-emerald-400">
                                                {{ $teacher->position ?? 'Tenaga Pendidik' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="swiper-pagination !bottom-0"></div>
                </div>
            @endif
        </div>
    </section>

    <section id="pengumuman" class="py-32 bg-white relative" x-data="pengumuman()">
        <div class="max-w-5xl mx-auto px-6">
            <div class="text-center mb-16">
                <span class="material-icons-round text-5xl text-emerald-500 mb-4">verified</span>
                <h2 class="text-4xl font-black text-slate-900 tracking-tighter mb-4">Hasil Seleksi Diagnostik</h2>
                <p class="text-slate-500 font-medium">Transparansi kelulusan calon talenta digital SMK NU Al Hidayah.</p>
            </div>

            <div class="bg-slate-50 rounded-[3rem] p-4 md:p-8 border border-slate-100">
                <div class="relative mb-8">
                    <span
                        class="material-icons-round absolute left-6 top-1/2 -translate-y-1/2 text-slate-400">search</span>
                    <input type="text" x-model="search" placeholder="Cari Nama Lengkap Anda..."
                        class="w-full bg-white border-none rounded-2xl py-6 pl-16 pr-8 shadow-sm focus:ring-4 focus:ring-emerald-500/10 font-bold text-slate-700 transition-all">
                </div>

                <div class="space-y-3 max-h-[500px] overflow-y-auto pr-2 custom-scrollbar">
                    <template x-for="s in filteredStudents" :key="s.regNumber">
                        <div
                            class="bg-white p-5 rounded-2xl flex flex-col md:flex-row md:items-center justify-between gap-4 border border-slate-100 hover:shadow-md transition-all">
                            <div class="flex items-center gap-5">
                                <div
                                    class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 font-black text-xs">
                                    #ID
                                </div>
                                <div>
                                    <h4 class="font-black text-slate-800 uppercase tracking-tight" x-text="s.full_name">
                                    </h4>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase" x-text="s.major.name"></p>
                                </div>
                            </div>
                            <div class="flex items-center justify-between md:justify-end gap-6">
                                <div class="text-right">
                                    <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest">No.
                                        Registrasi
                                    </p>
                                    <p class="text-xs font-bold text-slate-600" x-text="s.regNumber"></p>
                                </div>
                                <div
                                    class="px-4 py-2 bg-emerald-500 text-slate-900 text-[10px] font-black rounded-lg uppercase tracking-widest">
                                    Lulus
                                </div>
                            </div>
                        </div>
                    </template>

                    <div x-show="filteredStudents.length === 0" class="py-20 text-center">
                        <span class="material-icons-round text-4xl text-slate-200 mb-2">find_in_page</span>
                        <p class="text-slate-400 font-bold text-sm uppercase tracking-widest">Data tidak ditemukan</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="berita" class="py-32 bg-slate-900 text-white relative overflow-hidden">
        <div
            class="absolute top-0 right-0 w-full h-full bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-10">
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row items-center justify-between mb-20">
                <div>
                    <h2 class="text-4xl md:text-5xl font-black tracking-tighter mb-2">Berita <span
                            class="text-emerald-500 italic">Terkini.</span></h2>
                    <p class="text-slate-400">Liputan kegiatan dan inovasi terbaru dari lingkungan sekolah.</p>
                </div>
                <a href="/news/all"
                    class="mt-8 md:mt-0 px-8 py-4 bg-white/5 border border-white/10 rounded-2xl font-black uppercase tracking-widest text-[10px] hover:bg-white/10 transition-all">
                    Lihat Semua Berita
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                @foreach ($news as $item)
                    <article class="group">
                        <div class="relative rounded-[2.5rem] overflow-hidden mb-6 aspect-video">
                            <img src="{{ asset('storage/thumbnails/' . $item->thumbnail) }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                alt="{{ $item->title }}">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent opacity-60">
                            </div>
                            <div
                                class="absolute top-6 left-6 px-4 py-1.5 bg-emerald-500 text-slate-950 text-[9px] font-black uppercase tracking-widest rounded-full">
                                {{ $item->category ? $item->category->name : 'General' }}
                            </div>
                        </div>

                        <div
                            class="flex items-center gap-3 text-slate-500 text-[10px] font-bold uppercase tracking-widest mb-4">
                            <span class="flex items-center gap-1"><span
                                    class="material-icons-round text-xs">schedule</span>
                                {{ \Carbon\Carbon::parse($item->publish_date)->diffForHumans() }}</span>
                            <span class="w-1 h-1 bg-slate-700 rounded-full"></span>
                            <span class="flex items-center gap-1"><span
                                    class="material-icons-round text-xs">visibility</span> {{ $item->views }}
                                Views</span>
                        </div>

                        <h3 class="text-xl font-bold leading-tight mb-4 group-hover:text-emerald-400 transition-colors">
                            {{ $item->title }}
                        </h3>

                        <p class="text-slate-400 text-sm line-clamp-2 mb-6 leading-relaxed">
                            {{ $item->short_description }}
                        </p>

                        <a href="{{ route('news.show', $item->slug) }}"
                            class="inline-flex items-center gap-3 text-[10px] font-black uppercase tracking-[0.2em] text-emerald-500 hover:gap-5 transition-all">
                            Baca Selengkapnya <span class="material-icons-round text-sm">east</span>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <footer class="py-12 bg-slate-950 text-center border-t border-white/5">
        <p class="text-[10px] font-black text-slate-600 uppercase tracking-[0.5em]">SMK NU AL HIDAYAH KUDUS • PINTER
            TEKNOLOGI ORA LALI NGAJI</p>
    </footer>

    @push('scripts')
        <style>
            .custom-scrollbar::-webkit-scrollbar {
                width: 5px;
            }

            .custom-scrollbar::-webkit-scrollbar-track {
                background: transparent;
            }

            .custom-scrollbar::-webkit-scrollbar-thumb {
                background: #10b981;
                border-radius: 10px;
            }
        </style>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                new Swiper(".teacherSwiper", {
                    // Pengaturan Grid 2 Baris
                    grid: {
                        rows: 2,
                        fill: 'row'
                    },
                    slidesPerView: 2,
                    spaceBetween: 15,

                    // Fitur Autoplay (Auto Slide)
                    autoplay: {
                        delay: 4000, // Geser setiap 4 detik
                        disableOnInteraction: false, // Tetap auto slide meski user sudah klik-klik
                        pauseOnMouseEnter: true, // Berhenti saat kursor di atas foto guru
                    },

                    // Kecepatan transisi slide (ms)
                    speed: 800,

                    pagination: {
                        el: ".swiper-pagination",
                        clickable: true,
                        dynamicBullets: true, // Membuat bullet pagination lebih dinamis jika data banyak
                    },

                    // Responsive Breakpoints
                    breakpoints: {
                        768: {
                            slidesPerView: 3,
                            grid: {
                                rows: 2
                            },
                            spaceBetween: 20
                        },
                        1024: {
                            slidesPerView: 5,
                            grid: {
                                rows: 2
                            },
                            spaceBetween: 24
                        }
                    },

                    grabCursor: true,
                });
            });


            new Swiper(".monitoringSwiper", {
                // Pengaturan Mobile-Friendly
                slidesPerView: 1.25,
                spaceBetween: 16,
                slidesOffsetBefore: 0,
                slidesOffsetAfter: 0,
                grabCursor: true,

                // Performa
                watchSlidesProgress: true,
                preloadImages: false,
                lazy: true,

                // Efek Smooth
                speed: 900,
                easing: 'cubic-bezier(0.25, 1, 0.5, 1)',

                autoplay: {
                    delay: 4000,
                    disableOnInteraction: true, // Berhenti jika di-touch agar stabil
                },

                pagination: {
                    el: ".monitoring-pagination",
                    clickable: true,
                },

                breakpoints: {
                    768: {
                        slidesPerView: 2.5,
                        spaceBetween: 24,
                    },
                    1024: {
                        slidesPerView: 3.8,
                        spaceBetween: 28,
                    }
                }
            });

            const swiper = new Swiper('.appSlider', {
                // Pengaturan dasar
                slidesPerView: 1,
                spaceBetween: 20,
                grabCursor: true, // Supaya kursor berubah jadi tangan saat di-hover
                loop: false, // Ubah ke true jika ingin slide balik lagi ke awal otomatis

                // Tombol Navigasi
                navigation: {
                    nextEl: '.swiper-next',
                    prevEl: '.swiper-prev',
                },

                // Responsif (Menentukan jumlah slide yang tampil di tiap ukuran layar)
                breakpoints: {
                    // Layar HP (Mobile)
                    640: {
                        slidesPerView: 1.5,
                        spaceBetween: 20,
                    },
                    // Layar Tablet
                    768: {
                        slidesPerView: 2.2,
                        spaceBetween: 25,
                    },
                    // Layar Laptop/PC
                    1024: {
                        slidesPerView: 3.2,
                        spaceBetween: 30,
                    },
                    // Layar Besar (Desktop)
                    1280: {
                        slidesPerView: 4,
                        spaceBetween: 30,
                    }
                }
            });

            function pengumuman() {
                return {
                    search: '',
                    students: @json($acceptedStudents),
                    get filteredStudents() {
                        if (!this.search) return this.students;
                        return this.students.filter(s =>
                            s.full_name.toLowerCase().includes(this.search.toLowerCase())
                        );
                    }
                }
            }
        </script>
    @endpush
@endsection
