<?php

namespace App\Http\Controllers\Inspection;

use App\Http\Controllers\Controller;
use App\Models\Inspection;
use App\Models\InspectionComponent;
use App\Models\InspectionLevel;
use App\Models\InspectionLocation;
use Illuminate\Http\Request;

class InspectionComponentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation)
    {
        $inspectionComponents = $inspectionLocation->components()->ordered()->paginate(env('PAGINATION_DEFAULT_LIMIT', 15));
        return view('inspection.components.index', compact('inspection', 'inspectionLevel', 'inspectionLocation', 'inspectionComponents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation)
    {
        return view('inspection.components.create', compact('inspection', 'inspectionLevel', 'inspectionLocation'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation)
    {
        $validatedData = $request->validate([
            'component_name' => 'required|string|max:255',
        ]);

        if($validatedData) {
            $inspectionComponent = new InspectionComponent();
            $inspectionComponent->component_name = $validatedData['component_name'];
            $inspectionComponent->location_id = $inspectionLocation->id;
            $inspectionComponent->position = $inspectionLocation->components()->max('position') + 1;
            $inspectionComponent->save();
        }

        return redirect()->route('inspection-locations.show', [$locale, $inspection, $inspectionLevel, $inspectionLocation])->with('success', __('inspection.component_create_success'));
    }

    /**
     * Update the order of inspection components via drag & drop
     */
    public function updateOrder(Request $request, $locale, Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation)
    {
        $validatedData = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'required|exists:inspection_components,id',
        ]);

        try {
            foreach ($validatedData['ids'] as $index => $componentId) {
                InspectionComponent::where('id', $componentId)
                    ->where('location_id', $inspectionLocation->id)
                    ->update(['position' => $index + 1]);
            }

            return response()->json([
                'success' => true,
                'message' => __('inspection.components_reordered_success')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('app.error_occurred'),
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation, InspectionComponent $inspectionComponent)
    {
        $inspectionDetails = $inspectionComponent->details()->latest('id')->paginate(env('PAGINATION_DEFAULT_LIMIT', 15));
        return view('inspection.components.show', compact('inspection', 'inspectionLevel', 'inspectionLocation', 'inspectionComponent', 'inspectionDetails'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation, InspectionComponent $inspectionComponent)
    {
        return view('inspection.components.edit', compact('inspection', 'inspectionLevel', 'inspectionLocation', 'inspectionComponent'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation, InspectionComponent $inspectionComponent)
    {
        $validatedData = $request->validate([
            'component_name' => 'required|string|max:255',
        ]);

        if($validatedData) {
            $inspectionComponent->component_name = $validatedData['component_name'];
            $inspectionComponent->save();
        }

        return redirect()->route('inspection-locations.show', [$locale, $inspection, $inspectionLevel, $inspectionLocation])->with('success', __('inspection.component_update_success'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation, InspectionComponent $inspectionComponent)
    {
        $inspectionComponent->delete();

        return redirect()->route('inspection-locations.show', [$locale, $inspection, $inspectionLevel, $inspectionLocation])->with('success', __('inspection.component_delete_success'));
    }
}
