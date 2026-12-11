<?php

use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\SoapController;
use App\Http\Controllers\StatusController;
use Illuminate\Support\Facades\Route;

// no key needed: used to test the network between the laptops
Route::get('health', [StatusController::class, 'health']);

// the WSDL describes the SOAP service, anyone can read it
Route::get('soap/wsdl', [SoapController::class, 'wsdl']);

Route::middleware('service.key')->group(function () {
    Route::get('payments', [PaymentController::class, 'index']);
    Route::post('payments', [PaymentController::class, 'store']);
    Route::get('payments/{payment}', [PaymentController::class, 'show']);
    Route::put('payments/{payment}', [PaymentController::class, 'update']);
    Route::delete('payments/{payment}', [PaymentController::class, 'destroy']);
    Route::get('reports', [PaymentController::class, 'report']);

    // SOAP web service (XML instead of JSON)
    Route::post('soap', [SoapController::class, 'handle']);
});
