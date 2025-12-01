<?php

namespace App\Http\Controllers\Clasify_Organise;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $locations = location::where('company_id', auth()->user()->company_id)->get();
        return view('management.clasify_and_organise.location', compact('locations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($locale)
    {
        //
        return view('location.index');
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
            'code' => 'nullable|string|max:255',
        ]);

        $name = $request->input('name');
        $code = $request->input('code');
        $companyId = auth()->user()->company_id;

        // 2. Vérifier si une location existe déjà avec le même nom OU le même code pour cette compagnie
        $existingLocation = Location::where('company_id', $companyId)
            ->where(function ($query) use ($name, $code) {
                // Vérifier le nom
                $query->where('name', $name);

                // Si un code est fourni, vérifier le code
                if (!empty($code)) {
                    $query->orWhere('code', $code);
                }
            })
            ->first();

        if ($existingLocation) {
            // Un doublon a été trouvé (soit par nom, soit par code)
            $field = ($existingLocation->name === $name) ? 'nom' : 'code';
            $value = ($existingLocation->name === $name) ? $name : $code;

            $message = "Une localisation avec le **$field** '$value' existe déjà pour votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX
                return response()->json([
                    'message' => $message,
                    'location' => $existingLocation, // Retourne l'objet existant
                    'status' => 'exists'
                ], 200);
            }

            // Pour une redirection
            return redirect()->route('location.index', $locale)->with('error', $message);
        }

        // 3. Création de la nouvelle location
        $newLocation = new Location();
        $newLocation->name = $name;
        $newLocation->code = $code;
        $newLocation->company_id = $companyId;
        $newLocation->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Localisation créée avec succès.',
                'location' => $newLocation,
                'status' => 'created'
            ], 201); // 201 Created
        }

        return redirect()->route('location.index', $locale)->with('success', 'Localisation créée avec succès.');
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

        $location = location::findOrFail($id);
        return view('management.clasify_and_organise.location', compact('location'));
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
            'code' => 'nullable|string|max:255',
        ]);

        // Récupérer la location à mettre à jour
        $location = Location::findOrFail($id);
        $newName = $request->input('name');
        $newCode = $request->input('code');
        $companyId = auth()->user()->company_id;

        // 2. Vérifier si un autre enregistrement existe déjà avec ce nom OU ce code
        $existingLocation = Location::where('company_id', $companyId)
            ->where('id', '!=', $id) // Exclure la location actuelle
            ->where(function ($query) use ($newName, $newCode) {
                // Rechercher un doublon par nom
                $query->where('name', $newName);

                // Si un code est fourni, rechercher un doublon par code
                if (!empty($newCode)) {
                    $query->orWhere('code', $newCode);
                }
            })
            ->first();

        if ($existingLocation) {
            // Un doublon a été trouvé (soit par nom, soit par code)

            // Déterminer la nature du conflit pour le message
            if ($existingLocation->name === $newName) {
                $field = 'nom';
                $value = $newName;
            } else {
                $field = 'code';
                $value = $newCode;
            }

            $message = "Le **$field** '$value' est déjà utilisé par une autre localisation au sein de votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX, retourner un conflit (409)
                return response()->json([
                    'message' => $message,
                    'location' => $location, // L'objet initial non modifié
                    'status' => 'conflict'
                ], 409);
            }

            // Pour une redirection
            return redirect()->route('location.index', $locale)->with('error', $message);
        }

        // 3. Mise à jour de la location
        // Si la vérification passe, on met à jour l'enregistrement
        $location->name = $newName;
        $location->code = $newCode;
        $location->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Localisation mise à jour avec succès.',
                'location' => $location,
                'status' => 'updated'
            ], 200); // 200 OK
        }

        return redirect()->route('location.index', $locale)->with('success', 'Localisation mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, string $id)
    {
        $location = location::findOrFail($id);
        $location->delete();

        return redirect()->route('location.index', $locale)->with('success', 'Company deleted successfully.');
    }
}
