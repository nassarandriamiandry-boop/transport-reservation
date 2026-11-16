<?php

use App\Http\Controllers\ChauffeurController;

use App\Http\Controllers\AccueilController;

use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/chauffeurs', [ChauffeurController::class, 'index'])
            ->name('chauffeurs.index');

        Route::get('/chauffeurs/create', [ChauffeurController::class, 'create'])
            ->name('chauffeurs.create');

        Route::post('/chauffeurs', [ChauffeurController::class, 'store'])
            ->name('chauffeurs.store');

        Route::get('/chauffeurs/{chauffeur}', [ChauffeurController::class, 'show'])
            ->name('chauffeurs.show');

        Route::get('/chauffeurs/{chauffeur}/edit', [ChauffeurController::class, 'edit'])
            ->name('chauffeurs.edit');

        Route::put('/chauffeurs/{chauffeur}', [ChauffeurController::class, 'update'])
            ->name('chauffeurs.update');

        Route::delete('/chauffeurs/{chauffeur}', [ChauffeurController::class, 'destroy'])
            ->name('chauffeurs.destroy');

    });

    Route::get('/chauffeurs/{chauffeur}', [AccueilController::class, 'showChauffeur'])
    ->name('chauffeurs.show');
