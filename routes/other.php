<?php

use App\Http\Controllers\Admin\OtherController;
use App\Http\Controllers\GuideController;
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
    
    Route::get('/{locale}/download/{filename}/{id?}', [OtherController::class, 'download'])
        ->name('other.download');

    Route::post('/{locale}/apply_setting', [OtherController::class, 'apply_setting'])
        ->name('other.apply-setting');

    Route::post('/{locale}/save_custom_color', [OtherController::class, 'save_custom_color'])
        ->name('other.save-custom-color');
});


// guide
Route::middleware('auth', 'access')->prefix('{locale}')->group(function ()
{
    Route::prefix('guide')->group(function ()
    {
        Route::get('/', [GuideController::class, 'index'])
            ->name('guide.index');
        Route::get('/list', [GuideController::class, 'list'])
            ->name('guide.list');
        Route::get('/edit/{id}', [GuideController::class, 'edit'])
            ->name('guide.edit');
        Route::post('/', [GuideController::class, 'store'])
            ->name('guide.store');
        Route::get('/download/{id}', [GuideController::class, 'download_filename'])
            ->name('guide.download');
        Route::get('/media/{name}/{id}', [GuideController::class, 'media'])
            ->name('guide.media');
        Route::delete('/', [GuideController::class, 'destroy'])
            ->name('guide.destroy');
        Route::get('/media/delete/{name}/{id}', [GuideController::class, 'delete_file'])
            ->name('guide.media-delete');
    });
});
