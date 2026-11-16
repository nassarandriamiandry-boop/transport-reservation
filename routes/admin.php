<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminReservationController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminNotificationController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth','admin'])->group(function(){

Route::get('/admin/dashboard', [AdminDashboardController::class,'index'])
        ->name('admin.dashboard');

Route::get('/admin/users', [AdminUserController::class,'index'])
        ->name('admin.users.index');

Route::get('/admin/reservations', [AdminReservationController::class, 'index'])
        ->name('admin.reservations');

// Route::get('/reservations', [AdminReservationController::class, 'index'])
//         ->name('admin.reservations.index');

Route::get('/admin/notifications', [AdminNotificationController::class, 'index'])
    ->name('admin.notifications');

});


Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/reservations', [AdminReservationController::class, 'index'])
        ->name('admin.reservations.index');

Route::get('/reservations/{reservation}', [AdminReservationController::class, 'show'])
        ->name('admin.reservations.show');

Route::patch('/reservations/{reservation}/confirm', [AdminReservationController::class, 'confirm'])
    ->name('admin.reservations.confirm');

Route::patch('/reservations/{reservation}/cancel', [AdminReservationController::class, 'cancel'])
    ->name('admin.reservations.cancel');
});
