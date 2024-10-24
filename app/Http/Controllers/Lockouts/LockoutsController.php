<?php

namespace App\Http\Controllers\Lockouts;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Location;
use App\Models\Lockouts;
use App\Models\Subdepartment;
use Illuminate\Http\Request;

class LockoutsController extends Controller
{
    public function index()
    {
        $lockouts = Lockouts::latest()->paginate(env('PAGINATION_DEFAULT_LIMIT', 10));

        return view('lockouts.index', [
            'lockouts' => $lockouts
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

    public function create()
    {
        $departments = Department::where('company_id', auth()->user()->company_id)->get();
        $subDepartments = Subdepartment::where('company_id', auth()->user()->company_id)->get();
        $locations = Location::where('company_id', auth()->user()->company_id)->get();

        return view('lockouts.create', [
            'departments' => $departments,
            'subDepartments' => $subDepartments,
            'locations' => $locations
        ]);
    }

    public function store(Request $request)
    {
        // dd('here');
        $validated = $request->validate([
            'equipment_id' => 'required|string|max:255',
            'equipment_description' => 'required|string|max:255',
            'equipment_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'equipment_location' => 'required|string|max:255',
            'code' => 'required|string|max:255',
            'version' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'sub_department_id' => 'required|exists:subdepartments,id',
            'location_id' => 'required|exists:locations,id',
        ]);

        if($validated) {
            $lockout = new Lockouts();
            $lockout->equipment_id = $validated['equipment_id'];
            $lockout->equipment_description = $validated['equipment_description'];
            $lockout->equipment_image = $validated['equipment_image'];
            $lockout->code = $validated['code'];
            $lockout->version = $validated['version'];
            $lockout->title = $validated['title'];
            $lockout->status = 'draft';
            $lockout->created_by = auth()->user()->id;
            $lockout->company_id = auth()->user()->company_id;
            $lockout->department_id = $validated['department_id'];
            $lockout->sub_department_id = $validated['sub_department_id'];
            $lockout->location_id = $validated['location_id'];
            $lockout->save();
        }

        return redirect()->route('lockouts.index', app()->getLocale())->with('success', trans('lockouts.create_lockout_success'));
    }

    public function edit(Lockouts $lockout)
    {

    }

    public function update(Request $request, $locale, Lockouts $lockout)
    {

    }

    public function show(Lockouts $lockout)
    {

    }

    public function destroy(Lockouts $lockout)
    {

    }

}
