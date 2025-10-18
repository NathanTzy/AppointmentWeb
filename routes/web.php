<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('pages.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/my-appointments', [AppointmentController::class, 'myAppointments'])
        ->name('appointment.my');
    Route::resource('appointment', AppointmentController::class);
    Route::patch('/appointment/{id}/status', [AppointmentController::class, 'updateStatus'])->name('appointment.updateStatus');
    Route::get('/appointment/available-slots/{date}', [AppointmentController::class, 'getAvailableSlots']);
    Route::get('/appointments/recap', [AppointmentController::class, 'recap'])->name('appointment.recap');
});

Route::get('/register', [HomeController::class, 'register'])->name('register');

require __DIR__ . '/auth.php';
