<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\CheckoutController;

/*
|--------------------------------------------------------------------------
| Controller 3E
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\LahanController;
use App\Http\Controllers\PengajuanMinatController;
use App\Http\Controllers\ChatController;

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile');

    /*
    |--------------------------------------------------------------------------
    | Produk
    |--------------------------------------------------------------------------
    */

    Route::resource('produk', ProdukController::class);

    /*
    |--------------------------------------------------------------------------
    | Keranjang
    |--------------------------------------------------------------------------
    */

    Route::get('/keranjang',
        [KeranjangController::class, 'index'])
        ->name('keranjang.index');

    Route::post('/keranjang/tambah/{id}',
        [KeranjangController::class, 'tambah'])
        ->name('keranjang.tambah');

    Route::delete('/keranjang/{id}',
        [KeranjangController::class, 'hapus'])
        ->name('keranjang.hapus');

    /*
    |--------------------------------------------------------------------------
    | Checkout
    |--------------------------------------------------------------------------
    */

    Route::get('/checkout',
        [CheckoutController::class, 'index'])
        ->name('checkout');

    Route::post('/checkout',
        [CheckoutController::class, 'proses'])
        ->name('checkout.proses');

    /*
    |--------------------------------------------------------------------------
    | LAHAN (3E)
    |--------------------------------------------------------------------------
    */

    // cari_lahan.php
    Route::get('/lahan-saya',
    [LahanController::class, 'lahanSaya'])
    ->name('lahan.saya');

Route::get('/peminat-lahan',
    [PengajuanMinatController::class, 'index'])
    ->name('peminat.lahan');

    /*
    |--------------------------------------------------------------------------
    | PENGAJUAN MINAT (3E)
    |--------------------------------------------------------------------------
    */

    Route::post('/lahan/{id}/ajukan-minat',
        [PengajuanMinatController::class, 'store'])
        ->name('pengajuan-minat.store');

    /*
    |--------------------------------------------------------------------------
    | CHAT (3E)
    |--------------------------------------------------------------------------
    */

    // halaman chat
    Route::get('/chat/{id}',
        [ChatController::class, 'index'])
        ->name('chat.index');

    // kirim pesan ajax
    Route::post('/chat/{id}/send',
        [ChatController::class, 'send'])
        ->name('chat.send');

    // ambil pesan baru ajax
    Route::get('/chat/{id}/messages',
        [ChatController::class, 'messages'])
        ->name('chat.messages');

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post('/logout',
        [AuthController::class, 'logout'])
        ->name('logout');
});

/*
|--------------------------------------------------------------------------
| Home Redirect
|--------------------------------------------------------------------------
*/

Route::redirect('/', '/dashboard');