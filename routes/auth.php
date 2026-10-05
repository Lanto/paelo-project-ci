<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\ContactFormController;
use App\Http\Controllers\Auth\StrainerOperatorController;
use App\Http\Controllers\CaptchaController;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest'])->group(function () {
    /*
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store'])
        ->name('register.send');
    */
    Route::get('/{locale}/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/{locale}/login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');

    Route::get('/{locale}/forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('/{locale}/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('/{locale}/reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('/{locale}/reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');

    Route::get('/{locale}/cant-connect', [ContactFormController::class, 'cantConnect'])
        ->name('login.help');

    Route::get('/{locale}/contact/create', [ContactFormController::class, 'create'])
        ->name('contact.create');

    Route::post('/{locale}/contact/store', [ContactFormController::class, 'store'])
        ->name('contact.store');

    Route::get('/{locale}/captcha', [CaptchaController::class, 'generate'])->name('captcha');
});

Route::middleware('auth', 'access')->group(function () {
    Route::get('/{locale}/verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('/{locale}/verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('/{locale}/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('/{locale}/confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('/{locale}/confirm-password', [ConfirmablePasswordController::class, 'store'])
        ->name('confirm.password');

    Route::put('/{locale}/password', [PasswordController::class, 'update'])
        ->name('password.update');

    Route::get('/{locale}/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

    Route::post('/{locale}/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout.send');
});

/*
|--------------------------------------------------------------------------
| Identification nominative des opérateurs Strainer (compte partagé strainer1)
|--------------------------------------------------------------------------
| Ces routes sont accessibles à un utilisateur connecté. Le middleware
| EnsureStrainerOperatorIsVerified les exclut de la redirection pour éviter
| toute boucle. Un rate limiting protège les routes POST contre le brute-force.
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/{locale}/strainer/verify', [StrainerOperatorController::class, 'showVerify'])
        ->name('strainer.verify');

    Route::post('/{locale}/strainer/verify/check-email', [StrainerOperatorController::class, 'checkEmail'])
        ->middleware('throttle:10,1')
        ->name('strainer.verify.check-email');

    Route::post('/{locale}/strainer/verify', [StrainerOperatorController::class, 'verify'])
        ->middleware('throttle:10,1')
        ->name('strainer.verify.store');

    Route::get('/{locale}/strainer/change-code', [StrainerOperatorController::class, 'showChangeCode'])
        ->name('strainer.change-code');

    Route::post('/{locale}/strainer/change-code', [StrainerOperatorController::class, 'changeCode'])
        ->middleware('throttle:10,1')
        ->name('strainer.change-code.store');

    Route::post('/{locale}/strainer/logout-session', [StrainerOperatorController::class, 'logoutSession'])
        ->name('strainer.logout-session');
});
