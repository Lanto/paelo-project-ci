<?php

use App\Http\Controllers\Lockouts\LockoutsController;
use App\Http\Controllers\Lockouts\MechanismsController;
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
//        Route::resource('mechanisms', MechanismsController::class);
    });
});


