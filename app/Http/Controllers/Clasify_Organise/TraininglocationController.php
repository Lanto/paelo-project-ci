<?php

namespace App\Http\Controllers\Clasify_Organise;

use App\Http\Controllers\Controller;
use App\Models\TrainingLocation;
use Illuminate\Http\Request;

class TraininglocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $training_locations = TrainingLocation::where('company_id', auth()->user()->company_id)->get();
        return view('management.clasify_and_organise.traininglocation', compact('training_locations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($locale)
    {
        //
        return view('training_location.index');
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

        // 2. Vérifier si le lieu de formation existe déjà pour cette compagnie
        $trainingLocation = TrainingLocation::where('name', $name)
            ->where('company_id', $companyId)
            ->first();

        if ($trainingLocation) {
            // Le lieu de formation existe déjà. Retourner un message clair et l'objet existant.
            $message = "Le lieu de formation **$name** existe déjà pour votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX
                return response()->json([
                    'message' => $message,
                    'training_location' => $trainingLocation, // Retourne l'objet existant
                    'status' => 'exists'
                ], 200);
            }

            // Pour une redirection
            return redirect()->route('training_location.index', $locale)->with('error', $message);
        }

        // 3. Création du nouveau lieu de formation
        $newTrainingLocation = new TrainingLocation();
        $newTrainingLocation->name = $name;
        $newTrainingLocation->company_id = $companyId;
        $newTrainingLocation->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Lieu de formation créé avec succès.',
                'training_location' => $newTrainingLocation,
                'status' => 'created'
            ], 201); // 201 Created
        }

        // Correction du message de succès
        return redirect()->route('training_location.index', $locale)->with('success', 'Lieu de formation créé avec succès.');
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

        $training_location = TrainingLocation::findOrFail($id);
        return view('management.clasify_and_organise.traininglocation', compact('training_location'));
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

        // Récupérer le lieu de formation à mettre à jour
        $training_location = TrainingLocation::findOrFail($id);
        $newName = $request->input('name');
        $companyId = auth()->user()->company_id;

        // 2. Vérifier si un autre lieu de formation existe déjà avec ce nom
        $existingLocation = TrainingLocation::where('name', $newName)
            ->where('company_id', $companyId)
            // *** Exclure l'enregistrement que nous mettons à jour ***
            ->where('id', '!=', $id)
            ->first();

        if ($existingLocation) {
            // Un doublon a été trouvé
            $message = "Le nom **$newName** est déjà utilisé par un autre lieu de formation au sein de votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX, retourner un conflit (409)
                return response()->json([
                    'message' => $message,
                    'training_location' => $training_location, // L'objet initial non modifié
                    'status' => 'conflict'
                ], 409);
            }

            // Pour une redirection
            return redirect()->route('training_location.index', $locale)->with('error', $message);
        }

        // 3. Mise à jour de l'enregistrement
        // Si la vérification passe, on met à jour le nom
        $training_location->name = $newName;
        $training_location->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Lieu de formation mis à jour avec succès.',
                'training_location' => $training_location,
                'status' => 'updated'
            ], 200); // 200 OK
        }

        return redirect()->route('training_location.index', $locale)->with('success', 'Lieu de formation mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, string $id)
    {
        $training_location = TrainingLocation::findOrFail($id);
        $training_location->delete();

        return redirect()->route('training_location.index', $locale)->with('success', 'Company deleted successfully.');
    }
}
