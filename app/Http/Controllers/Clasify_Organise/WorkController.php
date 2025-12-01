<?php

namespace App\Http\Controllers\Clasify_Organise;

use App\Http\Controllers\Controller;
use App\Models\Work;
use Illuminate\Http\Request;

class WorkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $works = Work::where('company_id', auth()->user()->company_id)->get();
        return view('management.clasify_and_organise.work', compact('works'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($locale)
    {
        //
        return view('work.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store($locale, Request $request)
    {
        // 1. Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'company_id' => 'nullable|integer',
            'is_auto_evaluation' => 'nullable|integer',
        ]);

        $name = $request->input('name');
        $companyId = auth()->user()->company_id;

        // 2. Vérifier si l'enregistrement Work existe déjà pour cette compagnie
        $work = Work::where('name', $name)
            ->where('company_id', $companyId)
            ->first();

        if ($work) {
            // L'enregistrement existe déjà. Retourner un message clair et l'objet existant.
            $message = "Le travail/poste **$name** existe déjà pour votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX
                return response()->json([
                    'message' => $message,
                    'work' => $work, // Retourne l'objet existant
                    'status' => 'exists'
                ], 200);
            }

            // Pour une redirection
            return redirect()->route('work.index', $locale)->with('error', $message);
        }

        // 3. Création du nouvel enregistrement Work
        $newWork = new Work();
        $newWork->name = $name;
        // Ajout du champ is_auto_evaluation
        $newWork->is_auto_evaluation = $request->input('is_auto_evaluation', 0); // Utiliser une valeur par défaut si non fourni
        $newWork->company_id = $companyId;
        $newWork->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Travail/Poste créé avec succès.',
                'work' => $newWork,
                'status' => 'created'
            ], 201); // 201 Created
        }

        // Correction du message de succès
        return redirect()->route('work.index', $locale)->with('success', 'Travail/Poste créé avec succès.');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, string $id)
    {
        // Votre logique ici

        $work = Work::findOrFail($id);
        return view('management.clasify_and_organise.work', compact('work'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($locale, Request $request, string $id)
    {
        // 1. Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'company_id' => 'nullable|integer',
            'is_auto_evaluation' => 'nullable|integer',
        ]);

        // Récupérer l'enregistrement Work à mettre à jour
        $work = Work::findOrFail($id);
        $newName = $request->input('name');
        $companyId = auth()->user()->company_id;

        // 2. Vérifier si un autre enregistrement Work existe déjà avec ce nom
        $existingWork = Work::where('name', $newName)
            ->where('company_id', $companyId)
            // *** Exclure l'enregistrement que nous mettons à jour ***
            ->where('id', '!=', $id)
            ->first();

        if ($existingWork) {
            // Un doublon a été trouvé
            $message = "Le nom du travail/poste **$newName** est déjà utilisé par un autre enregistrement au sein de votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX, retourner un conflit (409)
                return response()->json([
                    'message' => $message,
                    'work' => $work, // L'objet initial non modifié
                    'status' => 'conflict'
                ], 409);
            }

            // Pour une redirection
            return redirect()->route('work.index', $locale)->with('error', $message);
        }

        // 3. Mise à jour de l'enregistrement
        // Si la vérification passe, on met à jour les champs
        $work->name = $newName;
        // Ajout de la mise à jour pour is_auto_evaluation
        $work->is_auto_evaluation = $request->input('is_auto_evaluation', $work->is_auto_evaluation);
        $work->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Travail/Poste mis à jour avec succès.',
                'work' => $work,
                'status' => 'updated'
            ], 200); // 200 OK
        }

        return redirect()->route('work.index', $locale)->with('success', 'Travail/Poste mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, string $id)
    {
        $work = Work::findOrFail($id);
        $work->delete();

        return redirect()->route('work.index', $locale)->with('success', 'Company deleted successfully.');
    }
}
