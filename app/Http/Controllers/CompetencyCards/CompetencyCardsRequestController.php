<?php

namespace App\Http\Controllers\CompetencyCards;

use App\Http\Controllers\Controller;
use App\Mail\CompetencyCardApprovalRequest;
use App\Models\TrainingService;
use App\Models\User;
use App\Models\Competency; // assuming you have a Competency model
use App\Models\CompetencyCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class CompetencyCardsRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function list()
    {
        return $this->index();
    }

    public function index(Request $request)
    {
        if ($redirect = $this->redirectIfContractorWithoutEmployer($this->locale)) {
            return $redirect;
        }

        $users = User::whereHas('role_user', function($query) {
            $query->whereIn('role_id', [1, 5]); // 1 for super_trainer, 5 for trainer
        })
        ->where('company_id', $this->company->id)
        ->where('is_deleted', 0)
        ->orderBy('lname')
        ->orderBy('fname')
        ->get();

        $competencies = CompetencyCard::where('company_id', $this->company->id)->get();

        $pendingQuery = CompetencyCard::where('approved', 0)
            ->where('company_id', $this->company->id);

        $approvedQuery = CompetencyCard::where('approved', 1)
            ->where('company_id', $this->company->id);

        if ($request->filled('training_service')) {
            $pendingQuery->where('training_service', 'like', '%' . $request->input('training_service') . '%');
            $approvedQuery->where('training_service', 'like', '%' . $request->input('training_service') . '%');
        }

        if ($request->filled('competency_name')) {
            $pendingQuery->where('competency_name', 'like', '%' . $request->input('competency_name') . '%');
            $approvedQuery->where('competency_name', 'like', '%' . $request->input('competency_name') . '%');
        }

        $sortBy = $request->input('sort_by', 'competency_name');
        $sortDir = strtolower($request->input('sort_dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        $allowedSort = ['training_service', 'competency_name'];
        if (!in_array($sortBy, $allowedSort, true)) {
            $sortBy = 'competency_name';
        }

        $pending_competency_cards = $pendingQuery->reorder()->orderBy($sortBy, $sortDir)->get();
        $approved_competency_cards = $approvedQuery->reorder()->orderBy($sortBy, $sortDir)->get();

        return view('management.competency_cards.competency_cards_requests_create', compact('competencies','users','pending_competency_cards','approved_competency_cards'));
    }

    /**   
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('management.competency_cards.competency_cards_requests_create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store($locale,Request $request)
    {
        //
        try {
            $request->validate([
                'competency_name' => [
                    'required',
                    'string',
                    'max:255',
                    Competency::uniqueNameRule($this->company->id),
                ],
                'training_service' => 'required|string|max:255',
                'coursePlan' => 'nullable|mimes:pdf,docx,jpg,jpeg,png|max:2048',
                'approved' => 'nullable|boolean',
                'approved_by' => 'required|array|min:1',
                'approved_by.*' => 'required|exists:users,id',
                'created_by' => 'nullable|exists:users,id',
            ], Competency::validationMessages());

            $selectedApproverIds = collect($request->input('approved_by', []))
                ->filter()
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values();

            $validatedApproverIds = $this->validateCompetencyCardApprovers($selectedApproverIds->all());

            $competencycards = new CompetencyCard();
            $competencycards->competency_name = $request->input('competency_name');
            $competencycards->training_service = $request->input('training_service');
            $competencycards->approved = 0;
            $competencycards->approvers = array_map('intval', $validatedApproverIds);
            $competencycards->approved_by = null;
            $competencycards->created_by = $request->input('created_by');
            $competencycards->company_id = auth()->user()->company_id;
            // Gestion du fichier 'coursePlan'
            if ($request->hasFile('coursePlan')) {
                $file = $request->file('coursePlan');
                $fileExtension = $file->getClientOriginalExtension();
                $filePath = '';

                if (in_array($fileExtension, ['pdf', 'docx'])) {
                    $filePath = $file->store("course-plans/{$fileExtension}s", 'public');
                } elseif (in_array($fileExtension, ['jpg', 'jpeg', 'png'])) {
                    $filePath = $file->store('course-plans/images', 'public');
                }

                $competencycards->curriculum = $filePath;
            }
            $competencycards->save();

            if (!empty($validatedApproverIds)) {
                $approvers = User::whereIn('id', $validatedApproverIds)
                    ->where('company_id', auth()->user()->company_id)
                    ->where('is_deleted', 0)
                    ->get();

                foreach ($approvers as $approver) {
                    $approverRecipients = \App\Helper\MailHelper::resolveUserRecipients($approver);
                    if ($approverRecipients['to']) {
                        \App\Helper\MailHelper::send(
                            $approverRecipients['to'],
                            new CompetencyCardApprovalRequest($competencycards, $approver, auth()->user()),
                            $approverRecipients['cc'],
                            'Competency card approval - ' . \App\Helper\MailHelper::recipientToString($approverRecipients['to'])
                        );
                    }
                }
            }

            if ($request->ajax()) {
                # code...
                return response()->json($competencycards);
            }
            return redirect()->route('competencycardrequests.index', $locale)->with('success', 'Carte Competence créé avec succès!');
        } catch (\Exception $e) {
            // Capture et affichage de l'erreur
            return redirect()->back()->with('error', 'Une erreur est survenue : ' . $e->getMessage());
        }
    }

    /**
     * Display competency card request details (approver page).
     */
    public function show($locale, $id)
    {
        if ($redirect = $this->redirectIfContractorWithoutEmployer($this->locale)) {
            return $redirect;
        }

        $competencyCard = CompetencyCard::where('id', $id)
            ->where('company_id', $this->company->id)
            ->firstOrFail();

        $approverIds = $competencyCard->getApproverIds();
        $approverUsers = collect();

        if (!empty($approverIds)) {
            $usersById = User::whereIn('id', $approverIds)->get()->keyBy('id');
            $approverUsers = collect($approverIds)
                ->map(fn ($approverId) => $usersById->get((int) $approverId))
                ->filter();
        }

        $validatedByUser = null;
        if ($competencyCard->approved && $competencyCard->approved_by) {
            $validatedByUser = User::find($competencyCard->approved_by);
        }

        $canApprove = $competencyCard->userCanApprove();

        return view('management.competency_cards.competency_cards_requests_show', compact(
            'competencyCard',
            'canApprove',
            'approverUsers',
            'approverIds',
            'validatedByUser'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $competencies = Competency::where('company_id', $this->company->id)->get(); // assuming you have a Competency model
        return view('management.competency_cards.competency_cards_requests_edit', compact('competencies'));
    
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($locale, Request $request, $id)
    {
    try {
        // Validation des données
        $request->validate([
            'competency_name' => 'required|string|max:255',
            'training_service' => 'required|string|max:255',
            'coursePlan' => 'nullable|mimes:pdf,docx,jpg,jpeg,png|max:2048',
            'approved' => 'nullable|boolean',
            'approved_by' => 'nullable|exists:users,id',
            'created_by' => 'nullable|exists:users,id',
        ]);

        // Recherche de la carte de compétence
        $competencycards = CompetencyCard::findOrFail($id);

        // Mise à jour des champs (sans modifier le statut d'approbation)
        $competencycards->competency_name = $request->input('competency_name');
        $competencycards->training_service = $request->input('training_service');
        $competencycards->company_id = auth()->user()->company_id;

       
        // Gestion du fichier 'coursePlan'
        if ($request->hasFile('coursePlan')) {
            $file = $request->file('coursePlan');
            $fileExtension = $file->getClientOriginalExtension();
            $filePath = '';

            // Définir le chemin de stockage en fonction de l'extension
            if (in_array($fileExtension, ['pdf', 'docx'])) {
                $filePath = $file->store("course-plans/{$fileExtension}s", 'public');
            } elseif (in_array($fileExtension, ['jpg', 'jpeg', 'png'])) {
                $filePath = $file->store('course-plans/images', 'public');
            }

            // Assigner le chemin du fichier au champ 'curriculum'
            $competencycards->curriculum = $filePath;
        }

        // Sauvegarder les changements
        $competencycards->save();

        // Retourner une réponse JSON si la requête est AJAX
        if ($request->ajax()) {
            return response()->json([
                'message' => 'Carte de compétence mise à jour avec succès',
                'competencycards' => $competencycards,
            ]);
        }

        // Redirection en cas de succès
        return redirect()->route('competencycardrequests.index', $locale)
                         ->with('success', 'Carte Compétence mise à jour avec succès!');
    } catch (\Exception $e) {
        // Gestion des erreurs
        return redirect()->back()->with('error', 'Une erreur est survenue : ' . $e->getMessage());
    }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, $id)
    {
        try {
            $competencycards = CompetencyCard::where('id', $id)
                ->where('company_id', $this->company->id)
                ->firstOrFail();
            
            $competencycards->delete();
            
            return redirect()->route('competencycardrequests.index', $locale)
                ->with('success', __('users.competency_card_deleted_successfully'));
        } catch (\Exception $e) {
            return redirect()->route('competencycardrequests.index', $locale)
                ->with('error', __('users.competency_card_delete_error') . ': ' . $e->getMessage());
        }
    }

    /**
     * Download the curriculum file
     *
     * @param string $locale
     * @param int $id
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\RedirectResponse
     */
// ✅ Nouvelle méthode avec un nom spécifique
    public function downloadCompetencyCard($locale, $id)
    {
        try {
            $competencyCard = CompetencyCard::where('id', $id)
                ->where('company_id', $this->company->id)
                ->firstOrFail();
            
            if (!$competencyCard->curriculum) {
                return redirect()->back()->with('error', __('users.file_not_found'));
            }

            $filePath = storage_path('app/public/' . $competencyCard->curriculum);
            
            if (!file_exists($filePath)) {
                return redirect()->back()->with('error', __('users.file_not_found'));
            }

            return response()->download($filePath, basename($competencyCard->curriculum));
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', __('users.download_failed') . ': ' . $e->getMessage());
        }
    }

    /**
     * View the curriculum file without downloading
     *
     * @param string $locale
     * @param int $id
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\RedirectResponse
     */
    public function viewCurriculum($locale, $id)
    {
        try {
            $competencyCard = CompetencyCard::where('id', $id)
                ->where('company_id', $this->company->id)
                ->firstOrFail();
            
            if (!$competencyCard->curriculum) {
                return redirect()->back()->with('error', __('users.file_not_found'));
            }

            $filePath = storage_path('app/public/' . $competencyCard->curriculum);
            
            if (!file_exists($filePath)) {
                return redirect()->back()->with('error', __('users.file_not_found'));
            }

            // Get the file mime type
            $mimeType = mime_content_type($filePath);

            // For PDFs and images, we can display them directly in the browser
            if (in_array($mimeType, ['application/pdf', 'image/jpeg', 'image/png', 'image/gif'])) {
                return response()->file($filePath, [
                    'Content-Type' => $mimeType,
                    'Content-Disposition' => 'inline; filename="' . basename($competencyCard->curriculum) . '"'
                ]);
            }

            // For other file types (like docx), we'll force download
            return response()->download($filePath, basename($competencyCard->curriculum));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', __('users.view_failed') . ': ' . $e->getMessage());
        }
    }

    /**
     * Approve a competency card request.
     */
    public function approve($locale, Request $request, $id)
    {
        try {
            $competencyCard = CompetencyCard::where('id', $id)
                ->where('company_id', $this->company->id)
                ->where('approved', 0)
                ->firstOrFail();

            if (!$competencyCard->userCanApprove()) {
                return redirect()->route('competencycardrequests.show', ['locale' => $locale, 'id' => $id])
                    ->with('error', __('users.competency_card_approve_unauthorized'));
            }

            Validator::make(
                [
                    'name' => $competencyCard->competency_name,
                    'prefix' => trim((string) $request->input('prefix')),
                ],
                [
                    'name' => ['required', 'string', 'max:255', Competency::uniqueNameRule($this->company->id)],
                    'prefix' => ['required', 'string', 'max:255', Competency::uniquePrefixRule($this->company->id)],
                ],
                Competency::validationMessages()
            )->validate();

            $prefix = trim($request->input('prefix'));

            DB::transaction(function () use ($competencyCard, $prefix) {
                $competencyCard->approved = 1;
                $competencyCard->approved_by = auth()->id();
                $competencyCard->save();

                $competency = Competency::create([
                    'name' => $competencyCard->competency_name,
                    'prefix' => $prefix,
                    'company_id' => $this->company->id,
                ]);

                TrainingService::create([
                    'name' => $competencyCard->training_service,
                    'company_id' => $this->company->id,
                    'competency_id' => $competency->id,
                    'curriculum' => $competencyCard->curriculum,
                ]);
            });

            return redirect()->route('competencycardrequests.index', $locale)
                ->with('success', __('users.competency_card_approved_successfully'));
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            return redirect()->route('competencycardrequests.show', ['locale' => $locale, 'id' => $id])
                ->with('error', __('users.competency_card_approve_error') . ': ' . $e->getMessage());
        }
    }

    /**
     * Refuse (delete) a pending competency card request.
     */
    public function refuse($locale, $id)
    {
        try {
            $competencyCard = CompetencyCard::where('id', $id)
                ->where('company_id', $this->company->id)
                ->where('approved', 0)
                ->firstOrFail();

            if (!$competencyCard->userCanApprove()) {
                return redirect()->route('competencycardrequests.index', $locale)
                    ->with('error', __('users.competency_card_approve_unauthorized'));
            }

            $competencyCard->delete();

            return redirect()->route('competencycardrequests.index', $locale)
                ->with('success', __('users.competency_card_refused_successfully'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', __('users.competency_card_refuse_error') . ': ' . $e->getMessage());
        }
    }

    /**
     * @param  array<int>  $approverIds
     * @return array<int>
     */
    private function validateCompetencyCardApprovers(array $approverIds): array
    {
        $approverIds = collect($approverIds)
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($approverIds->isEmpty()) {
            throw new \InvalidArgumentException(__('users.competency_card_approvers_required'));
        }

        $validatedIds = User::whereIn('id', $approverIds)
            ->where('company_id', $this->company->id)
            ->where('is_deleted', 0)
            ->whereHas('role_user', function ($query) {
                $query->whereIn('role_id', [1, 5]);
            })
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values();

        if ($validatedIds->count() !== $approverIds->count()) {
            throw new \InvalidArgumentException(__('users.competency_card_approvers_invalid'));
        }

        return $validatedIds->all();
    }
}
