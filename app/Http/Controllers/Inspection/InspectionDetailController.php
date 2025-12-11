<?php

namespace App\Http\Controllers\Inspection;

use App\Http\Controllers\Controller;
use App\Models\InspectionComponent;
use App\Models\InspectionDetail;
use App\Models\InspectionLevel;
use App\Models\InspectionLocation;
use Illuminate\Http\Request;

class InspectionDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation, InspectionComponent $inspectionComponent)
    {
        $inspectionDetails = $inspectionComponent->details()->latest('id')->paginate(env('PAGINATION_DEFAULT_LIMIT', 15));
        return view('inspection.details.index', compact('inspection', 'inspectionLevel', 'inspectionLocation', 'inspectionComponent', 'inspectionDetails'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation, InspectionComponent $inspectionComponent)
    {
        return view('inspection.details.create', compact('inspection', 'inspectionLevel', 'inspectionLocation', 'inspectionComponent'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation, InspectionComponent $inspectionComponent)
    {
        $validatedData = $request->validate([
            'details_name' => 'required|string|max:255',
        ]);

        if($validatedData) {
            $inspectionDetail = new InspectionDetail();
            $inspectionDetail->details_name = $validatedData['details_name'];
            $inspectionDetail->component_id = $inspectionComponent->id;
            $inspectionDetail->save();
        }

        return redirect()->route('inspection-components.show', [$locale, $inspection, $inspectionLevel, $inspectionLocation, $inspectionComponent])->with('success', __('inspection.detail_create_success'));
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation, InspectionComponent $inspectionComponent, InspectionDetail $inspectionDetail)
    {
        return view('inspection.details.show', compact('inspection', 'inspectionLevel', 'inspectionLocation', 'inspectionComponent', 'inspectionDetail'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation, InspectionComponent $inspectionComponent, InspectionDetail $inspectionDetail)
    {
        return view('inspection.details.edit', compact('inspection', 'inspectionLevel', 'inspectionLocation', 'inspectionComponent', 'inspectionDetail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation, InspectionComponent $inspectionComponent, InspectionDetail $inspectionDetail)
    {
        $validatedData = $request->validate([
            'details_name' => 'required|string|max:255',
        ]);

        if($validatedData) {
            $inspectionDetail->details_name = $validatedData['details_name'];
            $inspectionDetail->save();
        }

        return redirect()->route('inspection-components.show', [$locale, $inspection, $inspectionLevel, $inspectionLocation, $inspectionComponent])->with('success', __('inspection.detail_update_success'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation, InspectionComponent $inspectionComponent, InspectionDetail $inspectionDetail)
    {
        $inspectionDetail->delete();

        return redirect()->route('inspection-components.show', [$locale, $inspection, $inspectionLevel, $inspectionLocation, $inspectionComponent])->with('success', __('inspection.detail_delete_success'));
    }
}
