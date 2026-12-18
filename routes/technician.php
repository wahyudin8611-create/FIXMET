<?php

use App\Http\Controllers\Technician\BookingController;
use App\Http\Controllers\Technician\DashboardController;
use App\Http\Controllers\Technician\MessageController;
use App\Http\Controllers\Technician\ProfileController;
use App\Http\Controllers\Technician\RepairReportController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:technician'])->prefix('technician')->name('technician.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/requests', [BookingController::class, 'requests'])->name('requests');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/accept', [BookingController::class, 'accept'])->name('bookings.accept');
    Route::patch('/bookings/{booking}/reject', [BookingController::class, 'reject'])->name('bookings.reject');
    Route::patch('/bookings/{booking}/start', [BookingController::class, 'startWork'])->name('bookings.start');
    Route::patch('/bookings/{booking}/complete', [BookingController::class, 'complete'])->name('bookings.complete');

    Route::get('/bookings/{booking}/report/create', [RepairReportController::class, 'create'])->name('repair-reports.create');
    Route::post('/bookings/{booking}/report', [RepairReportController::class, 'store'])->name('repair-reports.store');

    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/unread-count', [MessageController::class, 'unreadCount'])->name('messages.unread');
    Route::post('/messages/{booking}', [MessageController::class, 'send'])->name('messages.send');
    Route::get('/messages/{booking}/list', [MessageController::class, 'getMessages'])->name('messages.list');
});
