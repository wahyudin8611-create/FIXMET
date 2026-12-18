<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ConsultationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeviceController;
use App\Http\Controllers\Admin\DiagnosisController;
use App\Http\Controllers\Admin\RepairGuideController;
use App\Http\Controllers\Admin\RuleController;
use App\Http\Controllers\Admin\SolutionController;
use App\Http\Controllers\Admin\SymptomController;
use App\Http\Controllers\Admin\TechnicianController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/technicians', [TechnicianController::class, 'index'])->name('technicians.index');
    Route::get('/technicians/{technician}', [TechnicianController::class, 'show'])->name('technicians.show');
    Route::get('/technicians/{technician}/documents/{document}', [TechnicianController::class, 'document'])
        ->whereIn('document', ['identity_card', 'certificate', 'skill_evidence'])
        ->name('technicians.document');
    Route::patch('/technicians/{technician}/verify', [TechnicianController::class, 'verify'])->name('technicians.verify');
    Route::patch('/technicians/{technician}/reject', [TechnicianController::class, 'reject'])->name('technicians.reject');
    Route::patch('/technicians/{technician}/suspend', [TechnicianController::class, 'suspend'])->name('technicians.suspend');

    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('devices', DeviceController::class)->except(['show']);
    Route::resource('symptoms', SymptomController::class)->except(['show']);
    Route::resource('diagnoses', DiagnosisController::class)->except(['show']);
    Route::resource('solutions', SolutionController::class)->except(['show']);

    Route::get('/rules/symptoms/{device}', [RuleController::class, 'getSymptoms'])->name('rules.symptoms');
    Route::get('/rules/diagnoses/{device}', [RuleController::class, 'getDiagnoses'])->name('rules.diagnoses');
    Route::resource('rules', RuleController::class)->except(['show']);

    Route::resource('repair-guides', RepairGuideController::class)->except(['show']);

    Route::get('/consultations', [ConsultationController::class, 'index'])->name('consultations.index');
    Route::get('/consultations/{consultation}', [ConsultationController::class, 'show'])->name('consultations.show');
});
