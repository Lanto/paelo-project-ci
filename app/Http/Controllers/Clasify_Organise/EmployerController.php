<?php

namespace App\Http\Controllers\Clasify_Organise;

use App\Http\Controllers\Controller;
use App\Models\Employer;
use Illuminate\Http\Request;

class EmployerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employers = Employer::where('company_id', auth()->user()->company_id)->get();
        return view('management.clasify_and_organise.employer', compact('employers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($locale)
    {
        //
        return view('employer.index');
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

        // 2. Vérifier si l'employeur existe déjà pour cette compagnie
        $employer = Employer::where('name', $name)
            ->where('company_id', $companyId)
            ->first();

        if ($employer) {
            // L'employeur existe déjà. Retourner un message clair et l'objet existant.
            $message = "L'employeur **$name** existe déjà pour votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX
                return response()->json([
                    'message' => $message,
                    'employer' => $employer, // Retourne l'objet existant
                    'status' => 'exists'
                ], 200);
            }

            // Pour une redirection
            return redirect()->route('employer.index', $locale)->with('error', $message);
        }

        // 3. Création du nouvel employeur
        $newEmployer = new Employer();
        $newEmployer->name = $name;
        $newEmployer->company_id = $companyId;
        $newEmployer->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Employeur créé avec succès.',
                'employer' => $newEmployer,
                'status' => 'created'
            ], 201); // 201 Created
        }

        // Note: Le message de succès a été corrigé pour 'created' au lieu de 'updated'
        return redirect()->route('employer.index', $locale)->with('success', 'Employeur créé avec succès.');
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

        $employer = Employer::findOrFail($id);
        return view('management.clasify_and_organise.employer', compact('employer'));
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

        // Récupérer l'employeur à mettre à jour
        $employer = Employer::findOrFail($id);
        $newName = $request->input('name');
        $companyId = auth()->user()->company_id;

        // 2. Vérifier si un autre employeur existe déjà avec ce nom
        $existingEmployer = Employer::where('name', $newName)
            ->where('company_id', $companyId)
            // *** Exclure l'enregistrement que nous mettons à jour ***
            ->where('id', '!=', $id)
            ->first();

        if ($existingEmployer) {
            // Un doublon a été trouvé
            $message = "Le nom **$newName** est déjà utilisé par un autre employeur au sein de votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX, retourner un conflit (409)
                return response()->json([
                    'message' => $message,
                    'employer' => $employer, // L'objet initial non modifié
                    'status' => 'conflict'
                ], 409);
            }

            // Pour une redirection
            return redirect()->route('employer.index', $locale)->with('error', $message);
        }

        // 3. Mise à jour de l'employeur
        // Si la vérification passe, on met à jour l'enregistrement
        $employer->name = $newName;
        $employer->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Employeur mis à jour avec succès.',
                'employer' => $employer,
                'status' => 'updated'
            ], 200); // 200 OK
        }

        return redirect()->route('employer.index', $locale)->with('success', 'Employeur mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, string $id)
    {
        $employer = Employer::findOrFail($id);
        $employer->delete();

        return redirect()->route('employer.index', $locale)->with('success', 'Company deleted successfully.');
    }
}
