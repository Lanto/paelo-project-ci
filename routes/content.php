<?php

use App\Http\Controllers\ContentController;
use Illuminate\Support\Facades\Route;

// Content management routes
Route::middleware('auth', 'access')->group(function () {
    Route::prefix('{locale}')->group(function () {
        // Content CRUD routes
        Route::get('/management/contents', [ContentController::class, 'index'])->name('content.index');
        
        // QR Codes view
        Route::get('/management/contents/qr-codes', [ContentController::class, 'qrCodes'])->name('content.qr-codes');
        
        // Sélection du type de contenu (PDF ou Vidéo)
        Route::get('/management/contents/create', [ContentController::class, 'selectType'])->name('content.select-type');
        
        // Création selon le type
        Route::get('/management/contents/create/{type}', [ContentController::class, 'create'])->name('content.create');
        Route::post('/management/contents/create/{type}', [ContentController::class, 'store'])->name('content.store');
        
        // Autres routes CRUD
        Route::get('/management/contents/{content}', [ContentController::class, 'show'])->name('content.show');
        Route::get('/management/contents/{content}/edit', [ContentController::class, 'edit'])->name('content.edit');
        Route::put('/management/contents/{content}', [ContentController::class, 'update'])->name('content.update');
        Route::delete('/management/contents/{content}', [ContentController::class, 'destroy'])->name('content.destroy');
        
        // Content status management
        Route::post('/management/contents/{content}/toggle-active', [ContentController::class, 'toggleActive'])->name('content.toggle-active');
        
        // Content file download
        Route::get('/management/contents/{content}/download', [ContentController::class, 'downloadFile'])->name('content.download');
        
        // Content QR code download
        Route::get('/management/contents/{content}/download-qr', [ContentController::class, 'downloadQrCode'])->name('content.download-qr');
    });
});
