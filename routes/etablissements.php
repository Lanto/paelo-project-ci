<?php

use App\Http\Controllers\EtablissementController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Establishments Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all routes related to establishments.
| These routes are loaded by the RouteServiceProvider.
|
*/

Route::middleware('auth', 'access')->group(function () {
    Route::prefix('{locale}')->group(function () {
        
        // List all establishments
        Route::get('/etablissements', [EtablissementController::class, 'index'])
            ->name('etablissements.index');
        
        // Create establishment routes
        Route::get('/etablissements/create', [EtablissementController::class, 'create'])
            ->name('etablissements.create');
        Route::post('/etablissements', [EtablissementController::class, 'store'])
            ->name('etablissements.store');
        Route::post('/etablissements/select', [EtablissementController::class, 'select'])
            ->name('etablissements.select');

        // Edit establishment routes
        Route::get('/etablissements/edit/{id}', [EtablissementController::class, 'edit'])
            ->name('etablissements.edit');
        Route::put('/etablissements/update/{id}', [EtablissementController::class, 'update'])
            ->name('etablissements.update');
        
        // Toggle validity route
        Route::post('/etablissements/{id}/toggle-validity', [EtablissementController::class, 'toggleValidity'])
            ->name('etablissements.toggle-validity');

        // View establishment details
        Route::get('/etablissements/{id}', [EtablissementController::class, 'show'])
            ->name('etablissements.show');
        
        // Delete establishment
        Route::delete('/etablissements/{id}', [EtablissementController::class, 'destroy'])
            ->name('etablissements.destroy');

        // API route for getting establishments by document
        Route::get('/api/documents/{docId}/establishments', [EtablissementController::class, 'getEstablishmentsByDocument']);
    });
}); 