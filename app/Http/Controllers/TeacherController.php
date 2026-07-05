<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = Teacher::query();

        // Search (name / position / subject)
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('position', 'like', '%' . $request->search . '%')
                ->orWhere('subject', 'like', '%' . $request->search . '%');
        }

        $teachers = $query->latest()->paginate(10);

        return view('teachers.index', compact('teachers'));
    }

    // Tampilkan form tambah guru
    public function create()
    {
        return view('teachers.create');
    }

    // Simpan guru baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'experience' => 'nullable|integer',
            'email' => 'nullable|email|max:255',
            'photo' => 'nullable|image|max:2048',
            'is_active' => 'required|boolean',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('teachers', 'public');
        }

        Teacher::create($data);

        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil ditambahkan');
    }

    // Optional detail page
    public function show($id)
    {
        $teacher = Teacher::findOrFail($id);
        return view('landing.teacher-show', compact('teacher'));
    }

    // Hapus guru
    public function destroy(Teacher $teacher)
    {
        if ($teacher->photo && \Storage::disk('public')->exists($teacher->photo)) {
            \Storage::disk('public')->delete($teacher->photo);
        }

        $teacher->delete();

        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil dihapus');
    }
}
