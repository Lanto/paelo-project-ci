<?php

namespace App\Http\Controllers\Lockouts;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LockoutsController extends Controller
{
    public function index()
    {
        return view('lockouts.index', [
//            'user' => User::findOrFail($id)
        ]);
    }

    public function downloadPdf()
    {
        //download a pdf file from project directory
        $file = public_path(). "/lockouts/lockout_blank.pdf";
        //rename the file to be downloaded
        $headers = array(
            'Content-Type: application/pdf',
        );

        if(!file_exists($file)) {
            return redirect()->back()->with('error', trans('app.file_not_found', ['file' => 'lockout_vierge.pdf']));
        }
        return response()->download($file, trans('lockouts.lockout_blank_filename'), $headers);
    }
}
