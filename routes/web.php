<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangstokController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/barang-stok',[BarangstokController::class, 'index'])->name('barang-stok');
    Route::get('/barang-stok/create',[BarangstokController::class, 'create'])->name('barang-stok.create');
    Route::post('/barang-stok',[BarangstokController::class, 'store'])->name('barang-stok.store');
    Route::get('/barang-stok/{barang_stok}',[BarangstokController::class, 'show']);
    Route::get('/barang-stok/{barang_stok}/edit', [BarangstokController::class, 'edit'])->name('barang-stok.edit');
    Route::put('/barang-stok/{barang_stok}', [BarangstokController::class, 'update'])->name('barang-stok.update');
    Route::delete('/barang-stok/{barang_stok}', [BarangstokController::class, 'destroy'])->name('barang-stok.destroy');
    Route::get('/kasir', [KasirController::class,'index'])->name('kasir');
    Route::post('/kasir', [KasirController::class,'store'])->name('kasir.store');
    Route::get('/kasir/{id}/struk', [KasirController::class,'edit'])->name('kasir.edit');
    Route::get('/logout',[AuthController::class,'logout'])->name('logout');
});

Route::get('/login', [AuthController::class,'login'])->name('login');
Route::post('/login', [AuthController::class,'auth'])->name('auth');    