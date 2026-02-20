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
use App\Models\UserInspectionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class InspectionDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation, InspectionComponent $inspectionComponent)
    {
        $inspectionDetails = $inspectionComponent->details()->ordered()->paginate(env('PAGINATION_DEFAULT_LIMIT', 15));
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
            $inspectionDetail->position = InspectionDetail::getNextPosition($inspectionComponent->id);
            $inspectionDetail->save();
            
            // Créer des UserInspectionDetail pour toutes les UserInspection existantes de cette inspection
            $userInspections = UserInspection::where('inspection_id', $inspection->id)->get();
            foreach ($userInspections as $userInspection) {
                UserInspectionDetail::create([
                    'user_inspection_id' => $userInspection->id,
                    'inspection_detail_id' => $inspectionDetail->id,
                    'is_conform' => 1, // Par défaut conforme
                ]);
            }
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
     * Update the is_conform status via AJAX
     */
    public function updateConformStatus(Request $request, $locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation, InspectionComponent $inspectionComponent, InspectionDetail $inspectionDetail)
    {
        try {
            // Convertir la chaîne "null" en null réel
            $isConform = $request->input('is_conform');
            
            if ($isConform === 'null' || $isConform === null || $isConform === '') {
                $inspectionDetail->is_conform = null;
            } else {
                $inspectionDetail->is_conform = (int) $isConform;
            }
            
            $inspectionDetail->save();

            return response()->json([
                'success' => true,
                'message' => __('inspection.detail_update_success'),
                'is_conform' => $inspectionDetail->is_conform
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('inspection.error_updating'),
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the is_conform status via AJAX - Route simplifiée
     */
    public function updateConformStatusSimple(Request $request, $locale, $id)
    {
        try {
            // Valider la requête (accepter string ou integer)
            $request->validate([
                'is_conform' => 'nullable'
            ]);
            
            \Log::info('Update conform status request', [
                'id' => $id,
                'is_conform' => $request->input('is_conform'),
                'locale' => $locale
            ]);
            
            // Récupérer le détail d'inspection
            $inspectionDetail = InspectionDetail::with(['component.location.level'])->findOrFail($id);
            
            // Récupérer la UserInspection actuelle (non complétée) pour cet utilisateur et cette inspection
            $user = auth()->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur non authentifié',
                ], 401);
            }
            
            $inspectionId = $inspectionDetail->component->location->level->inspection_id ?? null;
            if (!$inspectionId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Inspection introuvable',
                ], 404);
            }
            
            $companyId = isset($this->company) && $this->company ? $this->company->id : $user->company_id;
            $userInspection = UserInspection::where('user_id', $user->id)
                ->where('inspection_id', $inspectionId)
                ->where('status', '!=', 'Completed')
                ->where('company_id', $companyId)
                ->first();
            
            if (!$userInspection) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune inspection active trouvée pour cet utilisateur',
                ], 404);
            }
            
            // Convertir la valeur en boolean ou null
            $isConform = $request->input('is_conform');
            
            // Convertir en entier : 1 ou "1" ou true => 1, 0 ou "0" ou false => 0, sinon null
            if ($isConform === 'null' || $isConform === null || $isConform === '' || $isConform === false) {
                $valueToSave = null;
            } else {
                // Convertir en entier : 1/true/"1" => 1, 0/false/"0" => 0
                $valueToSave = (int) ((bool) $isConform);
            }
            
            // Créer ou mettre à jour le UserInspectionDetail
            $userInspectionDetail = UserInspectionDetail::updateOrCreate(
                [
                    'user_inspection_id' => $userInspection->id,
                    'inspection_detail_id' => $id,
                ],
                [
                    'is_conform' => $valueToSave,
                ]
            );
            
            \Log::info('Update conform status success', [
                'user_inspection_detail_id' => $userInspectionDetail->id,
                'user_inspection_id' => $userInspection->id,
                'inspection_detail_id' => $id,
                'is_conform' => $userInspectionDetail->is_conform
            ]);

            return response()->json([
                'success' => true,
                'message' => __('inspection.detail_update_success'),
                'is_conform' => $userInspectionDetail->is_conform
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            \Log::error('Inspection detail not found', ['id' => $id]);
            return response()->json([
                'success' => false,
                'message' => __('inspection.error_updating'),
                'error' => 'Detail not found'
            ], 404);
        } catch (\Exception $e) {
            \Log::error('Error updating inspection detail', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => __('inspection.error_updating'),
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Vérifier si l'inspection est complétée et créer une nouvelle version vierge si nécessaire
     */
    private function checkAndCreateNewInspectionVersion(InspectionDetail $inspectionDetail)
    {
        try {
            // Récupérer l'inspection depuis le détail (via component -> location -> level -> inspection)
            $component = $inspectionDetail->component;
            if (!$component) {
                return;
            }

            $location = $component->location;
            if (!$location) {
                return;
            }

            $level = $location->level;
            if (!$level) {
                return;
            }

            $inspection = $level->inspection;
            if (!$inspection) {
                return;
            }

            // Récupérer tous les détails de l'inspection
            $allDetails = InspectionDetail::whereHas('component.location.level', function($query) use ($inspection) {
                $query->where('inspection_id', $inspection->id);
            })->get();

            // Si aucun détail n'existe, ne pas considérer comme complétée
            if ($allDetails->isEmpty()) {
                return;
            }

            // Vérifier si tous les détails ont un is_conform défini (non null)
            $allCompleted = true;
            foreach ($allDetails as $detail) {
                if ($detail->is_conform === null) {
                    $allCompleted = false;
                    break;
                }
            }

            // Si tous les détails sont complétés
            if ($allCompleted) {
                $user = auth()->user();
                if (!$user) {
                    return;
                }

                // Trouver le UserInspection actif (non complété) pour cet utilisateur et cette inspection
                $companyId = isset($this->company) && $this->company ? $this->company->id : $user->company_id;
                $userInspection = UserInspection::where('user_id', $user->id)
                    ->where('inspection_id', $inspection->id)
                    ->where('status', '!=', 'Completed')
                    ->where('company_id', $companyId)
                    ->first();

                if ($userInspection) {
                    // Marquer l'inspection actuelle comme complétée
                    $userInspection->status = 'Completed';
                    $userInspection->save();

                    \Log::info('User inspection marked as completed', [
                        'user_inspection_id' => $userInspection->id,
                        'user_id' => $user->id,
                        'inspection_id' => $inspection->id
                    ]);

                    // Créer une nouvelle UserInspection vierge
                    $newUserInspection = new UserInspection();
                    $newUserInspection->user_id = $user->id;
                    $newUserInspection->inspection_id = $inspection->id;
                    $newUserInspection->assigned_date = now();
                    $newUserInspection->status = 'Assigned';
                    $newUserInspection->company_id = $companyId;
                    $newUserInspection->save();

                    \Log::info('New blank user inspection created', [
                        'user_inspection_id' => $newUserInspection->id,
                        'user_id' => $user->id,
                        'inspection_id' => $inspection->id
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

                    // Réinitialiser tous les détails pour la nouvelle version (par défaut à 1 = conforme)
                    foreach ($allDetails as $detail) {
                        $detail->is_conform = 1;
                        $detail->save();
                    }

                    \Log::info('All inspection details reset for new version', [
                        'inspection_id' => $inspection->id,
                        'details_count' => $allDetails->count()
                    ]);
                }
            }
        } catch (\Exception $e) {
            \Log::error('Error checking and creating new inspection version', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            // Ne pas faire échouer la requête si cette vérification échoue
        }
    }

    /**
     * Update the order of inspection details via drag & drop
     */
    public function updateOrder(Request $request, $locale, Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation, InspectionComponent $inspectionComponent)
    {
        $validatedData = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'required|exists:inspection_details,id',
        ]);

        try {
            foreach ($validatedData['ids'] as $index => $detailId) {
                InspectionDetail::where('id', $detailId)
                    ->where('component_id', $inspectionComponent->id)
                    ->update(['position' => $index + 1]);
            }

            return response()->json([
                'success' => true,
                'message' => __('inspection.details_reordered_success')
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
     * Remove the specified resource from storage.
     */
    public function destroy($locale, \App\Models\Inspection $inspection, InspectionLevel $inspectionLevel, InspectionLocation $inspectionLocation, InspectionComponent $inspectionComponent, InspectionDetail $inspectionDetail)
    {
        $inspectionDetail->delete();

        return redirect()->route('inspection-components.show', [$locale, $inspection, $inspectionLevel, $inspectionLocation, $inspectionComponent])->with('success', __('inspection.detail_delete_success'));
    }
}
