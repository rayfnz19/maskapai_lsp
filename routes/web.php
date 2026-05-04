<?php

use App\Http\Controllers\Admin\AirlineController;
use App\Http\Controllers\Admin\BookingManagementController;
use App\Http\Controllers\Admin\FlightController;
use App\Http\Controllers\Admin\MidtransReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HrdController;
use App\Http\Controllers\ManagerReportController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TicketController::class, 'index'])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::post('/book/{id}', [TicketController::class, 'book'])->name('ticket.book');
    Route::get('/my-bookings', [TicketController::class, 'myBookings'])->name('my.bookings');
    Route::post('/bookings/{booking}/cancel', [TicketController::class, 'cancelBooking'])->name('bookings.cancel');
    Route::post('/bookings/{booking}/pay', [MidtransController::class, 'pay'])->name('bookings.pay');
    Route::post('/bookings/{booking}/check-status', [MidtransController::class, 'checkStatus'])->name('bookings.check-status');
    Route::get('/my-bookings/statuses', [MidtransController::class, 'bookingStatuses'])->name('my.bookings.statuses');
});

Route::post('/midtrans/notification', [MidtransController::class, 'notification'])
    ->name('midtrans.notification');

Route::middleware(['auth', 'role:staff,manager'])->group(function () {
    Route::resource('admin/airlines', AirlineController::class)->except(['show']);
    Route::resource('admin/flights', FlightController::class)->except(['show']);
    Route::get('admin/bookings', [BookingManagementController::class, 'index'])->name('admin.bookings.index');
    Route::patch('admin/bookings/{booking}/status', [BookingManagementController::class, 'updateStatus'])->name('admin.bookings.update-status');
    Route::get('admin/midtrans-reports', [MidtransReportController::class, 'index'])->name('admin.midtrans.reports');
    Route::post('admin/midtrans-reports/sync-pending', [MidtransController::class, 'syncPendingForStaff'])->name('admin.midtrans.sync-pending');
});

Route::middleware(['auth', 'role:hrd,manager'])->group(function () {
    Route::get('/hrd/data-pegawai', [HrdController::class, 'index'])->name('hrd.index');
    Route::post('/hrd/data-pegawai', [HrdController::class, 'store'])->name('hrd.store');
    Route::patch('/hrd/data-pegawai/{user}/role', [HrdController::class, 'updateRole'])->name('hrd.role.update');
});

Route::middleware(['auth', 'role:manager'])->group(function () {
    Route::get('/manager/laporan', [ManagerReportController::class, 'index'])->name('manager.report');
    Route::get('/manager/laporan/export', [ManagerReportController::class, 'exportTransactions'])->name('manager.report.export');
});

require __DIR__.'/auth.php';
