<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\MonitorController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\WorkoutPlanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/home');

// English / Arabic switcher (works before and after login)
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('language');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    // the dashboard is the home page, each role sees her own dashboard
    Route::get('/home', [DashboardController::class, 'index'])->name('home');
    Route::redirect('/dashboard', '/home');

    // every user can edit her own profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // ---------- admin only ----------
    Route::middleware('role:admin')->group(function () {
        // services status and the log of the API requests (for the demo)
        Route::get('/monitor', [MonitorController::class, 'index'])->name('monitor');

        Route::get('/members/create', [MemberController::class, 'create'])->name('members.create');
        Route::post('/members', [MemberController::class, 'store'])->name('members.store');
        Route::get('/members/{id}/edit', [MemberController::class, 'edit'])->name('members.edit');
        Route::put('/members/{id}', [MemberController::class, 'update'])->name('members.update');
        Route::delete('/members/{id}', [MemberController::class, 'destroy'])->name('members.destroy');

        Route::get('/trainers', [TrainerController::class, 'index'])->name('trainers.index');
        Route::get('/trainers/create', [TrainerController::class, 'create'])->name('trainers.create');
        Route::post('/trainers', [TrainerController::class, 'store'])->name('trainers.store');
        Route::get('/trainers/{id}/edit', [TrainerController::class, 'edit'])->name('trainers.edit');
        Route::put('/trainers/{id}', [TrainerController::class, 'update'])->name('trainers.update');
        Route::delete('/trainers/{id}', [TrainerController::class, 'destroy'])->name('trainers.destroy');

        Route::get('/memberships/create', [MembershipController::class, 'create'])->name('memberships.create');
        Route::post('/memberships', [MembershipController::class, 'store'])->name('memberships.store');
        Route::get('/memberships/{id}/edit', [MembershipController::class, 'edit'])->name('memberships.edit');
        Route::put('/memberships/{id}', [MembershipController::class, 'update'])->name('memberships.update');
        Route::delete('/memberships/{id}', [MembershipController::class, 'destroy'])->name('memberships.destroy');

        Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
        Route::put('/attendance/{id}/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.checkout');
        Route::get('/attendance/{id}/edit', [AttendanceController::class, 'edit'])->name('attendance.edit');
        Route::put('/attendance/{id}', [AttendanceController::class, 'update'])->name('attendance.update');
        Route::delete('/attendance/{id}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');

        Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
        Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
        Route::get('/payments/{id}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
        Route::put('/payments/{id}', [PaymentController::class, 'update'])->name('payments.update');
        Route::delete('/payments/{id}', [PaymentController::class, 'destroy'])->name('payments.destroy');
    });

    // ---------- admin + trainer ----------
    Route::middleware('role:admin,trainer')->group(function () {
        Route::get('/members', [MemberController::class, 'index'])->name('members.index');
        Route::get('/workout-plans/create', [WorkoutPlanController::class, 'create'])->name('workout-plans.create');
        Route::post('/workout-plans', [WorkoutPlanController::class, 'store'])->name('workout-plans.store');
        Route::get('/workout-plans/{id}/edit', [WorkoutPlanController::class, 'edit'])->name('workout-plans.edit');
        Route::put('/workout-plans/{id}', [WorkoutPlanController::class, 'update'])->name('workout-plans.update');
        Route::delete('/workout-plans/{id}', [WorkoutPlanController::class, 'destroy'])->name('workout-plans.destroy');
    });

    // ---------- admin + member ----------
    Route::middleware('role:admin,member')->group(function () {
        Route::get('/memberships', [MembershipController::class, 'index'])->name('memberships.index');
        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    });

    // ---------- all roles (the controller filters the data by role) ----------
    Route::get('/workout-plans', [WorkoutPlanController::class, 'index'])->name('workout-plans.index');
    Route::get('/workout-plans/{id}', [WorkoutPlanController::class, 'show'])->name('workout-plans.show');
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
});
