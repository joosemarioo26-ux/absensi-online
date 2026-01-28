<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ================== HALAMAN AWAL ==================
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ================== DASHBOARD ==================
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// ================== AUTHENTICATED ROUTES ==================
Route::middleware('auth')->group(function () {

    // ===== PROFILE =====
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ===== CRUD USER =====
    Route::resource('users', UserController::class);

    // ===== CRUD ABSENSI =====
    Route::resource('absensis', AbsensiController::class);

    // ===== LAPORAN PDF =====
    Route::get('/laporan/absensi', [LaporanController::class, 'absensiPDF'])
        ->name('laporan.absensi');
});

// ================== AUTH (LOGIN, REGISTER, LOGOUT) ==================
require __DIR__ . '/auth.php';
