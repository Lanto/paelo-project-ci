<?php

use App\Http\Controllers\Lockouts\LockoutsController;
use App\Http\Controllers\Lockouts\MechanismsController;
use App\Http\Controllers\Lockouts\NotesController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth', 'access')->group(function () {
    // user
    Route::prefix('{locale}')->group(function () {
        Route::prefix('/lockouts')->group(function () {
            Route::get('', [LockoutsController::class, 'index'])->name('lockouts.index');
            Route::get('/download-pdf', [LockoutsController::class, 'downloadPdf'])->name('lockouts.download-pdf');
        });


        Route::prefix('/mechanisms')->group(function () {
            Route::get('', [MechanismsController::class, 'index'])->name('mechanisms.index');
            Route::get('/create', [MechanismsController::class, 'create'])->name('mechanisms.create');
            Route::get('/show/{mechanisms}', [MechanismsController::class, 'show'])->name('mechanisms.show');
            Route::get('/edit/{mechanisms}', [MechanismsController::class, 'edit'])->name('mechanisms.edit');
            Route::put('/update/{mechanisms}', [MechanismsController::class, 'update'])->name('mechanisms.update');
            Route::post('/store', [MechanismsController::class, 'store'])->name('mechanisms.store');
            Route::delete('/destroy/{mechanisms}', [MechanismsController::class, 'destroy'])->name('mechanisms.destroy');
        });

        Route::prefix('/notes')->group(function () {
            Route::get('', [NotesController::class, 'index'])->name('notes.index');
            Route::get('/create', [NotesController::class, 'create'])->name('notes.create');
            Route::get('/show/{note}', [NotesController::class, 'show'])->name('notes.show');
            Route::get('/edit/{note}', [NotesController::class, 'edit'])->name('notes.edit');
            Route::put('/update/{note}', [NotesController::class, 'update'])->name('notes.update');
            Route::post('/store', [NotesController::class, 'store'])->name('notes.store');
            Route::delete('/destroy/{note}', [NotesController::class, 'destroy'])->name('notes.destroy');
        });
    });
});


