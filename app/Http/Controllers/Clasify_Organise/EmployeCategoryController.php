<?php

namespace App\Http\Controllers\Clasify_Organise;

use App\Http\Controllers\Controller;
use App\Models\EmployeCategory;
use Illuminate\Http\Request;

class EmployeCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employecategorys = EmployeCategory::where('company_id', auth()->user()->company_id)->get();
        return view('management.clasify_and_organise.employecategory', compact('employecategorys'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($locale)
    {
        //
        return view('employecategory.index');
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

        // 2. Vérifier si la catégorie existe déjà pour cette compagnie
        $employecategory = EmployeCategory::where('name', $name)
            ->where('company_id', $companyId)
            ->first();

        if ($employecategory) {
            // La catégorie existe déjà. Retourner un message ou l'objet existant.
            $message = "La catégorie d'employé **$name** existe déjà pour votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX
                return response()->json([
                    'message' => $message,
                    'employecategory' => $employecategory,
                    'status' => 'exists'
                ], 200); // Retourne l'objet existant
            }

            // Pour une redirection
            return redirect()->route('employecategory.index', $locale)->with('error', $message);
        }

        // 3. Création de la nouvelle catégorie
        $newEmployeCategory = new EmployeCategory();
        $newEmployeCategory->name = $name;
        $newEmployeCategory->company_id = $companyId;
        $newEmployeCategory->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Catégorie d\'employé créée avec succès.',
                'employecategory' => $newEmployeCategory,
                'status' => 'created'
            ], 201); // 201 Created
        }

        return redirect()->route('employecategory.index', $locale)->with('success', 'Catégorie d\'employé créée avec succès.');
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

        $employecategory = EmployeCategory::findOrFail($id);
        return view('management.clasify_and_organise.employecategory', compact('employecategory'));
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

        // Récupérer la catégorie d'employé à mettre à jour
        $employecategory = EmployeCategory::findOrFail($id);
        $newName = $request->input('name');
        $companyId = auth()->user()->company_id;

        // 2. Vérifier si un autre enregistrement existe déjà avec ce nom
        $existingCategory = EmployeCategory::where('name', $newName)
            ->where('company_id', $companyId)
            // *** EXCLURE l'enregistrement que nous mettons à jour ***
            ->where('id', '!=', $id)
            ->first();

        if ($existingCategory) {
            // Un doublon a été trouvé
            $message = "Le nom **$newName** est déjà utilisé par une autre catégorie d'employé au sein de votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX, retourner un conflit (409)
                return response()->json([
                    'message' => $message,
                    'employecategory' => $employecategory, // L'objet initial
                    'status' => 'conflict'
                ], 409);
            }

            // Pour une redirection
            return redirect()->route('employecategory.index', $locale)->with('error', $message);
        }

        // 3. Mise à jour du département
        // Si la vérification passe, on met à jour l'enregistrement
        $employecategory->name = $newName;
        $employecategory->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Catégorie d\'employé mise à jour avec succès.',
                'employecategory' => $employecategory,
                'status' => 'updated'
            ], 200); // 200 OK
        }

        return redirect()->route('employecategory.index', $locale)->with('success', 'Catégorie d\'employé mise à jour avec succès.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, string $id)
    {
        $employecategory = EmployeCategory::findOrFail($id);
        $employecategory->delete();

        return redirect()->route('employecategory.index', $locale)->with('success', 'Company deleted successfully.');
    }
}
