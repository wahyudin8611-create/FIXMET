<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\RepairGuideController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\User\ConsultationController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/about', fn () => view('landing.about'))->name('about');
Route::get('/how-it-works', fn () => view('landing.how-it-works'))->name('how-it-works');
Route::get('/technicians', [TechnicianController::class, 'index'])->name('technicians.index');
Route::get('/technicians/{technician}', [TechnicianController::class, 'show'])->name('technicians.show');

// Diagnosis tools — free to use without an account
Route::get('/diagnosis', [ConsultationController::class, 'create'])->name('diagnosis.create');
Route::post('/diagnosis', [ConsultationController::class, 'storeStep1'])->middleware('throttle:diagnosis')->name('diagnosis.store');
Route::get('/diagnosis/{consultation:access_token}', [ConsultationController::class, 'result'])->name('diagnosis.result');
Route::get('/diagnosis/{consultation:access_token}/questions', [ConsultationController::class, 'questions'])->name('diagnosis.questions');
Route::post('/diagnosis/{consultation:access_token}/answers', [ConsultationController::class, 'processAnswers'])->name('diagnosis.answers');
Route::get('/repair-guides/{repairGuide}', [RepairGuideController::class, 'show'])->name('repair-guides.show');

// Role-based redirect after login
Route::middleware('auth')->get('/redirect', function () {
    return redirect()->to(auth()->user()->dashboardUrl());
})->name('redirect');

require __DIR__.'/auth.php';
require __DIR__.'/user.php';
require __DIR__.'/technician.php';
require __DIR__.'/admin.php';
