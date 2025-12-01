<?php

namespace App\Http\Controllers\Clasify_Organise;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teams = Team::where('company_id', auth()->user()->company_id)->get();
        return view('management.clasify_and_organise.team', compact('teams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($locale)
    {
        //
        return view('team.index');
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
        ]);

        $name = $request->input('name');
        $companyId = auth()->user()->company_id;

        // 2. Vérifier si l'équipe existe déjà pour cette compagnie
        $team = Team::where('name', $name)
            ->where('company_id', $companyId)
            ->first();

        if ($team) {
            // L'équipe existe déjà. Retourner un message clair et l'objet existant.
            $message = "L'équipe **$name** existe déjà pour votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX
                return response()->json([
                    'message' => $message,
                    'team' => $team, // Retourne l'objet existant
                    'status' => 'exists'
                ], 200);
            }

            // Pour une redirection
            return redirect()->route('team.index', $locale)->with('error', $message);
        }

        // 3. Création de la nouvelle équipe
        $newTeam = new Team();
        $newTeam->name = $name;
        $newTeam->company_id = $companyId;
        $newTeam->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Équipe créée avec succès.',
                'team' => $newTeam,
                'status' => 'created'
            ], 201); // 201 Created
        }

        // Correction du message de succès
        return redirect()->route('team.index', $locale)->with('success', 'Équipe créée avec succès.');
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

        $team = Team::findOrFail($id);
        return view('management.clasify_and_organise.team', compact('team'));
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
        ]);

        // Récupérer l'équipe à mettre à jour
        $team = Team::findOrFail($id);
        $newName = $request->input('name');
        $companyId = auth()->user()->company_id;

        // 2. Vérifier si une autre équipe existe déjà avec ce nom
        $existingTeam = Team::where('name', $newName)
            ->where('company_id', $companyId)
            // *** Exclure l'enregistrement que nous mettons à jour ***
            ->where('id', '!=', $id)
            ->first();

        if ($existingTeam) {
            // Un doublon a été trouvé
            $message = "Le nom **$newName** est déjà utilisé par une autre équipe au sein de votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX, retourner un conflit (409)
                return response()->json([
                    'message' => $message,
                    'team' => $team, // L'objet initial non modifié
                    'status' => 'conflict'
                ], 409);
            }

            // Pour une redirection
            return redirect()->route('team.index', $locale)->with('error', $message);
        }

        // 3. Mise à jour de l'enregistrement
        // Si la vérification passe, on met à jour le nom
        $team->name = $newName;
        $team->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Équipe mise à jour avec succès.',
                'team' => $team,
                'status' => 'updated'
            ], 200); // 200 OK
        }

        return redirect()->route('team.index', $locale)->with('success', 'Équipe mise à jour avec succès.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, string $id)
    {
        $team = Team::findOrFail($id);
        $team->delete();

        return redirect()->route('team.index', $locale)->with('success', 'Company deleted successfully.');
    }
}
