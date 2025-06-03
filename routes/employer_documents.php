<?php

use App\Http\Controllers\EmployerDocumentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Employer Documents Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all routes related to employer documents.
| These routes are loaded by the RouteServiceProvider.
|
*/

Route::middleware('auth', 'access')->group(function () {
    Route::prefix('{locale}')->group(function () {
        // List all documents
        Route::get('/employer-documents', [EmployerDocumentController::class, 'index'])
            ->name('employer-documents.index');
        
        // Create document routes
        Route::get('/employer-documents/create', [EmployerDocumentController::class, 'create'])
            ->name('employer-documents.create');
        Route::post('/employer-documents', [EmployerDocumentController::class, 'store'])
            ->name('employer-documents.store');

        // Request document routes
        Route::get('/employer-documents/request', [EmployerDocumentController::class, 'request'])
            ->name('employer-documents.request');
        Route::post('/employer-documents/request', [EmployerDocumentController::class, 'storeRequest'])
            ->name('employer-documents.store-request');

        // View document details
        Route::get('/employer-documents/{id}', [EmployerDocumentController::class, 'show'])
            ->name('employer-documents.show');

        // Edit document routes
        Route::get('/employer-documents/{id}/edit', [EmployerDocumentController::class, 'edit'])
            ->name('employer-documents.edit');
        Route::put('/employer-documents/{id}', [EmployerDocumentController::class, 'update'])
            ->name('employer-documents.update');

        // Delete document
        Route::delete('/employer-documents/{id}', [EmployerDocumentController::class, 'destroy'])
            ->name('employer-documents.destroy');

        // Approve document
        Route::post('/employer-documents/{id}/approve', [EmployerDocumentController::class, 'approve'])
            ->name('employer-documents.approve');

        // Toggle notification status
        Route::post('/employer-documents/{id}/toggle-notification', [EmployerDocumentController::class, 'toggleNotification'])
            ->name('employer-documents.toggle-notification');
    });
}); 