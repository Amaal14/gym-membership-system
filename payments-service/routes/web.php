<?php

use App\Http\Controllers\StatusController;
use Illuminate\Support\Facades\Route;

// status page of this service: its endpoints and the last requests it received
Route::get('/', [StatusController::class, 'index']);
