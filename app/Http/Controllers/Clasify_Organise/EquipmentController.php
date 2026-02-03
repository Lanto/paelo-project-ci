<?php

namespace App\Http\Controllers\Clasify_Organise;

use App\Http\Controllers\Controller;
use App\Models\Equipement; // Changement : Importation du modèle Equipment
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Changement : Récupération des équipements au lieu des équipes
        $equipments = Equipement::where('company_id', auth()->user()->company_id)->get();
        // Changement : Utilisation de la vue appropriée
        return view('management.clasify_and_organise.equipement', compact('equipments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($locale)
    {
        //
        // Changement : Vue par défaut pour la création (ajustez si nécessaire)
        return view('equipement.index');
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

        // 2. Vérifier si l'équipement existe déjà pour cette compagnie
        $equipment = Equipement::where('name', $name)
            ->where('company_id', $companyId)
            ->first();

        if ($equipment) {
            // L'équipement existe déjà. Retourner un message clair et l'objet existant.
            $message = "L'équipement **$name** existe déjà pour votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX
                return response()->json([
                    'message' => $message,
                    'equipment' => $equipment, // Retourne l'objet existant
                    'status' => 'exists'
                ], 200);
            }

            // Pour une redirection
            return redirect()->route('equipment.index', $locale)->with('error', $message);
        }

        // 3. Création du nouvel équipement
        $newEquipment = new Equipement();
        $newEquipment->name = $name;
        $newEquipment->company_id = $companyId;
        $newEquipment->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Équipement créé avec succès.',
                'equipment' => $newEquipment,
                'status' => 'created'
            ], 201); // 201 Created
        }

        // Correction du message de succès
        return redirect()->route('equipment.index', $locale)->with('success', 'Équipement créé avec succès.');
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
        $equipment = Equipement::findOrFail($id);
        // Changement : Utilisation de la vue appropriée (ajustez si nécessaire)
        return view('management.clasify_and_organise.equipement', compact('equipment'));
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

        // Récupérer l'équipement à mettre à jour
        $equipment = Equipement::findOrFail($id);
        $newName = $request->input('name');
        $companyId = auth()->user()->company_id;

        // 2. Vérifier si un autre équipement existe déjà avec ce nom
        $existingEquipment = Equipement::where('name', $newName)
            ->where('company_id', $companyId)
            // *** Exclure l'enregistrement que nous mettons à jour ***
            ->where('id', '!=', $id)
            ->first();

        if ($existingEquipment) {
            // Un doublon a été trouvé
            $message = "Le nom **$newName** est déjà utilisé par un autre équipement au sein de votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX, retourner un conflit (409)
                return response()->json([
                    'message' => $message,
                    'equipment' => $equipment, // L'objet initial non modifié
                    'status' => 'conflict'
                ], 409);
            }

            // Pour une redirection
            return redirect()->route('equipment.index', $locale)->with('error', $message);
        }

        // 3. Mise à jour de l'enregistrement
        // Si la vérification passe, on met à jour le nom
        $equipment->name = $newName;
        $equipment->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Équipement mis à jour avec succès.',
                'equipment' => $equipment,
                'status' => 'updated'
            ], 200); // 200 OK
        }

        return redirect()->route('equipment.index', $locale)->with('success', 'Équipement mis à jour avec succès.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, string $id)
    {
        $equipment = Equipement::findOrFail($id);
        $equipment->delete();

        // Changement : Message de succès
        return redirect()->route('equipment.index', $locale)->with('success', 'Équipement supprimé avec succès.');
    }
}