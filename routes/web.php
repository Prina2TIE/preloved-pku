<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// ---------- Publik ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/penjual/{user}', [ProfileController::class, 'show'])->name('seller.show');

// ---------- Tamu ----------
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});

// ---------- Pengguna login ----------
Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    // jual
    Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
    Route::get('/jual', [ProductController::class, 'create'])->name('products.create');
    Route::post('/jual', [ProductController::class, 'store'])->name('products.store');
    Route::get('/lapak', [ProductController::class, 'mine'])->name('lapak');
    Route::get('/produk/{product}/ubah', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/produk/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::post('/produk/{product}/sembunyikan', [ProductController::class, 'toggleHidden'])->name('products.hide');
    Route::delete('/produk/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    // beli
    Route::get('/beli/{product}', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/beli/{product}', [OrderController::class, 'store'])->name('checkout.store');
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order}/bukti', [OrderController::class, 'uploadProof'])->name('orders.proof');
    Route::post('/pesanan/{order}/konfirmasi', [OrderController::class, 'confirm'])->name('orders.confirm');
    Route::post('/pesanan/{order}/selesai', [OrderController::class, 'complete'])->name('orders.complete');
    Route::post('/pesanan/{order}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/pesanan/{order}/ulasan', [OrderController::class, 'review'])->name('orders.review');

    // chat + nego
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/mulai/{product}', [ChatController::class, 'start'])->name('chat.start');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{conversation}/kirim', [ChatController::class, 'send'])->name('chat.send');
    Route::get('/chat/{conversation}/poll', [ChatController::class, 'poll'])->name('chat.poll');
    Route::post('/chat/pesan/{message}/jawab', [ChatController::class, 'respond'])->name('chat.respond');

    // akun
    Route::get('/akun', [ProfileController::class, 'edit'])->name('account.edit');
    Route::put('/akun', [ProfileController::class, 'update'])->name('account.update');
});

// Detail produk ditaruh setelah /produk/{product}/ubah agar tidak bentrok
Route::get('/produk/{product}', [ProductController::class, 'show'])->name('products.show')->whereNumber('product');

// ---------- Admin ----------
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengguna', [AdminController::class, 'users'])->name('users');
    Route::post('/pengguna/{user}/blokir', [AdminController::class, 'toggleBan'])->name('users.ban');
    Route::get('/barang', [AdminController::class, 'products'])->name('products');
    Route::post('/barang/{product}/turunkan', [AdminController::class, 'takedown'])->name('products.takedown');
    Route::get('/pesanan', [AdminController::class, 'orders'])->name('orders');
});
