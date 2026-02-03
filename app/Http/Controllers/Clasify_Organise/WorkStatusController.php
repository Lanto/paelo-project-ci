<?php

namespace App\Http\Controllers\Clasify_Organise;

use App\Http\Controllers\Controller;
use App\Models\WorkStatus;
use Illuminate\Http\Request;

class WorkStatusController extends Controller
{
    public function index($locale)
    {
        $workStatuses = WorkStatus::where('company_id', auth()->user()->company_id)->get();
        return view('management.clasify_and_organise.work_status', compact('workStatuses', 'locale'));
    }

    public function create($locale)
    {
        return view('management.clasify_and_organise.work_status_create', compact('locale'));
    }

    public function store($locale, Request $request)
    {
        // 1. Validation
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $name = $request->input('name');
        $companyId = auth()->user()->company_id;

        // 2. Vérifier si le statut de travail existe déjà pour cette compagnie
        $workStatus = WorkStatus::where('name', $name)
            ->where('company_id', $companyId)
            ->first();

        if ($workStatus) {
            // Le statut de travail existe déjà. Retourner un message clair et l'objet existant.
            $message = "Le statut de travail **$name** existe déjà pour votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX
                return response()->json([
                    'message' => $message,
                    'work_status' => $workStatus, // Retourne l'objet existant
                    'status' => 'exists'
                ], 200);
            }

            // Pour une redirection
            return redirect()->route('work-status.index', $locale)->with('error', $message);
        }

        // 3. Création du nouveau statut de travail
        $newWorkStatus = WorkStatus::create([
            'name' => $name,
            'company_id' => $companyId,
        ]);

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Statut de travail créé avec succès.',
                'work_status' => $newWorkStatus,
                'status' => 'created'
            ], 201); // 201 Created
        }

        return redirect()->route('work-status.index', $locale)->with('success', 'Statut de travail créé avec succès.');
    }

    public function edit($locale, $id)
    {
        $workStatus = WorkStatus::where('company_id', auth()->user()->company_id)->findOrFail($id);
        return view('management.clasify_and_organise.work_status_edit', compact('workStatus', 'locale'));
    }

    public function update($locale, Request $request, $id)
    {
        // 1. Validation
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $newName = $request->input('name');
        $companyId = auth()->user()->company_id;

        // Récupérer le statut de travail à mettre à jour, en s'assurant qu'il appartient bien à la compagnie de l'utilisateur
        $workStatus = WorkStatus::where('company_id', $companyId)->findOrFail($id);

        // 2. Vérifier si un autre statut de travail existe déjà avec ce nom
        $existingWorkStatus = WorkStatus::where('name', $newName)
            ->where('company_id', $companyId)
            // *** Exclure l'enregistrement que nous mettons à jour ***
            ->where('id', '!=', $id)
            ->first();

        if ($existingWorkStatus) {
            // Un doublon a été trouvé
            $message = "Le nom **$newName** est déjà utilisé par un autre statut de travail au sein de votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX, retourner un conflit (409)
                return response()->json([
                    'message' => $message,
                    'work_status' => $workStatus, // L'objet initial non modifié
                    'status' => 'conflict'
                ], 409);
            }

            // Pour une redirection
            return redirect()->route('work-status.index', $locale)->with('error', $message);
        }

        // 3. Mise à jour de l'enregistrement
        // Si la vérification passe, on met à jour le nom
        $workStatus->update(['name' => $newName]);

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Statut de travail mis à jour avec succès.',
                'work_status' => $workStatus,
                'status' => 'updated'
            ], 200); // 200 OK
        }

        return redirect()->route('work-status.index', $locale)->with('success', 'Statut de travail mis à jour avec succès.');
    }

    public function destroy($locale, $id)
    {
        $workStatus = WorkStatus::where('company_id', auth()->user()->company_id)->findOrFail($id);
        $workStatus->delete();

        return redirect()->route('work-status.index', $locale)->with('success', 'Work status deleted successfully.');
    }
}
