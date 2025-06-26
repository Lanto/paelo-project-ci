<?php 

use Illuminate\Support\Facades\Storage;

Route::get('/storage/{folder}/{filename}', function ($folder, $filename) {
    $path = "public/directories/$folder/$filename";

    if (!Storage::exists($path)) {
        abort(404);
    }

    return response()->file(storage_path("app/$path"));
});
