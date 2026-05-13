<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    $featuredCars = \App\Models\Car::where('status', 'available')
        ->latest()
        ->take(3)
        ->get();
    return view('website.welcome', compact('featuredCars'));
});

Route::get('/about', function () {
    return view('website.about');
});

Route::get('/contact', function () {
    return view('website.contact');
});

Route::get('/faq', function () {
    return view('website.faq');
});

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect('/admin/dashboard');
    }

    return redirect('/user/bookings');
})->middleware(['auth', 'verified'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
Route::get('/cars/{car}', [CarController::class, 'show'])->name('cars.show');

Route::middleware(['auth'])->group(function () {
    Route::post('/bookings/{car}', [BookingController::class, 'store'])->name('bookings.store');

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    
    Route::get('/user/bookings', [DashboardController::class, 'userDashboard'])->name('user.bookings');

    /*
    |--------------------------------------------------------------------------
    | Admin routes
    |--------------------------------------------------------------------------
    | We'll protect these inside the controller for now
    */
    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard']);

    Route::post('/admin/bookings/{booking}/approve', [BookingController::class, 'approve']);
    Route::post('/admin/bookings/{booking}/reject', [BookingController::class, 'reject']);

    // Admin resource routes
    Route::prefix('admin')->name('admin.')->group(function () {
        // Admin car management routes
        Route::get('/cars', [CarController::class, 'adminIndex'])->name('cars.index');
        Route::get('/cars/create', [CarController::class, 'create'])->name('cars.create');
        Route::post('/cars', [CarController::class, 'store'])->name('cars.store');
        Route::get('/cars/{car}', [CarController::class, 'adminShow'])->name('cars.show');
        Route::get('/cars/{car}/edit', [CarController::class, 'edit'])->name('cars.edit');
        Route::put('/cars/{car}', [CarController::class, 'update'])->name('cars.update');
        Route::delete('/cars/{car}', [CarController::class, 'destroy'])->name('cars.destroy');
        
        Route::resource('bookings', DashboardController::class);
        Route::resource('users', DashboardController::class);
        Route::resource('settings', DashboardController::class);
        Route::resource('reports', DashboardController::class);
    });
});

require __DIR__.'/auth.php';