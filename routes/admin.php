<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminReservationController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth','admin'])->group(function(){

Route::get('/admin/dashboard', [AdminDashboardController::class,'index'])
        ->name('admin.dashboard');

Route::get('/admin/reservations', [AdminReservationController::class, 'index'])
        ->name('admin.reservations');

});
