<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProdukController; 
use App\Http\Controllers\Admin\DashboardController; 
use App\Http\Controllers\HomeController; 
use App\Http\Controllers\Admin\KategoriController; 
use Illuminate\Support\Facades\Auth;   // tambahkan di bagian use paling atas

// ===== POV USER ===== // 
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda'); 
Route::get('/katalog-produk', [HomeController::class, 'katalogProduk'])->name('user.katalog-produk'); 

// ===== POV ADMIN ===== // 
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard'); 
    Route::resource('produk', ProdukController::class); 
    Route::resource('kategori', KategoriController::class)->except('show');   // baru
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
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';