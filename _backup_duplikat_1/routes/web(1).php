<?php

use App\Http\Controllers\TicketController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\Admin\AirlineController;
use App\Http\Controllers\Admin\FlightController;
use App\Http\Controllers\Admin\MidtransReportController;
use Illuminate\Support\Facades\Route;

// 1. HALAMAN UMUM (Bisa diakses siapa saja/Guest)
Route::get('/', [TicketController::class, 'index'])->name('home');

// 2. RUTE SETELAH LOGIN (Umum untuk semua yang sudah Login)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard Utama (Nanti di dashboard.blade.php kita bedakan isinya pakai @if)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile (Agar navbar tidak error)
    Route::get('/profile', function () { return "Profil User"; })->name('profile.edit');
    Route::patch('/profile', function () { return "Update"; })->name('profile.update');
    Route::delete('/profile', function () { return "Hapus"; })->name('profile.destroy');
});

// 3. RUTE KHUSUS ROLE TERTENTU (Gunakan Middleware 'role' yang sudah dibuat)

// --- KHUSUS USER BIASA ---
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::post('/book/{id}', [TicketController::class, 'book'])->name('ticket.book');
    Route::get('/my-bookings', [TicketController::class, 'myBookings'])->name('my.bookings');
    Route::post('/bookings/{booking}/pay', [MidtransController::class, 'pay'])->name('bookings.pay');
    Route::post('/bookings/{booking}/check-status', [MidtransController::class, 'checkStatus'])->name('bookings.check-status');
    Route::get('/my-bookings/statuses', [MidtransController::class, 'bookingStatuses'])->name('my.bookings.statuses');
});

Route::post('/midtrans/notification', [MidtransController::class, 'notification'])
    ->name('midtrans.notification');

// --- KHUSUS STAFF & MANAGER (Akses Admin Maskapai & Flight) ---
Route::middleware(['auth', 'role:staff,manager'])->group(function () {
    Route::resource('admin/airlines', AirlineController::class);
    Route::resource('admin/flights', FlightController::class);
    Route::get('admin/midtrans-reports', [MidtransReportController::class, 'index'])->name('admin.midtrans.reports');
});

// --- KHUSUS STAFF HRD (Misal: Kelola Data Pegawai/User) ---
Route::middleware(['auth', 'role:hrd,manager'])->group(function () {
    Route::get('/hrd/data-pegawai', function() {
        return "Halaman Kelola Pegawai (Khusus HRD & Manager)";
    })->name('hrd.index');
});

// --- KHUSUS MANAGER (Akses Laporan Seluruh Sistem) ---
Route::middleware(['auth', 'role:manager'])->group(function () {
    Route::get('/manager/laporan', function() {
        return "Halaman Laporan Penjualan (Hanya untuk Manager)";
    })->name('manager.report');
});

// Rute Login/Register bawaan Laravel Breeze
require __DIR__.'/auth.php';
