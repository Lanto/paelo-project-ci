<?php

use App\Http\Controllers\LockoutHistoryController;
use App\Http\Controllers\Lockouts\DeviceIconsController;
use App\Http\Controllers\Lockouts\DevicesController;
use App\Http\Controllers\Lockouts\EnergiesController;
use App\Http\Controllers\Lockouts\InstructionsController;
use App\Http\Controllers\Lockouts\LockoutsController;
use App\Http\Controllers\Lockouts\MechanismsController;
use App\Http\Controllers\Lockouts\NotesController;
use App\Http\Controllers\Lockouts\PositionsController;
use App\Http\Controllers\Lockouts\TradeController;
use App\Http\Middleware\RoleMiddleware;
use App\Models\Role;
use Illuminate\Support\Facades\Route;

if (! defined('CAN_ACCESS_LOCKOUTS_USER_ADMINISTRATION')) {
    define('CAN_ACCESS_LOCKOUTS_USER_ADMINISTRATION', RoleMiddleware::class.':'.implode(',', Role::CAN_ACCESS_LOCKOUTS_USER_ADMINISTRATION));
}

Route::middleware('auth', 'access')->group(function () {
    // user
    Route::prefix('{locale}')->group(function () {
        Route::prefix('/lockouts')->group(function () {
            Route::get('', [LockoutsController::class, 'index'])->name('lockouts.index');
            Route::post('/export', [LockoutsController::class, 'export'])->name('lockouts.export');
            Route::get('/download-pdf', [LockoutsController::class, 'downloadPdf'])->name('lockouts.download-pdf');
            Route::get('/show/{lockout}', [LockoutsController::class, 'show'])->name('lockouts.show');
            Route::get('/print/{lockout}', [LockoutsController::class, 'print'])->name('lockouts.print');
            Route::get('/history', [LockoutHistoryController::class, 'index'])->name('lockout_histories.index');
            Route::get('/statistics', [LockoutsController::class, 'statistics'])->name('lockouts.statistics');
            Route::delete('/destroy/{lockout}', [LockoutsController::class, 'destroy'])->name('lockouts.destroy');

            // user lockout administration
            Route::middleware(CAN_ACCESS_LOCKOUTS_USER_ADMINISTRATION)->group(function () {
                Route::get('/users', [LockoutsController::class, 'users'])->name('lockouts.users');
                Route::post('/users/export', [LockoutsController::class, 'exportUsers'])->name('lockouts.users.export');
                Route::get('/users/edit/{user}', [LockoutsController::class, 'usersEdit'])->name('lockouts.users.edit');
                Route::put('/users/update/{user}', [LockoutsController::class, 'usersUpdate'])->name('lockouts.users.update');
            });

            // lockout administration only for user has lockout_responsible
            Route::middleware('lockout')->group(function () {
                Route::get('/create', [LockoutsController::class, 'create'])->name('lockouts.create');
                Route::get('/configure/{lockout}', [LockoutsController::class, 'configure'])->name('lockouts.configure');
                Route::get('/copy/{lockout}', [LockoutsController::class, 'copy'])->name('lockouts.copy');
                Route::post('/store_copy/{lockout}', [LockoutsController::class, 'storeCopy'])->where('lockout', '[0-9]+')->name('lockouts.store_copy');

                Route::get('/link/{lockout}', [LockoutsController::class, 'link'])->name('lockouts.link');
                Route::post('/store_link/{lockout}', [LockoutsController::class, 'storeLink'])->where('lockout', '[0-9]+')->name('lockouts.store_link');
                Route::post('/unlink/{lockout}', [LockoutsController::class, 'unlink'])->where('lockout', '[0-9]+')->name('lockouts.unlink');
                Route::get('/merge/{lockout}', [LockoutsController::class, 'merge'])->name('lockouts.merge');
                Route::post('/store_merge/{lockout}', [LockoutsController::class, 'storeMerge'])->where('lockout', '[0-9]+')->name('lockouts.store_merge');
                Route::get('/edit/{lockout}', [LockoutsController::class, 'edit'])->name('lockouts.edit');
                Route::put('/update/{lockout}', [LockoutsController::class, 'update'])->name('lockouts.update');
                Route::put('/update/header/{lockout}', [LockoutsController::class, 'updateHeader'])->name('lockouts.update.header');
                Route::post('/store', [LockoutsController::class, 'store'])->name('lockouts.store');

                Route::post('/configure/trades/store/{lockout}', [LockoutsController::class, 'storeTrades'])->name('lockouts.configure.trades.store');
                Route::delete('/configure/trades/destroy/{lockout}/{trade}', [LockoutsController::class, 'destroyTrade'])->name('lockouts.configure.trades.destroy');
                Route::post('/configure/trades/move/up/ {lockout}/{trade}', [LockoutsController::class, 'moveUpTrade'])->name('lockouts.configure.trades.move.up');
                Route::post('/configure/trades/move/down/{lockout}/{trade}', [LockoutsController::class, 'moveDownTrade'])->name('lockouts.configure.trades.move.down');

                Route::post('/configure/notes_preparation/store/{lockout}', [LockoutsController::class, 'storeNotesPreparation'])->name('lockouts.configure.notes_preparation.store');
                Route::delete('/configure/notes_preparation/destroy/{lockout}/{note}', [LockoutsController::class, 'destroyNotesPreparation'])->name('lockouts.configure.notes_preparation.destroy');
                Route::post('/configure/notes_preparation/move/up/{lockout}/{note}', [LockoutsController::class, 'moveUpNotesPreparation'])->name('lockouts.configure.notes_preparation.move.up');
                Route::post('/configure/notes_preparation/move/down/{lockout}/{note}', [LockoutsController::class, 'moveDownNotesPreparation'])->name('lockouts.configure.notes_preparation.move.down');

                Route::post('/configure/notes_deconsignation/store/{lockout}', [LockoutsController::class, 'storeNotesDeconsignation'])->name('lockouts.configure.notes_deconsignation.store');
                Route::delete('/configure/notes_deconsignation/destroy/{lockout}/{note}', [LockoutsController::class, 'destroyNotesDeconsignation'])->name('lockouts.configure.notes_deconsignation.destroy');
                Route::post('/configure/notes_deconsignation/move/up/{lockout}/{note}', [LockoutsController::class, 'moveUpNotesDeconsignation'])->name('lockouts.configure.notes_deconsignation.move.up');
                Route::post('/configure/notes_deconsignation/move/down/{lockout}/{note}', [LockoutsController::class, 'moveDownNotesDeconsignation'])->name('lockouts.configure.notes_deconsignation.move.down');

                Route::post('/configure/items/store/{lockout}', [LockoutsController::class, 'storeItems'])->name('lockouts.configure.items.store');
                Route::get('/configure/items/edit/{lockout}/{item}', [LockoutsController::class, 'editItem'])->name('lockouts.configure.items.edit');
                Route::put('/configure/items/update/{lockout}/{item}', [LockoutsController::class, 'updateItem'])->name('lockouts.configure.items.update');
                Route::delete('/configure/items/destroy/{lockout}/{item}', [LockoutsController::class, 'destroyItems'])->name('lockouts.configure.items.destroy');
                Route::post('/configure/items/move/up/{lockout}/{item}', [LockoutsController::class, 'moveUpItems'])->name('lockouts.configure.items.move.up');
                Route::post('/configure/items/move/down/{lockout}/{item}', [LockoutsController::class, 'moveDownItems'])->name('lockouts.configure.items.move.down');

                Route::delete('/delete_approver/{lockout}', [LockoutsController::class, 'deleteApprover'])->name('lockouts.configure.delete_approver');
                Route::post('/configure/approve/{lockout}', [LockoutsController::class, 'storeApprover'])->name('lockouts.configure.approve');
            });
        });

        Route::prefix('/mechanisms')->group(function () {
            Route::get('', [MechanismsController::class, 'index'])->name('mechanisms.index');
            Route::post('/export', [MechanismsController::class, 'export'])->name('mechanisms.export');
            Route::get('/show/{mechanisms}', [MechanismsController::class, 'show'])->name('mechanisms.show');
            Route::middleware('lockout')->group(function () {
                Route::get('/create', [MechanismsController::class, 'create'])->name('mechanisms.create');
                Route::get('/edit/{mechanisms}', [MechanismsController::class, 'edit'])->name('mechanisms.edit');
                Route::put('/update/{mechanisms}', [MechanismsController::class, 'update'])->name('mechanisms.update');
                Route::post('/store', [MechanismsController::class, 'store'])->name('mechanisms.store');
                Route::delete('/destroy/{mechanisms}', [MechanismsController::class, 'destroy'])->name('mechanisms.destroy');
            });
        });

        Route::prefix('/notes')->group(function () {
            Route::get('', [NotesController::class, 'index'])->name('notes.index');
            Route::post('/export', [NotesController::class, 'export'])->name('notes.export');
            Route::get('/show/{note}', [NotesController::class, 'show'])->name('notes.show');
            Route::middleware('lockout')->group(function () {
                Route::get('/create', [NotesController::class, 'create'])->name('notes.create');
                Route::get('/edit/{note}', [NotesController::class, 'edit'])->name('notes.edit');
                Route::put('/update/{note}', [NotesController::class, 'update'])->name('notes.update');
                Route::post('/store', [NotesController::class, 'store'])->name('notes.store');
                Route::delete('/destroy/{note}', [NotesController::class, 'destroy'])->name('notes.destroy');
            });
        });

        Route::prefix('/trades')->group(function () {
            Route::get('', [TradeController::class, 'index'])->name('trades.index');
            Route::post('/export', [TradeController::class, 'export'])->name('trades.export');
            Route::get('/show/{trade}', [TradeController::class, 'show'])->name('trades.show');
            Route::middleware('lockout')->group(function () {
                Route::get('/create', [TradeController::class, 'create'])->name('trades.create');
                Route::get('/edit/{trade}', [TradeController::class, 'edit'])->name('trades.edit');
                Route::put('/update/{trade}', [TradeController::class, 'update'])->name('trades.update');
                Route::post('/store', [TradeController::class, 'store'])->name('trades.store');
                Route::delete('/destroy/{trade}', [TradeController::class, 'destroy'])->name('trades.destroy');
            });
        });

        Route::prefix('/energies')->group(function () {
            Route::get('', [EnergiesController::class, 'index'])->name('energies.index');
            Route::post('/export', [EnergiesController::class, 'export'])->name('energies.export');
            Route::get('/show/{energy}', [EnergiesController::class, 'show'])->name('energies.show');
            Route::middleware('lockout')->group(function () {
                Route::get('/create', [EnergiesController::class, 'create'])->name('energies.create');
                Route::get('/edit/{energy}', [EnergiesController::class, 'edit'])->name('energies.edit');
                Route::put('/update/{energy}', [EnergiesController::class, 'update'])->name('energies.update');
                Route::post('/store', [EnergiesController::class, 'store'])->name('energies.store');
                Route::delete('/destroy/{energy}', [EnergiesController::class, 'destroy'])->name('energies.destroy');
            });
        });

        Route::prefix('/positions')->group(function () {
            Route::get('', [PositionsController::class, 'index'])->name('positions.index');
            Route::post('/export', [PositionsController::class, 'export'])->name('positions.export');
            Route::get('/show/{position}', [PositionsController::class, 'show'])->name('positions.show');
            Route::middleware('lockout')->group(function () {
                Route::get('/create', [PositionsController::class, 'create'])->name('positions.create');
                Route::get('/edit/{position}', [PositionsController::class, 'edit'])->name('positions.edit');
                Route::put('/update/{position}', [PositionsController::class, 'update'])->name('positions.update');
                Route::post('/store', [PositionsController::class, 'store'])->name('positions.store');
                Route::delete('/destroy/{position}', [PositionsController::class, 'destroy'])->name('positions.destroy');
            });
        });

        Route::prefix('/instructions')->group(function () {
            Route::get('', [InstructionsController::class, 'index'])->name('instructions.index');
            Route::post('/export', [InstructionsController::class, 'export'])->name('instructions.export');
            Route::get('/show/{instruction}', [InstructionsController::class, 'show'])->name('instructions.show');
            Route::middleware('lockout')->group(function () {
                Route::get('/create', [InstructionsController::class, 'create'])->name('instructions.create');
                Route::get('/edit/{instruction}', [InstructionsController::class, 'edit'])->name('instructions.edit');
                Route::put('/update/{instruction}', [InstructionsController::class, 'update'])->name('instructions.update');
                Route::post('/store', [InstructionsController::class, 'store'])->name('instructions.store');
                Route::delete('/destroy/{instruction}', [InstructionsController::class, 'destroy'])->name('instructions.destroy');
            });
        });

        Route::prefix('/device_icons')->group(function () {
            Route::get('', [DeviceIconsController::class, 'index'])->name('device_icons.index');
            Route::post('/export', [DeviceIconsController::class, 'export'])->name('device_icons.export');
            Route::get('/show/{deviceIcon}', [DeviceIconsController::class, 'show'])->name('device_icons.show');
            Route::middleware('lockout')->group(function () {
                Route::get('/create', [DeviceIconsController::class, 'create'])->name('device_icons.create');
                Route::get('/edit/{deviceIcon}', [DeviceIconsController::class, 'edit'])->name('device_icons.edit');
                Route::put('/update/{deviceIcon}', [DeviceIconsController::class, 'update'])->name('device_icons.update');
                Route::post('/store', [DeviceIconsController::class, 'store'])->name('device_icons.store');
                Route::delete('/destroy/{deviceIcon}', [DeviceIconsController::class, 'destroy'])->name('device_icons.destroy');
            });
        });

        Route::prefix('/devices')->group(function () {
            Route::get('', [DevicesController::class, 'index'])->name('devices.index');
            Route::post('/export', [DevicesController::class, 'export'])->name('devices.export');
            Route::get('/show/{device}', [DevicesController::class, 'show'])->name('devices.show');
            Route::middleware('lockout')->group(function () {
                Route::get('/create', [DevicesController::class, 'create'])->name('devices.create');
                Route::get('/edit/{device}', [DevicesController::class, 'edit'])->name('devices.edit');
                Route::put('/update/{device}', [DevicesController::class, 'update'])->name('devices.update');
                Route::post('/store', [DevicesController::class, 'store'])->name('devices.store');
                Route::post('/store-from-configuration', [DevicesController::class, 'storeFromConfiguration'])->name('devices.store-from-configuration');
                Route::delete('/destroy/{device}', [DevicesController::class, 'destroy'])->name('devices.destroy');
            });
        });

        Route::prefix('/lockout_verifications')
            ->middleware('lockout')
            ->group(function () {
                Route::post('/store/{lockout}', [LockoutsController::class, 'storeVerification'])->name('lockout_verifications.store');
                Route::delete('/destroy/{lockout}/{verification}', [LockoutsController::class, 'destroyVerification'])->name('lockout_verifications.destroy');
            });

        Route::prefix('/lockout_note_verifications')
            ->middleware('lockout')
            ->group(function () {
                Route::delete('/destroy/{lockout}/{note}', [LockoutsController::class, 'destroyNoteVerification'])->name('lockout_note_verifications.destroy');
                Route::post('/store/{lockout}', [LockoutsController::class, 'storeNoteVerification'])->name('lockout_note_verifications.store');
            });
    });
});
