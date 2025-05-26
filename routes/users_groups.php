<?php

use App\Http\Controllers\GroupController;
use Illuminate\Support\Facades\Route;

// Group management routes

Route::middleware('auth', 'access')->group(function () {
    // user
    Route::prefix('{locale}')->group(function () {
        // List all groups
        Route::get('/user-groups', [GroupController::class, 'index'])->name('user-groups.index');
        
        // Create group routes
        Route::get('/user-groups/create', [GroupController::class, 'create'])->name('user-groups.create');
        Route::post('/user-groups', [GroupController::class, 'store'])->name('user-groups.store');
        
        // View group details
        Route::get('/user-groups/{id}', [GroupController::class, 'show'])->name('user-groups.show');
        
        // Edit group routes
        Route::get('/user-groups/{id}/edit', [GroupController::class, 'edit'])->name('user-groups.edit');
        Route::put('/user-groups/update', [GroupController::class, 'update'])->name('user-groups.update');
        
        // Delete group
            Route::delete('/user-groups/{id}', [GroupController::class, 'destroy'])->name('user-groups.destroy');
    });
});
