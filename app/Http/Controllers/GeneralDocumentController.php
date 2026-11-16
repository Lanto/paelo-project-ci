<?php

namespace App\Http\Controllers;

use App\Models\GeneralDocument;
use App\Models\Company;
use App\Models\Employer;
use App\Models\EmployerDocument;
use App\Models\Etablissement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GeneralDocumentController extends Controller
{
    /**
     * Display a listing of the documents.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $sortBy = $request->input('sort_by', 'name');
        $sortDir = strtolower($request->input('sort_dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        $allowedSort = ['name'];
        if (!in_array($sortBy, $allowedSort, true)) {
            $sortBy = 'name';
        }

        $documents = GeneralDocument::with('company')
            ->where('company_id', auth()->user()->company_id)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhereHas('company', function ($companyQuery) use ($search) {
                            $companyQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy($sortBy, $sortDir)
            ->paginate(10);

        $documents->appends($request->only(['search', 'sort_by', 'sort_dir']));

        return view('management.general_documents.index', compact('documents', 'search'));
    }

    /**
     * Show the form for creating a new document.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $companies = Company::all();
        return view('management.general_documents.create', compact('companies'));
    }

    /**
     * Store a newly created document in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(  Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);


       

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $document = new GeneralDocument();
        $document->company_id = auth()->user()->company_id;
        $document->name = $request->name;
       
        $document->save();
                    

        return redirect()->route('general-documents.index', ['locale' => app()->getLocale()])
            ->with('success', 'Document créé avec succès.');
    }

    /**
     * Display the specified document.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($locale, $id)
    {
        $document = GeneralDocument::with('company')->findOrFail($id);
        return view('management.general_documents.show', compact('document'));
    }

    /**
     * Show the form for editing the specified document.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($locale, $id)
    {
        $document = GeneralDocument::findOrFail($id);
        $companies = Company::all();
        return view('management.general_documents.edit', compact('document', 'companies'));
    }

    /**
     * Update the specified document in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($locale, $id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $document = GeneralDocument::findOrFail($id);
        $document->company_id = auth()->user()->company_id;
        $document->name = $request->name;
        $document->save();

        return redirect()->route('general-documents.index', ['locale' => app()->getLocale()])
            ->with('success', 'Document mis à jour avec succès.');
    }

    /**
     * Remove the specified document from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($locale, $id)
    {
        $document = GeneralDocument::findOrFail($id);
        $document->delete();

        return redirect()->route('general-documents.index', ['locale' => app()->getLocale()])
            ->with('success', 'Document supprimé avec succès.');
    }

    /**
     * Search documents.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function search(Request $request)
    {
        $search = $request->input('search');
        
        $documents = GeneralDocument::with('company')
            ->where('company_id', auth()->user()->company_id)
            ->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhereHas('company', function ($companyQuery) use ($search) {
                        $companyQuery->where('name', 'like', "%{$search}%");
                    });
            })
            ->paginate(10);

        return view('management.general_documents.index', compact('documents', 'search'));
    }

    /**
     * Toggle document validity.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function toggleValidity($id)
    {
        $document = GeneralDocument::findOrFail($id);
        $document->is_valid = !$document->is_valid;
        $document->save();

        return redirect()->back()
            ->with('success', 'Statut du document mis à jour avec succès.');
    }

    /**
     * Display the menu page.
     *
     * @return \Illuminate\Http\Response
     */
    public function menu()
    {
        if ($redirect = $this->redirectIfContractorWithoutEmployer($this->locale)) {
            return $redirect;
        }

        $company = auth()->user()->company;
        return view('management.general_documents.menu', compact('company'));
    }

    /**
     * Display approved general documents.
     *
     * @return \Illuminate\Http\Response
     */
    public function approvedIndex(Request $request)
    {
        $documentsQuery = EmployerDocument::with(['document', 'employer', 'establishment', 'creator', 'approver'])
            ->where('company_id', auth()->user()->company_id)
            ->where('is_approuved', true);

        // Contracteur responsable : uniquement les documents approuvés de son employeur
        if (optional(auth()->user()->role_user)->role_id == 6) {
            $employerId = auth()->user()->employer_id;
            $documentsQuery->whereIn('employer_id', $employerId ? [$employerId] : []);
        }

        if ($request->filled('employer_name')) {
            $documentsQuery->whereHas('employer', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->input('employer_name') . '%');
            });
        }

        if ($request->filled('document_name')) {
            $documentsQuery->whereHas('document', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->input('document_name') . '%');
            });
        }

        if ($request->filled('establishment_name')) {
            $documentsQuery->whereHas('establishment', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->input('establishment_name') . '%');
            });
        }

        if ($request->filled('document_date')) {
            $dates = explode('|', $request->input('document_date'));
            if (count($dates) === 2 && $dates[0] && $dates[1]) {
                $documentsQuery->whereBetween('date', [$dates[0], $dates[1]]);
            }
        }

        if ($request->filled('validity_date')) {
            $dates = explode('|', $request->input('validity_date'));
            if (count($dates) === 2 && $dates[0] && $dates[1]) {
                $documentsQuery->whereBetween('validity', [$dates[0], $dates[1]]);
            }
        }

        if ($request->filled('approval_status') && in_array($request->input('approval_status'), ['0', '1'], true)) {
            $documentsQuery->where('is_approuved', (bool) $request->input('approval_status'));
        }

        $sortBy = $request->input('sort_by', 'id');
        $sortDir = strtolower($request->input('sort_dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $allowedSort = ['employer_name', 'document_name', 'establishment_name', 'document_date', 'validity_date', 'approval_status', 'id'];
        if (!in_array($sortBy, $allowedSort, true)) {
            $sortBy = 'id';
        }

        match ($sortBy) {
            'employer_name' => $documentsQuery->orderBy(
                Employer::select('name')->whereColumn('employers.id', 'employer_document.employer_id')->limit(1),
                $sortDir
            ),
            'document_name' => $documentsQuery->orderBy(
                GeneralDocument::select('name')->whereColumn('general_document.id', 'employer_document.doc_id')->limit(1),
                $sortDir
            ),
            'establishment_name' => $documentsQuery->orderBy(
                Etablissement::select('name')->whereColumn('etablissement.id', 'employer_document.etablissement_id')->limit(1),
                $sortDir
            ),
            'document_date' => $documentsQuery->orderBy('date', $sortDir),
            'validity_date' => $documentsQuery->orderBy('validity', $sortDir),
            'approval_status' => $documentsQuery->orderBy('is_approuved', $sortDir),
            default => $documentsQuery->orderBy('id', $sortDir),
        };

        $documents = $documentsQuery->paginate(10);
        $documents->appends($request->query());

        return view('management.general_documents.approved', compact('documents'));
    }
} 