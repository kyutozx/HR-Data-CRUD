<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('departments', DepartmentController::class)->except(['show']);
Route::resource('employees', EmployeeController::class)->except(['show']);

Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
Route::get('/attendances/import', [AttendanceController::class, 'importForm'])->name('attendances.import.form');
Route::post('/attendances/preview', [AttendanceController::class, 'preview'])->name('attendances.preview');
Route::post('/attendances/confirm', [AttendanceController::class, 'confirmImport'])->name('attendances.confirm');
