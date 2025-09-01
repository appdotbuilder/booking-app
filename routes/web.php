<?php

use App\Http\Controllers\AppointmentBookingController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/health-check', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
    ]);
})->name('health-check');

// Main appointment booking page (home page)
Route::get('/', [AppointmentBookingController::class, 'index'])->name('home');

// Appointment booking routes
Route::get('/book/{business}/{service}', [AppointmentBookingController::class, 'show'])->name('booking.show');
Route::post('/appointments', [AppointmentBookingController::class, 'store'])->middleware('auth')->name('appointments.store');

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard routes (role-based)
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
