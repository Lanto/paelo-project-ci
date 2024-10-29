<?php

use App\Http\Controllers\Admin\ProfileController;

use Illuminate\Support\Facades\Route;

Route::middleware('auth', 'access')->group(function () {
    Route::get('/{locale}/view', [ProfileController::class, 'view'])
        ->name('profile.view');
    Route::get('/{locale}/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/{locale}/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/{locale}/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
    Route::get('/{locale}/change_password', [ProfileController::class, 'change_password'])
        ->name('profile.change-password');
});
