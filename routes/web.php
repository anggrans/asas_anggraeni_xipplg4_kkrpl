<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;
use App\Models\Guru;

// 1. Halaman Pengunjung (Beranda)
Route::get('/', function () {
    $gurus = Guru::all();
    return view('welcome', compact('gurus'));
})->name('home');

// 2. Autentikasi (Login & Logout)
Route::view('/login', 'auth.login')->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Halaman Dashboard & CRUD Data Guru (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $gurus = Guru::all();
        return view('portofolio.dashboard', compact('gurus'));
    })->name('dashboard');

    Route::resource('guru', GuruController::class);
});
