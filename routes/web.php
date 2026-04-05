<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('dashboard'));

// Breeze auth routes
require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin only
    Route::middleware('admin')->group(function () {
        Route::resource('staff', StaffController::class)->except(['show']);
        Route::post('patients/reset-queue', [PatientController::class, 'resetQueue'])
            ->name('patients.resetQueue');
    });

    // Patients CRUD 
    Route::resource('patients', PatientController::class);
    Route::patch('patients/{patient}/status', [PatientController::class, 'updateStatus'])
        ->name('patients.status');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});