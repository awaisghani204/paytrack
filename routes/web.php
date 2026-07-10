<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/register-company', \App\Livewire\CompanyRegistration::class)->name('register.company');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Employees
    Route::view('/employees', 'employees.index')->name('employees.index');
    Route::view('/employees/create', 'employees.create')->name('employees.create');

    // Attendance
    Route::view('/attendance', 'attendance.index')->name('attendance.index');
    Route::get('/payroll', function () { return 'Payroll Stub'; })->name('payroll.index');
    Route::post('/payroll/run', function () { return back(); })->name('payroll.run');
    Route::get('/settings', function () { return 'Settings Stub'; })->name('settings.index');
    Route::get('/activity', function () { return 'Activity Stub'; })->name('activity.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
