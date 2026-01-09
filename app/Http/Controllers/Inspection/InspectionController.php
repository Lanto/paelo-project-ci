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
     * Display all inspection details in a hierarchical table
     */
    public function showAllDetails($locale, Inspection $inspection)
    {
        // Charger toutes les données hiérarchiques avec eager loading
        // S'assurer de charger TOUS les niveaux même s'ils n'ont pas d'enfants
        $inspection->load([
            'levels' => function($query) {
                $query->orderBy('id');
            },
            'levels.locations' => function($query) {
                $query->orderBy('id');
            },
            'levels.locations.components' => function($query) {
                $query->orderBy('id');
            },
            'levels.locations.components.details' => function($query) {
                $query->orderBy('id');
            }
        ]);

        // Compter le total : détails + locations sans détails + components sans détails + levels sans locations
        $totalDetails = 0;
        foreach ($inspection->levels as $level) {
            $levelHasRows = false;
            foreach ($level->locations as $location) {
                $locationHasDetails = false;
                foreach ($location->components as $component) {
                    $detailCount = $component->details->count();
                    if($detailCount > 0) {
                        $locationHasDetails = true;
                        $levelHasRows = true;
                        $totalDetails += $detailCount;
                    } else {
                        // Compter les composants sans détails
                        $totalDetails += 1;
                        $locationHasDetails = true;
                        $levelHasRows = true;
                    }
                }
                // Si la location n'a pas de composants, la compter quand même
                if($location->components->count() == 0) {
                    $totalDetails += 1;
                    $levelHasRows = true;
                }
            }
            // Si le level n'a pas de locations, le compter quand même
            if($level->locations->count() == 0) {
                $totalDetails += 1;
            }
        }

        return view('inspection.inspections.show-all-details', compact('inspection', 'totalDetails'));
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

    /**
     * Display inspections assigned to the current user
     */
    public function userInspections($locale)
    {
        $user = auth()->user();
        $user_inspections = \App\Models\UserInspection::where('user_id', $user->id)
            ->where('company_id', $this->company->id)
            ->with('inspection')
            ->orderBy('assigned_date', 'desc')
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 15));

        return view('inspection.user-inspections.index', compact('user_inspections'));
    }
}
