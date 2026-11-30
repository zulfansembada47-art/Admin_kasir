<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/produk',[ProdukController::class, 'index'])->name('produk');
    Route::get('/produk/create',[ProdukController::class, 'create'])->name('produk.create');
    Route::post('/produk',[ProdukController::class, 'store'])->name('produk.store');
    Route::get('/produk/{produk}',[ProdukController::class, 'show']);
    Route::get('/produk/{produk}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{produk}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy');
    Route::get('/logout',[AuthController::class,'logout'])->name('logout');
});

Route::get('/login', [AuthController::class,'login'])->name('login');
Route::post('/login', [AuthController::class,'auth'])->name('auth');    