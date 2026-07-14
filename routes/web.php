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

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified', 'no-cache'])->name('dashboard');

Route::middleware(['auth', 'no-cache'])->group(function () {
    // Employees
    Route::view('/employees', 'employees.index')->name('employees.index');
    Route::view('/employees/create', 'employees.create')->name('employees.create');

    // Attendance
    Route::view('/attendance/summary', 'attendance.summary')->name('attendance.summary');
    Route::view('/attendance', 'attendance.index')->name('attendance.index');
    Route::get('/attendance/{employeeId}/detail', \App\Livewire\EmployeeAttendanceDetail::class)->name('attendance.employee-detail');
    Route::post('/attendance/mark-today', function () {
        return redirect()->route('attendance.index');
    })->name('attendance.mark-today');
    Route::view('/payroll', 'payroll.index')->name('payroll.index');
    Route::post('/payroll/run', [\App\Http\Controllers\RunPayrollController::class, 'run'])->name('payroll.run');
    Route::get('/payroll/payslip/{payslip}', [\App\Http\Controllers\PayslipController::class, 'show'])->name('payroll.payslip.show');
    Route::get('/settings', function () { return 'Settings Stub'; })->name('settings.index');
    Route::get('/activity', function () { return 'Activity Stub'; })->name('activity.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
