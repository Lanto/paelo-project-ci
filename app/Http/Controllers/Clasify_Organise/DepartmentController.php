<?php

namespace App\Http\Controllers\Clasify_Organise;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;
use App\Models\Company;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departments = Department::where('company_id', auth()->user()->company_id)->get();
        return view('management.clasify_and_organise.department', compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($locale)
    {
        //
        return view('department.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store($locale, Request $request)
    {
        // 1. Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'company_id' => 'nullable|integer', // company_id n'est pas vraiment nécessaire ici si vous le tirez de l'utilisateur authentifié
        ]);

        $name = $request->input('name');
        $companyId = auth()->user()->company_id;

        // 2. Vérifier si le département existe déjà pour cette compagnie
        $department = Department::where('name', $name)
            ->where('company_id', $companyId)
            ->first();

        if ($department) {
            // Le département existe déjà. Retourner un message ou l'objet existant.
            $message = "Le département **$name** existe déjà pour votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX, retournez l'objet existant avec un statut 200 (OK)
                // ou 409 (Conflict) pour indiquer qu'il n'a pas été créé, mais existe.
                return response()->json([
                    'message' => $message,
                    'department' => $department,
                    'status' => 'exists'
                ], 200); // Utilisez 200 pour un retour simple, ou 409 pour être plus précis.
            }

            // Pour une redirection
            return redirect()->route('department.index', $locale)->with('error', $message);
        }

        // 3. Création du nouveau département
        $newDepartment = new Department();
        $newDepartment->name = $name;
        $newDepartment->company_id = $companyId;
        $newDepartment->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Département créé avec succès.',
                'department' => $newDepartment,
                'status' => 'created'
            ], 201); // 201 Created
        }

        return redirect()->route('department.index', $locale)->with('success', 'Département créé avec succès.');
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

        $department = Department::findOrFail($id);
        return view('management.clasify_and_organise.department', compact('department'));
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

        // Récupérer le département à mettre à jour
        $department = Department::findOrFail($id);
        $newName = $request->input('name');
        $companyId = auth()->user()->company_id;

        // 2. Vérifier si un autre département existe déjà avec ce nom
        $existingDepartment = Department::where('name', $newName)
            ->where('company_id', $companyId)
            // *** Exclure l'enregistrement actuel ***
            ->where('id', '!=', $id)
            ->first();

        if ($existingDepartment) {
            // Un autre département existe déjà avec ce nom pour cette compagnie
            $message = "Le nom **$newName** est déjà utilisé par un autre département au sein de votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX, retournez l'objet existant avec un message d'erreur
                return response()->json([
                    'message' => $message,
                    'department' => $department, // On retourne l'objet inchangé
                    'status' => 'conflict'
                ], 409); // 409 Conflict est le code approprié pour un conflit d'unicité
            }

            // Pour une redirection
            return redirect()->route('department.index', $locale)->with('error', $message);
        }

        // 3. Mise à jour du département
        // Si la vérification passe, on met à jour l'enregistrement
        $department->name = $newName;
        // La company_id ne devrait pas changer
        $department->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Département mis à jour avec succès.',
                'department' => $department,
                'status' => 'updated'
            ], 200); // 200 OK
        }

        return redirect()->route('department.index', $locale)->with('success', 'Département mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, string $id)
    {
        $department = Department::findOrFail($id);
        $department->delete();

        return redirect()->route('department.index', $locale)->with('success', 'Company deleted successfully.');
    }
}
