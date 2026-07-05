@extends('layouts.app')

@section('title', 'Onboard New Faculty — Faculty Ledger')

@section('content')
    <form action="{{ route('teachers.store') }}" method="POST" enctype="multipart/form-data" class="reveal">
        @csrf

        <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 text-[10px] font-black uppercase tracking-[0.2em] mb-4">
                    <span class="material-icons text-sm">person_add_alt</span> Faculty Onboarding
                </div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tighter">
                    Register <span class="text-slate-400 font-light italic">Faculty.</span>
                </h1>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('teachers.index') }}"
                    class="px-6 py-3 rounded-2xl text-[11px] font-black uppercase tracking-widest text-slate-400 hover:text-slate-900 transition-all">
                    Discard
                </a>
                <button type="submit"
                    class="bg-slate-900 hover:bg-emerald-600 text-white px-8 py-3 rounded-2xl font-black text-[11px] uppercase tracking-widest shadow-xl shadow-slate-900/20 flex items-center gap-2 transition-all duration-300">
                    <span class="material-icons text-sm">save</span> Finalize Data
                </button>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-8 p-5 bg-rose-50 border border-rose-100 rounded-2xl flex gap-4">
                <span class="material-icons text-rose-500">error_outline</span>
                <div class="text-sm font-bold text-rose-800">
                    <p class="mb-1">Terjadi kesalahan input data:</p>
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
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Full Name &
                        Honorifics</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="mt-4 w-full border-0 border-b-2 border-slate-50 focus:ring-0 focus:border-emerald-500 text-3xl font-black tracking-tight text-slate-900 placeholder:text-slate-200 transition-all pb-4"
                        placeholder="e.g. Arifin, S.Kom" required>
                </div>

                <div class="bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/40">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Official
                                Position</label>
                            <input type="text" name="position" value="{{ old('position') }}"
                                class="mt-4 w-full bg-slate-50 border-0 rounded-2xl px-6 py-4 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-emerald-500/10 transition-all"
                                placeholder="e.g. Kaprodi TJKT">
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Subject
                                Expertise</label>
                            <input type="text" name="subject" value="{{ old('subject') }}"
                                class="mt-4 w-full bg-slate-50 border-0 rounded-2xl px-6 py-4 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-emerald-500/10 transition-all"
                                placeholder="e.g. Cisco Networking">
                        </div>
                    </div>
                </div>

                <div class="bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/40">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Email
                                Address</label>
                            <div class="relative mt-4">
                                <span
                                    class="material-icons absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 text-sm">alternate_email</span>
                                <input type="email" name="email" value="{{ old('email') }}"
                                    class="w-full bg-slate-50 border-0 rounded-2xl pl-12 pr-6 py-4 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-emerald-500/10 transition-all"
                                    placeholder="name@skahida.sch.id">
                            </div>
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Teaching
                                Experience</label>
                            <div class="relative mt-4">
                                <input type="number" name="experience" value="{{ old('experience') }}"
                                    class="w-full bg-slate-50 border-0 rounded-2xl px-6 py-4 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-emerald-500/10 transition-all"
                                    placeholder="Number of years">
                                <span
                                    class="absolute right-6 top-1/2 -translate-y-1/2 text-[10px] font-black text-slate-300 uppercase">Years</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="space-y-8">

                <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/40">
                    <h3 class="text-xs font-black text-slate-900 uppercase tracking-widest mb-6 flex items-center gap-2">
                        <span class="material-icons text-emerald-500 text-lg">face</span> Profile Picture
                    </h3>

                    <div
                        class="relative group cursor-pointer overflow-hidden rounded-[2rem] border-2 border-slate-50 bg-slate-50">
                        <div id="drop-zone"
                            class="w-full h-64 flex flex-col items-center justify-center relative overflow-hidden transition-all duration-500 group-hover:bg-emerald-50/50">

                            <img id="preview"
                                class="absolute inset-0 w-full h-full object-cover hidden group-hover:scale-105 transition-transform duration-700">

                            <div id="placeholder-ui" class="text-center p-6 relative z-10">
                                <div
                                    class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center mx-auto mb-4 group-hover:bg-emerald-500 group-hover:text-white transition-all">
                                    <span class="material-icons">add_a_photo</span>
                                </div>
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Upload Portrait
                                </p>
                            </div>

                            <input type="file" name="photo" accept="image/*"
                                class="absolute inset-0 opacity-0 cursor-pointer z-20" onchange="previewImage(event)">
                        </div>
                    </div>
                    <p class="mt-4 text-[8px] text-slate-400 text-center uppercase tracking-widest font-bold">Square aspect
                        ratio (1:1) preferred</p>
                </div>

                <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/40">
                    <h3 class="text-xs font-black text-slate-900 uppercase tracking-widest mb-6 flex items-center gap-2">
                        <span class="material-icons text-emerald-500 text-lg">verified_user</span> System Status
                    </h3>

                    <div class="space-y-4">
                        <label
                            class="flex items-center gap-4 p-4 rounded-2xl border border-slate-50 bg-slate-50/50 cursor-pointer hover:border-emerald-200 transition-all">
                            <input type="radio" name="is_active" value="1"
                                {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                                class="w-4 h-4 text-emerald-600 focus:ring-emerald-500 border-slate-200">
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-slate-700">Active Duty</span>
                                <span class="text-[9px] text-slate-400 font-medium">Visible in faculty directory</span>
                            </div>
                        </label>

                        <label
                            class="flex items-center gap-4 p-4 rounded-2xl border border-slate-50 bg-slate-50/50 cursor-pointer hover:border-rose-200 transition-all">
                            <input type="radio" name="is_active" value="0"
                                {{ old('is_active') == '0' ? 'checked' : '' }}
                                class="w-4 h-4 text-rose-600 focus:ring-rose-500 border-slate-200">
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-slate-700">Inactive</span>
                                <span class="text-[9px] text-slate-400 font-medium">Hidden from public views</span>
                            </div>
                        </label>
                    </div>
                </div>

            </div>
        </div>
    </form>

    <script>
        function previewImage(event) {
            const img = document.getElementById('preview');
            const placeholder = document.getElementById('placeholder-ui');
            const file = event.target.files[0];

            if (file) {
                img.src = URL.createObjectURL(file);
                img.classList.remove('hidden');
                placeholder.classList.add('opacity-0');
            }
        }
    </script>
@endsection
