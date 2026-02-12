<?php

namespace App\Http\Controllers\Clasify_Organise;

use App\Http\Controllers\Controller;
use App\Models\JobFamily;
use Illuminate\Http\Request;

class JobFamilyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jobs_family = JobFamily::where('company_id', $this->user->company->id)->get();
        return view('management.clasify_and_organise.job-family', compact('jobs_family'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($locale)
    {
        return view('job-family.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store($locale, Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'company_id' => 'nullable|integer'
        ]);

        $name = $request->input('name');
        $company_id = $this->user->company->id;

        $job_family = JobFamily::where('name', $name)
            ->where('company_id', $company_id)
            ->first();

        if ($job_family) 
        {
            $message = "La famille de poste **$name** existe déjà pour votre compagnie.";

            if ($request->ajax()) 
            {
                return response()->json([
                    'message' => $message,
                    'job_family' => $job_family,
                    'status' => 'exists'
                ], 200);
            }

            return redirect()->route('job-family.index', $locale)->with('error', $message);
        }

        $newJobFamily = new JobFamily();
        $newJobFamily->name = $name;
        $newJobFamily->company_id = $company_id;
        $newJobFamily->save();

        if ($request->ajax()) 
        {
            return response()->json([
                'message' => 'Famille de poste créée avec succès.',
                'job_family' => $newJobFamily,
                'status' => 'created'
            ], 201);
        }

        return redirect()->route('job-family.index', $locale)->with('success', 'Famille de poste créée avec succès.');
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
        $job_family = JobFamily::findOrFail($id);
        return view('management.clasify_and_organise.job-family', compact('job_family'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($locale, Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'company_id' => 'nullable|integer'
        ]);

        $job_family = JobFamily::findOrFail($id);
        $newName = $request->input('name');
        $company_id = $this->user->company->id;

        $existingJobFamily = JobFamily::where('name', $newName)
            ->where('company_id', $company_id)
            ->where('id', '!=', $id)
            ->first();

        if ($existingJobFamily) 
        {
            $message = "Le nom de la famille de poste **$newName** est déjà utilisé par un autre enregistrement au sein de votre compagnie.";

            if ($request->ajax()) 
            {
                return response()->json([
                    'message' => $message,
                    'job_family' => $job_family,
                    'status' => 'conflict'
                ], 409);
            }

            return redirect()->route('job-family.index', $locale)->with('error', $message);
        }

        $job_family->name = $newName;
        $job_family->save();

        if ($request->ajax()) 
        {
            return response()->json([
                'message' => 'Famille de poste mise à jour avec succès.',
                'job_family' => $job_family,
                'status' => 'updated'
            ], 200);
        }

        return redirect()->route('job-family.index', $locale)->with('success', 'Famille de poste mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, string $id)
    {
        $job_family = JobFamily::findOrFail($id);
        $job_family->delete();

        return redirect()->route('job-family.index', $locale)->with('success', 'Famille de poste supprimée avec succès.');
    }
}
