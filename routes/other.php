<?php

use App\Http\Controllers\Admin\OtherController;
use Illuminate\Support\Facades\Route;

Route::middleware([])->group(function () 
{
    Route::get('/', function () {
        return view('home');
    })->name('home');
});

// users
Route::middleware('auth', 'access')->group(function ()
{
    Route::get('/{locale}/info', [OtherController::class, 'info'])
        ->name('other.info');

    Route::get('/{locale}/update', [OtherController::class, 'update'])
        ->name('other.update');
        
    Route::post('/{locale}/save_setting', [OtherController::class, 'save_setting'])
        ->name('other.save-setting');
    
    Route::get('/{locale}/download/{filename}', [OtherController::class, 'download'])
        ->name('other.download');

    Route::post('/{locale}/apply_setting', [OtherController::class, 'apply_setting'])
        ->name('other.apply-setting');

    Route::post('/{locale}/save_custom_color', [OtherController::class, 'save_custom_color'])
        ->name('other.save-custom-color');
});