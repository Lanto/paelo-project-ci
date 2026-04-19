<?php

namespace App\Http\Controllers\Inspection;

use App\Http\Controllers\Controller;
use App\Models\InspectionDetail;
use App\Models\InspectionNonConformity;
use App\Models\User;
use App\Models\UserInspection;
use App\Models\UserInspectionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class InspectionNonConformityController extends Controller
{
    /**
     * Show the form for creating/editing a non-conformity
     */
    public function showForm($locale, $detailId)
    {
        try {
            $detail = InspectionDetail::with(['component.location.level'])->findOrFail($detailId);
            
            // Récupérer les informations hiérarchiques
            $levelName = '';
            $locationName = '';
            $componentName = '';
            
            if ($detail->component) {
                $componentName = $detail->component->component_name ?? '';
                
                if ($detail->component->location) {
                    $locationName = $detail->component->location->location_name ?? '';
                    
                    if ($detail->component->location->level) {
                        $levelName = $detail->component->location->level->level_name ?? '';
                    }
                }
            }
            
            // Récupérer la UserInspection actuelle (non complétée) pour cet utilisateur et cette inspection
            $user = auth()->user();
            $userInspection = null;
            if ($user && $detail->component && $detail->component->location && $detail->component->location->level) {
                $inspectionId = $detail->component->location->level->inspection_id;
                $companyId = $this->company->id ?? $user->company_id;
                $userInspection = UserInspection::where('user_id', $user->id)
                    ->where('inspection_id', $inspectionId)
                    ->where('status', '!=', 'Completed')
                    ->where('status', '!=', 'Closed')
                    ->where('company_id', $companyId)
                    ->first();
            }
            
            // Récupérer la non-conformité existante si elle existe pour cette UserInspection
            $nonConformity = null;
            if ($userInspection) {
                $nonConformity = InspectionNonConformity::where('inspection_detail_id', $detailId)
                    ->where('user_inspection_id', $userInspection->id)
                    ->first();
            } else {
                // Fallback pour compatibilité avec les anciennes données (sans user_inspection_id)
                $nonConformity = InspectionNonConformity::where('inspection_detail_id', $detailId)
                    ->whereNull('user_inspection_id')
                    ->first();
            }
            
            // Formater les dates pour les champs input type="date" (format YYYY-MM-DD)
            if ($nonConformity) {
                $nonConformityArray = $nonConformity->toArray();
                // Formater les dates au format YYYY-MM-DD pour les inputs HTML
                if ($nonConformity->observation_date) {
                    $nonConformityArray['observation_date'] = $nonConformity->observation_date->format('Y-m-d');
                }
                if ($nonConformity->deadline_date) {
                    $nonConformityArray['deadline_date'] = $nonConformity->deadline_date->format('Y-m-d');
                }
                if ($nonConformity->resolution_date) {
                    $nonConformityArray['resolution_date'] = $nonConformity->resolution_date->format('Y-m-d');
                }
            } else {
                $nonConformityArray = null;
            }
            
            // Récupérer la liste des utilisateurs pour le dropdown responsable
            $companyId = $this->company->id ?? (auth()->check() ? auth()->user()->company_id : 1);
            $users = User::where('company_id', $companyId)
                ->orderBy('fname')
                ->orderBy('lname')
                ->get(['id', 'fname', 'lname']);
            
            return response()->json([
                'success' => true,
                'detail' => [
                    'id' => $detail->id,
                    'details_name' => $detail->details_name,
                ],
                'nonConformity' => $nonConformityArray,
                'levelName' => $levelName,
                'locationName' => $locationName,
                'componentName' => $componentName,
                'detailName' => $detail->details_name,
                'users' => $users,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error loading non-conformity form: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error loading form: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store or update a non-conformity
     */
    public function store(Request $request, $locale, $detailId)
    {
        try {
            \Log::info('Non-conformity store request', [
                'detailId' => $detailId,
                'all_data' => $request->all(),
                'observation_date' => $request->observation_date,
                'deadline_date' => $request->deadline_date,
                'observation_date_filled' => $request->filled('observation_date'),
                'deadline_date_filled' => $request->filled('deadline_date'),
                'files' => $request->hasFile('non_conform_image') || $request->hasFile('resolved_image')
            ]);
            
            $request->validate([
                'description' => 'nullable|string',
                'observation_date' => 'nullable|date',
                'deadline_date' => 'nullable|date',
                'responsible_id' => 'nullable|exists:users,id',
                'non_conform_image' => 'nullable|image|max:5120',
                'resolved_image' => 'nullable|image|max:5120',
                'resolved_by_id' => 'nullable|exists:users,id',
                'resolution_date' => 'nullable|date',
                'resolved' => 'nullable|boolean',
                'resolution_comments' => 'nullable|string',
            ]);

        $detail = InspectionDetail::with(['component.location.level'])->findOrFail($detailId);
        
        // Récupérer les informations hiérarchiques
        $levelName = $detail->component->location->level->level_name ?? '';
        $locationName = $detail->component->location->location_name ?? '';
        $componentName = $detail->component->component_name ?? '';
        
        // Récupérer la UserInspection actuelle (non complétée) pour cet utilisateur et cette inspection
        $user = auth()->user();
        $userInspection = null;
        if ($user && $detail->component && $detail->component->location && $detail->component->location->level) {
            $inspectionId = $detail->component->location->level->inspection_id;
            $companyId = $this->company->id ?? $user->company_id;
            $userInspection = UserInspection::where('user_id', $user->id)
                ->where('inspection_id', $inspectionId)
                ->where('status', '!=', 'Completed')
                ->where('status', '!=', 'Closed')
                ->where('company_id', $companyId)
                ->first();
        }
        
        if (!$userInspection) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune inspection active trouvée pour cet utilisateur',
            ], 400);
        }
        
        // Récupérer ou créer la non-conformité pour cette UserInspection
        $nonConformity = InspectionNonConformity::firstOrNew([
            'inspection_detail_id' => $detailId,
            'user_inspection_id' => $userInspection->id
        ]);
        
        // Convertir les chaînes vides en null pour les champs nullable
        $nonConformity->description = $request->filled('description') ? $request->description : null;
        // Pour les dates, vérifier si la valeur existe et n'est pas vide
        $nonConformity->observation_date = !empty($request->observation_date) ? $request->observation_date : null;
        $nonConformity->deadline_date = !empty($request->deadline_date) ? $request->deadline_date : null;
        $nonConformity->responsible_id = $request->filled('responsible_id') ? $request->responsible_id : null;
        $nonConformity->level_name = $levelName;
        $nonConformity->location_name = $locationName;
        $nonConformity->component_name = $componentName;
        $nonConformity->detail_name = $detail->details_name ?? '';
        $nonConformity->resolved_by_id = $request->filled('resolved_by_id') ? $request->resolved_by_id : null;
        $nonConformity->resolution_date = $request->filled('resolution_date') ? $request->resolution_date : null;
        // Convertir en booléen : '1', '0', true, false, ou null => booléen
        $resolved = $request->resolved;
        if ($resolved === '1' || $resolved === 1 || $resolved === true || $resolved === 'true') {
            $nonConformity->resolved = true;
        } else {
            $nonConformity->resolved = false;
        }
        $nonConformity->resolution_comments = $request->filled('resolution_comments') ? $request->resolution_comments : null;

        // Gérer l'upload de l'image non-conforme
        if ($request->hasFile('non_conform_image')) {
            // Supprimer l'ancienne image si elle existe
            if ($nonConformity->non_conform_image) {
                Storage::disk('public')->delete($nonConformity->non_conform_image);
            }
            $nonConformity->non_conform_image = $request->file('non_conform_image')->store('inspection-non-conformities', 'public');
        }
        
        // Gérer l'upload de l'image résolue
        if ($request->hasFile('resolved_image')) {
            // Supprimer l'ancienne image si elle existe
            if ($nonConformity->resolved_image) {
                Storage::disk('public')->delete($nonConformity->resolved_image);
            }
            $nonConformity->resolved_image = $request->file('resolved_image')->store('inspection-non-conformities', 'public');
        }
        
        $nonConformity->save();
        
        \Log::info('Non-conformity saved', [
            'id' => $nonConformity->id,
            'observation_date' => $nonConformity->observation_date,
            'deadline_date' => $nonConformity->deadline_date,
            'observation_date_raw' => $nonConformity->getRawOriginal('observation_date'),
            'deadline_date_raw' => $nonConformity->getRawOriginal('deadline_date'),
            'resolved' => $nonConformity->resolved,
            'data' => $nonConformity->toArray()
        ]);
        
        // Récupérer la UserInspection depuis la non-conformité
        $userInspection = $nonConformity->userInspection;
        
        if (!$userInspection) {
            return response()->json([
                'success' => false,
                'message' => 'UserInspection introuvable',
            ], 404);
        }
        
        // Si le problème est résolu (checkbox "Resolved" cochée), mettre à jour is_conform à 1 (conforme)
        // Sinon, mettre is_conform à 0 (non-conforme) car on vient de créer/modifier une non-conformité
        $isConformValue = $nonConformity->resolved ? 1 : 0;
        
        // Créer ou mettre à jour le UserInspectionDetail
        $userInspectionDetail = UserInspectionDetail::updateOrCreate(
            [
                'user_inspection_id' => $userInspection->id,
                'inspection_detail_id' => $detail->id,
            ],
            [
                'is_conform' => $isConformValue,
            ]
        );
        
        \Log::info('User inspection detail updated', [
            'user_inspection_detail_id' => $userInspectionDetail->id,
            'user_inspection_id' => $userInspection->id,
            'detail_id' => $detail->id,
            'is_conform' => $userInspectionDetail->is_conform,
            'resolved' => $nonConformity->resolved
        ]);
        
        return response()->json([
            'success' => true,
            'message' => __('inspection.non_conformity_saved'),
            'nonConformity' => $nonConformity,
            'is_conform' => $userInspectionDetail->is_conform
        ]);
        } catch (\Exception $e) {
            \Log::error('Error saving non-conformity: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error saving: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
