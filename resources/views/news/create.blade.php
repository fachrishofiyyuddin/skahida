@extends('layouts.app')

@section('title', 'Write New Article — Studio')

@section('content')
    <form action="{{ route('news.store') }}" method="POST" enctype="multipart/form-data" class="reveal">
        @csrf

        <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 text-[10px] font-black uppercase tracking-[0.2em] mb-4">
                    <span class="material-icons text-sm">edit_note</span> Composition Mode
                </div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tighter">
                    Write <span class="text-slate-400 font-light italic">Story.</span>
                </h1>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('news.index') }}"
                    class="px-6 py-3 rounded-2xl text-[11px] font-black uppercase tracking-widest text-slate-400 hover:text-slate-900 transition-all">
                    Discard
                </a>
                <button type="submit"
                    class="bg-slate-900 hover:bg-emerald-600 text-white px-8 py-3 rounded-2xl font-black text-[11px] uppercase tracking-widest shadow-xl shadow-slate-900/20 flex items-center gap-2 transition-all duration-300">
                    <span class="material-icons text-sm">send</span> Publish Article
                </button>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-8 p-5 bg-rose-50 border border-rose-100 rounded-2xl flex gap-4">
                <span class="material-icons text-rose-500">error_outline</span>
                <div class="text-sm font-bold text-rose-800">
                    <p class="mb-1">Mohon periksa kembali inputan Anda:</p>
                    <ul class="list-disc ml-4 font-medium opacity-80">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2 space-y-8">

                <div class="bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/40">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Article Headline</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                        class="mt-4 w-full border-0 border-b-2 border-slate-50 focus:ring-0 focus:border-emerald-500 text-3xl font-black tracking-tight text-slate-900 placeholder:text-slate-200 transition-all pb-4"
                        placeholder="Enter catchy headline here..." required>
                </div>

                <div class="bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/40">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">TL;DR / Summary</label>
                    <textarea name="short_description" rows="2"
                        class="mt-4 w-full border-0 border-l-4 border-slate-100 bg-slate-50/50 rounded-r-2xl px-6 py-4 focus:ring-0 focus:border-emerald-500 text-slate-600 font-medium placeholder:text-slate-300 transition-all"
                        placeholder="Write a brief summary to hook your readers...">{{ old('short_description') }}</textarea>
                </div>

                <div
                    class="bg-white p-2 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/40 overflow-hidden">
                    <textarea id="editor" name="content">{{ old('content') }}</textarea>
                </div>

            </div>

            <div class="space-y-8">

                <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/40">
                    <h3 class="text-xs font-black text-slate-900 uppercase tracking-widest mb-6 flex items-center gap-2">
                        <span class="material-icons text-emerald-500 text-lg">settings</span> Metadata
                    </h3>

                    <div class="space-y-6">
                        <div>
                            <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Publish
                                Date</label>
                            <input type="date" name="publish_date" value="{{ old('publish_date', date('Y-m-d')) }}"
                                class="mt-2 w-full bg-slate-50 border-0 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-emerald-500/10 transition-all">
                        </div>

                        <div>
                            <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Author
                                Identity</label>
                            <input type="text" name="author" value="{{ old('author', auth()->user()->name) }}"
                                class="mt-2 w-full bg-slate-50 border-0 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-emerald-500/10 transition-all"
                                placeholder="Editor name">
                        </div>

                        <div>
                            <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Category
                                Taxonomy</label>
                            <select name="category_id"
                                class="mt-2 w-full bg-slate-50 border-0 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-emerald-500/10 transition-all">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/40">
                    <h3 class="text-xs font-black text-slate-900 uppercase tracking-widest mb-6 flex items-center gap-2">
                        <span class="material-icons text-emerald-500 text-lg">image</span> Featured Cover
                    </h3>

                    <div class="relative group cursor-pointer">
                        <div id="drop-zone"
                            class="w-full h-48 bg-slate-50 border-2 border-dashed border-slate-200 rounded-[2rem] flex flex-col items-center justify-center group-hover:bg-emerald-50 group-hover:border-emerald-200 transition-all overflow-hidden relative">

                            <img id="preview" class="absolute inset-0 w-full h-full object-cover hidden">

                            <div id="placeholder-ui" class="text-center p-4">
                                <span class="material-icons text-slate-300 text-4xl mb-2">cloud_upload</span>
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Drop image or
                                    click</p>
                            </div>

                            <input type="file" name="thumbnail" accept="image/*"
                                class="absolute inset-0 opacity-0 cursor-pointer" onchange="previewThumbnail(event)">
                        </div>
                    </div>
                    <p class="mt-4 text-[8px] text-slate-400 text-center uppercase tracking-widest font-bold">Recommended:
                        1200 x 630 px</p>
                </div>

            </div>
        </div>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>

    <script>
        tinymce.init({
            selector: '#editor',
            height: 600,
            menubar: false,
            branding: false,
            skin: 'oxide',
            plugins: 'lists link image table code preview autoresize',
            toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image table | code preview',
            content_style: `
                @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');
                body { font-family: 'Inter', sans-serif; font-size: 16px; color: #334155; line-height: 1.6; padding: 40px; }
                h1, h2, h3 { font-weight: 800; tracking: -0.02em; color: #0f172a; }
            `,
            setup: function(editor) {
                editor.on('init', function() {
                    editor.getContainer().style.borderRadius = "2.5rem";
                    editor.getContainer().style.border = "none";
                });
            }
        });

        function previewThumbnail(event) {
            const img = document.getElementById('preview');
            const placeholder = document.getElementById('placeholder-ui');
            const file = event.target.files[0];

            if (file) {
                img.src = URL.createObjectURL(file);
                img.classList.remove('hidden');
                placeholder.classList.add('hidden');
            }
        }
    </script>
@endsection
