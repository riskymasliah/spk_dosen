<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WpController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubKriteriaController;
use App\Http\Controllers\DosenController;

// Root mengarah ke dashboard/perhitungan (jika sudah login) atau login (jika belum)
Route::get('/', function () {
    if (auth()->check()) {
        if (in_array(auth()->user()->role, ['dosen', 'mahasiswa'])) {
            return redirect()->route('perhitungan.index');
        }
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Grup untuk tamu belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Grup otentikasi wajib login terenkapsulasi
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Core Dashboard Route Menu
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Perhitungan SPK WP (Diakses oleh semua role)
    Route::get('/perhitungan', [WpController::class, 'index'])->name('perhitungan.index');

    // Master Data Sentral (Dosen, Kriteria) murni HANYA bagi tier paling tinggi: admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('kriteria', KriteriaController::class);
        Route::resource('sub_kriteria', SubKriteriaController::class);
        Route::resource('dosen', DosenController::class);
    });
});
