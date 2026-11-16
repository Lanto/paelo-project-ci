<?php

namespace App\Http\Controllers;

use App\Models\Etablissement;
use App\Models\GeneralDocument;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EtablissementController extends Controller
{
    /**
     * Display a listing of the establishments.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $etablissementsQuery = Etablissement::with(['company', 'document'])
            ->where('company_id', auth()->user()->company_id);

        if ($request->filled('name')) {
            $etablissementsQuery->where('name', 'like', '%' . $request->input('name') . '%');
        }

        if ($request->filled('document')) {
            $etablissementsQuery->whereHas('document', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->input('document') . '%');
            });
        }

        $sortBy = $request->input('sort_by', 'name');
        $sortDir = strtolower($request->input('sort_dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        $allowedSort = ['name', 'document'];
        if (!in_array($sortBy, $allowedSort, true)) {
            $sortBy = 'name';
        }

        if ($sortBy === 'document') {
            $etablissementsQuery->orderBy(
                GeneralDocument::select('name')->whereColumn('general_document.id', 'etablissement.doc_id')->limit(1),
                $sortDir
            );
        } else {
            $etablissementsQuery->orderBy('name', $sortDir);
        }

        $etablissements = $etablissementsQuery->paginate(10);
        $etablissements->appends($request->query());

        return view('management.etablissements.index', compact('etablissements'));
    }

    /**
     * Show the form for creating a new establishment.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $documents = GeneralDocument::where('company_id', auth()->user()->company_id)
            ->get();
        
        $existingEtablissements = Etablissement::with('document')
            ->where('company_id', auth()->user()->company_id)
            ->where('is_valid', true)
            ->get();
        
        return view('management.etablissements.create', compact('documents', 'existingEtablissements'));
            
            }

    /**
     * Store a newly created establishment in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        \Log::info('Début création établissement', [
            'request_data' => $request->all(),
            'user_id' => auth()->id(),
            'company_id' => auth()->user()->company_id
        ]);

        $validator = Validator::make($request->all(), [
            'doc_id' => 'required|exists:general_document,id',
            'existingEstablishment' => 'nullable|exists:etablissement,id',
            'newEstablishment' => 'nullable|string|max:255',
        ], [
            'doc_id.required' => __('etablissements.document_required'),
            'doc_id.exists' => __('etablissements.invalid_document'),
            'existingEstablishment.exists' => __('etablissements.invalid_establishment'),
            'newEstablishment.string' => __('etablissements.establishment_must_be_text'),
            'newEstablishment.max' => __('etablissements.establishment_name_too_long'),
        ]);

        if ($validator->fails()) {
            \Log::error('Validation failed', ['errors' => $validator->errors()->toArray()]);
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Vérifier qu'au moins une option est remplie
            if (!$request->filled('newEstablishment') && !$request->filled('existingEstablishment')) {
                \Log::error('Aucune option d\'établissement fournie');
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['existingEstablishment' => __('etablissements.select_or_enter_establishment')]);
            }

            // Vérifier que les deux options ne sont pas remplies en même temps
            if ($request->filled('newEstablishment') && $request->filled('existingEstablishment')) {
                \Log::error('Les deux options d\'établissement sont remplies');
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['existingEstablishment' => __('etablissements.cannot_use_both_options')]);
            }

            \Log::info('Création de l\'établissement', [
                'company_id' => auth()->user()->company_id,
                'doc_id' => $request->doc_id,
                'name' => $request->filled('newEstablishment') ? $request->newEstablishment : null
            ]);

            $etablissement = new Etablissement();
            $etablissement->company_id = auth()->user()->company_id;
            $etablissement->doc_id = $request->doc_id;
            $etablissement->is_valid = true;

            if ($request->filled('newEstablishment')) {
                $etablissement->name = trim($request->input('newEstablishment'));
            } else {
                $existingEtablissement = Etablissement::findOrFail($request->input('existingEstablishment'));
                $etablissement->name = $existingEtablissement->name;
            }

            $etablissement->save();
            \Log::info('Établissement créé avec succès', ['etablissement_id' => $etablissement->id]);

            return redirect()->route('etablissements.index', ['locale' => app()->getLocale()])
                ->with('success', __('etablissements.created_success'));
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la création de l\'établissement', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()
                ->withInput()
                ->with('error', __('etablissements.creation_failed') . ': ' . $e->getMessage());
        }
    }

    /**
     * Display the specified establishment.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($locale, $id)
    {
        $etablissement = Etablissement::with(['company', 'document'])->findOrFail($id);
        return view('management.etablissements.show', compact('etablissement'));
    }

    /**
     * Show the form for editing the specified establishment.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($locale, $id)
    {
        $etablissement = Etablissement::findOrFail($id);
        $documents = GeneralDocument::where('company_id', auth()->user()->company_id)
            ->get();
        return view('management.etablissements.edit', compact('etablissement', 'documents'));
    }

    /**
     * Update the specified establishment in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($locale, $id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'doc_id' => 'required|exists:general_document,id'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $etablissement = Etablissement::findOrFail($id);
        $etablissement->name = $request->name;
        $etablissement->doc_id = $request->doc_id;
        $etablissement->save();

        return redirect()->route('etablissements.index', ['locale' => app()->getLocale()])
            ->with('success', __('etablissements.updated_success'));
    }

    /**
     * Remove the specified establishment from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($locale, $id)
    {
        $etablissement = Etablissement::findOrFail($id);
        $etablissement->delete();

        return redirect()->route('etablissements.index', ['locale' => app()->getLocale()])
            ->with('success', __('etablissements.deleted_success'));
    }

    /**
     * Toggle establishment validity.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function toggleValidity($locale, $id)
    {
        $etablissement = Etablissement::findOrFail($id);
        $etablissement->is_valid = !$etablissement->is_valid;
        $etablissement->save();

        return redirect()->back()
            ->with('success', __('etablissements.validity_updated'));
    }

    /**
     * Handle the selection of an existing establishment.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function select(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'establishment_id' => 'required|exists:etablissement,id'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $etablissement = Etablissement::findOrFail($request->establishment_id);
        
        // Vérifier que l'établissement appartient à la même entreprise
        if ($etablissement->company_id !== auth()->user()->company_id) {
            return redirect()->back()
                ->with('error', __('etablissements.unauthorized'));
        }

        return redirect()->route('etablissements.show', [
            'locale' => app()->getLocale(),
            'id' => $etablissement->id
        ]);
    }

    /**
     * Get establishments by document ID.
     *
     * @param  string  $locale
     * @param  int  $docId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getEstablishmentsByDocument($locale, $docId)
    {
        try {
            \Log::info('Fetching establishments for document', [
                'doc_id' => $docId, 
                'user_id' => auth()->id(), 
                'company_id' => auth()->user()->company_id,
                'locale' => $locale
            ]);
            
            $establishments = Etablissement::where('doc_id', $docId)
                ->where('company_id', auth()->user()->company_id)
                ->select('id', 'name')
                ->get();
            
            \Log::info('Found establishments', [
                'count' => $establishments->count(), 
                'establishments' => $establishments->toArray()
            ]);
            
            return response()->json($establishments);
        } catch (\Exception $e) {
            \Log::error('Error fetching establishments', [
                'error' => $e->getMessage(),
                'doc_id' => $docId,
                'user_id' => auth()->id(),
                'locale' => $locale
            ]);
            return response()->json(['error' => 'Error fetching establishments'], 500);
        }
    }
} 