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
Route::put('attendance/clock-out/{attendance_id}', [AttendanceController::class,'clockOutByAttendanceId']);
Route::put('attendance/clock-out', [AttendanceController::class,'clockOutByEmployee']); // body: employee_id
Route::get('attendance/today/{employee_id}', [AttendanceController::class,'todayAttendance']);
Route::get('attendance/today/{employee_id}', [AttendanceController::class,'todayAttendance']);
// logs
Route::get('logs', [LogController::class,'index']);
