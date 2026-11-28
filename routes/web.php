<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\WalkInController as AdminWalkInController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Models\Service;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', ['services' => Service::all()]);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Booking customer
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('booking.show');
    Route::post('/booking/{booking}/bayar', [BookingController::class, 'pay'])->name('booking.pay');
    Route::get('/booking/{booking}/kuitansi', [BookingController::class, 'receipt'])->name('booking.receipt');
    Route::get('/booking/{booking}/reschedule', [BookingController::class, 'rescheduleForm'])->name('booking.reschedule');
    Route::patch('/booking/{booking}/reschedule', [BookingController::class, 'rescheduleUpdate'])->name('booking.reschedule.update');
    Route::patch('/booking/{booking}/batal', [BookingController::class, 'cancel'])->name('booking.cancel');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Booking
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/approve', [AdminBookingController::class, 'approve'])->name('bookings.approve');
    Route::patch('/bookings/{booking}/reject', [AdminBookingController::class, 'reject'])->name('bookings.reject');
    Route::patch('/bookings/{booking}/minta-reschedule', [AdminBookingController::class, 'requestReschedule'])->name('bookings.request-reschedule');

    // Rincian biaya, selesai, dan pembayaran
    Route::post('/bookings/{booking}/items', [AdminBookingController::class, 'addItem'])->name('bookings.items.store');
    Route::delete('/bookings/{booking}/items/{item}', [AdminBookingController::class, 'removeItem'])->name('bookings.items.destroy');
    Route::patch('/bookings/{booking}/selesai', [AdminBookingController::class, 'finish'])->name('bookings.finish');
    Route::patch('/bookings/{booking}/simpan-biaya', [AdminBookingController::class, 'saveEdit'])->name('bookings.save-edit');
    Route::patch('/bookings/{booking}/konfirmasi-bayar', [AdminBookingController::class, 'confirmPayment'])->name('bookings.confirm-payment');

    // Kelola layanan
    Route::resource('services', AdminServiceController::class)->except('show');

    // Customer walk-in
    Route::get('/walk-in', [AdminWalkInController::class, 'index'])->name('walkin.index');
    Route::post('/walk-in', [AdminWalkInController::class, 'store'])->name('walkin.store');

    // Riwayat transaksi
    Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
});

require __DIR__.'/auth.php';