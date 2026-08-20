<?php

use App\Http\Controllers\TrajetController;
use Illuminate\Support\Facades\Route;


// CLIENT - affichage des trajets
Route::get('/trajets', [TrajetController::class, 'front'])
    ->name('trajets');

Route::get('/trajets/{id}', [TrajetController::class, 'show'])
    ->name('trajets.show');


// ADMIN - gestion des trajets
Route::get('/admin/trajets', [TrajetController::class, 'index'])
    ->name('trajets.index');


// CRUD admin
Route::get('/admin/trajets/create', [TrajetController::class, 'create'])
    ->name('trajets.create');

Route::post('/admin/trajets', [TrajetController::class, 'store'])
    ->name('trajets.store');

Route::get('/admin/trajets/{id}/edit', [TrajetController::class, 'edit'])
    ->name('trajets.edit');

Route::put('/admin/trajets/{id}', [TrajetController::class, 'update'])
    ->name('trajets.update');

Route::delete('/admin/trajets/{id}', [TrajetController::class, 'destroy'])
    ->name('trajets.destroy');
