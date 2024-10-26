<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\User\TrackRecordController;
use App\Http\Controllers\User\TrainController;
use App\Http\Controllers\OnlineProcedureReadingController;
use App\Http\Controllers\VideoLibraryController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth', 'access')->prefix('{locale}')->group(function ()
{
    Route::prefix('users')->group(function () 
    {
        Route::get('/dashboard/{category_id}', [TrainController::class, 'index'])
            ->name('train-user.index');
        Route::get('/get', [AppController::class, 'get_object'])
            ->name('train-user.training.get');
    });

    Route::prefix('track-record')->group(function () 
    {
        Route::get('/view/{user_training_id}', [TrackRecordController::class, 'view'])
            ->name('track-record.view');
        Route::get('/exam/{track_record_id}', [TrackRecordController::class, 'exam'])
            ->name('track-record.exam');
        Route::get('/read/{track_record_id}', [TrackRecordController::class, 'read'])
            ->name('track-record.read');
        Route::post('/stop', [TrackRecordController::class, 'stop'])
            ->name('track-record.stop');
        Route::post('/next', [TrackRecordController::class, 'next'])
            ->name('track-record.next');
        Route::post('/store', [TrackRecordController::class, 'store'])
            ->name('track-record.store');
        Route::post('/store-read', [TrackRecordController::class, 'store_read'])
            ->name('track-record.store-read');
        Route::get('/review/{user_training_id}/{module_id}', [TrackRecordController::class, 'review'])
            ->name('track-record.review');
        Route::post('/store-documents', [TrackRecordController::class, 'store_documents'])
            ->name('track-record.store.documents');
    });

    Route::prefix('users')->group(function ()
    {
        Route::get('/dashboard/{category_id}/procedure', [OnlineProcedureReadingController::class, 'show'])
            ->name('training-procedure.show');
        Route::post('/', [OnlineProcedureReadingController::class, 'store'])
            ->name('training-procedure.store');
        Route::delete('/', [OnlineProcedureReadingController::class, 'destroy'])
            ->name('training-procedure.destroy');
    });
    Route::prefix('users')->group(function ()
    {
        Route::get('/dashboard/{category_id}/library_video/index', [VideoLibraryController::class, 'index'])
            ->name('training-library_video.index');
        Route::get('/dashboard/{category_id}/library_video', [VideoLibraryController::class, 'show'])
            ->name('training-library_video.show');
        Route::get('/dashboard/{category_id}/library_video/create', [VideoLibraryController::class, 'create'])
            ->name('training-library_video.create');
        Route::post('/store', [VideoLibraryController::class, 'store'])
            ->name('training-library_video.store');
        Route::delete('/', [VideoLibraryController::class, 'destroy'])
            ->name('training-library_video.destroy');
    });
});