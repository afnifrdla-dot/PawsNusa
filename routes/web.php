<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PetController;
use App\Http\Controllers\HomeController; 
use App\Http\Controllers\OutletController; 
use App\Http\Controllers\HewanController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\CatatanHarianHewanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\GoogleController;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
});

Route::get('/', [PetController::class, 'index']);

// 2. Tambahkan route baru ini di bawahnya
Route::get('/home', [HomeController::class, 'index']);
Route::get('/api/init', [HomeController::class, 'initData']);

// 3. Tambahkan route untuk OutletCOntroller
Route::get('/api/outlets', [OutletController::class, 'index']);
Route::post('/api/outlets', [OutletController::class, 'store']);

// 4. Route untuk HewanController
Route::get('/api/hewan', [HewanController::class, 'index']);
Route::post('/api/hewan', [HewanController::class, 'store']);
Route::delete('/api/hewan/{id}', [HewanController::class, 'destroy']);

// 5. Route untuk BookingController
Route::get('/api/bookings', [BookingController::class, 'index']);
Route::post('/api/bookings', [BookingController::class, 'store']);

// 6. Route untuk ProdukController
Route::get('/api/products', [ProdukController::class, 'index']);
Route::post('/api/products/checkout', [ProdukController::class, 'storeCheckout']);

// 7. Route untuk Pesanan / OrderController
Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
Route::get('/pesanan/create', [PesananController::class, 'create'])->name('pesanan.create');
Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');
Route::get('/pesanan/{id}', [PesananController::class, 'show'])->name('pesanan.show');
Route::put('/pesanan/{id}/status', [PesananController::class, 'updateStatus'])->name('pesanan.updateStatus');

// 8. Route untuk Artikel (CRUD Lengkap)
Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');
Route::get('/artikel/create', [ArtikelController::class, 'create'])->name('artikel.create');
Route::post('/artikel', [ArtikelController::class, 'store'])->name('artikel.store');
Route::get('/artikel/{id}', [ArtikelController::class, 'show'])->name('artikel.show');
Route::get('/artikel/{id}/edit', [ArtikelController::class, 'edit'])->name('artikel.edit');
Route::put('/artikel/{id}', [ArtikelController::class, 'update'])->name('artikel.update');
Route::delete('/artikel/{id}', [ArtikelController::class, 'destroy'])->name('artikel.destroy');

// 9. Route untuk Catatan Harian Hewan
Route::get('/catatan-harian', [CatatanHarianHewanController::class, 'index'])->name('catatan-harian.index');
Route::post('/catatan-harian', [CatatanHarianHewanController::class, 'store'])->name('catatan-harian.store');
Route::delete('/catatan-harian/{id}', [CatatanHarianHewanController::class, 'destroy'])->name('catatan-harian.destroy');

// 10. Route untuk LoginController
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [LoginController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [LoginController::class, 'register'])->name('register.store');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');