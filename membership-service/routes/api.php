<?php

use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\GymController;
use Illuminate\Support\Facades\Route;

// no key needed: used to test the network between the laptops
Route::get('health', fn () => ['service' => config('app.name'), 'status' => 'ok', 'time' => now()->toDateTimeString()]);

// ---------- for the other microservices (shared key) ----------
Route::middleware('service.key')->group(function () {
    Route::get('members', [MemberController::class, 'index']);
    Route::get('members/{id}', [MemberController::class, 'show']);
});

// ---------- for 3rd party apps (mobile app, MCP server): login with a token ----------
Route::prefix('v1')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::get('my/membership', [GymController::class, 'membership']);
        Route::get('my/plans', [GymController::class, 'plans']);
        Route::get('my/visits', [GymController::class, 'visits']);
        Route::get('my/payments', [GymController::class, 'payments']);
        Route::get('stats', [GymController::class, 'stats'])->middleware('role:admin');
    });
});
