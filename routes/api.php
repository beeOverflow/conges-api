<?php

use App\Http\Controllers\AdminLeaveController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LeaveController;
use Illuminate\Support\Facades\Route;

// Auth routes
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('me',        [AuthController::class, 'me']);
        Route::post('logout',   [AuthController::class, 'logout']);
    });
});

// Leave routes (employé authentifié)
Route::middleware('auth:api')->group(function () {
    Route::get('leave',          [LeaveController::class, 'solde']);
    Route::post('leave/request', [LeaveController::class, 'request']);
});

// Admin routes
Route::middleware(['auth:api', 'check.role:admin'])->prefix('admin')->group(function () {
    Route::post('leave/{user}/credit', [AdminLeaveController::class, 'credit']);
    Route::post('leave/{user}/debit',  [AdminLeaveController::class, 'debit']);
}); 
