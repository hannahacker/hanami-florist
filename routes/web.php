<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProdukController; 
use App\Http\Controllers\Admin\DashboardController; 
use App\Http\Controllers\HomeController; 
use App\Http\Controllers\Admin\KategoriController; 
use Illuminate\Support\Facades\Auth;   // tambahkan di bagian use paling atas
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\Admin\TransaksiController; 

// ===== POV USER ===== // 
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda'); 
Route::get('/katalog-produk', [HomeController::class, 'katalogProduk'])->name('user.katalog-produk'); 
Route::get('/keranjang', [CartController::class, 'index'])->name('user.cart.index');
Route::post('/keranjang/tambah/{id}', [CartController::class, 'add'])->name('user.cart.add');
Route::patch('/keranjang/update/{id}', [CartController::class, 'update'])->name('user.cart.update');
Route::delete('/keranjang/hapus/{id}', [CartController::class, 'destroy'])->name('user.cart.destroy');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('user.checkout.index')->middleware(['auth', 'role:user']);
Route::post('/checkout', [CheckoutController::class, 'store'])->name('user.checkout.store')->middleware(['auth', 'role:user']);



// ===== POV ADMIN ===== // 
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard'); 
    Route::resource('produk', ProdukController::class); 
    Route::resource('kategori', KategoriController::class)->except('show');
    Route::get('transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');   
    Route::get('transaksi/{id}', [TransaksiController::class, 'show'])->name('transaksi.show');  
});

// ===== PENGARAH SETELAH LOGIN / REGISTER ===== //
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
 
    return redirect()->route('user.beranda');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';