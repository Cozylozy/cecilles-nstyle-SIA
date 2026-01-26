<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Default dashboard (not used once role redirect is active, but kept safe)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Role-based dashboards
Route::middleware('auth')->group(function () {
    Route::view('/admin/dashboard', 'dashboard.admin')->name('admin.dashboard');
    Route::view('/manager/dashboard', 'dashboard.manager')->name('manager.dashboard');
    Route::view('/employee/dashboard', 'dashboard.employee')->name('employee.dashboard');
});

// Auth routes (login, register, logout, etc.)
require __DIR__.'/auth.php';
