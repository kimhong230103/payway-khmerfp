<?php

use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/pay', [PaymentController::class, 'showForm'])->name('payway.form');
Route::post('/pay', [PaymentController::class, 'initiate'])->name('payway.initiate');

Route::get('/pay/success', [PaymentController::class, 'success'])->name('payway.success');
Route::get('/pay/cancel', [PaymentController::class, 'cancel'])->name('payway.cancel');

// Server-to-server callback from PayWay. Registered as an exempt CSRF route
// in bootstrap/app.php — PayWay cannot send a Laravel CSRF token.
Route::post('/pay/callback', [PaymentController::class, 'callback'])->name('payway.callback');
Route::get('/pay/status/{tranId}', [PaymentController::class, 'status'])->name('payway.status');