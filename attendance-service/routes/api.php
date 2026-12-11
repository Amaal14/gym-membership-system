<?php

use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\StatsController;
use App\Http\Controllers\StatusController;
use Illuminate\Support\Facades\Route;

// no key needed: used to test the network between the laptops
Route::get('health', [StatusController::class, 'health']);

Route::middleware('service.key')->group(function () {
    Route::get('attendance', [AttendanceController::class, 'index']);
    Route::post('attendance', [AttendanceController::class, 'store']);
    Route::put('attendance/{record}/check-out', [AttendanceController::class, 'checkOut']);
    Route::get('attendance/{record}', [AttendanceController::class, 'show']);
    Route::put('attendance/{record}', [AttendanceController::class, 'update']);
    Route::delete('attendance/{record}', [AttendanceController::class, 'destroy']);
    Route::get('stats', [StatsController::class, 'index']);
});
