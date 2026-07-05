<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News; // pastikan model sudah dibuat
use App\Models\Teacher; // tambahin ini
use App\Models\NewsCategory; // tambahin ini
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http; // ← Tambahkan ini
use Illuminate\Support\Collection;

class LandingPageController extends Controller
{
    public function index()
{
    $news = News::where('is_active', 1)->orderBy('id', 'desc')->take(3)->get();
    $teachers = Teacher::where('is_active', true)->get();

    // --- LOGIKA SPMB ---
    try {
        $setting = (object)[
            'base_url' => 'https://spmb.skahida.sch.id',
            'api_key' => 'tera_live_TSZwOcyrdxpcGoHGQduGTELNCtz5YIFEu2ZA6u54'
        ];
        $response = Http::withToken($setting->api_key)->timeout(30)->get($setting->base_url . '/api/spmb/registration-students');
        $students = $response->json();
        $studentData = collect($students['data'] ?? []);
        $acceptedStudents = $studentData
            ->filter(fn($s) => ($s['accepted'] ?? '') === 'DITERIMA')
            ->map(function ($s) {
                $sObj = new \stdClass();
                $sObj->full_name = $s['full_name'] ?? '-';
                $sObj->regNumber = $s['registration_number'] ?? '-';
                $sObj->status = $s['accepted'] ?? '-';
                $major = new \stdClass();
                $major->id = $s['major']['id'] ?? null;
                $major->name = $s['major']['name'] ?? '-';
                $sObj->major = $major;
                return $sObj;
            })->values();
    } catch (\Exception $e) {
        $acceptedStudents = collect();
    }

    // --- LOGIKA MONITORING PRAKERIN ---
    try {
        $prakerinUrl = 'https://prakerin.skahida.sch.id'; 
        $prakerinResponse = Http::timeout(10)->get($prakerinUrl . '/api/live-prakerin');
        
        if ($prakerinResponse->successful()) {
            $monitoringData = $prakerinResponse->json();
        } else {
            $monitoringData = ['data' => []];
        }
    } catch (\Exception $e) {
        $monitoringData = ['data' => []];
    }

    // 🔥 TAMBAHKAN LOGIKA PERHITUNGAN DISINI
    $monitoringCollection = collect($monitoringData['data'] ?? []);
    
    // Menghitung mitra unik berdasarkan nama tempat (karena place_code mungkin tidak ada di map API Anda)
    $totalMitra = $monitoringCollection->unique('place')->count();
    
    // Menghitung total sesi yang masuk
    $totalSesi = $monitoringCollection->count();

    // 🔥 MASUKKAN totalMitra DAN totalSesi KE COMPACT
    return view('landing.index', compact(
        'news', 
        'teachers', 
        'acceptedStudents', 
        'monitoringData', 
        'totalMitra', 
        'totalSesi'
    ));
}

    public function show($slug)
    {
        $newsItem = News::where('slug', $slug)->firstOrFail();

        // Tambahkan views setiap kali halaman diakses
        $newsItem->increment('views');

        return view('landing.show', compact('newsItem'));
    }

    public function all(Request $request)
    {
        $categoryId = $request->category;

        $categories = NewsCategory::orderBy('created_at', 'desc')->get();
        if ($categoryId) {
            $newsItems = News::where('category_id', $categoryId)
                ->orderBy('created_at', 'desc') // 🔥 terbaru dulu
                ->get();
        } else {
            $newsItems = News::orderBy('created_at', 'desc') // 🔥 terbaru dulu
                ->get();
        }

        return view('landing.all', compact('newsItems', 'categories'));
    }
}
