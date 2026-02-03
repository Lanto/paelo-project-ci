<?php

namespace App\Http\Controllers\Clasify_Organise;

use App\Http\Controllers\Controller;
use App\Models\PortOfRegistry;
use Illuminate\Http\Request;

class PortOfRegistryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $portofregistrys = PortOfRegistry::where('company_id', auth()->user()->company_id)->get();
        return view('management.clasify_and_organise.portofregistry', compact('portofregistrys'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($locale)
    {
        //
        return view('portofregistry.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store($locale, Request $request)
    {
        // 1. Validation
        $request->validate([
            'port_name' => 'required|string|max:255',
            'company_id' => 'nullable|integer',
        ]);

        $portName = $request->input('port_name');
        $companyId = auth()->user()->company_id;

        // 2. Vérifier si un port d'enregistrement existe déjà pour cette compagnie
        $portofregistry = PortOfRegistry::where('port_name', $portName)
            ->where('company_id', $companyId)
            ->first();

        if ($portofregistry) {
            // Le port existe déjà. Retourner un message clair et l'objet existant.
            $message = "Le port d'enregistrement **$portName** existe déjà pour votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX
                return response()->json([
                    'message' => $message,
                    'portofregistry' => $portofregistry, // Retourne l'objet existant
                    'status' => 'exists'
                ], 200);
            }

            // Pour une redirection
            return redirect()->route('portofregistry.index', $locale)->with('error', $message);
        }

        // 3. Création du nouveau port d'enregistrement
        $newPortOfRegistry = new PortOfRegistry();
        $newPortOfRegistry->port_name = $portName;
        $newPortOfRegistry->company_id = $companyId;
        $newPortOfRegistry->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Port d\'enregistrement créé avec succès.',
                'portofregistry' => $newPortOfRegistry,
                'status' => 'created'
            ], 201); // 201 Created
        }

        // Correction du message de succès
        return redirect()->route('portofregistry.index', $locale)->with('success', 'Port d\'enregistrement créé avec succès.');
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

        $portofregistry = PortOfRegistry::findOrFail($id);
        return view('management.clasify_and_organise.portofregistry', compact('portofregistry'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($locale, Request $request, string $id)
    {
        // 1. Validation
        $request->validate([
            'port_name' => 'required|string|max:255',
            'company_id' => 'nullable|integer',
        ]);

        // Récupérer le port d'enregistrement à mettre à jour
        $portofregistry = PortOfRegistry::findOrFail($id);
        $newPortName = $request->input('port_name');
        $companyId = auth()->user()->company_id;

        // 2. Vérifier si un autre port existe déjà avec ce nom
        $existingPort = PortOfRegistry::where('port_name', $newPortName)
            ->where('company_id', $companyId)
            // *** Exclure l'enregistrement que nous mettons à jour ***
            ->where('id', '!=', $id)
            ->first();

        if ($existingPort) {
            // Un doublon a été trouvé
            $message = "Le nom du port **$newPortName** est déjà utilisé par un autre port d'enregistrement au sein de votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX, retourner un conflit (409)
                return response()->json([
                    'message' => $message,
                    'portofregistry' => $portofregistry, // L'objet initial non modifié
                    'status' => 'conflict'
                ], 409);
            }

            // Pour une redirection
            return redirect()->route('portofregistry.index', $locale)->with('error', $message);
        }

        // 3. Mise à jour de l'enregistrement
        // Si la vérification passe, on met à jour le nom
        $portofregistry->port_name = $newPortName;
        $portofregistry->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Port d\'enregistrement mis à jour avec succès.',
                'portofregistry' => $portofregistry,
                'status' => 'updated'
            ], 200); // 200 OK
        }

        return redirect()->route('portofregistry.index', $locale)->with('success', 'Port d\'enregistrement mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, string $id)
    {
        $portofregistry = PortOfRegistry::findOrFail($id);
        $portofregistry->delete();

        return redirect()->route('portofregistry.index', $locale)->with('success', 'Company deleted successfully.');
    }
}
