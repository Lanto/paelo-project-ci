<?php

namespace App\Http\Controllers\Inspection;

use App\Http\Controllers\Controller;
use App\Models\InspectionLevel;
use Illuminate\Http\Request;

class InspectionLevelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inspectionLevels = InspectionLevel::latest('id')->paginate(env('PAGINATION_DEFAULT_LIMIT', 15));
        return view('inspection.index', compact('inspectionLevels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('inspection.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'level_name' => 'required|string|max:255',
        ]);

        if($validatedData) {
            $inspectionLevel = new InspectionLevel();
            $inspectionLevel->level_name = $validatedData['level_name'];
            $inspectionLevel->save();
        }

        return redirect()->route('inspection-levels.index', app()->getLocale())->with('success', __('inspection.create_success'));
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, InspectionLevel $inspectionLevel)
    {
        $inspectionLocations = $inspectionLevel->locations()->latest('id')->paginate(env('PAGINATION_DEFAULT_LIMIT', 15));
        return view('inspection.show', compact('inspectionLevel', 'inspectionLocations'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, InspectionLevel $inspectionLevel)
    {
        return view('inspection.edit', compact('inspectionLevel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $locale, InspectionLevel $inspectionLevel)
    {
        $validatedData = $request->validate([
            'level_name' => 'required|string|max:255',
        ]);

        if($validatedData) {
            $inspectionLevel->level_name = $validatedData['level_name'];
            $inspectionLevel->save();
        }

        return redirect()->route('inspection-levels.index', app()->getLocale())->with('success', __('inspection.update_success'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, InspectionLevel $inspectionLevel)
    {
        $inspectionLevel->delete();

        return redirect()->route('inspection-levels.index', app()->getLocale())->with('success', __('inspection.delete_success'));
    }
}
