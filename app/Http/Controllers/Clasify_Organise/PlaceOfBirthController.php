<?php

namespace App\Http\Controllers\Clasify_Organise;

use App\Http\Controllers\Controller;
use App\Models\PlaceOfBirth;
use Illuminate\Http\Request;

class PlaceOfBirthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $placeofbirths = PlaceOfBirth::where('company_id', auth()->user()->company_id)->get();
        return view('management.clasify_and_organise.placeofbirth', compact('placeofbirths'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($locale)
    {
        //
        return view('placeofbirth.index');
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

        // 2. Vérifier si le lieu de naissance existe déjà pour cette compagnie
        $placeofbirth = PlaceOfBirth::where('name', $name)
            ->where('company_id', $companyId)
            ->first();

        if ($placeofbirth) {
            // Le lieu de naissance existe déjà. Retourner un message clair et l'objet existant.
            $message = "Le lieu de naissance **$name** existe déjà pour votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX
                return response()->json([
                    'message' => $message,
                    'placeofbirth' => $placeofbirth, // Retourne l'objet existant
                    'status' => 'exists'
                ], 200);
            }

            // Pour une redirection
            return redirect()->route('placeofbirth.index', $locale)->with('error', $message);
        }

        // 3. Création du nouveau lieu de naissance
        $newPlaceOfBirth = new PlaceOfBirth();
        $newPlaceOfBirth->name = $name;
        $newPlaceOfBirth->company_id = $companyId;
        $newPlaceOfBirth->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Lieu de naissance créé avec succès.',
                'placeofbirth' => $newPlaceOfBirth,
                'status' => 'created'
            ], 201); // 201 Created
        }

        // Note: Le message de succès a été corrigé pour 'créé' au lieu de 'mis à jour'
        return redirect()->route('placeofbirth.index', $locale)->with('success', 'Lieu de naissance créé avec succès.');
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

        $placeofbirth = PlaceOfBirth::findOrFail($id);
        return view('management.clasify_and_organise.placeofbirth', compact('placeofbirth'));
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

        // Récupérer le lieu de naissance à mettre à jour
        $placeofbirth = PlaceOfBirth::findOrFail($id);
        $newName = $request->input('name');
        $companyId = auth()->user()->company_id;

        // 2. Vérifier si un autre lieu de naissance existe déjà avec ce nom
        $existingPlaceOfBirth = PlaceOfBirth::where('name', $newName)
            ->where('company_id', $companyId)
            // *** Exclure l'enregistrement que nous mettons à jour ***
            ->where('id', '!=', $id)
            ->first();

        if ($existingPlaceOfBirth) {
            // Un doublon a été trouvé
            $message = "Le nom **$newName** est déjà utilisé par un autre lieu de naissance au sein de votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX, retourner un conflit (409)
                return response()->json([
                    'message' => $message,
                    'placeofbirth' => $placeofbirth, // L'objet initial non modifié
                    'status' => 'conflict'
                ], 409);
            }

            // Pour une redirection
            return redirect()->route('placeofbirth.index', $locale)->with('error', $message);
        }

        // 3. Mise à jour de l'enregistrement
        // Si la vérification passe, on met à jour le nom
        $placeofbirth->name = $newName;
        $placeofbirth->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Lieu de naissance mis à jour avec succès.',
                'placeofbirth' => $placeofbirth,
                'status' => 'updated'
            ], 200); // 200 OK
        }

        return redirect()->route('placeofbirth.index', $locale)->with('success', 'Lieu de naissance mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, string $id)
    {
        $placeofbirth = PlaceOfBirth::findOrFail($id);
        $placeofbirth->delete();

        return redirect()->route('placeofbirth.index', $locale)->with('success', 'Company deleted successfully.');
    }
}
