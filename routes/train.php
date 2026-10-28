<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\User\TrackRecordController;
use App\Http\Controllers\User\TrainController;
use App\Http\Controllers\OnlineProcedureReadingController;
use App\Http\Controllers\LibraryVideo\VideoLibraryController;
use App\Http\Controllers\LibraryVideo\LibraryVideoHistoryController;
use App\Http\Controllers\User\ScromController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\MeetingReportController;

use Illuminate\Support\Facades\Route;

Route::middleware('auth', 'access')->prefix('{locale}')->group(function () {
    Route::prefix('users')->group(function () {
        Route::get('/dashboard/{category_id}', [TrainController::class, 'index'])
            ->name('train-user.index');
        Route::get('/dashboard/{category_id}/archived-forms', [TrainController::class, 'archivedForms'])
            ->name('train-user.archived-forms');
        Route::get('/get', [AppController::class, 'get_object'])
            ->name('train-user.training.get');
        Route::get('/generate-matricule-id/{company_id}', [UserController::class, 'generate_matricule_id'])
            ->name('users.generate-matricule-id');
        Route::get('/export', [UserController::class, 'export'])
            ->name('users.export');
        Route::post('/dashboard/do_not_show_again', [TrainController::class, 'do_not_show_again'])
            ->name('train-user.do_not_show_again');
    });

    Route::prefix('track-record')->group(function () {
        Route::get('/view/{user_training_id}', [TrackRecordController::class, 'view'])
            ->name('track-record.view');
        Route::get('/exam/{track_record_id}', [TrackRecordController::class, 'exam'])
            ->name('track-record.exam');
        Route::get('/read/{track_record_id}', [TrackRecordController::class, 'read'])
            ->name('track-record.read');
        Route::post('/stop', [TrackRecordController::class, 'stop'])
            ->name('track-record.stop');
        // Enregistrement du temps à la sortie (sendBeacon) sans redirection.
        Route::post('/record-time', [TrackRecordController::class, 'recordTime'])
            ->name('track-record.record-time');
        Route::post('/next', [TrackRecordController::class, 'next'])
            ->name('track-record.next');
        Route::get('/next/{track_record_id}', [TrackRecordController::class, 'next'])
            ->name('track-record.next-get');
        Route::post('/store', [TrackRecordController::class, 'store'])
            ->name('track-record.store');
        Route::post('/store-read', [TrackRecordController::class, 'store_read'])
            ->name('track-record.store-read');
        Route::get('/review/{user_training_id}/{module_id}', [TrackRecordController::class, 'review'])
            ->name('track-record.review');
        Route::post('/store-documents', [TrackRecordController::class, 'store_documents'])
            ->name('track-record.store.documents');
        Route::match(['get', 'post'], '/validate-module/{module_id}/{user_training_id}', [TrackRecordController::class, 'validateModule'])
            ->name('track-record.validate-module');
        Route::match(['get', 'post'], '/test/{track_record}', [TrackRecordController::class, 'test'])
            ->name('track-record.test');
        Route::post('/store-scorm', [ScromController::class, 'store'])
            ->name('track-record.store.scorm');
        Route::get('/randomize/{track_record_id}', [TrackRecordController::class, 'randomize'])
            ->name('track-record.randomize');
        Route::get('/{user_training_id}/download/{filename}', [TrackRecordController::class, 'download_document'])
            ->name('track-record.download-document');
    });

    Route::prefix('users')->group(function () {
        Route::get('/dashboard/{category_id}/library_video/index', [VideoLibraryController::class, 'index'])
            ->name('training-library_video.index');
        Route::get('/dashboard/{category_id}/library-video/list', [VideoLibraryController::class, 'list'])
            ->name('training-library_video.list');
        Route::get('/dashboard/{category_id}/library_video/view', [VideoLibraryController::class, 'view'])
            ->name('training-library_video.view');
        Route::get('/dashboard/{category_id}/library_video/create', [VideoLibraryController::class, 'create'])
            ->name('training-library_video.create');
            
        Route::post('/dashboard/{category_id}/library-video', [VideoLibraryController::class, 'store'])
            ->name('training-library_video.store');
        Route::put('/dashboard/library_video/update/{id}', [VideoLibraryController::class, 'update'])
            ->name('training-library_video.update');
        Route::delete('/dashboard/library_video/index/{id}', [VideoLibraryController::class, 'destroy'])
            ->name('training-library_video.destroy');
        Route::post('/dashboard/library_video/savehistory', [VideoLibraryController::class, 'saveHistory'])
            ->name('training-library_video.saveHistory');
        // Reordering route used by up/down arrows in the list view
        Route::put('/dashboard/{category_id}/library-video/{id}/reorder', [VideoLibraryController::class, 'reorder'])
            ->name('training-library_video.reorder');

        // legacy move routes (not currently used by video list)
        Route::post('/dashboard/{category_id}/library-video/{id}/move-up', [VideoLibraryController::class, 'moveUp'])->name('training-library_video.move_up');
        Route::post('/dashboard/{category_id}/library-video/{id}/move-down', [VideoLibraryController::class, 'moveDown'])->name('training-library_video.move_down');
    });
    Route::prefix('users')->group(function () {

        Route::get('/dashboard/library_video/history', [LibraryVideoHistoryController::class, 'list'])
            ->name('training-library_video_history.list');
    });

    // Meeting Reports
    Route::prefix('users')->group(function () {
        Route::get('/dashboard/{category_id}/meeting-reports/create', [MeetingReportController::class, 'create'])->name('meeting-reports.create');
        Route::get('/dashboard/{category_id}/meeting-reports/archive', [MeetingReportController::class, 'archive'])->name('meeting-reports.archive');
        Route::get('/dashboard/{category_id}/meeting-reports/select-participants', [MeetingReportController::class, 'select_participants'])->name('meeting-reports.select-participants');
        Route::post('/dashboard/{category_id}/meeting-reports', [MeetingReportController::class, 'store'])->name('meeting-reports.store');
        Route::post('/dashboard/{category_id}/meeting-reports/store-final', [MeetingReportController::class, 'store_final'])->name('meeting-reports.store-final');
        Route::post('/dashboard/meeting-reports/store-temporary', [MeetingReportController::class, 'store_temporary'])->name('meeting-reports.store-temporary');
        Route::patch('/dashboard/meeting-reports/{id}/archive', [MeetingReportController::class, 'archive_item'])->name('meeting-reports.archive-item');
    });
});

