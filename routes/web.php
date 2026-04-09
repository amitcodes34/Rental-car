<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (auth()->check() && auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rentals
    Route::get('/rentals/create/{car}', [\App\Http\Controllers\RentalController::class, 'create'])->name('rentals.create');
    Route::post('/rentals', [\App\Http\Controllers\RentalController::class, 'store'])->name('rentals.store');
    Route::get('/rentals', [\App\Http\Controllers\RentalController::class, 'index'])->name('rentals.index');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('cars', \App\Http\Controllers\CarController::class);
    Route::get('/rentals', [\App\Http\Controllers\DashboardController::class, 'rentals'])->name('rentals.index');
    Route::patch('/rentals/{rental}/status', [\App\Http\Controllers\DashboardController::class, 'updateStatus'])->name('rentals.status');
});

// Public routes for cars
Route::get('/cars', [\App\Http\Controllers\CarController::class, 'publicIndex'])->name('cars.index');
Route::get('/cars/{car}', [\App\Http\Controllers\CarController::class, 'publicShow'])->name('cars.show');

require __DIR__.'/auth.php';
