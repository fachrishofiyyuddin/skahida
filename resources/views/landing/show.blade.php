@extends('layouts.landing')

@section('title', $newsItem->title . ' — SMK NU Al Hidayah')

@section('head')
    <meta property="og:type" content="article" />
    <meta property="og:title" content="{{ $newsItem->title }}" />
    <meta property="og:description" content="{{ Str::limit(strip_tags($newsItem->content), 150) }}" />
    <meta property="og:image" content="{{ asset('storage/thumbnails/' . ($newsItem->thumbnail ?? 'default.jpg')) }}" />
    <meta property="og:url" content="{{ secure_url(request()->path()) }}" />
    <meta property="og:site_name" content="SMK AHA" />

    <style>
        .article-content p {
            line-height: 1.8;
            margin-bottom: 1.5rem;
            color: #475569;
            /* Slate 600 */
        }

        .article-content h2,
        .article-content h3 {
            font-weight: 800;
            color: #0f172a;
            margin-top: 2rem;
            margin-bottom: 1rem;
            letter-spacing: -0.025em;
        }
    </style>
@endsection

@section('content')
    <main class="relative min-h-screen bg-white pt-32 pb-24 overflow-hidden">

        <div class="absolute top-0 left-0 w-full h-[600px] bg-slate-50 -z-10"></div>
        <div class="absolute top-40 -left-20 w-96 h-96 bg-emerald-500/5 blur-[120px] rounded-full animate-pulse"></div>

        <div class="max-w-4xl mx-auto px-6 relative">

            <div class="flex flex-wrap items-center gap-3 mb-8 reveal">
                <a href="{{ route('news.all') }}"
                    class="text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-emerald-500 transition">Archives</a>
                <span class="material-icons-round text-xs text-slate-300">chevron_right</span>
                <span
                    class="px-4 py-1.5 bg-emerald-500/10 text-emerald-600 text-[9px] font-black uppercase tracking-widest rounded-full border border-emerald-500/20">
                    {{ $newsItem->category ? $newsItem->category->name : 'General' }}
                </span>
            </div>

            <header class="mb-12 reveal">
                <h1 class="text-3xl md:text-5xl font-black text-slate-900 leading-[1.15] tracking-tighter mb-8">
                    {{ $newsItem->title }}
                </h1>

                <div class="flex flex-wrap items-center justify-between gap-6 py-6 border-y border-slate-200/60">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 h-12 bg-slate-900 rounded-full flex items-center justify-center text-white overflow-hidden border-2 border-white shadow-md">
                            <span class="material-icons-round">person</span>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Published by</p>
                            <p class="text-sm font-bold text-slate-800">{{ $newsItem->author }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-8">
                        <div class="text-right">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Date</p>
                            <p class="text-sm font-bold text-slate-600">
                                {{ \Carbon\Carbon::parse($newsItem->publish_date)->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Readership</p>
                            <p class="text-sm font-bold text-emerald-600 flex items-center justify-end gap-1">
                                <span class="material-icons-round text-sm">visibility</span> {{ $newsItem->views }}
                            </p>
                        </div>
                    </div>
                </div>
            </header>

            <div class="relative rounded-[2.5rem] overflow-hidden shadow-2xl shadow-slate-200/50 mb-16 reveal">
                <img src="{{ asset('storage/thumbnails/' . $newsItem->thumbnail) }}"
                    class="w-full object-cover max-h-[500px]" alt="{{ $newsItem->title }}">
            </div>

            <article class="article-content reveal">
                <div class="prose prose-slate max-w-none prose-p:text-lg prose-headings:tracking-tighter">
                    {!! preg_replace(
                        '/<p[^>]*>/',
                        '<p class="text-slate-600 text-lg md:text-xl leading-relaxed mb-6">',
                        $newsItem->content,
                    ) !!}
                </div>

                <div
                    class="mt-20 p-8 rounded-[2rem] bg-slate-50 border border-slate-100 flex flex-col md:flex-row items-center justify-between gap-8">
                    <div class="flex flex-col gap-2">
                        <h4 class="text-lg font-black text-slate-900 tracking-tight">Suka dengan artikel ini?</h4>
                        <p class="text-sm text-slate-500 font-medium">Beri apresiasi kepada penulis kami.</p>
                    </div>

                    <div class="flex items-center gap-4">
                        <button id="likeBtn"
                            class="flex items-center gap-3 px-8 py-4 bg-white border border-slate-200 rounded-2xl font-black text-[10px] uppercase tracking-widest text-slate-400 hover:text-rose-500 hover:border-rose-200 hover:bg-rose-50 transition-all duration-300">
                            <span class="material-icons-round text-base">favorite_border</span>
                            <span id="likeText">Apresiasi</span>
                        </button>

                        <a href="{{ route('news.all') }}"
                            class="flex items-center gap-3 px-8 py-4 bg-slate-900 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-emerald-500 transition-all">
                            <span class="material-icons-round text-base">arrow_back</span>
                            Kembali
                        </a>
                    </div>
                </div>
            </article>

            <section class="mt-16 reveal">
                <div class="text-center mb-8">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em]">Spread the Innovation</p>
                </div>

                <div class="flex justify-center flex-wrap gap-4">
                    @php
                        $shares = [
                            [
                                'name' => 'WhatsApp',
                                'icon' => 'phone',
                                'color' => 'bg-[#25D366]',
                                'url' =>
                                    'https://wa.me/?text=' . urlencode($newsItem->title . ' - ' . url()->current()),
                            ],
                            [
                                'name' => 'Facebook',
                                'icon' => 'facebook',
                                'color' => 'bg-[#1877F2]',
                                'url' => 'https://www.facebook.com/sharer/sharer.php?u=' . url()->current(),
                            ],
                            [
                                'name' => 'Instagram',
                                'icon' => 'photo_camera',
                                'color' => 'bg-gradient-to-tr from-yellow-400 via-red-500 to-purple-600',
                                'url' => 'https://www.instagram.com/?url=' . url()->current(),
                            ],
                            [
                                'name' => 'Twitter',
                                'icon' => 'share',
                                'color' => 'bg-slate-900',
                                'url' => 'https://twitter.com/intent/tweet?url=' . url()->current(),
                            ],
                        ];
                    @endphp

                    @foreach ($shares as $share)
                        <a href="{{ $share['url'] }}" target="_blank"
                            class="{{ $share['color'] }} w-14 h-14 rounded-2xl flex items-center justify-center text-white shadow-lg hover:scale-110 transition-transform">
                            <span class="material-icons-round">{{ $share['icon'] }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        </div>
    </main>

    @push('scripts')
        <script>
            const likeBtn = document.getElementById('likeBtn');
            const likeText = document.getElementById('likeText');

            likeBtn.addEventListener('click', () => {
                const isLiked = likeBtn.classList.toggle('text-rose-500');
                likeBtn.classList.toggle('bg-rose-50');
                likeBtn.classList.toggle('border-rose-200');

                const icon = likeBtn.querySelector('.material-icons-round');
                if (isLiked) {
                    icon.textContent = 'favorite';
                    likeText.textContent = 'Tersukai';
                    likeBtn.classList.remove('text-slate-400');
                } else {
                    icon.textContent = 'favorite_border';
                    likeText.textContent = 'Apresiasi';
                    likeBtn.classList.add('text-slate-400');
                }
            });
        </script>
    @endpush
@endsection