// xAPI (TinCan) SCORM routes - NO AUTH/ACCESS MIDDLEWARE (uses Basic Auth header)
// NOTE: These routes do NOT use {locale} prefix because they use Basic Auth instead of session auth
Route::middleware('xapi')->prefix('track-record/xapi')->group(function () {
    Route::post('/initialize', [ScromController::class, 'initializeXAPI'])
        ->name('track-record.xapi.initialize');
    Route::post('/statement', [ScromController::class, 'storeXAPIStatement'])
        ->name('track-record.xapi.statement');
    Route::get('/statements/{track_record_id}', [ScromController::class, 'getXAPIStatements'])
        ->name('track-record.xapi.statements');
    Route::get('/summary/{track_record_id}', [ScromController::class, 'getXAPISummary'])
        ->name('track-record.xapi.summary');
    Route::post('/completed', [ScromController::class, 'recordCompletion'])
        ->name('track-record.xapi.completed');
    Route::get('/lrs', [ScromController::class, 'lrsRoot'])
        ->name('track-record.xapi.lrs.root');
    Route::get('/lrs/about', [ScromController::class, 'lrsRoot'])
        ->name('track-record.xapi.lrs.about');
    Route::match(['get', 'post', 'put'], '/lrs/statements', [ScromController::class, 'lrsStatements'])
        ->name('track-record.xapi.lrs.statements');
    Route::match(['get', 'put', 'post', 'delete'], '/lrs/activities/state', [ScromController::class, 'lrsState'])
        ->name('track-record.xapi.lrs.state');
});

// Fallback xAPI routes for EasyGenerator and other SCORM players that send to /xApi/statements
// or /xapi/statements directly (without the /track-record prefix)
Route::middleware('xapi')->group(function () {
    Route::get('/xApi', [ScromController::class, 'lrsRoot']);
    Route::get('/xapi', [ScromController::class, 'lrsRoot']);
    Route::get('/xApi/about', [ScromController::class, 'lrsRoot']);
    Route::get('/xapi/about', [ScromController::class, 'lrsRoot']);
    Route::match(['get', 'post', 'put'], '/xApi/statements', [ScromController::class, 'lrsStatements']);
    Route::match(['get', 'post', 'put'], '/xapi/statements', [ScromController::class, 'lrsStatements']);
    Route::match(['get', 'put', 'post', 'delete'], '/xApi/activities/state', [ScromController::class, 'lrsState']);
    Route::match(['get', 'put', 'post', 'delete'], '/xapi/activities/state', [ScromController::class, 'lrsState']);
    Route::match(['get', 'post', 'put'], '/xApi/activities/profile', [ScromController::class, 'lrsState']);
    Route::match(['get', 'post', 'put'], '/xapi/activities/profile', [ScromController::class, 'lrsState']);
    Route::match(['get', 'post', 'put'], '/xApi/agents/profile', [ScromController::class, 'lrsState']);
    Route::match(['get', 'post', 'put'], '/xapi/agents/profile', [ScromController::class, 'lrsState']);
});
