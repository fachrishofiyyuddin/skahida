@extends('layouts.landing')

@section('title', 'Semua Berita — SMK NU Al Hidayah')

@section('content')
    <main class="relative min-h-screen bg-white pt-32 pb-24 overflow-hidden" x-data="{ selectedCategory: '{{ request()->category }}' }">

        <div
            class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-[500px] bg-gradient-to-b from-slate-50 to-transparent -z-10">
        </div>
        <div class="absolute top-40 -left-20 w-96 h-96 bg-emerald-500/5 blur-[100px] rounded-full"></div>
        <div class="absolute top-20 -right-20 w-96 h-96 bg-blue-500/5 blur-[100px] rounded-full"></div>

        <div class="max-w-7xl mx-auto px-6 relative">

            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-8">
                <div class="max-w-2xl">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 text-[10px] font-black uppercase tracking-[0.2em] mb-4">
                        <span class="material-icons-round text-sm">auto_awesome</span> News & Updates
                    </div>
                    <h1 class="text-4xl md:text-5xl font-black text-slate-900 tracking-tighter">
                        Semua <span class="text-slate-400 font-light italic">Berita.</span>
                    </h1>
                    <p class="mt-4 text-slate-500 font-medium leading-relaxed">
                        Eksplorasi kumpulan berita, prestasi, dan dokumentasi kegiatan terbaru dari ekosistem SMK NU Al
                        Hidayah.
                    </p>
                </div>

                <div class="w-full md:w-auto">
                    <form action="{{ route('news.all') }}" method="GET"
                        class="flex flex-wrap items-center gap-3 bg-white p-2 rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100">

                        <div class="flex items-center gap-3 px-4 py-2 bg-slate-50 rounded-full border border-slate-100">
                            <span class="material-icons-round text-slate-400 text-sm">category</span>
                            <select x-model="selectedCategory" name="category"
                                class="bg-transparent border-none text-[11px] font-black uppercase tracking-widest text-slate-700 focus:ring-0 outline-none cursor-pointer">
                                <option value="">Semua Kategori</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        :selected="selectedCategory == '{{ $cat->id }}'">
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="submit"
                                class="bg-slate-900 text-white px-6 py-3 rounded-full hover:bg-emerald-500 transition-all duration-300 flex items-center gap-2 shadow-lg shadow-slate-900/10">
                                <span class="material-icons-round text-sm">filter_list</span>
                                <span class="text-[10px] font-black uppercase tracking-widest">Terapkan</span>
                            </button>

                            <button type="button" onclick="window.location.href='{{ route('news.all') }}'"
                                class="p-3 bg-slate-100 text-slate-500 rounded-full hover:bg-slate-200 transition-all shadow-sm">
                                <span class="material-icons-round text-sm">refresh</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @foreach ($newsItems as $item)
                    <article class="group reveal">
                        <div
                            class="relative rounded-[2rem] overflow-hidden mb-6 aspect-[4/3] shadow-lg shadow-slate-200/40">
                            <img src="{{ asset('storage/thumbnails/' . $item->thumbnail) }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                alt="{{ $item->title }}">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                            </div>

                            <div class="absolute top-4 left-4">
                                <span
                                    class="px-4 py-1.5 bg-white/90 backdrop-blur-md text-slate-900 text-[9px] font-black uppercase tracking-widest rounded-full shadow-sm border border-slate-100">
                                    {{ $item->category ? $item->category->name : 'General' }}
                                </span>
                            </div>
                        </div>

                        <div
                            class="flex items-center gap-3 text-slate-400 text-[9px] font-black uppercase tracking-[0.15em] mb-4 px-1">
                            <span class="flex items-center gap-1 text-emerald-600">
                                <span class="material-icons-round text-xs">calendar_today</span>
                                {{ \Carbon\Carbon::parse($item->publish_date)->translatedFormat('d M Y') }}
                            </span>
                            <span class="w-1 h-1 bg-slate-200 rounded-full"></span>
                            <span class="flex items-center gap-1">
                                <span class="material-icons-round text-xs text-slate-300">visibility</span>
                                {{ $item->views }} Views
                            </span>
                        </div>

                        <h3
                            class="text-lg font-bold leading-tight mb-3 group-hover:text-emerald-500 transition-colors px-1">
                            {{ $item->title }}
                        </h3>

                        <p class="text-slate-500 text-xs line-clamp-2 mb-6 leading-relaxed px-1">
                            {{ $item->short_description }}
                        </p>

                        <a href="{{ route('news.show', $item->slug) }}"
                            class="inline-flex items-center gap-3 text-[10px] font-black uppercase tracking-[0.2em] text-slate-900 group-hover:text-emerald-500 group-hover:gap-5 transition-all px-1">
                            Baca <span class="material-icons-round text-sm">east</span>
                        </a>
                    </article>
                @endforeach
            </div>

            @if ($newsItems->isEmpty())
                <div class="py-32 text-center bg-slate-50 rounded-[3rem] border border-dashed border-slate-200">
                    <div
                        class="w-20 h-20 bg-white rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-sm border border-slate-100 text-slate-300">
                        <span class="material-icons-round text-4xl">folder_off</span>
                    </div>
                    <h3 class="text-xl font-black text-slate-800 tracking-tight">Belum Ada Informasi</h3>
                    <p class="text-slate-500 text-sm mt-2 font-medium">Kategori ini belum memiliki arsip berita yang
                        dipublikasikan.</p>
                    <a href="{{ route('news.all') }}"
                        class="mt-8 inline-block text-[10px] font-black uppercase tracking-widest text-emerald-600 border-b-2 border-emerald-500/20 pb-1 hover:border-emerald-500 transition-all">Kembali
                        ke Semua Berita</a>
                </div>
            @endif

            @if (method_exists($newsItems, 'links'))
                <div class="mt-20">
                    {{ $newsItems->links() }}
                </div>
            @endif

        </div>
    </main>

    @push('scripts')
        <style>
            /* Modern Select Reset */
            select {
                appearance: none;
                -webkit-appearance: none;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
                background-repeat: no-repeat;
                background-position: right 0 center;
                background-size: 1rem;
                padding-right: 1.5rem !important;
            }

            /* Reveal Animation Classes are inherited from layout.landing */
        </style>
    @endpush
@endsection
