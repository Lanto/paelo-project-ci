<?php

namespace App\Http\Controllers\Inspection;

use App\Http\Controllers\Controller;
use App\Models\Inspection;
use App\Models\InspectionLevel;
use App\Models\InspectionLocation;
use Illuminate\Http\Request;

class InspectionLocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel)
    {
        $inspectionLocations = $inspectionLevel->locations()->ordered()->paginate(env('PAGINATION_DEFAULT_LIMIT', 15));
        return view('inspection.locations.index', compact('inspection', 'inspectionLevel', 'inspectionLocations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel)
    {
        return view('inspection.locations.create', compact('inspection', 'inspectionLevel'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel)
    {
        $validatedData = $request->validate([
            'location_name' => 'required|string|max:255',
        ]);

        if($validatedData) {
            $inspectionLocation = new InspectionLocation();
            $inspectionLocation->location_name = $validatedData['location_name'];
            $inspectionLocation->level_id = $inspectionLevel->id;
            $inspectionLocation->position = $inspectionLevel->locations()->max('position') + 1;
            $inspectionLocation->save();
        }

        return redirect()->route('inspection-levels.show', [$locale, $inspection, $inspectionLevel])->with('success', __('inspection.location_create_success'));
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation)
    {
        $inspectionComponents = $inspectionLocation->components()->latest('id')->paginate(env('PAGINATION_DEFAULT_LIMIT', 15));
        return view('inspection.locations.show', compact('inspection', 'inspectionLevel', 'inspectionLocation', 'inspectionComponents'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation)
    {
        return view('inspection.locations.edit', compact('inspection', 'inspectionLevel', 'inspectionLocation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation)
    {
        $validatedData = $request->validate([
            'location_name' => 'required|string|max:255',
        ]);

        if($validatedData) {
            $inspectionLocation->location_name = $validatedData['location_name'];
            $inspectionLocation->save();
        }

        return redirect()->route('inspection-levels.show', [$locale, $inspection, $inspectionLevel])->with('success', __('inspection.location_update_success'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation)
    {
        $inspectionLocation->delete();

        return redirect()->route('inspection-levels.show', [$locale, $inspection, $inspectionLevel])->with('success', __('inspection.location_delete_success'));
    }

    /**
     * Update the order of inspection locations via drag & drop
     */
    public function updateOrder(Request $request, $locale, Inspection $inspection, InspectionLevel $inspectionLevel)
    {
        $validatedData = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'required|exists:inspection_locations,id',
        ]);

        try {
            foreach ($validatedData['ids'] as $index => $locationId) {
                InspectionLocation::where('id', $locationId)
                    ->where('level_id', $inspectionLevel->id)
                    ->update(['position' => $index + 1]);
            }

            return response()->json([
                'success' => true,
                'message' => __('inspection.locations_reordered_success')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('app.error_occurred'),
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
