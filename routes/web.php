<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\TamuController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\AnggotaAreaController;

// Public routes
Route::get('/', fn() => view('welcome'))->name('home');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');

// Auth
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout',[AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('buku',         BukuController::class);
    Route::resource('anggota',      AnggotaController::class)->except(['show']);
    Route::resource('peminjaman',   PeminjamanController::class)->except(['show','edit','update']);
    Route::resource('pengembalian', PengembalianController::class)->except(['show','edit','update','destroy']);
    Route::resource('tamu',         TamuController::class)->except(['show','edit','update']);
});

// Anggota area routes
Route::middleware(['auth', 'anggota'])->prefix('area')->name('anggota.')->group(function () {
    Route::get('/',        [AnggotaAreaController::class, 'home'])->name('home');
    Route::get('/riwayat', [AnggotaAreaController::class, 'riwayat'])->name('riwayat');
    Route::get('/profil',  [AnggotaAreaController::class, 'profil'])->name('profil');
});
