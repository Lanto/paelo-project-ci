<?php

namespace App\Http\Controllers\Clasify_Organise;

use App\Http\Controllers\Controller;
use App\Models\Subdepartment;
use Illuminate\Http\Request;

class SubdepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subdepartments = Subdepartment::where('company_id', auth()->user()->company_id)->get();
        return view('management.clasify_and_organise.subdepartment', compact('subdepartments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($locale)
    {
        //
        return view('subdepartment.index');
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

        // 2. Vérifier si le sous-département existe déjà pour cette compagnie
        $subdepartment = Subdepartment::where('name', $name)
            ->where('company_id', $companyId)
            ->first();

        if ($subdepartment) {
            // Le sous-département existe déjà. Retourner un message clair et l'objet existant.
            $message = "Le sous-département **$name** existe déjà pour votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX
                return response()->json([
                    'message' => $message,
                    'subdepartment' => $subdepartment, // Retourne l'objet existant
                    'status' => 'exists'
                ], 200);
            }

            // Pour une redirection
            return redirect()->route('subdepartment.index', $locale)->with('error', $message);
        }

        // 3. Création du nouveau sous-département
        $newSubdepartment = new Subdepartment();
        $newSubdepartment->name = $name;
        $newSubdepartment->company_id = $companyId;
        $newSubdepartment->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Sous-département créé avec succès.',
                'subdepartment' => $newSubdepartment,
                'status' => 'created'
            ], 201); // 201 Created
        }

        // Correction du message de succès
        return redirect()->route('subdepartment.index', $locale)->with('success', 'Sous-département créé avec succès.');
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

        $subdepartment = Subdepartment::findOrFail($id);
        return view('management.clasify_and_organise.subdepartment', compact('Subdepartment'));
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

        // Récupérer le sous-département à mettre à jour
        $subdepartment = Subdepartment::findOrFail($id);
        $newName = $request->input('name');
        $companyId = auth()->user()->company_id;

        // 2. Vérifier si un autre sous-département existe déjà avec ce nom
        $existingSubdepartment = Subdepartment::where('name', $newName)
            ->where('company_id', $companyId)
            // *** Exclure l'enregistrement que nous mettons à jour ***
            ->where('id', '!=', $id)
            ->first();

        if ($existingSubdepartment) {
            // Un doublon a été trouvé
            $message = "Le nom **$newName** est déjà utilisé par un autre sous-département au sein de votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX, retourner un conflit (409)
                return response()->json([
                    'message' => $message,
                    'subdepartment' => $subdepartment, // L'objet initial non modifié
                    'status' => 'conflict'
                ], 409);
            }

            // Pour une redirection
            return redirect()->route('subdepartment.index', $locale)->with('error', $message);
        }

        // 3. Mise à jour de l'enregistrement
        // Si la vérification passe, on met à jour le nom
        $subdepartment->name = $newName;
        $subdepartment->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Sous-département mis à jour avec succès.',
                'subdepartment' => $subdepartment,
                'status' => 'updated'
            ], 200); // 200 OK
        }

        return redirect()->route('subdepartment.index', $locale)->with('success', 'Sous-département mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, string $id)
    {
        $subdepartment = Subdepartment::findOrFail($id);
        $subdepartment->delete();

        return redirect()->route('subdepartment.index', $locale)->with('success', 'Company deleted successfully.');
    }
}
