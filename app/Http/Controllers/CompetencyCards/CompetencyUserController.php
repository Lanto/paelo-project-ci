<?php

namespace App\Http\Controllers\CompetencyCards;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CompetencyUser;
use App\Models\Employer;
use App\Models\TrainingService;
use App\Models\User;
use App\Models\Competency; // assuming you have a Competency model
use App\Services\LogService;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class CompetencyUserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function list(Request $request)
    {
        $query = $this->buildListQuery($request);

        $sortBy = $request->input('sort_by', 'user_lname');
        $sortDir = strtolower($request->input('sort_dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        $allowedSort = ['user_lname', 'user_fname', 'matricule', 'employer', 'user_name', 'user_status', 'service_name', 'competency_name', 'date_of_issue', 'validity', 'validate', 'certificate'];
        if (!in_array($sortBy, $allowedSort, true)) {
            $sortBy = 'user_lname';
        }

        $orderedQuery = $query
            ->join('users', 'users.id', '=', 'user_competencies.user_id')
            ->select('user_competencies.*');

        $activeStatuses = implode(',', array_map('intval', User::STATUSES_ACTIVE));

        match ($sortBy) {
            'user_lname', 'user_name' => $orderedQuery
                ->orderBy('users.lname', $sortDir)
                ->orderBy('users.fname', $sortDir),
            'user_fname' => $orderedQuery
                ->orderBy('users.fname', $sortDir)
                ->orderBy('users.lname', $sortDir),
            'matricule' => $orderedQuery->orderBy('users.uid', $sortDir),
            'employer' => $orderedQuery->orderBy(
                Employer::select('name')->whereColumn('employers.id', 'users.employer_id')->limit(1),
                $sortDir
            ),
            'user_status' => $orderedQuery->orderByRaw(
                "CASE WHEN users.status IN ({$activeStatuses}) THEN 1 ELSE 0 END {$sortDir}"
            ),
            'service_name' => $orderedQuery->orderBy(
                TrainingService::select('name')->whereColumn('training_services.id', 'user_competencies.service_id')->limit(1),
                $sortDir
            ),
            'competency_name' => $orderedQuery->orderBy(
                Competency::select('name')->whereColumn('competency.id', 'user_competencies.competency_id')->limit(1),
                $sortDir
            ),
            'date_of_issue' => $orderedQuery->orderBy('user_competencies.date', $sortDir),
            'validity' => $orderedQuery->orderBy('user_competencies.validity', $sortDir),
            'validate' => $orderedQuery->orderByRaw(
                'CASE
                    WHEN user_competencies.validity IS NULL OR user_competencies.validity = 0 THEN 1
                    WHEN user_competencies.date IS NOT NULL
                         AND DATE_ADD(user_competencies.date, INTERVAL user_competencies.validity YEAR) >= CURDATE() THEN 1
                    ELSE 0
                END ' . $sortDir
            ),
            'certificate' => $orderedQuery->orderBy('user_competencies.certification', $sortDir),
            default => $orderedQuery
                ->orderBy('users.lname', $sortDir)
                ->orderBy('users.fname', $sortDir),
        };

        $orderedQuery->orderBy('user_competencies.id');

        $perPage = $request->input('per_page');
        if ($perPage === 'all') {
            $count = (clone $orderedQuery)->count();
            $competencyUsers = $orderedQuery->paginate($count ?: 1)->appends($request->except('page'));
        } else {
            $competencyUsers = $orderedQuery->paginate(10)->appends($request->except('page'));
        }

        $canEditModal = !in_array(auth()->user()->role_user->role->id, [2, 3, 5]);
        $users = collect();
        $competencies = collect();
        $services = collect();

        if ($canEditModal) {
            $usersQuery = User::where('company_id', $this->company->id)
                ->where('is_deleted', 0)
                ->select('id', 'fname', 'lname', 'uid')
                ->orderBy('fname')
                ->orderBy('lname');

            if (auth()->user()->role_user->role_id == 6) {
                $usersQuery->where('employer_id', auth()->user()->employer_id);
            }

            $users = $usersQuery->get();
            $competencies = Competency::where('company_id', $this->company->id)
                ->select('id', 'name')
                ->orderBy('name')
                ->get();
            $services = TrainingService::where('company_id', $this->company->id)
                ->select('id', 'name', 'competency_id')
                ->orderBy('name')
                ->get();
        }

        return view('management.competency_cards.competency_users_list', compact(
            'competencyUsers',
            'services',
            'users',
            'competencies',
            'canEditModal'
        ));
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        //$competencyUsers = CompetencyUser::all();

        if (auth()->user()->role_user->role_id == 6) {

            $competencyUsers = CompetencyUser::with(['competency', 'service', 'user'])
                ->where('company_id', $this->company->id)
                ->where('employer_id', auth()->user()->employer_id)
                ->get();
        } else {
            $competencyUsers = CompetencyUser::with(['competency', 'service', 'user'])
                ->where('company_id', $this->company->id)
                ->get();
        }
        $competencies = Competency::where('company_id', $this->company->id)->get();;
        $services = TrainingService::where('company_id', $this->company->id)->orderBy('name')->get();
        $users = User::where('company_id', $this->company->id)
            ->whereIn('status', User::STATUSES_ACTIVE)
            ->where('is_deleted', 0)
            ->orderBy('fname')
            ->orderBy('lname')
            ->get();
        return view('management.competency_cards.competency_users', compact('competencyUsers', 'users', 'competencies', 'services'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $selectedUserId = $request->input('userID', $request->input('user_id'));

        $usersQuery = User::where('company_id', auth()->user()->company_id)
            ->where('is_deleted', 0)
            ->where(function ($query) use ($selectedUserId) {
                $query->whereIn('status', User::STATUSES_ACTIVE);
                // L'employé créé par un contracteur responsable est souvent temporaire
                // ou en attente d'approbation : il doit quand même être présélectionné.
                if ($selectedUserId) {
                    $query->orWhere('id', $selectedUserId);
                }
            })
            ->orderBy('fname')
            ->orderBy('lname');

        if (auth()->user()->role_user->role_id == 6) {
            $usersQuery->where('employer_id', auth()->user()->employer_id);
        }

        $users = $usersQuery->get();
        $competencies = Competency::where('company_id', auth()->user()->company_id)->get(); // assuming you have a Competency model
        $services = TrainingService::where('company_id', auth()->user()->company_id)->orderBy('name')->get();
        return view('management.competency_cards.competency_users', compact('users', 'competencies', 'services', 'selectedUserId'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store($locale, Request $request)
    {
        $request->validate([
            'user_id' => 'nullable',
            'competency_id' => 'required',
            'service_id' => ['required', function ($attribute, $value, $fail) use ($request) {
                if (!$this->serviceBelongsToCompetency($request, $value)) {
                    $fail(__('users.invalid_service'));
                }
            }],
            'date' => 'required|date',
            'validity' => 'nullable|integer|min:0',
            'coursePlan' => 'nullable|mimes:pdf,docx,jpg,jpeg,png|max:2048',
        ]);

        if ($this->competencyAlreadyAssigned($request)) {
            return $this->duplicateCompetencyResponse($request);
        }

        try {
            // Création d'un nouvel objet CompetencyUser
            $competencyUser = new CompetencyUser();
            $competencyUser->user_id = $request->input('user_id');
            $competencyUser->competency_id = $request->input('competency_id');
            $competencyUser->service_id = $request->input('service_id');
            $competencyUser->date = $request->input('date');
            // 0 = valide à vie (défaut si non renseigné)
            $competencyUser->validity = $request->filled('validity') ? (int) $request->input('validity') : 0;
            $competencyUser->company_id = auth()->user()->company_id;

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

                $competencyUser->certification = $filePath;
            }

            // Sauvegarde des données
            $competencyUser->save();

            // Réponse Ajax ou redirection
            if ($request->ajax()) {
                return response()->json($competencyUser);
            }

            if ($request->input('return_to') === 'temporary' && $request->filled('user_id')) {
                return redirect()->route('users.view', [
                    'locale' => $locale,
                    'id' => $request->input('user_id'),
                    'tab' => 'competency',
                ])->with('success', 'Service créé avec succès!');
            }

            if ($this->shouldReturnToUserFolder($request)) {
                return redirect()->route('users.view', [
                    'locale' => $locale,
                    'id' => $request->input('user_id'),
                    'tab' => 'competency',
                ])->with('success', 'Service créé avec succès!');
            }

            return redirect()->route('competencyuser.list', $locale)->with('success', 'Service créé avec succès!');
        } catch (QueryException $e) {
            if (($e->errorInfo[1] ?? null) == 1062) {
                return $this->duplicateCompetencyResponse($request);
            }

            return $this->competencyUserErrorResponse($request);
        } catch (\Exception $e) {
            return $this->competencyUserErrorResponse($request);
        }
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $competencyUser = CompetencyUser::find($id);
        $services = TrainingService::where('company_id', $this->company->id)->get();;
        $users = User::where('company_id', $this->company->id)->get();
        $competencies = Competency::where('company_id', $this->company->id)->get(); // assuming you have a Competency model
        return view('management.competancy_cards.competencyuser.edit', compact('competencyUser', 'users', 'competencies', 'services'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($locale, Request $request, $id)
    {
        $request->validate([
            'user_id' => 'nullable',
            'competency_id' => 'required',
            'service_id' => ['required', function ($attribute, $value, $fail) use ($request) {
                if (!$this->serviceBelongsToCompetency($request, $value)) {
                    $fail(__('users.invalid_service'));
                }
            }],
            'date' => 'required|date',
            'validity' => 'nullable|integer|min:0',
            'coursePlan' => 'nullable|mimes:pdf,docx,jpg,jpeg,png|max:2048',
        ]);

        if ($this->competencyAlreadyAssigned($request, $id)) {
            return $this->duplicateCompetencyResponse($request);
        }

        try {
            // Récupérer l'objet CompetencyUser existant
            $competencyUser = CompetencyUser::findOrFail($id); // Trouve ou échoue si non trouvé

            // Mise à jour des champs
            $competencyUser->user_id = $request->input('user_id');
            $competencyUser->competency_id = $request->input('competency_id');
            $competencyUser->service_id = $request->input('service_id');
            $competencyUser->date = $request->input('date');
            // 0 = valide à vie (défaut si non renseigné)
            $competencyUser->validity = $request->filled('validity') ? (int) $request->input('validity') : 0;
            $competencyUser->company_id = auth()->user()->company_id;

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

                // Mettre à jour le chemin du fichier de certification
                $competencyUser->certification = $filePath;
            }

            // Sauvegarde des données mises à jour
            $competencyUser->save();

            // Réponse Ajax ou redirection
            if ($request->ajax()) {
                return response()->json($competencyUser);
            }

            return redirect()->route('competencyuser.list', $locale)->with('success', 'Service mis à jour avec succès!');
        } catch (QueryException $e) {
            if (($e->errorInfo[1] ?? null) == 1062) {
                return $this->duplicateCompetencyResponse($request);
            }

            return $this->competencyUserErrorResponse($request);
        } catch (\Exception $e) {
            return $this->competencyUserErrorResponse($request);
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  string  $locale
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($locale, $id)
    {
        try {
            $competencyUser = CompetencyUser::with(['user', 'competency'])
                ->where('id', $id)
                ->where('company_id', $this->company->id)
                ->firstOrFail();

            LogService::logCompetencyCardDeletion($competencyUser, Auth::id());
            
            $competencyUser->delete();
            
            return redirect()->route('competencyuser.list', $locale)
                ->with('success', __('users.competency_user_deleted_successfully'));
        } catch (\Exception $e) {
            return redirect()->route('competencyuser.list', $locale)
                ->with('error', __('users.competency_user_delete_error') . ': ' . $e->getMessage());
        }
    }

    /**
     * Export competency users to Excel file
     */
    public function export(Request $request)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers
        $row = 1;
        $sheet->setCellValue('A' . $row, __('#'));
        $sheet->setCellValue('B' . $row, __('users.last_name'));
        $sheet->setCellValue('C' . $row, __('users.first_name'));
        $sheet->setCellValue('D' . $row, __('app.matricule'));
        $sheet->setCellValue('E' . $row, __('users.employer'));
        $sheet->setCellValue('F' . $row, __('app.user_status'));
        $sheet->setCellValue('G' . $row, __('users.competency'));
        $sheet->setCellValue('H' . $row, __('users.service'));
        $sheet->setCellValue('I' . $row, __('users.Date_of_issue'));
        $sheet->setCellValue('J' . $row, __('users.Validity_in_years'));
        $sheet->setCellValue('K' . $row, __('users.validate'));
        $sheet->setCellValue('L' . $row, __('users.certificate'));

        $competencyUsers = $this->buildListQuery($request)
            ->join('users', 'users.id', '=', 'user_competencies.user_id')
            ->orderBy('users.fname')
            ->orderBy('users.lname')
            ->orderBy('user_competencies.id')
            ->select('user_competencies.*')
            ->get();

        $row = 2;
        foreach ($competencyUsers as $index => $competencyUser) {
            $userStatus = $competencyUser->user
                ? User::statusLabel((int) $competencyUser->user->status)
                : '—';

            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, optional($competencyUser->user)->lname);
            $sheet->setCellValue('C' . $row, optional($competencyUser->user)->fname);
            $sheet->setCellValue('D' . $row, optional($competencyUser->user)->uid);
            $sheet->setCellValue('E' . $row, optional(optional($competencyUser->user)->employer)->name);
            $sheet->setCellValue('F' . $row, $userStatus);
            $sheet->setCellValue('G' . $row, optional($competencyUser->competency)->name);
            $sheet->setCellValue('H' . $row, optional($competencyUser->service)->name);
            $sheet->setCellValue('I' . $row, $competencyUser->date);
            $sheet->setCellValue('J' . $row, ($competencyUser->validity ?? 0) . ' ' . __('users.years'));
            $sheet->setCellValue('K' . $row, $competencyUser->is_valid ? __('app.yes') : __('app.no'));
            $sheet->setCellValue('L' . $row, $competencyUser->has_certificate ? __('app.yes') : __('app.no'));
            $row++;
        }

        // Auto size columns
        foreach (range('A', 'L') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Auto filter first line
        $sheet->setAutoFilter('A1:L1');

        // Create Excel file
        $writer = new Xlsx($spreadsheet);
        $filename = 'competency_users_' . date('Y-m-d') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    /**
     * Display the specified competency user details.
     */
    public function view($locale, $id)
    {
        try {
            $competencyUser = CompetencyUser::with(['user', 'competency', 'service'])
                ->where('company_id', auth()->user()->company_id)
                ->findOrFail($id);

            // Vérifier si le fichier existe
            if ($competencyUser->certification) {
                $filePath = storage_path('app/public/' . $competencyUser->certification);
                if (!file_exists($filePath)) {
                    // Si le fichier n'existe pas, on met le chemin à null
                    $competencyUser->certification = null;
                }
            }

            return view('management.users.competency-user-view', compact('competencyUser'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', __('users.error_loading_certification') . ': ' . $e->getMessage());
        }
    }

    private function serviceBelongsToCompetency(Request $request, $serviceId): bool
    {
        return TrainingService::where('company_id', auth()->user()->company_id)
            ->where('id', $serviceId)
            ->where('competency_id', $request->input('competency_id'))
            ->exists();
    }

    private function competencyAlreadyAssigned(Request $request, $ignoreId = null): bool
    {
        $query = CompetencyUser::where('user_id', $request->input('user_id'))
            ->where('competency_id', $request->input('competency_id'))
            ->where('service_id', $request->input('service_id'));

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        return $query->exists();
    }

    private function shouldReturnToUserFolder(Request $request): bool
    {
        return $request->filled('user_id')
            && (int) optional(auth()->user()->role_user)->role_id === 6;
    }

    private function duplicateCompetencyResponse(Request $request)
    {
        $message = __('users.user_already_has_competency');

        if ($request->ajax()) {
            return response()->json(['message' => $message], 422);
        }

        return redirect()->back()->withInput()->with('error', $message);
    }

    private function competencyUserErrorResponse(Request $request)
    {
        $message = __('message.error_registered');

        if ($request->ajax()) {
            return response()->json(['message' => $message], 500);
        }

        return redirect()->back()->withInput()->with('error', $message);
    }

    private function buildListQuery(Request $request)
    {
        $searchUserLname   = $request->input('user_lname');
        $searchUserFname   = $request->input('user_fname');
        $searchMatricule   = $request->input('matricule');
        $searchEmployer    = $request->input('employer');
        $searchUserStatus  = $request->input('user_status');
        $searchService     = $request->input('service_name');
        $searchCompetency  = $request->input('competency_name');
        $searchDate        = $request->input('date_of_issue');
        $searchValidity    = $request->input('validity');
        $searchValidate    = $request->input('validate');
        $searchCertificate = $request->input('certificate');

        $query = CompetencyUser::query()
            ->with([
                'competency:id,name',
                'service:id,name',
                'user:id,fname,lname,status,uid,employer_id',
                'user.employer:id,name',
            ])
            ->where('user_competencies.company_id', $this->company->id);

        if (auth()->user()->role_user->role_id == 6) {
            $query->whereHas('user', function ($q) {
                $q->where('employer_id', auth()->user()->employer_id);
            });
        }

        if (!empty($searchUserLname)) {
            $query->whereHas('user', function ($q) use ($searchUserLname) {
                $q->where('lname', 'like', "%{$searchUserLname}%");
            });
        }

        if (!empty($searchUserFname)) {
            $query->whereHas('user', function ($q) use ($searchUserFname) {
                $q->where('fname', 'like', "%{$searchUserFname}%");
            });
        }

        if (!empty($searchMatricule)) {
            $query->whereHas('user', function ($q) use ($searchMatricule) {
                $q->where('uid', 'like', "%{$searchMatricule}%");
            });
        }

        if (!empty($searchEmployer)) {
            $query->whereHas('user.employer', function ($q) use ($searchEmployer) {
                $q->where('name', 'like', "%{$searchEmployer}%");
            });
        }

        if ($searchUserStatus !== null && $searchUserStatus !== '' && in_array($searchUserStatus, ['1', '0'], true)) {
            $query->whereHas('user', function ($q) use ($searchUserStatus) {
                if ($searchUserStatus === '1') {
                    $q->whereIn('status', User::STATUSES_ACTIVE);
                } else {
                    $q->where(function ($sub) {
                        $sub->whereNotIn('status', User::STATUSES_ACTIVE)
                            ->orWhereNull('status');
                    });
                }
            });
        }

        if (!empty($searchService)) {
            $query->whereHas('service', function ($q) use ($searchService) {
                $q->where('name', 'like', "%{$searchService}%");
            });
        }

        if (!empty($searchCompetency)) {
            $query->whereHas('competency', function ($q) use ($searchCompetency) {
                $q->where('name', 'like', "%{$searchCompetency}%");
            });
        }

        if (!empty($searchDate)) {
            $dates = explode('|', $searchDate);
            if (count($dates) === 2 && $dates[0] && $dates[1]) {
                $query->whereBetween('user_competencies.date', [$dates[0], $dates[1]]);
            }
        }

        if ($searchValidity !== null && $searchValidity !== '') {
            $query->where('user_competencies.validity', 'like', "%{$searchValidity}%");
        }

        if ($searchCertificate !== null && $searchCertificate !== '' && in_array($searchCertificate, ['0', '1'], true)) {
            if ($searchCertificate === '1') {
                $query->whereNotNull('user_competencies.certification')
                    ->where('user_competencies.certification', '!=', '');
            } else {
                $query->where(function ($q) {
                    $q->whereNull('user_competencies.certification')
                        ->orWhere('user_competencies.certification', '');
                });
            }
        }

        if ($searchValidate !== null && $searchValidate !== '') {
            $val = (int) $searchValidate;
            $now = now()->format('Y-m-d');

            // validity 0 ou NULL = valide à vie
            if ($val === 1) {
                $query->where(function ($q) use ($now) {
                    $q->whereNull('user_competencies.validity')
                        ->orWhere('user_competencies.validity', 0)
                        ->orWhereRaw(
                            'user_competencies.date IS NOT NULL AND DATE_ADD(user_competencies.date, INTERVAL user_competencies.validity YEAR) >= ?',
                            [$now]
                        );
                });
            } else {
                $query->whereNotNull('user_competencies.validity')
                    ->where('user_competencies.validity', '>', 0)
                    ->where(function ($q) use ($now) {
                        $q->whereNull('user_competencies.date')
                            ->orWhereRaw(
                                'DATE_ADD(user_competencies.date, INTERVAL user_competencies.validity YEAR) < ?',
                                [$now]
                            );
                    });
            }
        }

        return $query;
    }
}
