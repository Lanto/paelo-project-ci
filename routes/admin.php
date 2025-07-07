<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminViewController;
use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\Admin\CompaniesController;
use App\Http\Controllers\Admin\GroupController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TMController; 

use Illuminate\Support\Facades\Route;

// Simple User
Route::middleware(['auth', 'user', 'access'])->group(function () {
    Route::get('dashboard', [UserController::class, 'index'])
        ->name('dashboard');
});

// Admin routes
Route::middleware(['auth', 'admin', 'access'])->group(function () {
    Route::get('/{locale}', [AdminController::class, 'index'])
        ->name('admin.dashboard');
    Route::get('/{locale}', [AdminController::class, 'index'])
        ->name('admin.dashboard');
    Route::get('/{locale}/admin', [AdminController::class, 'index'])
        ->name('admin.dashboard');
    Route::get('/{locale}/admin/home', [AdminController::class, 'index'])
        ->name('admin.dashboard');
    Route::get('/{locale}/admin/register', [AdminController::class, 'create'])
        ->name('admin.register');

    // COMPANIES
    Route::get('/{locale}/admin/companies', [CompaniesController::class, 'index'])
        ->name('companies.index');
    Route::get('/{locale}/admin/companies/{id}/edit', [CompaniesController::class, 'edit'])
        ->name('companies.edit');
    Route::put('/{locale}/admin/companies/{id}', [CompaniesController::class, 'update'])
        ->name('companies.update');
    Route::delete('/{locale}/admin/companies/{id}', [CompaniesController::class, 'destroy'])
        ->name('companies.destroy');
    Route::get('/{locale}/admin/companies/create', [CompaniesController::class, 'create'])
        ->name('companies.create');
    Route::post('/{locale}/admin/companies', [CompaniesController::class, 'store'])
        ->name('companies.store');

    // GROUPS
    Route::get('/{locale}/groups', [GroupController::class, 'index'])
        ->name('group.index');
    Route::get('/{locale}/groups/{id}/edit', [GroupController::class, 'edit'])
        ->name('group.edit');
    Route::put('/{locale}/groups/{id}', [GroupController::class, 'update'])
        ->name('group.update');
    Route::get('/{locale}/groups/create', [GroupController::class, 'create'])
        ->name('group.create');
    Route::post('/{locale}/groups', [GroupController::class, 'store'])
        ->name('group.store');
    Route::delete('/{locale}/groups/{id}', [GroupController::class, 'destroy'])
        ->name('group.destroy');

    // CATEGORIES
    Route::prefix('{locale}')->group(function () {
        Route::get('/categories', [CategoryController::class, 'index'])->name('categorie.index');
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categorie.create');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categorie.store');
        Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categorie.edit');
        Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categorie.update');
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categorie.destroy');
    });

    // Calendar
    Route::get('/{locale}/calendar', [CalendarController::class, 'index'])
        ->name('admin.calendar');
    Route::get('/{locale}/calendar/training-details', [CalendarController::class, 'training_details'])
        ->name('admin.training-details');
    
    Route::get('/{locale}/report', [AdminController::class, 'report'])
        ->name('admin.report');

    // Admin View
    Route::prefix('{locale}')->group(function () {
        Route::prefix('admin-view')->group(function ()
        {
            Route::get('/', [AdminViewController::class, 'index'])
                ->name('admin-view.index');
            Route::post('/', [AdminViewController::class, 'store'])
                ->name('admin-view.store');
            Route::post('/training', [AdminViewController::class, 'store_training'])
                ->name('admin-view.store-training');
            Route::post('/company', [AdminViewController::class, 'store_company'])
                ->name('admin-view.store-company');
            Route::post('/set-active-tab', [AdminViewController::class, 'set_active_tab'])
                ->name('admin-view.set-active-tab');
            Route::post('/temporary-profil', [AdminViewController::class, 'store_temporary_profil'])
                ->name('admin-view.store-temporary-profil');
        });
    });

        // TM View
        Route::prefix('{locale}')->group(function () {
            Route::prefix('tm')->group(function ()
            {
                Route::get('/', [TMController::class, 'index'])
                    ->name('tm-view.index');
               
            });
        });

    // LOGS
    Route::prefix('{locale}')->group(function () {
        Route::prefix('admin/logs')->group(function () {
            Route::get('/', [LogController::class, 'index'])->name('admin.logs.index');
            // Route::get('/{log}', [LogController::class, 'show'])->name('admin.logs.show');
            // Route::get('/user/{user}', [LogController::class, 'userLogs'])->name('admin.logs.user');
            // Route::get('/statistics', [LogController::class, 'statistics'])->name('admin.logs.statistics');
            // Route::get('/export', [LogController::class, 'export'])->name('admin.logs.export');
        });
    });
});
