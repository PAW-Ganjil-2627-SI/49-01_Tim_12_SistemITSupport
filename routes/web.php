<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TeknisiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman utama: otomatis arahkan sesuai status login & role
Route::get('/', function () {
    if (Auth::check()) {
        return match (Auth::user()->role) {
            'kategori' => redirect()->route('kategori.index'),
            'kb'       => redirect()->route('kb.index'),
            default    => redirect()->route('teknisi.index'),
        };
    }
    return redirect()->route('login');
});

// Rute Autentikasi (hanya untuk pengunjung yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Rute Logout (hanya untuk user yang sudah login)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Modul Individu B: Teknisi / Support Staff (akses: admin & teknisi)
Route::middleware(['auth', 'role:admin,teknisi'])->group(function () {
    Route::resource('teknisi', TeknisiController::class)->except(['show']);
});

// Modul Individu A: Kategori Masalah IT (akses: admin & kategori)
Route::middleware(['auth', 'role:admin,kategori'])->group(function () {
    Route::get('/kategori', function () {
        $daftarTeknisi = collect();
        $cari = '';
        $keahlian = '';
        return view('teknisi.index', compact('daftarTeknisi', 'cari', 'keahlian'));
    })->name('kategori.index');
});

// Modul Individu C: Knowledge Base / FAQ (akses: admin & kb)
Route::middleware(['auth', 'role:admin,kb'])->group(function () {
    Route::get('/knowledge-base', function () {
        $daftarTeknisi = collect();
        $cari = '';
        $keahlian = '';
        return view('teknisi.index', compact('daftarTeknisi', 'cari', 'keahlian'));
    })->name('kb.index');
});
