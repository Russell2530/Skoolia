<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\JadwalController as AdminJadwal;
use App\Http\Controllers\Admin\TugasController as AdminTugas;
use App\Http\Controllers\Guru\DashboardController as GuruDashboard;
use App\Http\Controllers\Guru\JadwalController as GuruJadwal;
use App\Http\Controllers\Guru\TugasController as GuruTugas;
use App\Http\Controllers\Guru\PengumumanController as GuruPengumuman;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboard;
use App\Http\Controllers\Siswa\JadwalController as SiswaJadwal;
use App\Http\Controllers\Siswa\TugasController as SiswaTugas;
use App\Http\Controllers\Siswa\PengumumanController as SiswaPengumuman;
use App\Http\Controllers\ContactController;

Route::get('/', fn() => view('welcome'))->name('home');
Route::post('/contact', [ContactController::class,'send'])->name('contact.send');

Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class,'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class,'login']);
});
Route::post('/logout', [LoginController::class,'logout'])->middleware('auth')->name('logout');
Route::get('/forgot-password', fn() => view('auth.forgot-password'))->name('password.request');

// ===== ADMIN =====
Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class,'index'])->name('dashboard');
    Route::resource('users',  UserController::class);
    Route::patch('users/{user}/toggle-active', [UserController::class,'toggleActive'])->name('users.toggle-active');
    Route::resource('jadwal', AdminJadwal::class)->except(['show']);
    Route::resource('tugas',  AdminTugas::class)->only(['index','show','destroy']);
});

// ===== GURU =====
Route::middleware(['auth','role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard',                        [GuruDashboard::class,'index'])->name('dashboard');
    Route::get('/jadwal',                           [GuruJadwal::class,'index'])->name('jadwal.index');
    Route::resource('tugas', GuruTugas::class)->except(['show']);
    Route::get('tugas/{tuga}/pengumpulan',          [GuruTugas::class,'pengumpulan'])->name('tugas.pengumpulan');
    Route::patch('pengumpulan/{pengumpulan}/nilai', [GuruTugas::class,'beriNilai'])->name('tugas.nilai');
    Route::resource('pengumuman', GuruPengumuman::class)->except(['show']);
});

// ===== SISWA =====
Route::middleware(['auth','role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard',               [SiswaDashboard::class,'index'])->name('dashboard');
    Route::get('/jadwal',                  [SiswaJadwal::class,'index'])->name('jadwal.index');
    Route::get('tugas',                    [SiswaTugas::class,'index'])->name('tugas.index');
    Route::get('tugas/{tuga}',             [SiswaTugas::class,'show'])->name('tugas.show');
    Route::post('tugas/{tuga}/kumpulkan',  [SiswaTugas::class,'kumpulkan'])->name('tugas.kumpulkan');
    Route::get('pengumuman',               [SiswaPengumuman::class,'index'])->name('pengumuman.index');
});