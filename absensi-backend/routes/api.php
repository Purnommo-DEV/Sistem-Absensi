<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DepartementController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\LogController;

Route::apiResource('departements', DepartementController::class);
Route::get('/employees/search', [EmployeeController::class, 'search'])->name('employees.search');
Route::apiResource('employees', EmployeeController::class);


// Attendance endpoints
Route::post('attendance/clock-in', [AttendanceController::class,'clockIn']);
Route::put('attendance/clock-out', [AttendanceController::class,'clockOutByEmployee']);

// logs
Route::get('logs', [LogController::class,'index']);
Route::get('getLogs', [LogController::class,'getLogs']);
