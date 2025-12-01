<?php

namespace App\Http\Controllers\Clasify_Organise;

use App\Http\Controllers\Controller;
use App\Models\Subjob;
use Illuminate\Http\Request;

class SubjobController extends Controller
{
    public function index($locale)
    {
        $subjobs = Subjob::where('company_id', auth()->user()->company_id)->get();
        return view('management.clasify_and_organise.subjobs', compact('subjobs', 'locale'));
    }

    public function store($locale, Request $request)
    {
        // 1. Validation
        $request->validate([
            'name' => 'required|string|max:255',
            // 'company_id' n'est pas nécessaire dans la validation si elle est tirée de l'utilisateur authentifié
        ]);

        $name = $request->input('name');
        $companyId = auth()->user()->company_id;

        // 2. Vérifier si le sous-emploi existe déjà pour cette compagnie
        $subjob = Subjob::where('name', $name)
            ->where('company_id', $companyId)
            ->first();

        if ($subjob) {
            // Le sous-emploi existe déjà. Retourner un message clair et l'objet existant.
            $message = "Le sous-emploi **$name** existe déjà pour votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX
                return response()->json([
                    'message' => $message,
                    'subjob' => $subjob, // Retourne l'objet existant
                    'status' => 'exists'
                ], 200);
            }

            // Pour une redirection
            return redirect()->route('subjobs.index', $locale)->with('error', $message);
        }

        // 3. Création du nouveau sous-emploi (via create pour utiliser la méthode initiale)
        $newSubjob = Subjob::create([
            'name' => $name,
            'company_id' => $companyId,
        ]);

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Sous-emploi créé avec succès.',
                'subjob' => $newSubjob,
                'status' => 'created'
            ], 201); // 201 Created
        }

        return redirect()->route('subjobs.index', $locale)->with('success', 'Sous-emploi créé avec succès.');
    }
    public function update($locale, Request $request, $id)
    {
        // 1. Validation
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $newName = $request->input('name');
        $companyId = auth()->user()->company_id;

        // Récupérer le sous-emploi à mettre à jour, en s'assurant qu'il appartient bien à la compagnie de l'utilisateur
        $subjob = Subjob::where('company_id', $companyId)->findOrFail($id);

        // 2. Vérifier si un autre sous-emploi existe déjà avec ce nom
        $existingSubjob = Subjob::where('name', $newName)
            ->where('company_id', $companyId)
            // *** Exclure l'enregistrement que nous mettons à jour ***
            ->where('id', '!=', $id)
            ->first();

        if ($existingSubjob) {
            // Un doublon a été trouvé
            $message = "Le nom **$newName** est déjà utilisé par un autre sous-emploi au sein de votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX, retourner un conflit (409)
                return response()->json([
                    'message' => $message,
                    'subjob' => $subjob, // L'objet initial non modifié
                    'status' => 'conflict'
                ], 409);
            }

            // Pour une redirection
            return redirect()->route('subjobs.index', $locale)->with('error', $message);
        }

        // 3. Mise à jour de l'enregistrement
        // Si la vérification passe, on met à jour le nom
        $subjob->update(['name' => $newName]);

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Sous-emploi mis à jour avec succès.',
                'subjob' => $subjob,
                'status' => 'updated'
            ], 200); // 200 OK
        }

        return redirect()->route('subjobs.index', $locale)->with('success', 'Sous-emploi mis à jour avec succès.');
    }

    public function destroy($locale, $id)
    {
        $subjob = Subjob::where('company_id', auth()->user()->company_id)->findOrFail($id);
        $subjob->delete();

        return redirect()->route('subjobs.index', $locale)->with('success', 'Subjob deleted successfully.');
    }
}
