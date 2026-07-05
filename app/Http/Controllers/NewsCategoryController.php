<?php

namespace App\Http\Controllers;

use App\Models\NewsCategory;
use Illuminate\Http\Request;

class NewsCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = NewsCategory::query();

        // Jika ada pencarian
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $categories = $query->latest()->paginate(10); // 10 item per halaman

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:news_categories,name',
        ]);

        NewsCategory::create($request->only('name'));

        return redirect()->route('news-categories.index')
            ->with('success', 'Kategori berita berhasil ditambahkan.');
    }

    public function edit(NewsCategory $newsCategory)
    {
        return view('categories.edit', compact('newsCategory'));
    }

    public function update(Request $request, NewsCategory $newsCategory)
    {
        $request->validate([
            'name' => 'required|string|unique:news_categories,name,' . $newsCategory->id,
        ]);

        $newsCategory->update($request->only('name'));

        return redirect()->route('news-categories.index')
            ->with('success', 'Kategori berita berhasil diperbarui.');
    }

    public function destroy(NewsCategory $newsCategory)
    {
        $newsCategory->delete();

        return redirect()->route('news-categories.index')
            ->with('success', 'Kategori berita berhasil dihapus.');
    }

    public function toggleActive(NewsCategory $newsCategory)
    {
        $newsCategory->update(['is_active' => !$newsCategory->is_active]);

        return redirect()->route('news-categories.index')
            ->with('success', 'Status kategori berita berhasil diperbarui.');
    }
}
