@extends('layouts.app')

@section('title', 'Terminal Dashboard')

@section('content')
    <div class="relative mb-12 reveal">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 text-[10px] font-black uppercase tracking-[0.2em] mb-4">
                    <span class="material-icons text-sm">security</span> Core System v2.0
                </div>
                <h1 class="text-3xl md:text-4xl font-black text-slate-900 tracking-tighter">
                    Control <span class="text-slate-400 font-light italic">Center.</span>
                </h1>
                <p class="mt-2 text-slate-500 font-medium">Selamat datang di pusat kendali ekosistem digital SMK NU Al
                    Hidayah.</p>
            </div>

            <div class="flex items-center gap-3">
                <div class="text-right hidden md:block">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Server Status</p>
                    <p class="text-xs font-bold text-emerald-500 flex items-center justify-end gap-1">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span> Optimal
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 reveal">

        @php
            $menus = [
                [
                    'title' => 'Main Website',
                    'desc' => 'Preview live version',
                    'icon' => 'language',
                    'link' => '/',
                    'color' => 'emerald',
                ],
                [
                    'title' => 'Article Desk',
                    'desc' => 'Manage news & updates',
                    'icon' => 'auto_stories',
                    'link' => route('news.index'),
                    'color' => 'blue',
                ],
                [
                    'title' => 'Taxonomy',
                    'desc' => 'News categories',
                    'icon' => 'account_tree',
                    'link' => route('news-categories.index'),
                    'color' => 'teal',
                ],
                [
                    'title' => 'Faculty Data',
                    'desc' => 'Teachers & staff',
                    'icon' => 'badge',
                    'link' => route('teachers.index'),
                    'color' => 'indigo',
                ],
                [
                    'title' => 'Vocational',
                    'desc' => 'Majors & programs',
                    'icon' => 'token',
                    'link' => '#',
                    'color' => 'purple',
                ],
                [
                    'title' => 'Achievements',
                    'desc' => 'Student awards',
                    'icon' => 'military_tech',
                    'link' => '#',
                    'color' => 'orange',
                ],
                [
                    'title' => 'Media Assets',
                    'desc' => 'Gallery & storage',
                    'icon' => 'grid_view',
                    'link' => '#',
                    'color' => 'pink',
                ],
                [
                    'title' => 'Switchboard',
                    'desc' => 'School contact info',
                    'icon' => 'hub',
                    'link' => '#',
                    'color' => 'slate',
                ],
            ];
        @endphp

        @foreach ($menus as $menu)
            <a href="{{ $menu['link'] }}"
                class="group relative bg-white rounded-[2rem] p-8 border border-slate-100 shadow-xl shadow-slate-200/40 hover:shadow-2xl hover:shadow-{{ $menu['color'] }}-500/10 hover:-translate-y-2 transition-all duration-500">
                <div
                    class="w-14 h-14 rounded-2xl bg-{{ $menu['color'] }}-50 text-{{ $menu['color'] }}-600 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-{{ $menu['color'] }}-500 group-hover:text-white transition-all duration-500">
                    <span class="material-icons text-3xl">{{ $menu['icon'] }}</span>
                </div>

                <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest mb-1">{{ $menu['title'] }}</h3>
                <p class="text-xs font-medium text-slate-400 group-hover:text-slate-600 transition-colors">
                    {{ $menu['desc'] }}</p>

                <div
                    class="absolute bottom-8 right-8 opacity-0 group-hover:opacity-100 group-hover:translate-x-2 transition-all duration-500">
                    <span class="material-icons text-{{ $menu['color'] }}-500">east</span>
                </div>
            </a>
        @endforeach

    </div>

    <div class="mt-12 grid grid-cols-1 lg:grid-cols-2 gap-6 reveal">
        <div class="bg-slate-900 rounded-[2.5rem] p-10 text-white relative overflow-hidden">
            <div class="absolute top-0 right-0 p-8 opacity-10">
                <span class="material-icons text-9xl">analytics</span>
            </div>
            <div class="relative z-10">
                <h4 class="text-[10px] font-black uppercase tracking-[0.4em] text-emerald-400 mb-2">Internal Analytics</h4>
                <p class="text-2xl font-bold tracking-tighter">Engagement Overview</p>
                <div class="mt-8 flex gap-8">
                    <div>
                        <p class="text-[9px] font-black uppercase tracking-widest text-slate-400">Total Views</p>
                        <p class="text-2xl font-black">2.4k</p>
                    </div>
                    <div class="w-px h-10 bg-slate-800"></div>
                    <div>
                        <p class="text-[9px] font-black uppercase tracking-widest text-slate-400">Articles</p>
                        <p class="text-2xl font-black">128</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-emerald-50 rounded-[2.5rem] p-10 border border-emerald-100 flex flex-col justify-center">
            <h4 class="text-[10px] font-black uppercase tracking-[0.4em] text-emerald-600 mb-2">Shortcuts</h4>
            <p class="text-2xl font-bold text-slate-900 tracking-tighter mb-6">Butuh bantuan teknis?</p>
            <div class="flex gap-4">
                <a href="https://wa.me/6287897315639" target="_blank"
                    class="px-6 py-3 bg-white border border-emerald-200 rounded-full text-[10px] font-black uppercase tracking-widest text-emerald-600 hover:bg-emerald-600 hover:text-white transition-all">
                    Hubungi IT Support
                </a>
            </div>
        </div>
    </div>
@endsection
