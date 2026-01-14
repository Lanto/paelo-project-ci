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
    public function index($locale)
    {
        $inspections = Inspection::latest('id')->paginate(env('PAGINATION_DEFAULT_LIMIT', 15));
        return view('inspection.inspections.index', compact('inspections', 'locale'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($locale)
    {
        return view('inspection.inspections.create', compact('locale'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $locale)
    {
        $validatedData = $request->validate([
            'inspection_name' => 'required|string|max:255',
        ]);

        if($validatedData) {
            $inspection = new Inspection();
            $inspection->inspection_name = $validatedData['inspection_name'];
            $inspection->save();
        }

        return redirect()->route('inspections.index', $locale)->with('success', __('inspection.inspection_create_success'));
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

        // Vérifier si l'inspection est complétée pour l'utilisateur connecté
        $user = auth()->user();
        $isCompleted = false;
        $userInspection = null;
        if ($user) {
            $userInspection = \App\Models\UserInspection::where('user_id', $user->id)
                ->where('inspection_id', $inspection->id)
                ->with('user')
                ->first();
            $isCompleted = $userInspection && $userInspection->status === 'Completed';
        }

        // Si l'inspection n'est pas complétée, initialiser tous les détails à is_conform = 1 par défaut
        if (!$isCompleted) {
            foreach ($inspection->levels as $level) {
                foreach ($level->locations as $location) {
                    foreach ($location->components as $component) {
                        foreach ($component->details as $detail) {
                            // Si le détail n'a pas encore de valeur is_conform, le mettre à 1 par défaut
                            if ($detail->is_conform === null) {
                                $detail->is_conform = 1;
                                $detail->save();
                            }
                        }
                    }
                }
            }
            // Recharger les détails après la mise à jour
            $inspection->load([
                'levels.locations.components.details' => function($query) {
                    $query->orderBy('id');
                }
            ]);
        }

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

        return view('inspection.inspections.show-all-details', compact('inspection', 'totalDetails', 'isCompleted', 'userInspection'));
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
        
        // Récupérer toutes les inspections de l'utilisateur (y compris les complétées)
        // Ne pas filtrer par company_id pour afficher toutes les inspections assignées
        $allUserInspections = \App\Models\UserInspection::where('user_id', $user->id)
            ->with(['inspection' => function($query) {
                $query->with(['levels.locations.components.details']);
            }])
            ->orderBy('assigned_date', 'desc')
            ->get();

        // Log pour déboguer
        \Log::info('User Inspections Debug', [
            'user_id' => $user->id,
            'total_found' => $allUserInspections->count(),
            'inspection_ids' => $allUserInspections->pluck('inspection_id')->toArray(),
        ]);

        // Séparer en deux catégories
        $inspections_to_complete = collect();
        $blank_inspections = collect();

        foreach ($allUserInspections as $userInspection) {
            $inspection = $userInspection->inspection;
            if (!$inspection) {
                \Log::warning('UserInspection without inspection', ['user_inspection_id' => $userInspection->id]);
                continue;
            }

            \Log::info('Processing UserInspection', [
                'user_inspection_id' => $userInspection->id,
                'inspection_id' => $inspection->id,
                'status' => $userInspection->status,
            ]);

            // Si l'inspection est complétée, elle va dans "à compléter"
            if ($userInspection->status == 'Completed') {
                $inspections_to_complete->push($userInspection);
                continue;
            }

            // Vérifier si l'inspection est "In Progress" - seulement dans ce cas elle va dans "à compléter"
            // Les inspections avec status "Assigned" vont dans "vierges", même si elles ont des détails avec is_conform = 1 par défaut
            if ($userInspection->status == 'In Progress') {
                $inspections_to_complete->push($userInspection);
                \Log::info('Added to inspections_to_complete (In Progress)', ['inspection_id' => $inspection->id]);
            } else {
                // Toutes les autres inspections non complétées vont dans "vierges"
                $blank_inspections->push($userInspection);
                \Log::info('Added to blank_inspections', ['inspection_id' => $inspection->id, 'status' => $userInspection->status]);
            }
        }

        \Log::info('Final counts', [
            'inspections_to_complete' => $inspections_to_complete->count(),
            'blank_inspections' => $blank_inspections->count(),
        ]);

        return view('inspection.user-inspections.index', compact('inspections_to_complete', 'blank_inspections'));
    }

    /**
     * Mark inspection as completed or uncompleted
     */
    public function completeInspection(Request $request, $locale, Inspection $inspection)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => __('inspection.user_not_authenticated')
            ], 401);
        }

        $completed = $request->input('completed', false);
        
        // Trouver l'inspection de l'utilisateur
        $userInspection = \App\Models\UserInspection::where('user_id', $user->id)
            ->where('inspection_id', $inspection->id)
            ->first();

        if (!$userInspection) {
            return response()->json([
                'success' => false,
                'message' => __('inspection.inspection_not_assigned')
            ], 404);
        }

        // Charger les relations de l'inspection pour vérifier les modifications
        $inspection->load([
            'levels.locations.components.details'
        ]);

        // Mettre à jour le status
        if ($completed) {
            $userInspection->status = 'Completed';
            $userInspection->save();
            
            // Créer une nouvelle inspection vierge uniquement lorsque le checkbox est coché
            $this->createNewBlankInspection($user, $inspection, $userInspection);
            
            $message = __('inspection.inspection_marked_completed');
        } else {
            // Si on décoche, remettre à "Assigned" ou "In Progress" selon le contexte
            // On vérifie s'il y a des modifications (is_conform != 1 pour au moins un détail)
            $hasModifications = false;
            foreach ($inspection->levels as $level) {
                foreach ($level->locations as $location) {
                    foreach ($location->components as $component) {
                        foreach ($component->details as $detail) {
                            if ($detail->is_conform !== 1) {
                                $hasModifications = true;
                                break 4;
                            }
                        }
                    }
                }
            }
            
            $userInspection->status = $hasModifications ? 'In Progress' : 'Assigned';
            $userInspection->save();
            $message = __('inspection.inspection_marked_uncompleted');
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'status' => $userInspection->status
        ]);
    }

    /**
     * Afficher les détails d'une inspection complétée en mode visionnage
     */
    public function viewCompletedInspection($locale, $userInspectionId)
    {
        $user = auth()->user();
        if (!$user) {
            abort(401);
        }

        // Récupérer l'inspection de l'utilisateur
        $userInspection = \App\Models\UserInspection::where('user_id', $user->id)
            ->where('id', $userInspectionId)
            ->where('status', 'Completed')
            ->with(['inspection' => function($query) {
                $query->with([
                    'levels.locations.components.details.nonConformity.responsible',
                    'levels.locations.components.details.nonConformity.resolvedBy'
                ]);
            }])
            ->firstOrFail();

        $inspection = $userInspection->inspection;

        // Charger toutes les données hiérarchiques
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
            },
            'levels.locations.components.details.nonConformity' => function($query) {
                $query->with(['responsible', 'resolvedBy']);
            }
        ]);

        // Compter le total de détails
        $totalDetails = 0;
        foreach ($inspection->levels as $level) {
            foreach ($level->locations as $location) {
                foreach ($location->components as $component) {
                    $detailCount = $component->details->count();
                    if($detailCount > 0) {
                        $totalDetails += $detailCount;
                    } else {
                        $totalDetails += 1;
                    }
                }
                if($location->components->count() == 0) {
                    $totalDetails += 1;
                }
            }
            if($level->locations->count() == 0) {
                $totalDetails += 1;
            }
        }

        return view('inspection.user-inspections.view-completed', compact('inspection', 'userInspection', 'totalDetails'));
    }

    /**
     * Créer une nouvelle inspection vierge après complétion
     */
    private function createNewBlankInspection($user, $inspection, $completedUserInspection)
    {
        try {
            // Récupérer tous les détails de l'inspection
            $allDetails = \App\Models\InspectionDetail::whereHas('component.location.level', function($query) use ($inspection) {
                $query->where('inspection_id', $inspection->id);
            })->get();

            // Si aucun détail n'existe, ne pas créer de copie
            if ($allDetails->isEmpty()) {
                return;
            }

            // Récupérer le company_id
            $companyId = isset($this->company) && $this->company ? $this->company->id : $user->company_id;

            // Créer une nouvelle UserInspection vierge
            $newUserInspection = new \App\Models\UserInspection();
            $newUserInspection->user_id = $user->id;
            $newUserInspection->inspection_id = $inspection->id;
            $newUserInspection->assigned_date = now();
            $newUserInspection->status = 'Assigned';
            $newUserInspection->company_id = $companyId;
            $newUserInspection->save();

            \Log::info('New blank user inspection created after checkbox completion', [
                'user_inspection_id' => $newUserInspection->id,
                'user_id' => $user->id,
                'inspection_id' => $inspection->id,
                'completed_user_inspection_id' => $completedUserInspection->id
            ]);

            // Réinitialiser tous les détails pour la nouvelle version (par défaut à 1 = conforme)
            foreach ($allDetails as $detail) {
                $detail->is_conform = 1;
                $detail->save();
            }

            \Log::info('All inspection details reset for new blank version', [
                'inspection_id' => $inspection->id,
                'details_count' => $allDetails->count()
            ]);
        } catch (\Exception $e) {
            \Log::error('Error creating new blank inspection', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            // Ne pas faire échouer la requête si cette création échoue
        }
    }
}
