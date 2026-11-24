<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

// Rute GET: Menampilkan Halaman Depan Publik
Route::get('/', [PublicController::class, 'index'])->name('home');

// Rute GET: Menampilkan Halaman Tentang Kami
Route::get('/tentang-kami', function () {
    return view('about');
})->name('about');

// Rute POST: Memproses Pengiriman Formulir Kontak dari Pengunjung
Route::post('/contact', [PublicController::class, 'storeMessage'])->name('contact.store');