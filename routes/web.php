<?php

use App\Mail\AssignTrainingEmail;
use App\Models\Training;
use App\Models\User;
use Illuminate\Support\Facades\Route;

require __DIR__ . '/auth.php';

require __DIR__ . '/admin.php';

require __DIR__ . '/management.php';

require __DIR__ . '/other.php';

require __DIR__ . '/profile.php';

require __DIR__ . '/permission.php';

require __DIR__ . '/training.php';


require __DIR__ . '/train.php';

require __DIR__ . '/lockouts.php';


Route::get('mail/preview', function(){
    $user = User::find(1);
    $trainings = Training::find(1);

    return new AssignTrainingEmail($user, $trainings);
});

