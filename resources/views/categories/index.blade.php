@extends('layouts.app')

@section('title', 'Kategori Berita')

@section('content')
    <div class="max-w-6xl mx-auto p-6 bg-white rounded-xl shadow-md">
        <h2 class="text-3xl font-bold mb-4">Kategori Berita</h2>

        <div class="flex flex-wrap gap-3 mb-6 items-center">

            <!-- Tambah Kategori -->
            <a href="{{ route('news-categories.create') }}"
                class="flex items-center gap-2 bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition shadow">
                <span class="material-icons">add</span>
                Tambah Kategori
            </a>

            <!-- Search Form + Reload -->
            <form action="{{ route('news-categories.index') }}" method="GET" class="flex flex-wrap gap-2 w-full sm:w-auto">

                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kategori..."
                    class="flex-1 min-w-[150px] px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400 transition">

                <button type="submit"
                    class="px-3 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition shadow flex items-center gap-1">
                    <span class="material-icons text-base">search</span> Cari
                </button>

                <a href="{{ route('news-categories.index') }}"
                    class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition shadow flex items-center gap-1">
                    <span class="material-icons text-base">refresh</span> Reload
                </a>

            </form>
        </div>

        @if (session('success'))
            <div
                class="flex items-center gap-3 mb-6 px-5 py-4 rounded-xl bg-green-50 border border-green-200 shadow-sm text-green-800">
                <span class="material-icons text-green-600 text-3xl">check_circle</span>
                <div class="flex-1">
                    <p class="font-semibold">Berhasil</p>
                    <p class="text-sm text-green-700">{{ session('success') }}</p>
                </div>
                <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700 transition">
                    <span class="material-icons">close</span>
                </button>
            </div>
        @endif

        <div class="overflow-x-auto rounded-xl shadow-md border border-gray-200">
            <table class="min-w-full border-separate border-spacing-0">
                <thead class="bg-gray-50">
                    <tr class="text-left text-sm font-semibold text-gray-700">
                        <th class="px-6 py-3 rounded-tl-xl">No</th>
                        <th class="px-6 py-3">Kategori</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 rounded-tr-xl text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $index => $cat)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">{{ $categories->firstItem() + $index }}</td>
                            <td class="px-6 py-4 font-semibold">{{ $cat->name }}</td>
                            <td class="px-6 py-4">
                                @if ($cat->is_active)
                                    <span
                                        class="inline-flex items-center gap-1.5 bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                                        <span class="material-icons text-sm">check_circle</span> Aktif
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1.5 bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-semibold">
                                        <span class="material-icons text-sm">cancel</span> Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center flex justify-center gap-2">
                                <a href="{{ route('news-categories.edit', $cat->id) }}"
                                    class="inline-flex items-center gap-2 border border-yellow-300 text-yellow-700 px-3 py-1.5 rounded-lg text-sm hover:bg-yellow-50 transition">
                                    <span class="material-icons text-sm">edit</span> Edit
                                </a>

                                <form action="{{ route('news-categories.destroy', $cat->id) }}" method="POST"
                                    class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-flex items-center gap-2 border border-red-300 text-red-700 px-3 py-1.5 rounded-lg text-sm hover:bg-red-50 transition">
                                        <span class="material-icons text-sm">delete</span> Hapus
                                    </button>
                                </form>

                                <form action="{{ route('news-categories.toggle-active', $cat->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="inline-flex items-center gap-2 border {{ $cat->is_active ? 'border-red-300 text-red-700 hover:bg-red-50' : 'border-green-300 text-green-700 hover:bg-green-50' }} px-3 py-1.5 rounded-lg text-sm transition">
                                        <span
                                            class="material-icons text-sm">{{ $cat->is_active ? 'visibility_off' : 'visibility' }}</span>
                                        {{ $cat->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-gray-500">
                                <span class="inline-flex items-center gap-2 bg-gray-200 px-4 py-2 rounded-full">
                                    <span class="material-icons">info</span> Belum ada kategori berita
                                </span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $categories->withQueryString()->links() }}
        </div>
    </div>
@endsection
