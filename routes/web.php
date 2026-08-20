<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\TrajetController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect('accueil');
});


Route::get('/accueil', [AccueilController::class, 'accueil'])
     ->name('accueil');

Route::get('/tarif', [TarifController::class, 'tarif'])
     ->name('tarif');

Route::middleware('auth')->group(function(){

Route::get('/profil', [ProfileController::class, 'index'])
        ->name('profil');

Route::get('/profil/edit', [ProfileController::class, 'edit'])
        ->name('profil.edit');

Route::put('/profil/update', [ProfileController::class, 'update'])
        ->name('profil.update');

Route::get('/mes-reservations', [ProfileController::class, 'reservations'])
        ->name('reservations.client');

});





require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
require __DIR__.'/trajets.php';
require __DIR__.'/reserv.php';


