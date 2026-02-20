<?php

namespace App\Http\Controllers\Inspection;

use App\Http\Controllers\Controller;
use App\Models\Inspection;
use App\Models\InspectionLevel;
use Illuminate\Http\Request;

class InspectionLevelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($locale, \App\Models\Inspection $inspection)
    {
        $inspectionLevels = $inspection->levels()->ordered()->paginate(env('PAGINATION_DEFAULT_LIMIT', 15));
        return view('inspection.levels.index', compact('inspection', 'inspectionLevels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($locale, \App\Models\Inspection $inspection)
    {
        return view('inspection.levels.create', compact('inspection'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $locale, \App\Models\Inspection $inspection)
    {
        $validatedData = $request->validate([
            'level_name' => 'required|string|max:255',
        ]);

        if($validatedData) {
            $inspectionLevel = new InspectionLevel();
            $inspectionLevel->level_name = $validatedData['level_name'];
            $inspectionLevel->inspection_id = $inspection->id;
            $maxPosition = $inspection->levels()->where('inspection_id', $inspection->id)->max('position');
            $inspectionLevel->position = $maxPosition !== null ? $maxPosition + 1 : 1;
            $inspectionLevel->save();
        }

        return redirect()->route('inspections.show', [$locale, $inspection])->with('success', __('inspection.level_create_success'));
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel)
    {
        $inspectionLocations = $inspectionLevel->locations()->latest('id')->paginate(env('PAGINATION_DEFAULT_LIMIT', 15));
        return view('inspection.levels.show', compact('inspection', 'inspectionLevel', 'inspectionLocations'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel)
    {
        return view('inspection.levels.edit', compact('inspection', 'inspectionLevel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel)
    {
        $validatedData = $request->validate([
            'level_name' => 'required|string|max:255',
        ]);

        if($validatedData) {
            $inspectionLevel->level_name = $validatedData['level_name'];
            $inspectionLevel->save();
        }

        return redirect()->route('inspections.show', [$locale, $inspection])->with('success', __('inspection.level_update_success'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel)
    {
        $inspectionLevel->delete();

        return redirect()->route('inspections.show', [$locale, $inspection])->with('success', __('inspection.level_delete_success'));
    }

    /**
     * Update the order of inspection levels via drag & drop
     */
    public function updateOrder(Request $request, $locale, Inspection $inspection)
    {
        $validatedData = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'required|exists:inspection_levels,id',
        ]);

        try {
            foreach ($validatedData['ids'] as $index => $levelId) {
                InspectionLevel::where('id', $levelId)
                    ->where('inspection_id', $inspection->id)
                    ->update(['position' => $index + 1]);
            }

            return response()->json([
                'success' => true,
                'message' => __('inspection.levels_reordered_success')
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
