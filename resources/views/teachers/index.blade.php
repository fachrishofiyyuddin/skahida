@extends('layouts.app')

@section('title', 'Faculty Ledger — Data Guru')

@section('content')
    <div class="relative mb-10 reveal">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div>
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 text-[10px] font-black uppercase tracking-[0.2em] mb-4">
                    <span class="material-icons text-sm">badge</span> Human Resources
                </div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tighter">
                    Faculty <span class="text-slate-400 font-light italic">Ledger.</span>
                </h1>
                <p class="mt-2 text-slate-500 font-medium">Manajemen data tenaga pendidik dan staf SMK NU Al Hidayah.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <form action="{{ route('teachers.index') }}" method="GET" class="relative group">
                    <span
                        class="material-icons absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-emerald-500 transition-colors">search</span>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama atau subjek..."
                        class="pl-12 pr-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm font-semibold text-slate-700 outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all w-full sm:w-[300px]">
                </form>

                <a href="{{ route('teachers.create') }}"
                    class="bg-slate-900 hover:bg-emerald-600 text-white px-6 py-3 rounded-2xl font-black text-[11px] uppercase tracking-widest shadow-xl shadow-slate-900/20 flex items-center gap-2 transition-all duration-300">
                    <span class="material-icons text-sm">person_add</span> Tambah Guru
                </a>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-transition
            class="mb-8 p-4 bg-emerald-50 border border-emerald-100 rounded-[1.5rem] flex items-center justify-between">
            <div class="flex items-center gap-3 ml-2">
                <div class="w-8 h-8 bg-emerald-500 rounded-full flex items-center justify-center text-white">
                    <span class="material-icons text-sm">check</span>
                </div>
                <span class="text-sm font-bold text-emerald-800">{{ session('success') }}</span>
            </div>
            <button @click="show = false" class="p-2 hover:bg-emerald-100 rounded-xl transition-colors">
                <span class="material-icons text-slate-400">close</span>
            </button>
        </div>
    @endif

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/40 overflow-hidden reveal"
        style="animation-delay: 0.1s">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="border-b border-slate-50">
                        <th class="px-8 py-6 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                            Profile</th>
                        <th class="px-8 py-6 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                            Specialization</th>
                        <th class="px-8 py-6 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                            Experience</th>
                        <th class="px-8 py-6 text-center text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($teachers as $index => $teacher)
                        <tr class="group hover:bg-slate-50/50 transition-colors">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="relative">
                                        <img src="{{ asset('storage/' . ($teacher->photo ?? 'teachers/default.png')) }}"
                                            class="w-12 h-12 rounded-2xl object-cover shadow-md border-2 border-white group-hover:border-emerald-500 transition-all">
                                        <div
                                            class="absolute -bottom-1 -right-1 w-4 h-4 bg-emerald-500 border-2 border-white rounded-full">
                                        </div>
                                    </div>
                                    <div>
                                        <p
                                            class="text-sm font-bold text-slate-800 leading-none group-hover:text-emerald-600 transition-colors">
                                            {{ $teacher->name }}</p>
                                        <p class="text-[10px] text-slate-400 mt-1.5 font-black uppercase tracking-widest">
                                            {{ $teacher->position }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-2">
                                    <span class="material-icons text-slate-300 text-sm">school</span>
                                    <span class="text-xs font-bold text-slate-600">{{ $teacher->subject }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div
                                    class="inline-flex items-center px-3 py-1 bg-slate-100 text-slate-600 text-[10px] font-black uppercase tracking-widest rounded-lg">
                                    {{ $teacher->experience }} Years Pro
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('teachers.edit', $teacher->id) }}"
                                        class="w-10 h-10 bg-white border border-slate-100 rounded-xl flex items-center justify-center text-slate-400 hover:text-emerald-500 hover:border-emerald-200 hover:shadow-lg hover:shadow-emerald-500/10 transition-all">
                                        <span class="material-icons text-lg">edit_square</span>
                                    </a>

                                    <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST"
                                        class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" onclick="return confirm('Hapus data pengajar ini?')"
                                            class="w-10 h-10 bg-white border border-slate-100 rounded-xl flex items-center justify-center text-slate-400 hover:text-rose-500 hover:border-rose-200 hover:shadow-lg hover:shadow-rose-500/10 transition-all">
                                            <span class="material-icons text-lg">delete_outline</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <span class="material-icons text-5xl text-slate-200 mb-4">group_off</span>
                                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">Data guru tidak
                                        ditemukan</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-8 px-8">
        {{ $teachers->links() }}
    </div>

    <style>
        .pagination {
            display: flex;
            gap: 8px;
            justify-content: center;
        }

        .page-item .page-link {
            border: none !important;
            background: white !important;
            border-radius: 12px !important;
            padding: 8px 16px !important;
            font-size: 11px !important;
            font-weight: 800 !important;
            color: #64748b !important;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05);
        }

        .page-item.active .page-link {
            background: #0f172a !important;
            color: white !important;
        }
    </style>
@endsection
