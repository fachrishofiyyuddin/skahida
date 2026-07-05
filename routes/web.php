<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\NewsAuthController;
use App\Http\Controllers\NewsCategoryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\TeacherController;

/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingPageController::class, 'index'])->name('landing');
Route::get('/news/all', [LandingPageController::class, 'all'])->name('news.all');
/*
|--------------------------------------------------------------------------
| Login Routes
|--------------------------------------------------------------------------
| Hanya untuk guest (belum login). Kalau user sudah login, redirect ke dashboard
*/
Route::middleware('guest.user')->group(function () {
    Route::get('/login', [NewsAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [NewsAuthController::class, 'login'])->name('news.login.submit');
});


/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
| Semua route ini hanya bisa diakses user yang sudah login
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [NewsAuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('news', NewsController::class)
        ->except(['show']);
    Route::resource('news-categories', NewsCategoryController::class)
        ->except(['show']);

    Route::patch('news-categories/{newsCategory}/toggle-active', [NewsCategoryController::class, 'toggleActive'])
        ->name('news-categories.toggle-active');

    Route::resource('teachers', TeacherController::class);
});


/*
|--------------------------------------------------------------------------
| Role-Based Routes
|--------------------------------------------------------------------------
| Contoh: hanya superadmin bisa akses route tertentu
*/
Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin-panel', function () {
        return view('admin.panel');
    })->name('admin.panel');
});

Route::middleware(['auth', 'role:author'])->group(function () {
    Route::get('/author', function () {
        return view('author.dashboard');
    })->name('author.dashboard');
});

Route::get('/news/{slug}', [LandingPageController::class, 'show'])->name('news.show');