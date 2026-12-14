<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GudangController;
use App\Http\Controllers\TransaksiController;
use App\Models\Gudang;

Route::get('/', function () {
    $produk = Gudang::where('stok', '>', 0)->latest()->orderByDesc('id')->get();
    [$laptops, $aksesori] = $produk->partition(fn ($item) => $item->kategori === 'laptop');
    $kategoriAksesori = collect(Gudang::KATEGORI)->except('laptop');

    return view('katalog.index', compact('laptops', 'aksesori', 'kategoriAksesori'));
})->name('katalog.index');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/staff/login', [AuthController::class, 'showLoginForm'])->name('staff.login');
Route::post('/staff/login', [AuthController::class, 'login'])->name('staff.login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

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
