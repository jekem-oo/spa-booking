<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TherapistController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [CustomerController::class, 'landing'])->name('landing');
Route::get('/layanan/{id}', [CustomerController::class, 'serviceDetail'])->name('service.detail');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Customer Routes
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');
    
    // Booking
    Route::get('/booking/{serviceId}', [CustomerController::class, 'showBookingForm'])->name('booking.form');
    Route::post('/booking', [CustomerController::class, 'storeBooking'])->name('booking.store');
    Route::get('/booking/{id}/detail', [CustomerController::class, 'bookingDetail'])->name('booking.detail');
    Route::get('/booking/{id}/invoice', [CustomerController::class, 'invoice'])->name('booking.invoice');
    Route::get('/bookings', [CustomerController::class, 'bookingHistory'])->name('bookings');
    Route::post('/booking/{id}/cancel', [CustomerController::class, 'cancelBooking'])->name('booking.cancel');
    
    // Payment
    Route::get('/payment/{bookingId}', [CustomerController::class, 'showPayment'])->name('payment');
    //Route::post('/payment/{bookingId}', [CustomerController::class, 'processPayment'])->name('payment.process');
    
    // AJAX
    Route::get('/available-slots', [CustomerController::class, 'getAvailableSlots'])->name('available.slots');
});

// Therapist Routes
Route::middleware(['auth', 'role:therapist'])->prefix('therapist')->name('therapist.')->group(function () {
    Route::get('/dashboard', [TherapistController::class, 'dashboard'])->name('dashboard');
    
    // Schedule
    Route::get('/schedule', [TherapistController::class, 'schedule'])->name('schedule');
    
    // Bookings
    Route::get('/bookings', [TherapistController::class, 'bookings'])->name('bookings');
    Route::get('/booking/{id}', [TherapistController::class, 'bookingDetail'])->name('booking.detail');
    Route::post('/booking/{id}/confirm', [TherapistController::class, 'confirmBooking'])->name('booking.confirm');
    Route::post('/booking/{id}/complete', [TherapistController::class, 'completeBooking'])->name('booking.complete');
    Route::post('/booking/{id}/reject', [TherapistController::class, 'rejectBooking'])->name('booking.reject');
    
    // Service History
    Route::get('/service-history', [TherapistController::class, 'serviceHistory'])->name('service.history');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Services
    Route::get('/services', [AdminController::class, 'services'])->name('services');
    Route::get('/services/create', [AdminController::class, 'createService'])->name('services.create');
    Route::post('/services', [AdminController::class, 'storeService'])->name('services.store');
    Route::get('/services/{id}/edit', [AdminController::class, 'editService'])->name('services.edit');
    Route::put('/services/{id}', [AdminController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{id}', [AdminController::class, 'deleteService'])->name('services.delete');
    
    // Therapists
    Route::get('/therapists', [AdminController::class, 'therapists'])->name('therapists');
    Route::get('/therapists/create', [AdminController::class, 'createTherapist'])->name('therapists.create');
    Route::post('/therapists', [AdminController::class, 'storeTherapist'])->name('therapists.store');
    Route::get('/therapists/{id}/edit', [AdminController::class, 'editTherapist'])->name('therapists.edit');
    Route::put('/therapists/{id}', [AdminController::class, 'updateTherapist'])->name('therapists.update');
    Route::delete('/therapists/{id}', [AdminController::class, 'deleteTherapist'])->name('therapists.delete');
    
    // Therapist Schedules
    Route::get('/therapists/{id}/schedules', [AdminController::class, 'therapistSchedules'])->name('therapist.schedules');
    Route::post('/therapists/{id}/schedules', [AdminController::class, 'storeSchedule'])->name('therapist.schedules.store');
    Route::put('/schedules/{scheduleId}', [AdminController::class, 'updateSchedule'])->name('schedules.update');
    Route::delete('/schedules/{scheduleId}', [AdminController::class, 'deleteSchedule'])->name('schedules.delete');
    
    // Bookings
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::get('/bookings/{id}', [AdminController::class, 'bookingDetail'])->name('bookings.detail');
    
    // Payments
    Route::get('/payment-reports', [AdminController::class, 'paymentReports'])->name('payment.reports');
});
