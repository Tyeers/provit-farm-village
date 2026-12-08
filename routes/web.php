<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;
use App\Http\Controllers\Admin\GroupReservationController as GroupReservationAdminController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\RekapPemesananController;
use App\Http\Controllers\Admin\SouvenirController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\GroupReservationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/tiket/pembayaran', function () {
    return view('tiket.pembayaran');
})->name('tickets.payment');

Route::post('/kritik-saran', [FeedbackController::class, 'store'])->name('feedback.store');

Route::post('/reservasi-rombongan', [GroupReservationController::class, 'store'])
    ->name('group-reservations.store');

Route::post('/tiket/pembayaran', function (Request $request) {
    $packagePrices = [
        'Tiket Reguler (Sapera)' => ['weekday' => 20000, 'weekend' => 25000],
        'Tiket Paket Anglo' => ['weekday' => 30000, 'weekend' => 35000],
        'Tiket Paket Merino' => ['weekday' => 45000, 'weekend' => 50000],
    ];

    $packageName = $request->input('ticket_package', 'Tiket Reguler (Sapera)');
    $dayType = $request->input('day_type', 'weekday') === 'weekend' ? 'weekend' : 'weekday';
    $qty = max(1, (int) $request->input('quantity', 1));
    $unitPrice = $packagePrices[$packageName][$dayType] ?? 20000;
    $subtotal = $unitPrice * $qty;

    $dayLabel = $dayType === 'weekend' ? 'Weekend & Public Holiday' : 'Weekday';

    $order = [
        'code' => 'PFV-' . now()->format('y') . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT),
        'status' => 'Menunggu pembayaran',
        'visit_date' => $request->filled('visit_date') ? $request->input('visit_date') : 'Belum dipilih',
        'whatsapp' => $request->input('whatsapp', '-'),
        'items' => [
            [
                'name' => "{$packageName} ({$dayLabel})",
                'qty' => $qty,
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
            ],
        ],
        'total_amount' => $subtotal,
        'back_url' => url('/#tiket'),
        'submit_url' => url('/tiket/pembayaran/konfirmasi'),
    ];

    return view('tiket.pembayaran', compact('order'));
})->name('tickets.payment.store');

Route::post('/tiket/pembayaran/konfirmasi', function (Request $request) {
    $validated = $request->validate([
        'order_code' => ['required', 'string', 'max:50'],
        'payment_method' => ['required', 'in:transfer_bank,qris,e_wallet'],
        'payment_proof' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
    ]);

    $proofPath = null;
    if ($request->hasFile('payment_proof')) {
        $proofPath = Storage::disk('public')->putFile('payments', $request->file('payment_proof'));
    }

    return back()->with('payment_info', [
        'method' => $validated['payment_method'],
        'proof_path' => $proofPath,
    ]);
})->name('tickets.payment.confirm');

Route::prefix('admin')->name('admin.')->group(function () {
    // Route autentikasi admin
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Seluruh route admin wajib login & terdaftar sebagai admin
    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::get('/pemesanan-tiket', function () {
            return view('admin.pemesanan-tiket');
        })->name('pemesanan-tiket.index');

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