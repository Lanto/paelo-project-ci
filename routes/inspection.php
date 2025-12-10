<?php

use App\Http\Controllers\Inspection\InspectionLevelController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth', 'access')->group(function () {
    Route::prefix('{locale}')->group(function () {
        Route::prefix('/inspections')->group(function () {
            Route::prefix('/levels')->group(function () {
                Route::get('', [InspectionLevelController::class, 'index'])->name('inspection-levels.index');
                Route::get('/create', [InspectionLevelController::class, 'create'])->name('inspection-levels.create');
                Route::get('/show/{inspectionLevel}', [InspectionLevelController::class, 'show'])->name('inspection-levels.show');
                Route::get('/edit/{inspectionLevel}', [InspectionLevelController::class, 'edit'])->name('inspection-levels.edit');
                Route::put('/update/{inspectionLevel}', [InspectionLevelController::class, 'update'])->name('inspection-levels.update');
                Route::post('/store', [InspectionLevelController::class, 'store'])->name('inspection-levels.store');
                Route::delete('/destroy/{inspectionLevel}', [InspectionLevelController::class, 'destroy'])->name('inspection-levels.destroy');
            });
        });
    });
});

