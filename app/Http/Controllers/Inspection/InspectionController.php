<?php

namespace App\Http\Controllers\Inspection;

use App\Http\Controllers\Controller;
use App\Models\Inspection;
use App\Models\InspectionComponent;
use App\Models\InspectionDetail;
use App\Models\InspectionLevel;
use App\Models\InspectionLocation;
use App\Models\InspectionNonConformity;
use App\Models\UserInspection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InspectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($locale)
    {
        $user = auth()->user();
        $companyId = isset($this->company) && $this->company ? $this->company->id : ($user ? $user->company_id : null);

        // Filtrer les inspections par company_id
        $inspections = Inspection::where('company_id', $companyId)
            ->latest('id')
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 15));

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

        if ($validatedData) {
            $user = auth()->user();
            $companyId = isset($this->company) && $this->company ? $this->company->id : ($user ? $user->company_id : null);

            $inspection = new Inspection();
            $inspection->inspection_name = $validatedData['inspection_name'];
            $inspection->company_id = $companyId;
            $inspection->save();
        }

        return redirect()->route('inspections.index', $locale)->with('success', __('inspection.inspection_create_success'));
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, Inspection $inspection)
    {
        $inspectionLevels = $inspection->levels()->ordered()->get();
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
            'levels' => function ($query) {
                $query->orderBy('position');
            },
            'levels.locations' => function ($query) {
                $query->orderBy('position');
            },
            'levels.locations.components' => function ($query) {
                $query->orderBy('position');
            },
            'levels.locations.components.details' => function ($query) {
                $query->orderBy('position');
            }
        ]);

        // Vérifier si l'inspection est complétée pour l'utilisateur connecté
        $user = auth()->user();
        $isCompleted = false;
        $userInspection = null;
        $userInspectionDetailsMap = [];

        if ($user) {
            $companyId = isset($this->company) && $this->company ? $this->company->id : $user->company_id;

            // Récupérer la UserInspection active (non complétée) en priorité
            $userInspection = \App\Models\UserInspection::where('user_id', $user->id)
                ->where('inspection_id', $inspection->id)
                ->where('company_id', $companyId)
                ->where('status', '!=', 'Completed')
                ->with('user')
                ->orderBy('id', 'desc')
                ->first();

            // Si aucune inspection active n'existe, récupérer la dernière complétée
            if (!$userInspection) {
                $userInspection = \App\Models\UserInspection::where('user_id', $user->id)
                    ->where('inspection_id', $inspection->id)
                    ->where('company_id', $companyId)
                    ->where('status', 'Completed')
                    ->with('user')
                    ->orderBy('id', 'desc')
                    ->first();
            }

            $isCompleted = $userInspection && $userInspection->status === 'Completed';

            // Si une UserInspection existe, charger les UserInspectionDetail
            if ($userInspection) {
                $userInspectionDetails = \App\Models\UserInspectionDetail::where('user_inspection_id', $userInspection->id)
                    ->get()
                    ->keyBy('inspection_detail_id');

                $userInspectionDetailsMap = $userInspectionDetails->toArray();

                // Si l'inspection n'est pas complétée, créer les UserInspectionDetail manquants avec is_conform = 1 par défaut
                if (!$isCompleted) {
                    foreach ($inspection->levels as $level) {
                        foreach ($level->locations as $location) {
                            foreach ($location->components as $component) {
                                foreach ($component->details as $detail) {
                                    // Si le UserInspectionDetail n'existe pas encore, le créer avec is_conform = 1 par défaut
                                    if (!isset($userInspectionDetailsMap[$detail->id])) {
                                        \App\Models\UserInspectionDetail::create([
                                            'user_inspection_id' => $userInspection->id,
                                            'inspection_detail_id' => $detail->id,
                                            'is_conform' => 1,
                                        ]);
                                        // Ajouter à la map pour éviter les doublons
                                        $userInspectionDetailsMap[$detail->id] = [
                                            'id' => null,
                                            'user_inspection_id' => $userInspection->id,
                                            'inspection_detail_id' => $detail->id,
                                            'is_conform' => 1,
                                        ];
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        // Compter le total : détails + locations sans détails + components sans détails + levels sans locations
        $totalDetails = 0;
        foreach ($inspection->levels as $level) {
            $levelHasRows = false;
            foreach ($level->locations as $location) {
                $locationHasDetails = false;
                foreach ($location->components as $component) {
                    $detailCount = $component->details->count();
                    if ($detailCount > 0) {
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
                if ($location->components->count() == 0) {
                    $totalDetails += 1;
                    $levelHasRows = true;
                }
            }
            // Si le level n'a pas de locations, le compter quand même
            if ($level->locations->count() == 0) {
                $totalDetails += 1;
            }
        }

        $companyId = isset($this->company) && $this->company ? $this->company->id : ($user ? $user->company_id : 1);
        $users = \App\Models\User::where('company_id', $companyId)
            ->orderBy('fname')->orderBy('lname')
            ->get(['id', 'fname', 'lname']);

        return view('inspection.inspections.show-all-details', compact('inspection', 'totalDetails', 'isCompleted', 'userInspection', 'userInspectionDetailsMap', 'users'));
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

        if ($validatedData) {
            $inspection->inspection_name = $validatedData['inspection_name'];
            $inspection->save();
        }

        return redirect()->route('inspections.index', app()->getLocale())->with('success', __('inspection.inspection_update_success'));
    }

    /**
     * Update the details of the specified resource.
     */
    public function updateUserInspectionDetails(Request $request, $locale, UserInspection $userInspection)
    {

        $validatedData = $request->validate([
            'employee_name' => 'required|string|max:255',
            'inspection_date' => 'required|date',
        ]);

        if ($validatedData) {
            $userInspection->employee_name = $validatedData['employee_name'];
            $userInspection->inspection_date = $validatedData['inspection_date'];
            $userInspection->save();
        }

        return redirect()->route('inspections.show-all-details', ['inspection' => $userInspection->inspection->id, 'locale' => $locale])->with('success', __('inspection.inspection_details_updated_success'));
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
    public function userInspections(Request $request, $locale)
    {
        $user = auth()->user();

        // Récupérer toutes les inspections de l'utilisateur (y compris les complétées)
        // Ne pas filtrer par company_id pour afficher toutes les inspections assignées
        $allUserInspections = \App\Models\UserInspection::where('user_id', $user->id)
            ->where(function ($query) {
                $query->whereNotNull('expiration_date')
                    ->orWhere('expiration_date', '>=', now()->toDateString());
            })
            ->with(['inspection' => function ($query) {
                $query->with(['levels.locations.components.details']);
            }])
            ->orderBy('assigned_date', 'desc')
            ->get();

        // Séparer en deux catégories
        $inspections_to_complete = collect();
        $blank_inspections = collect();

        foreach ($allUserInspections as $userInspection) {
            $inspection = $userInspection->inspection;
            if (!$inspection) {
                continue;
            }

            // Si l'inspection est complétée, elle va dans "à compléter"
            if ($userInspection->status == 'Completed' || $userInspection->status == 'Closed') {
                $inspections_to_complete->push($userInspection);
                continue;
            }

            // Vérifier si l'inspection est "In Progress" - seulement dans ce cas elle va dans "à compléter"
            // Les inspections avec status "Assigned" vont dans "vierges", même si elles ont des détails avec is_conform = 1 par défaut
            if ($userInspection->status == 'In Progress') {
                $inspections_to_complete->push($userInspection);
            } else {
                // Toutes les autres inspections non complétées vont dans "vierges"
                $blank_inspections->push($userInspection);
            }
        }


        // Les années disponibles commencent à 2026 jusqu'à l'année courante
        $currentYear = now()->year;
        $availableYears = collect(range(2026, $currentYear))->sortDesc()->values();

        $filterYear   = $request->filled('year')   ? (int) $request->year   : null;
        $filterMonth  = $request->filled('month')  ? (int) $request->month  : null;
        $filterStatus = $request->filled('status') ? $request->status       : null;

        if ($filterYear || $filterMonth) {
            $inspections_to_complete = $inspections_to_complete->filter(function ($ui) use ($filterYear, $filterMonth) {
                $date = $ui->assigned_date ?? $ui->created_at;
                if (!$date) {
                    return false;
                }
                if ($filterYear  && $date->year  !== $filterYear)  return false;
                if ($filterMonth && $date->month !== $filterMonth) return false;
                return true;
            });
        }

        if ($filterStatus) {
            $inspections_to_complete = $inspections_to_complete->filter(
                fn($ui) => strtolower($ui->status) === strtolower($filterStatus)
            );
        }

        return view('inspection.user-inspections.index', compact(
            'inspections_to_complete',
            'blank_inspections',
            'filterYear',
            'filterMonth',
            'filterStatus',
            'availableYears',
        ));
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

        // Convertir en booléen strict
        $completed = filter_var($request->input('completed', false), FILTER_VALIDATE_BOOLEAN);

        // Récupérer le company_id
        $companyId = isset($this->company) && $this->company ? $this->company->id : $user->company_id;

        // Trouver l'inspection de l'utilisateur (priorité aux non complétées)
        $userInspection = \App\Models\UserInspection::where('user_id', $user->id)
            ->where('inspection_id', $inspection->id)
            ->where('company_id', $companyId)
            ->where('status', '!=', 'Completed')
            ->orderBy('id', 'desc')
            ->first();

        // Si aucune inspection active n'existe, récupérer la dernière complétée
        if (!$userInspection) {
            $userInspection = \App\Models\UserInspection::where('user_id', $user->id)
                ->where('inspection_id', $inspection->id)
                ->where('company_id', $companyId)
                ->where('status', 'Completed')
                ->orderBy('id', 'desc')
                ->first();
        }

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

        // Initialiser le message
        $message = '';

        // Mettre à jour le status
        if ($completed === true) {
            $userInspection->status = 'Completed';
            $userInspection->save();

            // Créer une nouvelle inspection vierge uniquement lorsque le checkbox est coché
            $this->createNewBlankInspection($user, $inspection, $userInspection);

            $message = __('inspection.inspection_marked_completed');
        } else {
            // Si on décoche, remettre à "Assigned" ou "In Progress" selon le contexte
            // On vérifie s'il y a des modifications (is_conform != 1 pour au moins un détail)
            $hasModifications = false;

            // Charger les UserInspectionDetail pour cette UserInspection
            $userInspectionDetails = \App\Models\UserInspectionDetail::where('user_inspection_id', $userInspection->id)
                ->get()
                ->keyBy('inspection_detail_id');

            foreach ($inspection->levels as $level) {
                foreach ($level->locations as $location) {
                    foreach ($location->components as $component) {
                        foreach ($component->details as $detail) {
                            $userInspectionDetail = $userInspectionDetails->get($detail->id);
                            $isConform = $userInspectionDetail ? ($userInspectionDetail->is_conform ?? 1) : 1;

                            if ($isConform !== 1) {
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
            ->with('user')
            ->firstOrFail();

        $inspection = $userInspection->inspection;

        // Charger toutes les données hiérarchiques
        $inspection->load([
            'levels' => function ($query) {
                $query->orderBy('position');
            },
            'levels.locations' => function ($query) {
                $query->orderBy('position');
            },
            'levels.locations.components' => function ($query) {
                $query->orderBy('position');
            },
            'levels.locations.components.details' => function ($query) {
                $query->orderBy('position');
            },
            'levels.locations.components.details.nonConformity' => function ($query) use ($userInspection) {
                $query->where('user_inspection_id', $userInspection->id)
                    ->with(['responsible', 'resolvedBy']);
            }
        ]);

        // Charger les UserInspectionDetail pour cette UserInspection
        $userInspectionDetails = \App\Models\UserInspectionDetail::where('user_inspection_id', $userInspection->id)
            ->get()
            ->keyBy('inspection_detail_id');

        $userInspectionDetailsMap = [];
        foreach ($userInspectionDetails as $detailId => $userInspectionDetail) {
            $userInspectionDetailsMap[$detailId] = $userInspectionDetail->is_conform ?? 1;
        }

        // Compter le total de détails
        $totalDetails = 0;
        foreach ($inspection->levels as $level) {
            foreach ($level->locations as $location) {
                foreach ($location->components as $component) {
                    $detailCount = $component->details->count();
                    if ($detailCount > 0) {
                        $totalDetails += $detailCount;
                    } else {
                        $totalDetails += 1;
                    }
                }
                if ($location->components->count() == 0) {
                    $totalDetails += 1;
                }
            }
            if ($level->locations->count() == 0) {
                $totalDetails += 1;
            }
        }

        return view('inspection.user-inspections.view-completed', compact('inspection', 'userInspection', 'totalDetails', 'userInspectionDetailsMap'));
    }

    /**
     * Créer une nouvelle inspection vierge après complétion
     */
    private function createNewBlankInspection($user, $inspection, $completedUserInspection)
    {
        try {
            // Récupérer tous les détails de l'inspection
            $allDetails = \App\Models\InspectionDetail::whereHas('component.location.level', function ($query) use ($inspection) {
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

            // Créer de nouveaux formulaires de non-conformité vierges pour chaque détail
            // Les anciens formulaires restent liés à l'ancienne UserInspection (complétée) pour l'historique
            $createdCount = 0;
            foreach ($allDetails as $detail) {
                // Vérifier si un formulaire vierge existe déjà pour cette nouvelle UserInspection
                $existingNonConformity = InspectionNonConformity::where('inspection_detail_id', $detail->id)
                    ->where('user_inspection_id', $newUserInspection->id)
                    ->first();

                // Si aucun formulaire n'existe pour cette nouvelle UserInspection, en créer un vierge
                if (!$existingNonConformity) {
                    $newNonConformity = new InspectionNonConformity();
                    $newNonConformity->inspection_detail_id = $detail->id;
                    $newNonConformity->user_inspection_id = $newUserInspection->id;
                    // Tous les autres champs restent null (vierge)
                    $newNonConformity->save();
                    $createdCount++;
                }
            }

            \Log::info('New blank non-conformity forms created for new blank version', [
                'inspection_id' => $inspection->id,
                'user_inspection_id' => $newUserInspection->id,
                'created_count' => $createdCount
            ]);

            // Créer les UserInspectionDetail pour la nouvelle version (par défaut à 1 = conforme)
            $userInspectionDetailsCount = 0;
            foreach ($allDetails as $detail) {
                // Vérifier si le UserInspectionDetail existe déjà
                $existingUserInspectionDetail = \App\Models\UserInspectionDetail::where('user_inspection_id', $newUserInspection->id)
                    ->where('inspection_detail_id', $detail->id)
                    ->first();

                // Si n'existe pas, créer avec is_conform = 1 par défaut
                if (!$existingUserInspectionDetail) {
                    \App\Models\UserInspectionDetail::create([
                        'user_inspection_id' => $newUserInspection->id,
                        'inspection_detail_id' => $detail->id,
                        'is_conform' => 1,
                    ]);
                    $userInspectionDetailsCount++;
                }
            }

            \Log::info('User inspection details created for new blank version', [
                'inspection_id' => $inspection->id,
                'user_inspection_id' => $newUserInspection->id,
                'details_count' => $allDetails->count(),
                'created_count' => $userInspectionDetailsCount
            ]);
        } catch (\Exception $e) {
            \Log::error('Error creating new blank inspection', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            // Ne pas faire échouer la requête si cette création échoue
        }
    }

    public function duplicate($locale, Inspection $inspection)
    {
        $user = auth()->user();
        $companyId = isset($this->company) && $this->company ? $this->company->id : ($user ? $user->company_id : null);

        $inspection->load([
            'levels' => fn($q) => $q->orderBy('position'),
            'levels.locations' => fn($q) => $q->orderBy('position'),
            'levels.locations.components' => fn($q) => $q->orderBy('position'),
            'levels.locations.components.details' => fn($q) => $q->orderBy('position'),
        ]);

        $newInspection = Inspection::create([
            'inspection_name' => $inspection->inspection_name . ' (copie)',
            'company_id' => $inspection->company_id ?? $companyId,
        ]);

        foreach ($inspection->levels as $level) {
            $newLevel = InspectionLevel::create([
                'level_name' => $level->level_name,
                'inspection_id' => $newInspection->id,
                'position' => $level->position,
            ]);

            foreach ($level->locations as $location) {
                $newLocation = InspectionLocation::create([
                    'location_name' => $location->location_name,
                    'level_id' => $newLevel->id,
                    'position' => $location->position,
                ]);

                foreach ($location->components as $component) {
                    $newComponent = InspectionComponent::create([
                        'component_name' => $component->component_name,
                        'location_id' => $newLocation->id,
                        'position' => $component->position,
                    ]);

                    foreach ($component->details as $detail) {
                        InspectionDetail::create([
                            'details_name' => $detail->details_name,
                            'component_id' => $newComponent->id,
                            'position' => $detail->position,
                        ]);
                    }
                }
            }
        }

        return redirect()
            ->route('inspections.edit', [$locale, 'inspection' => $newInspection->id])
            ->with('success', __('inspection.inspection_duplicated_success'));
    }

    public function userInspectionsStats($locale)
    {
        $user = auth()->user();
        $userInspections = UserInspection::where('user_id', $user->id)
            ->where('company_id', $user->company_id)
            ->with('inspection', 'user', 'nonConformities.responsible')
            ->orderBy('assigned_date', 'desc')
            ->get();

        $inspectionsStats = [
            'all' => $userInspections->count(),
            'non_conformities' => $userInspections->flatMap(fn($ui) => $ui->nonConformities)->count(),
            'pending_inspections' => $userInspections->where(function ($inspection) {
                return $inspection->resolution_date && $inspection->due_date && $inspection->resolution_date > $inspection->due_date;
            })->count(),
            'completed' => $userInspections->where('status', 'Completed')->count(),
            'assigned' => $userInspections->where('status', 'Assigned')->whereNull('deleted_at')->whereNotNull('expiration_date')->count(),
            'not_completed' => $userInspections->where(function ($inspection) {
                return strtolower($inspection->status) === 'closed';
            })->count(),
        ];

        return view('inspection.user-inspections.statistics', compact('inspectionsStats', 'userInspections'));
    }

    public function userInspectionsStatsExport($locale)
    {
        $user = auth()->user();
        $userInspections = UserInspection::where('user_id', $user->id)
            ->where('company_id', $user->company_id)
            ->with('inspection', 'user', 'nonConformities.responsible')
            ->get();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $spreadsheet->getProperties()
            ->setTitle(__('inspection.inspection_stats'))
            ->setCreator($user->fname . ' ' . $user->lname);

        // Listes des Inspections complétées
        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle(mb_substr(__('inspection.completed_inspections'), 0, 31));

        $headers1 = [
            __('inspection.inspection_name'),
            __('inspection.user_name'),
            __('inspection.employee_name'),
            __('inspection.inspection_date'),
            __('inspection.status'),
        ];

        foreach ($headers1 as $col => $label) {
            $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1) . '1';
            $sheet1->setCellValue($cell, $label);
            $sheet1->getStyle($cell)->getFont()->setBold(true);
            $sheet1->getStyle($cell)->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FF4472C4');
            $sheet1->getStyle($cell)->getFont()->getColor()->setARGB('FFFFFFFF');
        }

        $row = 2;
        foreach ($userInspections->whereIn('status', ['Completed', 'Closed'])->sortByDesc('updated_at') as $ui) {
            $sheet1->setCellValue('A' . $row, $ui->inspection?->inspection_name ?? '-');
            $sheet1->setCellValue('B' . $row, $ui->user ? $ui->user->fname . ' ' . $ui->user->lname : '-');
            $sheet1->setCellValue('C' . $row, $ui->employee_name ?? '-');
            $sheet1->setCellValue('D' . $row, $ui->inspection_date?->format('Y-m-d') ?? $ui->updated_at?->format('Y-m-d') ?? '-');
            $sheet1->setCellValue('E' . $row, $ui->status);
            $row++;
        }

        foreach (range('A', 'E') as $col) {
            $sheet1->getColumnDimension($col)->setAutoSize(true);
        }

        // Liste des Non-conformités
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle(mb_substr(__('inspection.non_conformities'), 0, 31));

        $headers2 = [
            __('inspection.inspections'),
            __('inspection.table.level_name'),
            __('inspection.table.location_name'),
            __('inspection.table.component_name'),
            __('inspection.table.details_name'),
            __('inspection.observation_date'),
            __('inspection.deadline_date'),
            __('inspection.resolution_date'),
            __('inspection.responsible'),
            __('inspection.status'),
        ];

        foreach ($headers2 as $col => $label) {
            $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1) . '1';
            $sheet2->setCellValue($cell, $label);
            $sheet2->getStyle($cell)->getFont()->setBold(true);
            $sheet2->getStyle($cell)->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FF4472C4');
            $sheet2->getStyle($cell)->getFont()->getColor()->setARGB('FFFFFFFF');
        }

        $row = 2;
        foreach ($userInspections->filter(fn($ui) => $ui->nonConformities->whereNotNull('level_name')->isNotEmpty())->sortByDesc('updated_at') as $ui) {
            $ncs = $ui->nonConformities->whereNotNull('level_name');
            foreach ($ncs as $nc) {
                $sheet2->setCellValue('A' . $row, $ui->inspection?->inspection_name ?? '-');
                $sheet2->setCellValue('B' . $row, $nc->level_name ?? '-');
                $sheet2->setCellValue('C' . $row, $nc->location_name ?? '-');
                $sheet2->setCellValue('D' . $row, $nc->component_name ?? '-');
                $sheet2->setCellValue('E' . $row, $nc->detail_name ?? '-');
                $sheet2->setCellValue('F' . $row, $nc->observation_date?->format('Y-m-d') ?? '-');
                $sheet2->setCellValue('G' . $row, $nc->deadline_date?->format('Y-m-d') ?? '-');
                $sheet2->setCellValue('H' . $row, $nc->resolution_date?->format('Y-m-d') ?? '-');
                $sheet2->setCellValue('I' . $row, $nc->responsible ? $nc->responsible->fname . ' ' . $nc->responsible->lname : '-');
                $sheet2->setCellValue('J' . $row, $nc->resolved ? __('inspection.resolved') : __('inspection.not_resolved'));
                $row++;
            }
        }

        foreach (range('A', 'J') as $col) {
            $sheet2->getColumnDimension($col)->setAutoSize(true);
        }

        $spreadsheet->setActiveSheetIndex(0);

        $filename = 'inspection_stats_' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        $writer   = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    /**
     * Retourne la liste des URLs des pages d'inspection de l'utilisateur courant.
     * Utilisé par le service worker PWA pour pré-cacher les pages offline.
     */
    public function pwaInspectionUrls($locale)
    {
        $user = auth()->user();

        $userInspections = UserInspection::where('user_id', $user->id)
            ->select('id', 'inspection_id', 'status')
            ->with(['inspection:id'])
            ->get();

        $urls = [];

        foreach ($userInspections as $ui) {
            if (!$ui->inspection) {
                continue;
            }

            // Page de complétion (show-all-details) pour les inspections non complétées
            if ($ui->status !== 'Completed') {
                $urls[] = route('inspections.show-all-details', [
                    'locale'     => $locale,
                    'inspection' => $ui->inspection_id,
                ]);
            }

            // Page de visualisation des inspections complétées
            if ($ui->status === 'Completed') {
                $urls[] = route('user-inspections.view-completed', [
                    'locale'          => $locale,
                    'userInspection'  => $ui->id,
                ]);
            }
        }

        return response()->json(['urls' => $urls]);
    }
}
