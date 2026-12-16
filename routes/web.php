<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\AuthController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login-post', [AuthController::class, 'loginProses']);
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register-proses', [AuthController::class, 'registerProses']);



Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    });
    Route::get('/', [BarangController::class, 'getBarang']);
    Route::get('/add-barang', [BarangController::class, 'formBarang']);
    Route::post('/post-barang', [BarangController::class, 'postBarang']);
    Route::get('/edit-barang/{id}', [BarangController::class, 'editBarang']);
    Route::post('/proses-edit-barang', [BarangController::class, 'updateBarang']);
    Route::delete('/delete-barang/{id}', [BarangController::class, 'deleteBarang']);

    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});
