<?php

namespace App\Http\Controllers\Inspection;

use App\Http\Controllers\Controller;
use App\Models\Inspection;
use Illuminate\Http\Request;

class InspectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inspections = Inspection::latest('id')->paginate(env('PAGINATION_DEFAULT_LIMIT', 15));
        return view('inspection.inspections.index', compact('inspections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('inspection.inspections.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'inspection_name' => 'required|string|max:255',
        ]);

        if($validatedData) {
            $inspection = new Inspection();
            $inspection->inspection_name = $validatedData['inspection_name'];
            $inspection->save();
        }

        return redirect()->route('inspections.index', app()->getLocale())->with('success', __('inspection.inspection_create_success'));
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, Inspection $inspection)
    {
        $inspectionLevels = $inspection->levels()->latest('id')->paginate(env('PAGINATION_DEFAULT_LIMIT', 15));
        return view('inspection.inspections.show', compact('inspection', 'inspectionLevels'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, Inspection $inspection)
    {
        return view('inspection.inspections.edit', compact('inspection'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $locale, Inspection $inspection)
    {
        $validatedData = $request->validate([
            'inspection_name' => 'required|string|max:255',
        ]);

        if($validatedData) {
            $inspection->inspection_name = $validatedData['inspection_name'];
            $inspection->save();
        }

        return redirect()->route('inspections.index', app()->getLocale())->with('success', __('inspection.inspection_update_success'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, Inspection $inspection)
    {
        $inspection->delete();

        return redirect()->route('inspections.index', app()->getLocale())->with('success', __('inspection.inspection_delete_success'));
    }
}
