<?php

use App\Http\Controllers\PaymentController;

use Illuminate\Support\Facades\Route;


Route::middleware('auth')->group(function () {

    Route::get('/paiement/{reservation}',[PaymentController::class, 'show']
    )->name('payment.show');

    Route::post('/paiement/{reservation}/process',[PaymentController::class, 'process']
    )->name('payment.process');

    Route::post('/paiement/{reservation}/pay',[PaymentController::class, 'pay']
    )->name('payment.pay');

});
