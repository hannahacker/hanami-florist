<?php 
 
use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\Admin\ProdukController; 
use App\Http\Controllers\Admin\DashboardController; 
use App\Http\Controllers\HomeController; 
use App\Http\Controllers\Admin\KategoriController; 
 
// ===== POV USER ===== // 
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda'); 
Route::get('/katalog-produk', [HomeController::class, 'katalogProduk'])->name('user.katalog-produk'); 
 
// ===== POV ADMIN ===== // 
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard'); 
    Route::resource('produk', ProdukController::class); 
    Route::resource('kategori', KategoriController::class)->except('show');   // baru
});