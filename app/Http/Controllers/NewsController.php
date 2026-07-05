<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::with('category');

        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('short_description', 'like', '%' . $request->search . '%');
        }

        $news = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('news.index', compact('news'));
    }

    public function create()
    {
        $categories = NewsCategory::where('is_active', 1)->get();
        return view('news.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:news_categories,id',
            'title' => 'required|string|max:255',
            'short_description' => 'required|string|max:500',
            'content' => 'required|string',
            'author' => 'required|string|max:100',
            'publish_date' => 'required|date',
            'thumbnail' => 'required|image|max:2048', // max 2MB
        ]);

        $data = $request->only([
            'category_id',
            'title',
            'short_description',
            'content',
            'author',
            'publish_date'
        ]);

        // Generate slug otomatis
        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');

            // extension asli
            $extension = $file->getClientOriginalExtension();

            // nama random aman (tidak pakai nama WA)
            $filename = time() . '_' . Str::random(10) . '.' . $extension;

            // simpan
            $file->storeAs('thumbnails', $filename, 'public');

            $data['thumbnail'] = $filename;
        }

        News::create($data);

        return redirect()->route('news.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news)
    {
        $categories = NewsCategory::where('is_active', 1)->get();
        return view('news.edit', compact('news', 'categories'));
    }

    public function update(Request $request, News $news)
    {
        $request->validate([
            'category_id' => 'required|exists:news_categories,id',
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'author' => 'nullable|string|max:100',
            'publish_date' => 'required|date',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'category_id',
            'title',
            'short_description',
            'content',
            'author',
            'publish_date'
        ]);

        // ✅ kalau upload thumbnail baru
        if ($request->hasFile('thumbnail')) {

            // hapus file lama
            if ($news->thumbnail && Storage::disk('public')->exists($news->thumbnail)) {
                Storage::disk('public')->delete($news->thumbnail);
            }

            // simpan file baru
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $news->update($data);

        return redirect()->route('news.index')->with('success', 'Berita berhasil diupdate.');
    }

    public function destroy(News $news)
    {
        $news->delete();
        return redirect()->route('news.index')->with('success', 'Berita berhasil dihapus.');
    }
}
