<?php

use App\Http\Controllers\Api\StatsController;
use App\Http\Controllers\Api\WorkoutPlanController;
use App\Http\Controllers\StatusController;
use Illuminate\Support\Facades\Route;

// no key needed: used to test the network between the laptops
Route::get('health', [StatusController::class, 'health']);

Route::middleware('service.key')->group(function () {
    Route::get('workout-plans', [WorkoutPlanController::class, 'index']);
    Route::get('workout-plans/{workoutPlan}', [WorkoutPlanController::class, 'show']);
    Route::post('workout-plans', [WorkoutPlanController::class, 'store']);
    Route::put('workout-plans/{workoutPlan}', [WorkoutPlanController::class, 'update']);
    Route::delete('workout-plans/{workoutPlan}', [WorkoutPlanController::class, 'destroy']);
    Route::get('stats', [StatsController::class, 'index']);
});
