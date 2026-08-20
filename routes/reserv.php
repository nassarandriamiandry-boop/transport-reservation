<?php

use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;





Route::middleware('auth')->group(function(){

Route::get('/reservation/{id}',[ReservationController::class,'reservation']
    )->name('reservation');


Route::post('/reservations',[ReservationController::class,'store']
    )->name('reservations.store');

});

Route::get('/reservation',[ReservationController::class,'index']
)->name('reservation.index');



