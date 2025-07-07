<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Logs;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class LogController extends Controller
{
    public function index()
    {
        // get all logs where company_id is is same as this current user company_id
        $logs = Logs::where('company_id', Auth::user()->company_id)->orderBy('time', 'desc')->paginate(15);

        $users = User::where('company_id', Auth::user()->company_id)->orderBy('fname', 'asc')->orderBy('lname', 'asc')->get();

        return view('admin.logs.index', compact('logs', 'users'));
    }
}