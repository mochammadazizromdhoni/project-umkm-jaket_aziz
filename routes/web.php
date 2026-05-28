<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - POSEIDON STORE
|--------------------------------------------------------------------------
*/

// --- 1. HALAMAN PUBLIC (Bisa diakses tanpa login) ---
Route::get('/', [PelangganController::class, 'index'])->name('pelanggan.index');
Route::get('/produk/{id}', [PelangganController::class, 'show'])->name('pelanggan.produk.show');
Route::get('/account', [AccountController::class, 'index'])->name('account.index');

// Keranjang dibuat public agar bisa menampilkan promo login (Foto 1) saat belum login
Route::get('/keranjang', [PelangganController::class, 'keranjang'])->name('keranjang.index');


// --- 2. ROUTE YANG BUTUH LOGIN (AUTH) ---
Route::middleware('auth')->group(function () {
    
    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ---------------------------------------------------------
    // 3. KHUSUS ADMIN (Role: admin)
    // ---------------------------------------------------------
    Route::middleware(['checkrole:admin'])->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard'); 
        
        // CRUD Kategori Produk (Resource Route)
        Route::get('/kategori', [KategoriController::class, 'index'])->name('admin.kategori.index');
        Route::post('/kategori/store', [KategoriController::class, 'store'])->name('admin.kategori.store');
        Route::get('/kategori/edit/{id}', [KategoriController::class, 'edit'])->name('admin.kategori.edit');
        Route::put('/kategori/update/{id}', [KategoriController::class, 'update'])->name('admin.kategori.update');
        Route::delete('/kategori/destroy/{id}', [KategoriController::class, 'destroy'])->name('admin.kategori.destroy');

        // CRUD Katalog Produk
        Route::get('/produk', [AdminController::class, 'produk'])->name('admin.produk');
        Route::post('/produk/store', [AdminController::class, 'storeProduk'])->name('admin.produk.store');
        Route::get('/produk/edit/{id}', [AdminController::class, 'editProduk'])->name('admin.produk.edit');
        Route::put('/produk/update/{id}', [AdminController::class, 'updateProduk'])->name('admin.produk.update');
        Route::delete('/produk/destroy/{id}', [AdminController::class, 'destroyProduk'])->name('admin.produk.destroy');

        // Manajemen Pelanggan & Reset Kredensial
        Route::get('/pelanggan', [AdminController::class, 'pelanggan'])->name('admin.pelanggan');
        Route::post('/pelanggan/reset-password/{id}', [AdminController::class, 'resetPassword'])->name('admin.pelanggan.reset_password');

        // Manajemen Transaksi & Validasi Kunci Alur Belanja Pembeli gess
        Route::get('/transaksi', [AdminController::class, 'transaksi'])->name('admin.transaksi');
        Route::post('/transaksi/update-status/{id}', [AdminController::class, 'updateStatus'])->name('admin.transaksi.update_status');
        Route::delete('/transaksi/destroy/{id}', [AdminController::class, 'destroyTransaksi'])->name('admin.transaksi.destroy');

        Route::get('/invoice/{id}', [AdminController::class, 'cetakInvoice'])->name('admin.invoice');
    });

    // ---------------------------------------------------------
    // 4. KHUSUS PELANGGAN (Role: pelanggan)
    // ---------------------------------------------------------
    Route::middleware(['checkrole:pelanggan'])->group(function () {
        Route::get('/home', function() {
            return redirect()->route('pelanggan.index');
        })->name('pelanggan.home');

        // Aksi Keranjang (Hanya bisa dilakukan kalau sudah login)
       Route::post('/keranjang/tambah/{id}', [PelangganController::class, 'tambahKeranjang'])->name('keranjang.add');
        Route::patch('/keranjang/update/{id}', [PelangganController::class, 'updateKeranjang'])->name('keranjang.update');
        Route::delete('/keranjang/hapus/{id}', [PelangganController::class, 'hapusKeranjang'])->name('keranjang.delete');

        // Wishlist
        Route::get('/wishlist', [PelangganController::class, 'wishlist'])->name('wishlist.index');
        Route::post('/wishlist/add/{id}', [WishlistController::class, 'add'])->name('wishlist.add');
        Route::delete('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');
        
        // Checkout, Pembayaran & Riwayat
        Route::get('/checkout', [PelangganController::class, 'checkout'])->name('checkout');
        Route::post('/checkout/proses', [PelangganController::class, 'prosesCheckout'])->name('checkout.proses');
        Route::post('/checkout/direct/{id}', [PelangganController::class, 'checkoutDirect'])->name('checkout.direct');
        
        // Route Baru Untuk Fitur Pembayaran Berdasarkan Status Admin & Validasi Transfer Dana
        Route::get('/checkout/pembayaran/{id}', [PelangganController::class, 'pembayaran'])->name('checkout.pembayaran');
        Route::post('/checkout/konfirmasi-pembayaran/{id}', [PelangganController::class, 'konfirmasiBayar'])->name('checkout.konfirmasi_bayar');
        Route::post('/checkout/konfirmasi-terima/{id}', [PelangganController::class, 'konfirmasiTerima'])->name('checkout.konfirmasi_terima');

        Route::get('/riwayat', [PelangganController::class, 'riwayat'])->name('pelanggan.riwayat');
        Route::get('/riwayat/cetak/{id}', [PelangganController::class, 'cetakInvoice'])->name('pelanggan.cetak_invoice');
    
        // Account Settings
        Route::get('/account/settings', [AccountController::class, 'settings'])->name('pelanggan.account.settings');
    });

});

require __DIR__.'/auth.php';