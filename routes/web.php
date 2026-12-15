<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GudangController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\CustomerAuthController; 
use App\Http\Controllers\StaffAuthController;    
use App\Http\Controllers\OrderController;
use App\Models\Gudang;

Route::get('/', function () {
    $laptops = Gudang::where('stok', '>', 0)->latest()->get();
    return view('katalog.index', compact('laptops'));
})->name('katalog.index');

Route::get('/foto-produk/{gudang}', [GudangController::class, 'foto'])
    ->whereNumber('gudang')->name('produk.foto');

Route::middleware('guest')->group(function () {
    // Login & Register User Publik (Pelanggan)
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.post');
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register'])->name('register.post');

    // Login Khusus Staff (Hanya Login, Tanpa Register)
    Route::get('/staff/login', [StaffAuthController::class, 'showLogin'])->name('staff.login');
    Route::post('/staff/login', [StaffAuthController::class, 'login'])->name('staff.login.post');
});

// Logout bersama (untuk Pelanggan maupun Staff yang sudah login)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// 3. Route Belanja Pelanggan (Wajib Login sebagai Pelanggan) 
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/checkout/{id}', [OrderController::class, 'create'])->name('checkout.create');
    Route::post('/checkout/{id}', [OrderController::class, 'store'])->name('checkout.store');
    Route::get('/pesanan-saya', [OrderController::class, 'history'])->name('pesanan.history');
    Route::get('/pesanan-saya/status', [OrderController::class, 'statuses'])->name('pesanan.status');
    Route::post('/pesanan-saya/{id}/batal', [OrderController::class, 'cancel'])->name('pesanan.cancel');
});

// 4. Route Khusus Staff (Auth & Role) 
Route::middleware(['auth'])->group(function () {
    Route::middleware(['role:admin_gudang,bos'])->group(function () {
        Route::get('/gudang', [GudangController::class, 'index'])->name('gudang.index');
        Route::post('/gudang', [GudangController::class, 'store'])->name('gudang.store');
        Route::put('/gudang/{id}', [GudangController::class, 'update'])->name('gudang.update');
        Route::delete('/gudang/{id}', [GudangController::class, 'destroy'])->name('gudang.destroy');
    });

    Route::middleware(['role:kasir,bos'])->group(function () {
        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
        Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    });
});
