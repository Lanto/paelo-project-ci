<?php

use App\Models\Training;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserController;

require __DIR__ . '/auth.php';

require __DIR__ . '/admin.php';

require __DIR__ . '/management.php';

require __DIR__ . '/other.php';

require __DIR__ . '/profile.php';

require __DIR__ . '/permission.php';

require __DIR__ . '/training.php';

require __DIR__ . '/train.php';

require __DIR__ . '/lockouts.php';

require __DIR__ . '/users_groups.php';

require __DIR__ . '/general-documents.php';

require __DIR__ . '/etablissements.php';

require __DIR__ . '/employer_documents.php';

require __DIR__ . '/content.php';

// Route publique pour accéder aux fichiers de contenu via QR code (avec token de sécurité)
Route::get('{locale}/public/content/{content}/file', [App\Http\Controllers\ContentController::class, 'publicFileAccess'])->name('content.public.file');

// Routes de déblocage de compte - accessibles sans authentification
Route::get('{locale}/unblock-account', [App\Http\Controllers\Auth\UnblockAccountController::class, 'showUnblockForm'])->name('unblock.account');
Route::post('{locale}/unblock-account', [App\Http\Controllers\Auth\UnblockAccountController::class, 'requestUnblockCode'])->name('users.unblockAccount.request');
Route::post('{locale}/unblock-account/{user_id}', [App\Http\Controllers\Auth\UnblockAccountController::class, 'verifyUnblockCode'])->name('users.unblockAccount');

Route::get('mail/preview', function(){
    $user = User::find(1);
    $trainings = Training::find(1);

    return new AssignTrainingEmail($user, $trainings);
});

Route::get('/users/bulk-edit-status/{locale}', [UserController::class, 'showBulkEditStatus'])->name('users.bulk-edit-status');
Route::post('/users/bulk-edit-status/{locale}/store', [UserController::class, 'bulkEditStatus'])->name('users.bulk-edit-status.store');


