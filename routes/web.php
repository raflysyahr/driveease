<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| DriveEase — Web Routes
|--------------------------------------------------------------------------
*/

// ── PUBLIC ROUTES ──────────────────────────────────────────────────────────
Route::get('/', fn() => view('pages.home'))->name('home');

Route::get('/armada', fn() => view('pages.armada', [
    'cars' => [],
]))->name('armada.index');

Route::get('/armada/{slug}', fn(string $slug) => view('pages.armada-detail', [
    'slug' => $slug,
]))->name('armada.detail');

Route::get('/booking', fn() => view('pages.booking'))->name('booking');

Route::get('/tentang', fn() => view('pages.tentang'))->name('tentang');

// ── AUTH ROUTES (pakai Laravel Breeze / Fortify) ───────────────────────────
Route::get('/login',    fn() => view('auth.login'))->name('login');
Route::get('/register', fn() => view('auth.register'))->name('register');

Route::post('/login',   [\App\Http\Controllers\AuthController::class, 'login'])->name('login.post');
Route::post('/register',[\App\Http\Controllers\AuthController::class, 'register'])->name('register.post');
Route::post('/logout',  [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

// ── AUTHENTICATED USER ROUTES ──────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn() => view('pages.dashboard'))->name('dashboard');
    Route::get('/pesanan',   fn() => view('pages.pesanan'))->name('pesanan');
    Route::get('/profil',    fn() => view('pages.profil'))->name('profil');
});

// ── ADMIN ROUTES ───────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/',        fn() => view('pages.admin'))->name('dashboard');
    Route::get('/armada',  fn() => view('pages.admin-armada'))->name('armada');
    Route::get('/laporan', fn() => view('pages.admin-laporan'))->name('laporan');
});

// ── API / AJAX ─────────────────────────────────────────────────────────────
Route::prefix('api')->name('api.')->group(function () {
    Route::get('/cek-ketersediaan', [\App\Http\Controllers\BookingController::class, 'cekKetersediaan'])->name('cek-ketersediaan');
    Route::post('/booking',         [\App\Http\Controllers\BookingController::class, 'store'])->name('booking.store');
    Route::get('/armada',           [\App\Http\Controllers\ArmadaController::class, 'index'])->name('armada');
});
