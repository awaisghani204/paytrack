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

Route::middleware(['auth', 'no-cache'])->group(function () {
    // HR & Admin Routes
    Route::middleware(['role:admin|hr_manager'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Employees
        Route::view('/employees', 'employees.index')->name('employees.index');
        Route::view('/employees/create', 'employees.create')->name('employees.create');

        // Projects/Tasks
        Route::get('/tasks', \App\Livewire\TaskList::class)->name('tasks.index');
        Route::get('/tasks/create', \App\Livewire\TaskCreate::class)->name('tasks.create');
        Route::get('/tasks/{task}/detail', \App\Livewire\TaskDetail::class)->name('tasks.detail');
        Route::get('/performance', \App\Livewire\PerformanceLeaderboard::class)->name('performance.index');

        // Attendance
        Route::view('/attendance/summary', 'attendance.summary')->name('attendance.summary');
        Route::view('/attendance', 'attendance.index')->name('attendance.index');
        Route::get('/attendance/{employeeId}/detail', \App\Livewire\EmployeeAttendanceDetail::class)->name('attendance.employee-detail');
        Route::get('/attendance-requests', \App\Livewire\HrAttendanceRequests::class)->name('attendance-requests.index');
        Route::post('/attendance/mark-today', function () {
            return redirect()->route('attendance.index');
        })->name('attendance.mark-today');
        
        // Payroll
        Route::view('/payroll', 'payroll.index')->name('payroll.index');
        Route::post('/payroll/run', [\App\Http\Controllers\RunPayrollController::class, 'run'])->name('payroll.run');
        
        // Leave Requests (HR Management)
        Route::get('/leave-requests', \App\Livewire\LeaveRequestManagement::class)->name('leave-requests.index');
        
        // Activity Stub
        Route::get('/activity', function () { return 'Activity Stub'; })->name('activity.index');
    });

    // Employee Portal Routes
    Route::middleware(['role:employee'])->prefix('my')->name('employee.')->group(function () {
        Route::get('/dashboard', \App\Livewire\Employee\Dashboard::class)->name('dashboard');
        Route::get('/leave-requests', \App\Livewire\Employee\MyLeaveRequests::class)->name('leave-requests');
        Route::get('/attendance', \App\Livewire\Employee\MyAttendance::class)->name('attendance');
        Route::get('/payslips', \App\Livewire\Employee\MyPayslips::class)->name('payslips');
        Route::get('/tasks', \App\Livewire\Employee\MyTasks::class)->name('tasks');
        Route::get('/tasks/{assignment}/show', \App\Livewire\Employee\TaskShow::class)->name('tasks.show');
        Route::get('/profile', \App\Livewire\Employee\MyProfile::class)->name('profile');
    });

    // Shared Routes (Applies to all authenticated users)
    Route::get('/payroll/payslip/{payslip}', [\App\Http\Controllers\PayslipController::class, 'show'])->name('payroll.payslip.show');
    Route::get('/payroll/payslip/{payslip}/download', [\App\Http\Controllers\PayslipController::class, 'download'])->name('payroll.payslip.download');
    Route::get('/task-files/{taskFile}/download', [\App\Http\Controllers\TaskFileController::class, 'download'])->name('task-files.download');
    
    Route::middleware(['role:admin'])->prefix('settings')->name('settings.')->group(function () {
        Route::get('/company', \App\Livewire\CompanyProfile::class)->name('company');
        Route::get('/departments', \App\Livewire\Settings\DepartmentSettings::class)->name('departments');
        Route::get('/designations', \App\Livewire\Settings\DesignationSettings::class)->name('designations');
        Route::get('/shifts', \App\Livewire\Settings\ShiftSettings::class)->name('shifts');
        Route::get('/salary-components', \App\Livewire\Settings\SalaryComponentSettings::class)->name('salary-components');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Invite acceptance (signed URL, no auth required)
Route::get('/invite/accept/{user}', \App\Livewire\InviteAccept::class)
    ->middleware('signed')
    ->name('invite.accept');

require __DIR__.'/auth.php';
