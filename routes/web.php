<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\RekapPemesananController;
use App\Http\Controllers\Admin\SouvenirController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::prefix('admin')->name('admin.')->group(function () {
    // Route autentikasi admin (dapat diakses sebelum login)
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    // Seluruh route admin wajib login & terdaftar sebagai admin
    Route::middleware('admin')->group(function () {
        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::get('/pemesanan-tiket', function () {
            return view('admin.pemesanan-tiket');
        })->name('pemesanan-tiket.index');

        Route::get('/reservasi-rombongan', function () {
            return view('admin.reservasi-rombongan');
        })->name('reservasi-rombongan.index');

        Route::get('/souvenir', [SouvenirController::class, 'index'])->name('souvenir.index');
        Route::post('/souvenir', [SouvenirController::class, 'store'])->name('souvenir.store');
        Route::put('/souvenir/{souvenir}', [SouvenirController::class, 'update'])->name('souvenir.update');
        Route::delete('/souvenir/{souvenir}', [SouvenirController::class, 'destroy'])->name('souvenir.destroy');

        Route::get('/informasi-promosi', [PromotionController::class, 'index'])->name('promotions.index');
        Route::post('/informasi-promosi', [PromotionController::class, 'store'])->name('promotions.store');
        Route::put('/informasi-promosi/{promotion}', [PromotionController::class, 'update'])->name('promotions.update');
        Route::delete('/informasi-promosi/{promotion}', [PromotionController::class, 'destroy'])->name('promotions.destroy');

        Route::get('/rekap-pemesanan', [RekapPemesananController::class, 'index'])->name('rekap.index');
        Route::get('/rekap-pemesanan/export-excel', [RekapPemesananController::class, 'exportExcel'])->name('rekap.export-excel');

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });
});