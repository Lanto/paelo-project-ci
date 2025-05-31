<?php

use App\Http\Controllers\Admin\PermissionController;
use Illuminate\Support\Facades\Route;

// users
Route::middleware('auth', 'access')->group(function ()
{
    Route::get('/{locale}/permission', [PermissionController::class, 'index'])
        ->name('permission.index');
});