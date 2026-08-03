<?php

use App\Http\Controllers\WorkCard\ControlWaysController;
use App\Http\Controllers\WorkCard\ParkingsController;
use App\Http\Controllers\WorkCard\PermitsController;
use App\Http\Controllers\WorkCard\RisksController;
use App\Http\Controllers\WorkCard\RulesController;
use App\Http\Controllers\WorkCard\ToolsController;
use App\Http\Controllers\WorkCard\VehiclesController;
use App\Http\Controllers\WorkCard\WorkCardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'access'])->group(function () {
    Route::prefix('{locale}')->group(function () {
        Route::prefix('work-card')->group(function () {
            Route::get('/', [WorkCardController::class, 'index'])->name('work-card.index');
            Route::get('/complete', [WorkCardController::class, 'complete'])->name('work-card.complete');

            Route::get('/tools', [ToolsController::class, 'index'])->name('work-card.tools.index');
            Route::get('/tools/create', [ToolsController::class, 'create'])->name('work-card.tools.create');
            Route::post('/tools', [ToolsController::class, 'store'])->name('work-card.tools.store');
            Route::get('/tools/{tool}', [ToolsController::class, 'show'])->name('work-card.tools.show');
            Route::get('/tools/{tool}/edit', [ToolsController::class, 'edit'])->name('work-card.tools.edit');
            Route::post('/tools/{tool}', [ToolsController::class, 'update'])->name('work-card.tools.update');
            Route::delete('/tools/{tool}', [ToolsController::class, 'destroy'])->name('work-card.tools.destroy');

            Route::get('/permits', [PermitsController::class, 'index'])->name('work-card.permits.index');

            Route::get('/vehicles', [VehiclesController::class, 'index'])->name('work-card.vehicles.index');

            Route::get('/parkings', [ParkingsController::class, 'index'])->name('work-card.parkings.index');

            Route::get('/risks', [RisksController::class, 'index'])->name('work-card.risks.index');

            Route::get('/control-ways', [ControlWaysController::class, 'index'])->name('work-card.control-ways.index');

            Route::get('/rules', [RulesController::class, 'index'])->name('work-card.rules.index');
        });
    });
});

