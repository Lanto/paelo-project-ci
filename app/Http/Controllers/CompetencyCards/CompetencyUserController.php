<?php

namespace App\Http\Controllers\CompetencyCards;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CompetencyUser;
use App\Models\TrainingService;
use App\Models\User;
use App\Models\Competency; // assuming you have a Competency model
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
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
        // filtres venant de la vue
        $searchUser       = $request->input('user_name');
        $searchService    = $request->input('service_name');
        $searchCompetency = $request->input('competency_name');
        $searchDate       = $request->input('date_of_issue'); // map -> colonne 'date'
        $searchValidity   = $request->input('validity');      // map -> colonne 'validity'
        $searchValidate   = $request->input('validate');      // map -> colonne possible 'is_validated' ou 'validated' etc.
        $searchCertificate = $request->input('certificate');   // map -> colonne 'certification' ou 'certificate'

        // données pour les selects/filtre UI
        $users = \App\Models\User::where('company_id', $this->company->id)->get();
        $services = \App\Models\TrainingService::where('company_id', $this->company->id)->get();
        $competencies = \App\Models\Competency::where('company_id', $this->company->id)->get();

        // requête de base
        $query = \App\Models\CompetencyUser::with(['competency', 'service', 'user'])
            ->where('company_id', $this->company->id);

        // restriction si rôle spécifique
        if (auth()->user()->role_user->role_id == 6) {
            $query->whereHas('user', function ($q) {
                $q->where('employer_id', auth()->user()->employer_id);
            });
        }

        // filtres
        if (!empty($searchUser)) {
            $query->whereHas('user', function ($q) use ($searchUser) {
                $q->where('fname', 'like', "%{$searchUser}%")
                    ->orWhere('lname', 'like', "%{$searchUser}%");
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

        // date -> colonne 'date' (vérifie que la colonne existe pour éviter erreur)
        if (!empty($searchDate) && \Illuminate\Support\Facades\Schema::hasColumn('user_competencies', 'date')) {
            $query->whereDate('date', $searchDate);
        }

        // validity -> colonne 'validity'
        if (!empty($searchValidity) && \Illuminate\Support\Facades\Schema::hasColumn('user_competencies', 'validity')) {
            $query->where('validity', 'like', "%{$searchValidity}%");
        }

        // certificate -> essaie 'certification' puis 'certificate'
        if (!empty($searchCertificate)) {
            if (\Illuminate\Support\Facades\Schema::hasColumn('user_competencies', 'certification')) {
                $query->where('certification', 'like', "%{$searchCertificate}%");
            } elseif (\Illuminate\Support\Facades\Schema::hasColumn('user_competencies', 'certificate')) {
                $query->where('certificate', 'like', "%{$searchCertificate}%");
            }
        }

        // validate -> filtre basé sur la date d'expiration calculée (date + validity)
        if ($searchValidate !== null && $searchValidate !== '') {
            $val = (int) $searchValidate;
            $now = now()->format('Y-m-d');
            
            if ($val == 1) {
                // Validé : date + validity est dans le futur
                $query->whereRaw('DATE_ADD(date, INTERVAL validity YEAR) >= ?', [$now]);
            } else {
                // Non validé : date + validity est dans le passé ou null
                $query->where(function($q) use ($now) {
                    $q->whereRaw('DATE_ADD(date, INTERVAL validity YEAR) < ?', [$now])
                      ->orWhereNull('date')
                      ->orWhereNull('validity');
                });
            }
        }

        // ordre + pagination + conserver les filtres dans les liens de pagination
        $competencyUsers = $query->orderBy('id', 'asc')->paginate(10)->appends($request->except('page'));

        return view('management.competency_cards.competency_users_list', compact(
            'competencyUsers',
            'services',
            'users',
            'competencies'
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
        $services = TrainingService::where('company_id', $this->company->id)->get();
        $users = User::where('company_id', $this->company->id)->get();
        return view('management.competency_cards.competency_users', compact('competencyUsers', 'users', 'competencies', 'services'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (auth()->user()->role_user->role_id == 6) {
            $users = User::where(['company_id' => auth()->user()->company_id, 'employer_id' => auth()->user()->employer_id])->get();
        } else {
            $users = User::where('company_id', auth()->user()->company_id)->get();
        }
        $competencies = Competency::where('company_id', auth()->user()->company_id)->get(); // assuming you have a Competency model
        $services = TrainingService::where('company_id', auth()->user()->company_id)->get();
        return view('management.competency_cards.competency_users', compact('users', 'competencies', 'services'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store($locale, Request $request)
    {
        try {
            // Validation des données
            $request->validate([
                'user_id' => 'nullable',
                'competency_id' => 'required',
                'service_id' => 'required',
                'date' => 'required|date',
                'validity' => 'required',
                'coursePlan' => 'nullable|mimes:pdf,docx,jpg,jpeg,png|max:2048',
            ]);

            // Création d'un nouvel objet CompetencyUser
            $competencyUser = new CompetencyUser();
            $competencyUser->user_id = $request->input('user_id');
            $competencyUser->competency_id = $request->input('competency_id');
            $competencyUser->service_id = $request->input('service_id');
            $competencyUser->date = $request->input('date');
            $competencyUser->validity = $request->input('validity');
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

            return redirect()->route('competencyuser.list', $locale)->with('success', 'Service créé avec succès!');
        } catch (\Exception $e) {
            // Capture et affichage de l'erreur
            return redirect()->back()->with('error', 'Une erreur est survenue : ' . $e->getMessage());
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
        try {
            // Validation des données
            $request->validate([
                'user_id' => 'nullable',
                'competency_id' => 'required',
                'service_id' => 'required',
                'date' => 'required|date',
                'validity' => 'required',
                'coursePlan' => 'nullable|mimes:pdf,docx,jpg,jpeg,png|max:2048',
            ]);

            // Récupérer l'objet CompetencyUser existant
            $competencyUser = CompetencyUser::findOrFail($id); // Trouve ou échoue si non trouvé

            // Mise à jour des champs
            $competencyUser->user_id = $request->input('user_id');
            $competencyUser->competency_id = $request->input('competency_id');
            $competencyUser->service_id = $request->input('service_id');
            $competencyUser->date = $request->input('date');
            $competencyUser->validity = $request->input('validity');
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
        } catch (\Exception $e) {
            // Capture et affichage de l'erreur
            return redirect()->back()->with('error', 'Une erreur est survenue : ' . $e->getMessage());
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
            $competencyUser = CompetencyUser::where('id', $id)
                ->where('company_id', $this->company->id)
                ->firstOrFail();
            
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
    public function export()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers
        $row = 1;
        $sheet->setCellValue('A' . $row, __('#'));
        $sheet->setCellValue('B' . $row, __('users.users'));
        $sheet->setCellValue('C' . $row, __('users.competency'));
        $sheet->setCellValue('D' . $row, __('users.service'));
        $sheet->setCellValue('E' . $row, __('users.Date_of_issue'));
        $sheet->setCellValue('F' . $row, __('users.Validity_in_years'));
        $sheet->setCellValue('G' . $row, __('users.validate'));
        $sheet->setCellValue('H' . $row, __('users.certificate'));

        // Get competency users data
        $competencyUsers = CompetencyUser::with(['competency', 'service', 'user'])
            ->where('company_id', $this->company->id)
            ->orderBy('id', 'asc')
            ->get();

        $row = 2;
        foreach ($competencyUsers as $index => $competencyUser) {
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, optional($competencyUser->user)->fname . ' ' . optional($competencyUser->user)->lname);
            $sheet->setCellValue('C' . $row, optional($competencyUser->competency)->name);
            $sheet->setCellValue('D' . $row, optional($competencyUser->service)->name);
            $sheet->setCellValue('E' . $row, $competencyUser->date);
            $sheet->setCellValue('F' . $row, $competencyUser->validity . ' ' . __('users.years'));
            $sheet->setCellValue('G' . $row, $competencyUser->is_valid ? __('app.yes') : __('app.no'));
            $sheet->setCellValue('H' . $row, $competencyUser->has_certificate ? __('app.yes') : __('app.no'));
            $row++;
        }

        // Auto size columns
        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Auto filter first line
        $sheet->setAutoFilter('A1:H1');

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
}
