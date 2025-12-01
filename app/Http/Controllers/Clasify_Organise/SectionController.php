<?php

namespace App\Http\Controllers\Clasify_Organise;

use App\Http\Controllers\Controller;
use App\Models\Section;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sections = Section::where('company_id', auth()->user()->company_id)->get();
        return view('management.clasify_and_organise.section', compact('sections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($locale)
    {
        //
        return view('section.index');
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

        // 2. Vérifier si la section existe déjà pour cette compagnie
        $section = Section::where('name', $name)
            ->where('company_id', $companyId)
            ->first();

        if ($section) {
            // La section existe déjà. Retourner un message clair et l'objet existant.
            $message = "La section **$name** existe déjà pour votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX
                return response()->json([
                    'message' => $message,
                    'section' => $section, // Retourne l'objet existant
                    'status' => 'exists'
                ], 200);
            }

            // Pour une redirection
            return redirect()->route('section.index', $locale)->with('error', $message);
        }

        // 3. Création de la nouvelle section
        $newSection = new Section();
        $newSection->name = $name;
        $newSection->company_id = $companyId;
        $newSection->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Section créée avec succès.',
                'section' => $newSection,
                'status' => 'created'
            ], 201); // 201 Created
        }

        // Correction du message de succès
        return redirect()->route('section.index', $locale)->with('success', 'Section créée avec succès.');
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

        $section = Section::findOrFail($id);
        return view('management.clasify_and_organise.section', compact('section'));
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

        // Récupérer la section à mettre à jour
        $section = Section::findOrFail($id);
        $newName = $request->input('name');
        $companyId = auth()->user()->company_id;

        // 2. Vérifier si une autre section existe déjà avec ce nom
        $existingSection = Section::where('name', $newName)
            ->where('company_id', $companyId)
            // *** Exclure l'enregistrement que nous mettons à jour ***
            ->where('id', '!=', $id)
            ->first();

        if ($existingSection) {
            // Un doublon a été trouvé
            $message = "Le nom **$newName** est déjà utilisé par une autre section au sein de votre compagnie.";

            if ($request->ajax()) {
                // Pour les requêtes AJAX, retourner un conflit (409)
                return response()->json([
                    'message' => $message,
                    'section' => $section, // L'objet initial non modifié
                    'status' => 'conflict'
                ], 409);
            }

            // Pour une redirection
            return redirect()->route('section.index', $locale)->with('error', $message);
        }

        // 3. Mise à jour de l'enregistrement
        // Si la vérification passe, on met à jour le nom
        $section->name = $newName;
        $section->save();

        // 4. Réponse
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Section mise à jour avec succès.',
                'section' => $section,
                'status' => 'updated'
            ], 200); // 200 OK
        }

        return redirect()->route('section.index', $locale)->with('success', 'Section mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, string $id)
    {
        $section = Section::findOrFail($id);
        $section->delete();

        return redirect()->route('section.index', $locale)->with('success', 'Company deleted successfully.');
    }
}
