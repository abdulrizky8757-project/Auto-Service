<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminReservasiController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Registrasi
Route::get('/register', [AuthController::class, 'register'])
    ->name('register');

Route::post('/register', [AuthController::class, 'prosesRegister'])
    ->name('register.proses');

// Login
Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

Route::post('/login', [AuthController::class, 'prosesLogin'])
    ->name('login.proses');

// Halaman yang membutuhkan login
Route::middleware('auth')->group(function () {

    Route::get('/customer/dashboard',
        [CustomerDashboardController::class, 'index']
    )->name('customer.dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::resource('customer/kendaraan', KendaraanController::class)
        ->names('kendaraan');

// Reservasi customer
    Route::get('/customer/reservasi/create',
        [ReservasiController::class, 'create']
    )->name('reservasi.create');

    Route::post('/customer/reservasi',
        [ReservasiController::class, 'store']
    )->name('reservasi.store');

    Route::get('/customer/reservasi',
        [ReservasiController::class, 'index']
    )->name('reservasi.index');

    Route::get('/customer/reservasi/{id}',
        [ReservasiController::class, 'show']
    )->name('reservasi.show');

// Dashboard Admin
    Route::get('/admin/dashboard',
        [AdminDashboardController::class, 'index']
    )->name('admin.dashboard');

// Pengelolaan Reservasi Admin
    Route::get('/admin/reservasi',
        [AdminReservasiController::class, 'index']
    )->name('admin.reservasi.index');

    Route::get('/admin/reservasi/{id}',
        [AdminReservasiController::class, 'show']
    )->name('admin.reservasi.show');

    Route::put('/admin/reservasi/{id}/status',
        [AdminReservasiController::class, 'updateStatus']
    )->name('admin.reservasi.updateStatus');

});