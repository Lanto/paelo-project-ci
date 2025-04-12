<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ErrorController extends Controller
{
    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    public function forbidden()
    {
        $data = ["user" => Auth::user()];
        return response()->view('errors.403', $data, 403);
    }

    public function notFound()
    {
        $data = ["user" => Auth::user()];
        return response()->view('errors.404', $data, 404);
    }

    public function methodNotAllowed()
    {
        $data = ["user" => Auth::user()];
        return response()->view('errors.405', $data, 405);
    }

    public function serverError()
    {
        $data = ["user" => Auth::user()];
        return response()->view('errors.500', [], 500);
    }
}

