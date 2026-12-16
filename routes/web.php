<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\HistoryController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\MeController;
use App\Http\Controllers\Api\OfferController;
use App\Http\Controllers\Api\RecommendationController;
use App\Http\Controllers\Api\WishlistController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman (Blade) — data dimuat oleh JavaScript dari endpoint /api/*
|--------------------------------------------------------------------------
*/

Route::get('/', [PageController::class, 'beranda'])->name('beranda');
Route::get('/peta', [PageController::class, 'peta']);
Route::get('/barang/{item}', [PageController::class, 'barang']);
Route::get('/masuk', [AuthController::class, 'form'])->name('login');

Route::middleware('auth')->group(function () {
    Route::get('/unggah', [PageController::class, 'unggah']);
    Route::get('/penawaran', [PageController::class, 'penawaran']);
    Route::get('/wishlist', [PageController::class, 'wishlist']);
    Route::get('/pesan', [PageController::class, 'pesan']);
    Route::get('/riwayat', [PageController::class, 'riwayat']);
    Route::get('/profil', [PageController::class, 'profil']);
    Route::get('/admin', [PageController::class, 'admin'])->middleware('admin');
});

/*
|--------------------------------------------------------------------------
| Autentikasi (form POST + CSRF)
|--------------------------------------------------------------------------
*/

Route::post('/masuk', [AuthController::class, 'masuk'])->name('masuk');
Route::post('/daftar', [AuthController::class, 'daftar'])->name('daftar');
Route::post('/keluar', [AuthController::class, 'keluar'])->name('keluar');

/*
|--------------------------------------------------------------------------
| API JSON untuk JavaScript klien
|--------------------------------------------------------------------------
*/

Route::get('/api/me', [MeController::class, 'index']);
Route::post('/api/me/lokasi', [MeController::class, 'lokasi'])->middleware('auth');

Route::get('/api/items', [ItemController::class, 'index']);
Route::get('/api/items/{item}', [ItemController::class, 'show']);
Route::post('/api/items', [ItemController::class, 'store'])->middleware('auth');

Route::get('/api/recommendations', [RecommendationController::class, 'index']);

Route::middleware('auth')->group(function () {
    Route::get('/api/offers', [OfferController::class, 'index']);
    Route::post('/api/offers', [OfferController::class, 'store']);
    Route::post('/api/offers/{offer}/aksi', [OfferController::class, 'aksi']);
    Route::get('/api/messages/threads', [MessageController::class, 'threads']);
    Route::get('/api/messages', [MessageController::class, 'index']);
    Route::post('/api/messages', [MessageController::class, 'store']);
    Route::get('/api/wishlist', [WishlistController::class, 'index']);
    Route::post('/api/wishlist', [WishlistController::class, 'toggle']);
    Route::get('/api/history', [HistoryController::class, 'index']);
});

Route::middleware(['auth', 'admin'])->prefix('api/admin')->group(function () {
    Route::get('/ringkasan', [AdminController::class, 'ringkasan']);
    Route::get('/items', [AdminController::class, 'items']);
    Route::post('/items/{item}/verifikasi', [AdminController::class, 'verifikasi']);
    Route::get('/sengketa', [AdminController::class, 'sengketa']);
    Route::post('/sengketa/{offer}/selesaikan', [AdminController::class, 'selesaikan']);
});
