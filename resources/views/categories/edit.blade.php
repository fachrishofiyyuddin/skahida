@extends('layouts.app')

@section('title', 'Edit Kategori Berita')

@section('content')
    <div class="max-w-3xl mx-auto p-6 bg-white rounded-lg shadow-md">

        <h2 class="text-3xl font-bold mb-6">Edit Kategori Berita</h2>

        {{-- Errors --}}
        @if ($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-700 p-4 rounded-md mb-6">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('news-categories.update', $newsCategory->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Nama Kategori -->
            <div class="flex flex-col">
                <label class="block font-semibold mb-2">Nama Kategori</label>
                <div
                    class="flex flex-wrap items-center border border-gray-300 rounded-lg shadow-sm focus-within:ring-2 focus-within:ring-purple-400 focus-within:border-purple-400 transition">
                    <span class="material-icons text-gray-400 px-3 py-2">category</span>
                    <input type="text" name="name" value="{{ old('name', $newsCategory->name) }}"
                        placeholder="Contoh: Pendidikan"
                        class="flex-1 min-w-[150px] px-3 py-2 rounded-r-lg focus:outline-none w-full sm:w-auto" required>
                </div>
            </div>

            <!-- Status -->
            <div class="flex flex-col">
                <label class="block font-semibold mb-2">Status</label>

                <div class="flex flex-wrap gap-2">
                    <!-- Aktif -->
                    <label class="relative flex-1 cursor-pointer min-w-[120px]">
                        <input type="radio" name="is_active" value="1" class="sr-only peer"
                            {{ old('is_active', $newsCategory->is_active) == '1' ? 'checked' : '' }}>
                        <div
                            class="flex items-center justify-center gap-2 px-3 py-2 rounded-lg border
                      border-gray-300 bg-white shadow-sm text-sm font-semibold
                      transition hover:shadow-md hover:border-green-500
                      peer-checked:bg-green-600 peer-checked:text-white
                      peer-checked:border-green-600 w-full">
                            <span class="material-icons text-base">visibility</span>
                            <span>Aktif</span>
                        </div>
                    </label>

                    <!-- Nonaktif -->
                    <label class="relative flex-1 cursor-pointer min-w-[120px]">
                        <input type="radio" name="is_active" value="0" class="sr-only peer"
                            {{ old('is_active', $newsCategory->is_active) == '0' ? 'checked' : '' }}>
                        <div
                            class="flex items-center justify-center gap-2 px-3 py-2 rounded-lg border
                      border-gray-300 bg-white shadow-sm text-sm font-semibold
                      transition hover:shadow-md hover:border-red-500
                      peer-checked:bg-red-600 peer-checked:text-white
                      peer-checked:border-red-600 w-full">
                            <span class="material-icons text-base">visibility_off</span>
                            <span>Nonaktif</span>
                        </div>
                    </label>
                </div>

                @error('is_active')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex flex-wrap justify-end gap-3 mt-4">
                <a href="{{ route('news-categories.index') }}"
                    class="inline-flex items-center gap-2 border border-gray-300 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-100 transition w-full sm:w-auto justify-center sm:justify-start">
                    <span class="material-icons text-sm">arrow_back</span> Batal
                </a>

                <button type="submit"
                    class="inline-flex items-center gap-2 bg-purple-600 text-white px-5 py-2 rounded-lg hover:bg-purple-700 transition shadow w-full sm:w-auto justify-center sm:justify-start">
                    <span class="material-icons text-sm">save</span> Update
                </button>
            </div>
        </form>
    </div>
@endsection
