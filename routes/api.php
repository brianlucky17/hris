<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EmployeeSelfServiceController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Authentication Endpoints
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected Endpoints via Laravel Sanctum
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth profile & logout
    Route::get('/auth/profile', [AuthController::class, 'profile']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Employee Self Service (ESS)
    Route::post('/ess/clock-in', [EmployeeSelfServiceController::class, 'clockIn']);
    Route::post('/ess/clock-out', [EmployeeSelfServiceController::class, 'clockOut']);
    Route::get('/ess/attendance-today', [EmployeeSelfServiceController::class, 'attendanceToday']);
    Route::get('/ess/attendance-history', [EmployeeSelfServiceController::class, 'attendanceHistory']);

    Route::get('/ess/leave-types', [EmployeeSelfServiceController::class, 'leaveTypes']);
    Route::post('/ess/leave-request', [EmployeeSelfServiceController::class, 'requestLeave']);
    Route::get('/ess/leave-history', [EmployeeSelfServiceController::class, 'leaveHistory']);

    Route::get('/ess/payslips', [EmployeeSelfServiceController::class, 'payslips']);
    Route::post('/ess/payslips/{id}/unlock', [EmployeeSelfServiceController::class, 'unlockPayslip']);
});
