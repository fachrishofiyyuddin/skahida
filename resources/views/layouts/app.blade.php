<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title') — AHA Management System</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap"
        rel="stylesheet">

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs" defer></script>

    <style>
        :root {
            --sidebar-width: 280px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #fcfdfe;
            color: #0f172a;
        }

        .brand-font {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Sidebar Glass Effect */
        .sidebar-glass {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-right: 1px solid #f1f5f9;
        }

        .nav-link {
            transition: all 0.3s ease;
        }

        .nav-link.active {
            background: #0f172a;
            color: white !important;
            box-shadow: 0 10px 15px -3px rgba(15, 23, 42, 0.2);
        }

        .main-content {
            margin-left: var(--sidebar-width);
            transition: all 0.3s ease;
        }

        @media (max-width: 1024px) {
            .main-content {
                margin-left: 0;
            }

            .sidebar-hidden {
                transform: translateX(-100%);
            }
        }

        /* Memastikan Icon Terender */
        .material-icons {
            display: inline-flex;
            vertical-align: middle;
            line-height: 1;
        }
    </style>
    @stack('styles')
</head>

<body x-data="{ sidebarOpen: false }">

    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed inset-y-0 left-0 z-50 w-[280px] sidebar-glass transition-transform duration-300 ease-in-out lg:block">

        <div class="p-8 h-full flex flex-col">
            <div class="flex items-center gap-3 mb-10">
                <div class="w-10 h-10 bg-slate-900 rounded-xl flex items-center justify-center shadow-lg">
                    <img src="{{ asset('assets/logo/logo.png') }}" class="w-6 h-6 object-contain invert" alt="AHA">
                </div>
                <div>
                    <h2 class="brand-font text-lg font-black tracking-tighter text-slate-900 leading-none">TERA <span
                            class="text-emerald-500">CORE</span></h2>
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mt-1">Management</p>
                </div>
            </div>

            <nav class="space-y-2 flex-1">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4 ml-4">Main Menu</p>

                <a href="/dashboard"
                    class="nav-link flex items-center gap-4 px-5 py-3.5 rounded-2xl text-sm font-bold {{ request()->is('dashboard') ? 'active text-white' : 'text-slate-500 hover:bg-slate-50' }}">
                    <span class="material-icons text-xl">dashboard</span> Dashboard
                </a>

                <a href="{{ route('news.index') }}"
                    class="nav-link flex items-center gap-4 px-5 py-3.5 rounded-2xl text-sm font-bold {{ request()->is('news*') ? 'active text-white' : 'text-slate-500 hover:bg-slate-50' }}">
                    <span class="material-icons text-xl">auto_stories</span> Artikel & Berita
                </a>

                <a href="{{ route('teachers.index') }}"
                    class="nav-link flex items-center gap-4 px-5 py-3.5 rounded-2xl text-sm font-bold {{ request()->is('teachers*') ? 'active text-white' : 'text-slate-500 hover:bg-slate-50' }}">
                    <span class="material-icons text-xl">badge</span> Data Guru
                </a>

                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4 mt-8 ml-4">Resources</p>

                <a href="/" target="_blank"
                    class="nav-link flex items-center gap-4 px-5 py-3.5 rounded-2xl text-sm font-bold text-slate-500 hover:bg-emerald-50 hover:text-emerald-600">
                    <span class="material-icons text-xl text-emerald-500">language</span> View Website
                </a>
            </nav>

            <div class="mt-auto pt-6 border-t border-slate-100">
                <div class="p-4 bg-slate-900 rounded-2xl flex items-center gap-3">
                    <div
                        class="w-8 h-8 rounded-lg bg-emerald-500 flex items-center justify-center text-white font-bold text-xs">
                        {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-[10px] font-bold text-white truncate">
                            {{ auth()->user()->name ?? 'Administrator' }}</p>
                        <p class="text-[8px] font-medium text-slate-400 uppercase tracking-widest">Master Admin</p>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <header
        class="fixed top-0 right-0 left-0 lg:left-[280px] z-40 bg-white/80 backdrop-blur-md border-b border-slate-100">
        <div class="h-20 px-8 flex items-center justify-between">
            <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-slate-900 p-2 bg-slate-50 rounded-lg">
                <span class="material-icons">menu</span>
            </button>

            <div class="hidden lg:block">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest">AHA Console Core 2.0</h3>
            </div>

            <div class="flex items-center gap-4">
                <button
                    class="w-10 h-10 flex items-center justify-center text-slate-400 hover:bg-slate-50 rounded-xl transition-all">
                    <span class="material-icons">notifications</span>
                </button>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-2 px-4 py-2 bg-rose-50 text-rose-600 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-rose-100 transition-all">
                        <span class="material-icons text-sm">logout</span>
                        <span class="hidden sm:inline">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="main-content min-h-screen pt-28 pb-12 px-6 lg:px-10">
        <div class="max-w-7xl mx-auto">
            @yield('content')
        </div>
    </main>

    <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-950/20 backdrop-blur-sm z-40 lg:hidden">
    </div>

    @stack('scripts')
</body>

</html>
