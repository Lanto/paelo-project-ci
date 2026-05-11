<?php

use App\Http\Controllers\GeneralDocumentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| General Documents Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all routes related to general documents.
| These routes are loaded by the RouteServiceProvider.
|
*/

Route::middleware('auth', 'access')->group(function () {
    Route::prefix('{locale}')->group(function () {
        // Menu route
        Route::get('/general-documents/menu', [GeneralDocumentController::class, 'menu'])
            ->name('general-documents.menu');

        // List all documents
        Route::get('/general-documents', [GeneralDocumentController::class, 'index'])
            ->name('general-documents.index');

        // List approved general documents
        Route::get('/general-documents/approved', [GeneralDocumentController::class, 'approvedIndex'])
            ->name('general-documents.approved');
        
        // Create document routes
        Route::get('/general-documents/create', [GeneralDocumentController::class, 'create'])
            ->name('general-documents.create');
        Route::post('/general-documents', [GeneralDocumentController::class, 'store'])
            ->name('general-documents.store');

        

        // Edit document routes (must be before show route)
        Route::get('/general-documents/edit/{id}', [GeneralDocumentController::class, 'edit'])
            ->name('general-documents.edit');
        Route::put('/general-documents/update/{id}', [GeneralDocumentController::class, 'update'])
            ->name('general-documents.update');
        
        // Toggle validity route
        Route::post('/general-documents/{id}/toggle-validity', [GeneralDocumentController::class, 'toggleValidity'])
            ->name('general-documents.toggle-validity');

        // View document details (must be after specific routes)
        Route::get('/general-documents/{id}', [GeneralDocumentController::class, 'show'])
            ->name('general-documents.show');
        
        // Delete document
        Route::delete('/general-documents/{id}', [GeneralDocumentController::class, 'destroy'])
            ->name('general-documents.destroy');
    });
}); 