<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;
use App\Http\Controllers\Admin\GroupReservationController as GroupReservationAdminController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\RekapPemesananController;
use App\Http\Controllers\Admin\SouvenirController;
use App\Http\Controllers\Admin\TicketOrderController as AdminTicketOrderController;
use App\Http\Controllers\Admin\TicketPriceController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\GroupReservationController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\TicketOrderController;
use App\Models\TicketPrice;
use Illuminate\Support\Facades\Route;

// if (app()->environment('local')) {
//     Route::get('/_postman-token', function () {
//         session()->start();

//         return response()->json([
//             'csrf_token' => csrf_token(),
//         ]);
//     });
// }

Route::get('/', function () {
    $ticketPrices = TicketPrice::query()->get()->keyBy('package_name');

    return view('index', compact('ticketPrices'));
})->name('home');

Route::get('/promo', [PromoController::class, 'index'])->name('promo');

Route::get('/tiket/pembayaran', function () {
    $order = session('pending_ticket_draft');
    $defaultTicketPrice = TicketPrice::query()
        ->where('package_name', 'Tiket Reguler (Sapera)')
        ->firstOrFail()
        ->weekday_price;

    return view('tiket.pembayaran', compact('order', 'defaultTicketPrice'));
})->name('tickets.payment');

Route::post('/tiket/pembayaran', [TicketOrderController::class, 'createFromIndex'])
    ->name('tickets.payment.store');

Route::post('/tiket/pembayaran/konfirmasi', [TicketOrderController::class, 'confirmPayment'])
    ->name('tickets.payment.confirm');

Route::post('/kritik-saran', [FeedbackController::class, 'store'])
    ->name('feedback.store');

Route::post('/reservasi-rombongan', [GroupReservationController::class, 'store'])
    ->name('group-reservations.store');

Route::prefix('admin')->name('admin.')->group(function () {
    // Route autentikasi admin
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Seluruh route admin wajib login & terdaftar sebagai admin
    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/pemesanan-tiket', [AdminTicketOrderController::class, 'index'])
            ->name('pemesanan-tiket.index');
        Route::patch('/pemesanan-tiket/{ticketOrder}/setujui', [AdminTicketOrderController::class, 'approve'])
            ->name('pemesanan-tiket.approve');
        Route::patch('/pemesanan-tiket/{ticketOrder}/tolak', [AdminTicketOrderController::class, 'reject'])
            ->name('pemesanan-tiket.reject');

        Route::get('/harga-tiket', [TicketPriceController::class, 'index'])
            ->name('ticket-prices.index');
        Route::patch('/harga-tiket/{ticketPrice}', [TicketPriceController::class, 'update'])
            ->name('ticket-prices.update');

        Route::get('/reservasi-rombongan', [GroupReservationAdminController::class, 'index'])
            ->name('group-reservations.index');
        Route::patch('/reservasi-rombongan/{groupReservation}', [GroupReservationAdminController::class, 'update'])
            ->name('group-reservations.update');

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

        Route::get('/kritik-saran', [AdminFeedbackController::class, 'index'])->name('feedback.index');
        Route::patch('/kritik-saran/{feedback}/tangani', [AdminFeedbackController::class, 'markHandled'])->name('feedback.handled');
        Route::delete('/kritik-saran/{feedback}', [AdminFeedbackController::class, 'destroy'])->name('feedback.destroy');
    });
});
