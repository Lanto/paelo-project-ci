<?php

namespace App\Http\Controllers\CompetencyCards;

use App\Http\Controllers\Controller;
use App\Models\Competency;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompetencyCardsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $competencysQuery = Competency::where('company_id', $this->company->id);

        if ($request->filled('name')) {
            $competencysQuery->where('name', 'like', '%' . $request->input('name') . '%');
        }

        if ($request->filled('prefix')) {
            $competencysQuery->where('prefix', 'like', '%' . $request->input('prefix') . '%');
        }

        $sortBy = $request->input('sort_by', 'name');
        $sortDir = strtolower($request->input('sort_dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        $allowedSort = ['name', 'prefix'];
        if (!in_array($sortBy, $allowedSort, true)) {
            $sortBy = 'name';
        }

        $competencys = $competencysQuery->reorder()->orderBy($sortBy, $sortDir)->get();

        return view('management.competency_cards.competency', compact('competencys'));
    }

    public function list()
    {
        if ($redirect = $this->redirectIfContractorWithoutEmployer($this->locale)) {
            return $redirect;
        }

        return view('management.competency_cards.competency_cards');
    }

   
    /**
     * Show the form for creating a new resource.
     */
    public function create($locale)
    {
        //
        return view('competency.index');
    }

    public function createusercompetency($locale)
    {
        //
        return view('management.competency_cards.competency_users');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store($locale,Request $request)
    {
        $request->validate(
            $this->competencyValidationRules(),
            $this->competencyValidationMessages()
        );
    
        $competency = new Competency();
        $competency->name = trim($request->input('name'));
        $competency->prefix = trim($request->input('prefix'));
        $competency->company_id = $this->company->id;
        $competency->save();
    
        if ($request->ajax()) {
            return response()->json($competency);
        }
    
        return redirect()->route('competency.index',$locale)->with('success', 'competency updated successfully');
    
    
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
    public function edit($locale,string $id)
    {
        // Votre logique ici
        
        $competency = Competency::findOrFail($id);
        return view('management.competency_cards.competency', compact('competency'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($locale,Request $request, string $id)
    {
        $request->validate(
            $this->competencyValidationRules((int) $id),
            $this->competencyValidationMessages()
        );
    
        $competency = Competency::findOrFail($id);
        $competency->name = trim($request->input('name'));
        $competency->prefix = trim($request->input('prefix'));
        $competency->company_id = $this->company->id;
        $competency->save();

    if ($request->ajax()) {
        return response()->json($competency);
    }

    return redirect()->route('competency.index',$locale)->with('success', 'competency updated successfully');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale,string $id)
    {
        $competency = Competency::where('id', $id)
            ->where('company_id', $this->company->id)
            ->firstOrFail();

        LogService::logCompetencyDeletion($competency, Auth::id());
        $competency->delete();

        return redirect()->route('competency.index', $locale)->with('success', 'competency deleted successfully.');
    }

    private function competencyValidationRules(?int $ignoreId = null): array
    {
        $companyId = $this->company->id;

        return [
            'name' => ['required', 'string', 'max:255', Competency::uniqueNameRule($companyId, $ignoreId)],
            'prefix' => ['required', 'string', 'max:255', Competency::uniquePrefixRule($companyId, $ignoreId)],
            'company_id' => 'nullable|integer',
        ];
    }

    private function competencyValidationMessages(): array
    {
        return Competency::validationMessages();
    }
}
