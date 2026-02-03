<?php

use App\Http\Controllers\Api\AuthClientController;
use App\Http\Controllers\APIController;
use App\Http\Controllers\Training\TrainingPurchaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) 
{
    return $request->user();
});

Route::post('/stripe/webhook', [APIController::class, 'stripe_webhook']);

Route::prefix('v2')->group(function () 
{
    Route::post('/users/get-token', [AuthClientController::class, 'token'])->name('api.users.token');

    Route::middleware(['auth:sanctum', 'abilities:api_access'])->group(function() 
    {
        Route::post('/users/create', [AuthClientController::class, 'user_create'])
            ->name('api.users.create');
        Route::post('/users/updateuser', [AuthClientController::class, 'user_update'])
            ->name('api.users.update');
        Route::get('/users/info', [AuthClientController::class, 'user_info'])
            ->name('api.users.info');
        Route::get('/users/all-users-info', [AuthClientController::class, 'user_info'])
            ->name('api.users.all.info');

        Route::post('/training/procedure-create', [AuthClientController::class, 'procedure_create'])
            ->name('api.training.procedure.create');
        Route::post('/training/procedure-update', [AuthClientController::class, 'procedure_update'])
            ->name('api.training.procedure.update');
        Route::get('/training/index', [AuthClientController::class, 'training_index'])
            ->name('api.training.index');

        Route::get('/usertraining/summary', [AuthClientController::class, 'usertraining_summary'])
            ->name('api.usertraining.summary');
    });
});

