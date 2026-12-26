<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingReportController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\DriverPaymentController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\VehicleTypeController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

// Every other route belongs in this group. AccessControlTest fails for one outside it.
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('admins', AdminController::class);
    Route::apiResource('bookings', BookingController::class);
    Route::get('/availability', AvailabilityController::class);
    Route::get('/reports/bookings', BookingReportController::class);
    Route::apiResource('customers', CustomerController::class);
    Route::apiResource('drivers', DriverController::class);
    Route::apiResource('driver-payments', DriverPaymentController::class);
    Route::apiResource('vehicle-types', VehicleTypeController::class);
    Route::apiResource('vehicles', VehicleController::class);
});
