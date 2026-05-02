<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/book', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/weather', [WeatherController::class, 'weather'])->name('weather');
});

require __DIR__.'/auth.php';

Route::middleware(['auth', 'admin'])->group(function () {

    // 📊 bookings
    Route::get('/admin/bookings', [AdminController::class, 'bookings'])->name('admin.bookings');
    Route::delete('/admin/booking/{id}', [AdminController::class, 'deleteBooking'])->name('admin.booking.delete');

    // 📅 schedules
    Route::post('/admin/schedule/add', [AdminController::class, 'addSchedule'])->name('admin.schedule.add');

    // 🚤 boats
    Route::get('/admin/boats', [AdminController::class, 'boats'])->name('admin.boats');

    
});