<?php

use App\Http\Controllers\Inspection\InspectionController;
use App\Http\Controllers\Inspection\InspectionLevelController;
use App\Http\Controllers\Inspection\InspectionLocationController;
use App\Http\Controllers\Inspection\InspectionComponentController;
use App\Http\Controllers\Inspection\InspectionDetailController;
use App\Http\Controllers\Inspection\InspectionNonConformityController;
use App\Http\Controllers\Inspection\InspectionAssignController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth', 'access')->group(function () {
    // Route de lancement PWA (sans préfixe locale) — redirige vers la liste d'inspections de l'utilisateur
    Route::get('/pwa/inspections', function () {
        return redirect()->route('user-inspections.index', [app()->getLocale()]);
    })->name('pwa.inspections');

    Route::prefix('{locale}')->group(function () {
        // URLs à pré-cacher par le service worker PWA
        Route::get('/pwa/inspection-urls', [InspectionController::class, 'pwaInspectionUrls'])->name('pwa.inspection-urls');
    });

    Route::prefix('{locale}')->group(function () {
        Route::prefix('inspections')->group(function () {
            // Routes pour les inspections
            Route::get('', [InspectionController::class, 'index'])->name('inspections.index');
            Route::get('/create', [InspectionController::class, 'create'])->name('inspections.create');
            Route::get('/show/{inspection}', [InspectionController::class, 'show'])->name('inspections.show');
            Route::get('/show-all-details/{inspection}', [InspectionController::class, 'showAllDetails'])->name('inspections.show-all-details');
            Route::put('/user-inspection/{userInspection}/update-details', [InspectionController::class, 'updateUserInspectionDetails'])->name('user-inspections.update-details');
            Route::post('/complete/{inspection}', [InspectionController::class, 'completeInspection'])->name('inspections.complete');
            Route::get('/edit/{inspection}', [InspectionController::class, 'edit'])->name('inspections.edit');
            Route::put('/update/{inspection}', [InspectionController::class, 'update'])->name('inspections.update');
            Route::post('/store', [InspectionController::class, 'store'])->name('inspections.store');
            Route::delete('/destroy/{inspection}', [InspectionController::class, 'destroy'])->name('inspections.destroy');
            
            // Route simplifiée pour mettre à jour le statut conforme (accepte POST avec _method=PUT)
            Route::match(['PUT', 'POST'], '/detail/{id}/update-conform-status', [InspectionDetailController::class, 'updateConformStatusSimple'])->name('inspection-details.update-conform-status-simple');
            
            // Routes pour les non-conformités
            Route::get('/detail/{detailId}/non-conformity/form', [InspectionNonConformityController::class, 'showForm'])->name('inspection-non-conformity.form');
            Route::post('/detail/{detailId}/non-conformity/store', [InspectionNonConformityController::class, 'store'])->name('inspection-non-conformity.store');

            // Routes pour les levels
            Route::prefix('/{inspection}/levels')->group(function () {
                Route::get('', [InspectionLevelController::class, 'index'])->name('inspection-levels.index');
                Route::post('/update-order', [InspectionLevelController::class, 'updateOrder'])->name('inspection-levels.update-order'); // 👈 Ajouter
                Route::get('/create', [InspectionLevelController::class, 'create'])->name('inspection-levels.create');
                Route::get('/show/{inspectionLevel}', [InspectionLevelController::class, 'show'])->name('inspection-levels.show');
                Route::get('/edit/{inspectionLevel}', [InspectionLevelController::class, 'edit'])->name('inspection-levels.edit');
                Route::put('/update/{inspectionLevel}', [InspectionLevelController::class, 'update'])->name('inspection-levels.update');
                Route::post('/store', [InspectionLevelController::class, 'store'])->name('inspection-levels.store');
                Route::delete('/destroy/{inspectionLevel}', [InspectionLevelController::class, 'destroy'])->name('inspection-levels.destroy');

                // Routes pour les locations
                Route::prefix('/{inspectionLevel}/locations')->group(function () {
                    Route::get('', [InspectionLocationController::class, 'index'])->name('inspection-locations.index');
                    Route::post('/update-order', [InspectionLocationController::class, 'updateOrder'])->name('inspection-locations.update-order');
                    Route::get('/create', [InspectionLocationController::class, 'create'])->name('inspection-locations.create');
                    Route::get('/show/{inspectionLocation}', [InspectionLocationController::class, 'show'])->name('inspection-locations.show');
                    Route::get('/edit/{inspectionLocation}', [InspectionLocationController::class, 'edit'])->name('inspection-locations.edit');
                    Route::put('/update/{inspectionLocation}', [InspectionLocationController::class, 'update'])->name('inspection-locations.update');
                    Route::post('/store', [InspectionLocationController::class, 'store'])->name('inspection-locations.store');
                    Route::delete('/destroy/{inspectionLocation}', [InspectionLocationController::class, 'destroy'])->name('inspection-locations.destroy');

                    // Routes pour les components
                    Route::prefix('/{inspectionLocation}/components')->group(function () {
                        Route::get('', [InspectionComponentController::class, 'index'])->name('inspection-components.index');
                        Route::post('/update-order', [InspectionComponentController::class, 'updateOrder'])->name('inspection-components.update-order');
                        Route::get('/create', [InspectionComponentController::class, 'create'])->name('inspection-components.create');
                        Route::get('/show/{inspectionComponent}', [InspectionComponentController::class, 'show'])->name('inspection-components.show');
                        Route::get('/edit/{inspectionComponent}', [InspectionComponentController::class, 'edit'])->name('inspection-components.edit');
                        Route::put('/update/{inspectionComponent}', [InspectionComponentController::class, 'update'])->name('inspection-components.update');
                        Route::post('/store', [InspectionComponentController::class, 'store'])->name('inspection-components.store');
                        Route::delete('/destroy/{inspectionComponent}', [InspectionComponentController::class, 'destroy'])->name('inspection-components.destroy');

                        // Routes pour les details
                        Route::prefix('/{inspectionComponent}/details')->group(function () {
                            Route::get('', [InspectionDetailController::class, 'index'])->name('inspection-details.index');
                            Route::post('/update-order', [InspectionDetailController::class, 'updateOrder'])->name('inspection-details.update-order');
                            Route::get('/create', [InspectionDetailController::class, 'create'])->name('inspection-details.create');
                            Route::get('/show/{inspectionDetail}', [InspectionDetailController::class, 'show'])->name('inspection-details.show');
                            Route::get('/edit/{inspectionDetail}', [InspectionDetailController::class, 'edit'])->name('inspection-details.edit');
                            Route::put('/update/{inspectionDetail}', [InspectionDetailController::class, 'update'])->name('inspection-details.update');
                            Route::put('/update-conform-status/{inspectionDetail}', [InspectionDetailController::class, 'updateConformStatus'])->name('inspection-details.update-conform-status');
                            Route::post('/store', [InspectionDetailController::class, 'store'])->name('inspection-details.store');
                            Route::delete('/destroy/{inspectionDetail}', [InspectionDetailController::class, 'destroy'])->name('inspection-details.destroy');
                        });
                    });
                });
            });
        });

        // Routes pour l'assignation des inspections aux utilisateurs
        Route::prefix('inspection-assign-users')->group(function () {
            Route::get('/', [InspectionAssignController::class, 'users'])->name('inspection-assign-users.list');
            Route::get('/view', [InspectionAssignController::class, 'view'])->name('inspection-assign-users.view');
            Route::post('/store', [InspectionAssignController::class, 'store'])->name('inspection-assign-users.store');
            Route::delete('/destroy/{id}', [InspectionAssignController::class, 'destroy'])->name('inspection-assign-users.destroy');
        });

        // Route pour afficher les inspections assignées à l'utilisateur connecté
        Route::get('/user-inspections', [InspectionController::class, 'userInspections'])->name('user-inspections.index');
        Route::get('/inspections/duplicate/{inspection}', [InspectionController::class, 'duplicate'])->name('inspections.duplicate');
        Route::get('/user-inspections/view-completed/{userInspection}', [InspectionController::class, 'viewCompletedInspection'])->name('user-inspections.view-completed');
        Route::get('/user-inspections/stats', [InspectionController::class, 'userInspectionsStats'])->name('user-inspections.stats');
        Route::get('/user-inspections/stats/export', [InspectionController::class, 'userInspectionsStatsExport'])->name('user-inspections.stats.export');
    });
});

