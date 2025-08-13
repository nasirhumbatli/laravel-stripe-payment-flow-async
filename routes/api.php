<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StripeCheckoutController;
use App\Http\Controllers\PaymentStatusController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/checkout/stripe', [StripeCheckoutController::class, 'checkout'])->name('checkout.stripe')->middleware('auth:sanctum');
Route::get('/payments/{id}', [PaymentStatusController::class, 'show'])->name('payments.status')->middleware('auth:sanctum');
