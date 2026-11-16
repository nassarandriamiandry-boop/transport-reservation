<?php


use App\Http\Controllers\VehiculeController;
use Illuminate\Support\Facades\Route;


Route::get('/admin/vehicules', [VehiculeController::class, 'index'])
    ->name('admin.vehicules.index');

Route::get('/vehicules', [VehiculeController::class, 'front'])
    ->name('vehicules.index');

Route::get('/admin/vehicules/create', [VehiculeController::class, 'create'])
    ->name('admin.vehicules.create');

Route::post('/admin/vehicules', [VehiculeController::class, 'store'])
    ->name('admin.vehicules.store');

Route::get('/admin/vehicules/{vehicule}', [VehiculeController::class, 'show'])
    ->name('admin.vehicules.show');

Route::get('/admin/vehicules/{vehicule}/edit', [VehiculeController::class, 'edit'])
    ->name('admin.vehicules.edit');

Route::put('/admin/vehicules/{vehicule}', [VehiculeController::class, 'update'])
    ->name('admin.vehicules.update');

Route::delete('/admin/vehicules/{vehicule}', [VehiculeController::class, 'destroy'])
    ->name('admin.vehicules.destroy');
