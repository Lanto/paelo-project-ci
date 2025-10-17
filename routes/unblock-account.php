<?php

// Routes de déblocage de compte - accessibles sans authentification
Route::get('{locale}/unblock-account', [App\Http\Controllers\Auth\UnblockAccountController::class, 'showUnblockForm'])->name('unblock.account');
Route::post('{locale}/unblock-account', [App\Http\Controllers\Auth\UnblockAccountController::class, 'requestUnblockCode'])->name('users.unblockAccount.request');
Route::post('{locale}/unblock-account/{user_id}', [App\Http\Controllers\Auth\UnblockAccountController::class, 'verifyUnblockCode'])->name('users.unblockAccount');

// Routes pour définir le mot de passe personnel après déblocage
Route::get('{locale}/unblock-account/{user_id}/set-password', [App\Http\Controllers\Auth\UnblockAccountController::class, 'showSetPasswordForm'])->name('unblock.set-password');
Route::post('{locale}/unblock-account/{user_id}/set-password', [App\Http\Controllers\Auth\UnblockAccountController::class, 'setPassword'])->name('unblock.set-password.store');
