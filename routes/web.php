<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Employee Routes
    Route::resource('employees', EmployeeController::class);
    Route::post('/employees/{employee}/documents', [EmployeeController::class, 'uploadDocument'])->name('employees.documents.store');
    Route::delete('/documents/{document}', [EmployeeController::class, 'deleteDocument'])->name('documents.destroy');
    Route::post('/employees/{employee}/salary', [EmployeeController::class, 'updateSalary'])->name('employees.salary.update');
    
    // Attendance Routes
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');
    Route::post('/attendance/clock-in', [AttendanceController::class, 'clockIn'])->name('attendance.clockIn');
    Route::post('/attendance/clock-out', [AttendanceController::class, 'clockOut'])->name('attendance.clockOut');

    // Leave Routes
    Route::resource('leave', \App\Http\Controllers\LeaveController::class)->only(['index', 'create', 'store']);
    Route::get('/leave/approvals', [\App\Http\Controllers\LeaveController::class, 'approvals'])->name('leave.approvals');
    Route::post('/leave/{id}/approve', [\App\Http\Controllers\LeaveController::class, 'approve'])->name('leave.approve');
    Route::post('/leave/{id}/reject', [\App\Http\Controllers\LeaveController::class, 'reject'])->name('leave.reject');

    // Payroll Routes
    Route::resource('payroll', \App\Http\Controllers\PayrollController::class)->only(['index', 'create', 'store', 'show']);
});

require __DIR__.'/auth.php';

use App\Http\Controllers\InstallerController;

Route::prefix('install')->name('install.')->group(function () {
    Route::get('/debug', [InstallerController::class, 'debug'])->name('debug');
    Route::get('/', [InstallerController::class, 'welcome'])->name('welcome');
    Route::get('/requirements', [InstallerController::class, 'requirements'])->name('requirements');
    Route::get('/database', [InstallerController::class, 'database'])->name('database');
    Route::post('/database', [InstallerController::class, 'setupDatabase'])->name('database.post');
    Route::get('/admin', [InstallerController::class, 'admin'])->name('admin');
    Route::post('/admin', [InstallerController::class, 'setupAdmin'])->name('admin.post');
});
