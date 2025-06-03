<?php

namespace App\Http\Controllers;

use App\Models\EmployerDocument;
use App\Models\GeneralDocument;
use App\Models\Employer;
use App\Models\Etablissement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class EmployerDocumentController extends Controller
{
    /**
     * Display a listing of the employer documents.
     */
    public function index()
    {
        $documents = EmployerDocument::with(['document', 'employer', 'establishment', 'creator', 'approver'])
            ->where('company_id', auth()->user()->company_id)
            ->paginate(10);
        
        return view('management.employer_documents.index', compact('documents'));
    }

    /**
     * Show the form for creating a new employer document.
     */
    public function create()
    {
        $documents = GeneralDocument::where('company_id', auth()->user()->company_id)->get();
        $employers = Employer::where('company_id', auth()->user()->company_id)->get();
        $establishments = Etablissement::where('company_id', auth()->user()->company_id)
            ->get();

        

        $approvers = User::where('company_id', auth()->user()->company_id)
            ->join('users_roles', 'users.id', '=', 'users_roles.user_id')
            ->where('users_roles.role_id', 1)
            ->get();

        return view('management.employer_documents.create', compact('documents', 'employers', 'establishments', 'approvers'));
    }

    /**
     * Store a newly created employer document in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'doc_id' => 'required|exists:general_document,id',
            'employer_id' => 'required|exists:employers,id',
            'etablissement_id' => 'required|exists:etablissement,id',
            'date' => 'required|date',
            'validity' => 'required|date|after:date',
            'proof' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'doc_id.required' => __('employer_documents.document_required'),
            'doc_id.exists' => __('employer_documents.invalid_document'),
            'employer_id.required' => __('employer_documents.employer_required'),
            'employer_id.exists' => __('employer_documents.invalid_employer'),
            'etablissement_id.required' => __('employer_documents.establishment_required'),
            'etablissement_id.exists' => __('employer_documents.invalid_establishment'),
            'date.required' => __('employer_documents.date_required'),
            'date.date' => __('employer_documents.invalid_date'),
            'validity.required' => __('employer_documents.validity_required'),
            'validity.date' => __('employer_documents.invalid_validity'),
            'validity.after' => __('employer_documents.validity_after_date'),
            'proof.required' => __('employer_documents.proof_required'),
            'proof.file' => __('employer_documents.invalid_proof'),
            'proof.mimes' => __('employer_documents.invalid_proof_type'),
            'proof.max' => __('employer_documents.proof_too_large'),
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $proofPath = $request->file('proof')->store('employer_documents', 'public');

            $document = new EmployerDocument();
            $document->doc_id = $request->doc_id;
            $document->employer_id = $request->employer_id;
            $document->etablissement_id = $request->etablissement_id;
            $document->date = $request->date;
            $document->validity = $request->validity;
            $document->proof = $proofPath;
            $document->company_id = auth()->user()->company_id;
            $document->is_approuved = false;
            $document->approved_by = null;
            $document->creator_id = auth()->id();
            $document->is_notified = false;

            $document->save();

            return redirect()->route('employer-documents.index', ['locale' => app()->getLocale()])
                ->with('success', __('employer_documents.created_success'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', __('employer_documents.creation_failed') . ': ' . $e->getMessage());
        }
    }

    /**
     * Display the specified employer document.
     */
    public function show($locale, $id)
    {
        $document = EmployerDocument::with(['document', 'employer', 'establishment', 'creator', 'approver'])
            ->findOrFail($id);

        return view('management.employer_documents.show', compact('document'));
    }

    /**
     * Show the form for editing the specified employer document.
     */
    public function edit($locale, $id)
    {
        $document = EmployerDocument::findOrFail($id);
        $documents = GeneralDocument::where('company_id', auth()->user()->company_id)->get();
        $employers = Employer::where('company_id', auth()->user()->company_id)->get();
        $establishments = Etablissement::where('company_id', auth()->user()->company_id)
            ->where('is_valid', true)
            ->get();

        return view('management.employer_documents.edit', compact('document', 'documents', 'employers', 'establishments'));
    }

    /**
     * Update the specified employer document in storage.
     */
    public function update(Request $request, $locale, $id)
    {
        $validator = Validator::make($request->all(), [
            'doc_id' => 'required|exists:general_document,id',
            'employer_id' => 'required|exists:employers,id',
            'etablissement_id' => 'required|exists:etablissement,id',
            'date' => 'required|date',
            'validity' => 'required|date|after:date',
            'proof' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $document = EmployerDocument::findOrFail($id);

            if ($request->hasFile('proof')) {
                // Delete old proof file
                if ($document->proof) {
                    Storage::disk('public')->delete($document->proof);
                }
                $proofPath = $request->file('proof')->store('employer_documents', 'public');
                $document->proof = $proofPath;
            }

            $document->doc_id = $request->doc_id;
            $document->employer_id = $request->employer_id;
            $document->etablissement_id = $request->etablissement_id;
            $document->date = $request->date;
            $document->validity = $request->validity;

            $document->save();

            return redirect()->route('employer-documents.index', ['locale' => app()->getLocale()])
                ->with('success', __('employer_documents.updated_success'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', __('employer_documents.update_failed') . ': ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified employer document from storage.
     */
    public function destroy($locale, $id)
    {
        try {
            $document = EmployerDocument::findOrFail($id);
            
            // Delete proof file
            if ($document->proof) {
                Storage::disk('public')->delete($document->proof);
            }
            
            $document->delete();

            return redirect()->route('employer-documents.index', ['locale' => app()->getLocale()])
                ->with('success', __('employer_documents.deleted_success'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', __('employer_documents.deletion_failed') . ': ' . $e->getMessage());
        }
    }

    /**
     * Approve the specified employer document.
     */
    public function approve($locale, $id)
    {
        try {
            $document = EmployerDocument::findOrFail($id);
            $document->is_approuved = true;
            $document->approved_by = auth()->id();
            $document->save();

            return redirect()->back()
                ->with('success', __('employer_documents.approved_success'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', __('employer_documents.approval_failed') . ': ' . $e->getMessage());
        }
    }

    /**
     * Toggle notification status of the specified employer document.
     */
    public function toggleNotification($locale, $id)
    {
        try {
            $document = EmployerDocument::findOrFail($id);
            $document->is_notified = !$document->is_notified;
            $document->save();

            return redirect()->back()
                ->with('success', __('employer_documents.notification_updated'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', __('employer_documents.notification_update_failed') . ': ' . $e->getMessage());
        }
    }

    /**
     * Show the form for requesting a new document with new establishment.
     */
    public function request()
    {
        $employers = Employer::where('company_id', auth()->user()->company_id)->get();

       
        $approvers = User::where('company_id', auth()->user()->company_id)
            ->join('users_roles', 'users.id', '=', 'users_roles.user_id')
            ->where('users_roles.role_id', 1)
            ->get();

        return view('management.employer_documents.request', compact('employers', 'approvers'));
    }

    /**
     * Store a newly requested document with new establishment.
     */
    public function storeRequest($locale, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'employer_id' => 'required|exists:employers,id',
            'new_document_name' => 'required|string|max:255',
            'new_establishment_name' => 'required|string|max:255',
            'date' => 'required|date',
            'validity' => 'required|date|after:date',
            'proof' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'approvers' => 'nullable|array',
            'approvers.*' => 'exists:users,id'
        ], [
            'employer_id.required' => __('employer_documents.employer_required'),
            'employer_id.exists' => __('employer_documents.invalid_employer'),
            'new_document_name.required' => __('employer_documents.document_name_required'),
            'new_document_name.max' => __('employer_documents.document_name_too_long'),
            'new_establishment_name.required' => __('employer_documents.establishment_name_required'),
            'new_establishment_name.max' => __('employer_documents.establishment_name_too_long'),
            'date.required' => __('employer_documents.date_required'),
            'date.date' => __('employer_documents.invalid_date'),
            'validity.required' => __('employer_documents.validity_required'),
            'validity.date' => __('employer_documents.invalid_validity'),
            'validity.after' => __('employer_documents.validity_after_date'),
            'proof.required' => __('employer_documents.proof_required'),
            'proof.file' => __('employer_documents.invalid_proof'),
            'proof.mimes' => __('employer_documents.invalid_proof_type'),
            'proof.max' => __('employer_documents.proof_too_large'),
            'approvers.array' => __('employer_documents.invalid_approvers'),
            'approvers.*.exists' => __('employer_documents.invalid_approver')
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Start transaction
            DB::beginTransaction();

            // Create new document
            $document = new GeneralDocument();
            $document->id = GeneralDocument::max('id') + 1;
            $document->name = $request->new_document_name;
            $document->company_id = auth()->user()->company_id;
            $document->save();
            

            // Create new establishment
            $establishment = new Etablissement();
            $establishment->id = Etablissement::max('id') + 1;
            $establishment->name = $request->new_establishment_name;
            $establishment->doc_id = $document->id;
            $establishment->company_id = auth()->user()->company_id;
            $establishment->is_valid = true;
            $establishment->save();

            // Store proof file
            $proofPath = $request->file('proof')->store('employer_documents', 'public');

            // Create employer document
            $employerDocument = new EmployerDocument();
            $employerDocument->doc_id = $document->id;
            $employerDocument->employer_id = $request->employer_id;
            $employerDocument->etablissement_id = $establishment->id;
            $employerDocument->date = $request->date;
            $employerDocument->validity = $request->validity;
            $employerDocument->proof = $proofPath;
            $employerDocument->company_id = auth()->user()->company_id;
            $employerDocument->is_approuved = false;
            $employerDocument->approved_by = null;
            $employerDocument->creator_id = auth()->id();
            $employerDocument->is_notified = false;
            $employerDocument->save();

            // If approvers are selected, store them
            if ($request->has('approvers')) {
                foreach ($request->approvers as $approverId) {
                    // You might want to create a pivot table for this
                    // For now, we'll just store the first approver
                    $employerDocument->approved_by = $approverId;
                    break;
                }
                $employerDocument->save();
            }

            DB::commit();

            return redirect()->route('employer-documents.index', ['locale' => app()->getLocale()])
                ->with('success', __('employer_documents.request_created_success'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', __('employer_documents.request_creation_failed') . ': ' . $e->getMessage());
        }
    }
} 
