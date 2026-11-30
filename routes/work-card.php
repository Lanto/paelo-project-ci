<?php

use App\Http\Controllers\WorkCard\ControlWaysController;
use App\Http\Controllers\WorkCard\ParkingsController;
use App\Http\Controllers\WorkCard\PermitsController;
use App\Http\Controllers\WorkCard\QuestionsController;
use App\Http\Controllers\WorkCard\RisksController;
use App\Http\Controllers\WorkCard\RulesController;
use App\Http\Controllers\WorkCard\ToolsController;
use App\Http\Controllers\WorkCard\VehiclesController;
use App\Http\Controllers\WorkCard\WorkCardsController;
use App\Http\Middleware\RoleMiddleware;
use App\Models\Role;
use Illuminate\Support\Facades\Route;

if (! defined('CAN_ACCESS_WORK_CARD_ADMINISTRATION')) {
    define('CAN_ACCESS_WORK_CARD_ADMINISTRATION', RoleMiddleware::class.':'.implode(',', Role::CAN_ACCESS_WORK_CARD_ADMINISTRATION));
}
Route::middleware(['auth', 'access'])->group(function () {
    Route::prefix('{locale}')->group(function () {
        Route::prefix('work-card')->group(function () {
            Route::get('/', [WorkCardsController::class, 'index'])->name('work-card.index');
            Route::get('/complete/{workCard?}', [WorkCardsController::class, 'complete'])->name('work-card.complete');
            Route::get('/{workCard}/print', [WorkCardsController::class, 'print'])->name('work-card.print');
            Route::post('/', [WorkCardsController::class, 'store'])->name('work-card.store');
            Route::put('/complete/{workCard}/worker', [WorkCardsController::class, 'updateByWorker'])->name('work-card.update-worker');
            Route::put('/complete/{workCard}/inspection/worker', [WorkCardsController::class, 'updateInspectionByWorker'])->name('work-card.update-inspection-worker');
            Route::put('/complete/{workCard}/inspection', [WorkCardsController::class, 'updateInspection'])->name('work-card.update-inspection');
            Route::put('/complete/{workCard}/planning/worker', [WorkCardsController::class, 'updatePlanningByWorker'])->name('work-card.update-planning-worker');
            Route::put('/complete/{workCard}/planning', [WorkCardsController::class, 'updatePlanning'])->name('work-card.update-planning');
            Route::put('/complete/{workCard}/decision', [WorkCardsController::class, 'updateDecision'])->name('work-card.update-decision');
            Route::put('/complete/{workCard}/execution', [WorkCardsController::class, 'updateExecution'])->name('work-card.update-execution');
            Route::put('/complete/{workCard}/finish', [WorkCardsController::class, 'updateFinish'])->name('work-card.update-finish');
            Route::put('/complete/{workCard}', [WorkCardsController::class, 'update'])->name('work-card.update');

            Route::prefix('tools')
                ->middleware(CAN_ACCESS_WORK_CARD_ADMINISTRATION)
                ->group(function () {
                    Route::get('/', [ToolsController::class, 'index'])->name('work-card.tools.index');
                    Route::get('/create', [ToolsController::class, 'create'])->name('work-card.tools.create');
                    Route::post('/', [ToolsController::class, 'store'])->name('work-card.tools.store');
                    Route::get('/{tool}', [ToolsController::class, 'show'])->name('work-card.tools.show');
                    Route::get('/{tool}/edit', [ToolsController::class, 'edit'])->name('work-card.tools.edit');
                    Route::post('/{tool}', [ToolsController::class, 'update'])->name('work-card.tools.update');
                    Route::delete('/{tool}', [ToolsController::class, 'destroy'])->name('work-card.tools.destroy');
                });

            Route::prefix('permits')
                ->middleware(CAN_ACCESS_WORK_CARD_ADMINISTRATION)
                ->group(function () {
                    Route::get('/', [PermitsController::class, 'index'])->name('work-card.permits.index');
                    Route::get('/create', [PermitsController::class, 'create'])->name('work-card.permits.create');
                    Route::post('/', [PermitsController::class, 'store'])->name('work-card.permits.store');
                    Route::get('/{permit}', [PermitsController::class, 'show'])->name('work-card.permits.show');
                    Route::get('/{permit}/edit', [PermitsController::class, 'edit'])->name('work-card.permits.edit');
                    Route::post('/{permit}', [PermitsController::class, 'update'])->name('work-card.permits.update');
                    Route::delete('/{permit}', [PermitsController::class, 'destroy'])->name('work-card.permits.destroy');
                });

            Route::prefix('vehicles')
                ->middleware(CAN_ACCESS_WORK_CARD_ADMINISTRATION)
                ->group(function () {
                    Route::get('/', [VehiclesController::class, 'index'])->name('work-card.vehicles.index');
                    Route::get('/create', [VehiclesController::class, 'create'])->name('work-card.vehicles.create');
                    Route::post('/', [VehiclesController::class, 'store'])->name('work-card.vehicles.store');
                    Route::get('/{vehicle}', [VehiclesController::class, 'show'])->name('work-card.vehicles.show');
                    Route::get('/{vehicle}/edit', [VehiclesController::class, 'edit'])->name('work-card.vehicles.edit');
                    Route::post('/{vehicle}', [VehiclesController::class, 'update'])->name('work-card.vehicles.update');
                    Route::delete('/{vehicle}', [VehiclesController::class, 'destroy'])->name('work-card.vehicles.destroy');
                });

            Route::prefix('parkings')
                ->middleware(CAN_ACCESS_WORK_CARD_ADMINISTRATION)
                ->group(function () {
                    Route::get('/', [ParkingsController::class, 'index'])->name('work-card.parkings.index');
                    Route::get('/create', [ParkingsController::class, 'create'])->name('work-card.parkings.create');
                    Route::post('/', [ParkingsController::class, 'store'])->name('work-card.parkings.store');
                    Route::get('/{parking}', [ParkingsController::class, 'show'])->name('work-card.parkings.show');
                    Route::get('/{parking}/edit', [ParkingsController::class, 'edit'])->name('work-card.parkings.edit');
                    Route::post('/{parking}', [ParkingsController::class, 'update'])->name('work-card.parkings.update');
                    Route::delete('/{parking}', [ParkingsController::class, 'destroy'])->name('work-card.parkings.destroy');
                });

            Route::prefix('risks')
                ->middleware(CAN_ACCESS_WORK_CARD_ADMINISTRATION)
                ->group(function () {
                    Route::get('/', [RisksController::class, 'index'])->name('work-card.risks.index');
                    Route::get('/create', [RisksController::class, 'create'])->name('work-card.risks.create');
                    Route::post('/', [RisksController::class, 'store'])->name('work-card.risks.store');
                    Route::get('/{risk}', [RisksController::class, 'show'])->name('work-card.risks.show');
                    Route::get('/{risk}/edit', [RisksController::class, 'edit'])->name('work-card.risks.edit');
                    Route::post('/{risk}', [RisksController::class, 'update'])->name('work-card.risks.update');
                    Route::delete('/{risk}', [RisksController::class, 'destroy'])->name('work-card.risks.destroy');
                });

            Route::prefix('control-ways')
                ->middleware(CAN_ACCESS_WORK_CARD_ADMINISTRATION)
                ->group(function () {
                    Route::get('/', [ControlWaysController::class, 'index'])->name('work-card.control-ways.index');
                    Route::get('/create', [ControlWaysController::class, 'create'])->name('work-card.control-ways.create');
                    Route::post('/', [ControlWaysController::class, 'store'])->name('work-card.control-ways.store');
                    Route::get('/{controlWay}', [ControlWaysController::class, 'show'])->name('work-card.control-ways.show');
                    Route::get('/{controlWay}/edit', [ControlWaysController::class, 'edit'])->name('work-card.control-ways.edit');
                    Route::post('/{controlWay}', [ControlWaysController::class, 'update'])->name('work-card.control-ways.update');
                    Route::delete('/{controlWay}', [ControlWaysController::class, 'destroy'])->name('work-card.control-ways.destroy');
                });

            Route::prefix('questions')
                ->middleware(CAN_ACCESS_WORK_CARD_ADMINISTRATION)
                ->group(function () {
                    Route::get('/', [QuestionsController::class, 'index'])->name('work-card.questions.index');
                    Route::get('/create', [QuestionsController::class, 'create'])->name('work-card.questions.create');
                    Route::post('/', [QuestionsController::class, 'store'])->name('work-card.questions.store');
                    Route::post('/{question}/move', [QuestionsController::class, 'move'])->name('work-card.questions.move');
                    Route::get('/{question}/edit', [QuestionsController::class, 'edit'])->name('work-card.questions.edit');
                    Route::post('/{question}', [QuestionsController::class, 'update'])->name('work-card.questions.update');
                    Route::delete('/{question}', [QuestionsController::class, 'destroy'])->name('work-card.questions.destroy');
                });

            Route::prefix('rules')
                ->middleware(CAN_ACCESS_WORK_CARD_ADMINISTRATION)
                ->group(function () {
                    Route::get('/', [RulesController::class, 'index'])->name('work-card.rules.index');
                    Route::get('/create', [RulesController::class, 'create'])->name('work-card.rules.create');
                    Route::post('/', [RulesController::class, 'store'])->name('work-card.rules.store');
                    Route::get('/{rule}', [RulesController::class, 'show'])->name('work-card.rules.show');
                    Route::get('/{rule}/edit', [RulesController::class, 'edit'])->name('work-card.rules.edit');
                    Route::post('/{rule}', [RulesController::class, 'update'])->name('work-card.rules.update');
                    Route::delete('/{rule}', [RulesController::class, 'destroy'])->name('work-card.rules.destroy');
                });
        });
    });
});
