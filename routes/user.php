<?php

use App\Http\Controllers\User\BookingController;
use App\Http\Controllers\User\ConsultationController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\MessageController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\ReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'changePassword'])->name('profile.password');

    // Saved diagnoses (the diagnosis tool itself is public)
    Route::get('/diagnosis', [ConsultationController::class, 'index'])->name('diagnosis.index');
    Route::get('/history', fn () => redirect()->route('user.diagnosis.index'))->name('history');

    // Bookings
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');

    // Messages
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/unread-count', [MessageController::class, 'unreadCount'])->name('messages.unread');
    Route::post('/messages/{booking}', [MessageController::class, 'send'])->name('messages.send');
    Route::get('/messages/{booking}/list', [MessageController::class, 'getMessages'])->name('messages.list');

    // Reviews
    Route::post('/reviews/{booking}', [ReviewController::class, 'store'])->name('reviews.store');
});
