<?php

namespace App\Http\Controllers;

use App\Helper\TableView;
use App\Http\Controllers\AppController;
use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Models\AssignedTraining;
use App\Models\Company;
use App\Models\Competency;
use App\Models\UserTraining;
use App\Models\Training;
use App\Models\Presentiel;
use App\Models\TrainingDemand;
use App\Models\TrainingReport;
use App\Models\CompetencyCard;
use App\Models\CompetencyUser;
use App\Models\Department;
use App\Models\EmployeCategory;
use App\Models\Employer;
use App\Models\Equipement;
use App\Models\JobTrainingGroup;
use App\Models\Langs;
use App\Models\Location;
use App\Models\PlaceOfBirth;
use App\Models\Platform;
use App\Models\Role;
use App\Models\Section;
use App\Models\Subdepartment;
use App\Models\Subjob;
use App\Models\Team;
use App\Models\Trainer;
use App\Models\JobFamily;
use App\Models\TrainingService;
use App\Models\User;
use App\Models\UserTrainingJob;
use App\Models\Work;
use App\Models\WorkStatus;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class TMController extends Controller
{
    protected $col_user = 0;

    /**
     * index
     */
    public function index(Request $request)
    {
        $isContractorResponsible = optional($this->user->role_user)->role_id === Role::CONTRACTOR_RESPONSIBLE_ROLE_ID;

        // Fetch categories
        $categories = Category::orderBy('cat_num', 'asc')
            ->select('cat_num', 'new_name', 'image', 'id', 'code')
            ->get();

        // Fetch trainings
        $trainings = Training::where('company_id', $this->user->company->id)
            ->select('id', 'name', 'prefix', 'image', 'disable', 'category_id', 'platform_id')
            ->get();

        if ($isContractorResponsible) {
            $assigned_trainings = $this->contractorAssignedTrainingsQuery()->get();
            $contractorUsersQuery = User::query()
                ->where('company_id', $this->company->id)
                ->where('is_deleted', 0)
                ->when(
                    !empty($this->user->employer_id),
                    fn ($query) => $query->where('employer_id', $this->user->employer_id),
                    fn ($query) => $query->whereRaw('0 = 1')
                );
            $user_trainings = UserTraining::query()
                ->where('user_training.company_id', $this->company->id)
                ->join('users', 'users.id', '=', 'user_training.user_id')
                ->join('training', 'training.id', '=', 'user_training.training_id')
                ->where('users.is_deleted', 0)
                ->where('training.contractor_assign', 1)
                ->when(
                    !empty($this->user->employer_id),
                    fn ($query) => $query->where('users.employer_id', $this->user->employer_id),
                    fn ($query) => $query->whereRaw('0 = 1')
                )
                ->select('user_training.*')
                ->get();
            $user = (clone $contractorUsersQuery)
                ->whereIn('status', [User::STATUS_ACTIVE, User::STATUS_PASSWORDRESET, User::STATUS_PASSWORDCHANGE])
                ->get();
            $usersTemporary = (clone $contractorUsersQuery)
                ->where('status', User::STATUS_AUTHORIZED)
                ->count();
            $training_chart_data = $this->buildContractorTrainingChartData($assigned_trainings);
        } else {
            // Fetch assigned trainings
            $assigned_trainings = AssignedTraining::where('company_id', $this->company->id)
                ->get();
            $user_trainings = UserTraining::where('company_id', $this->company->id)
                ->get();
            $user = User::where('company_id', $this->company->id)
                ->get();
            $usersTemporary = User::where('company_id', $this->company->id)
                ->where('temporary_log', 1)
                ->where('status', -1)
                ->where('is_deleted', 0)
                ->count();
            $training_chart_data = [];
        }

        $presentiel = Presentiel::where('company_id', $this->company->id)
            ->get();

        $training_demande = TrainingDemand::where('company_id', $this->company->id)
            ->get();
        $competancy = CompetencyCard::where('company_id', $this->company->id)
            ->get();
        $training_report = TrainingReport::where('company_id', $this->company->id)
            ->get();
        // Initialize counters
        $online_training_and_evaluation = 0;
        $external_presentiel = 0;
        $online_reading_procedures = 0;
        $interactive_apprentice_booklet = 0;

        $nothing_assigned_category = 0;
        $nothing_assigned_training = 0;
        $not_started_category = 0;
        $not_started_training = 0;
        $in_progress_category = 0;
        $in_progress_training = 0;
        $all_done_category = 0;
        $all_done_training = 0;
        //$categories_stats = $categories_stats_new;



        // Assigned trainings stats
        $assign_trainings = $assigned_trainings->count();
        $users_trainings = $user_trainings->count();
        $presentiels = $presentiel->count();
        $training_demandes = $training_demande->count();
        $competancy_cards = $competancy->count();
        $training_reports = $training_report->count();
        $users = $user->count();
        $users_temporary = $usersTemporary;

        $completed_trainings = 0;
        $timespent = 0;




        // Password generation
        $company = $this->user->company;


        // Data to pass to the view
        $data = compact(
            'categories',
            'assign_trainings',
            'users_trainings',
            'completed_trainings',
            'training_demandes',
            'timespent',
            'competancy_cards',
            'online_training_and_evaluation',
            'external_presentiel',
            'presentiels',
            'online_reading_procedures',
            'interactive_apprentice_booklet',
            'company',
            'training_reports',
            'users',
            'users_temporary',
            'isContractorResponsible',
            'training_chart_data'
        );

        return view('admin.tm', $data);
    }

    /**
     * Formations assignées visibles par le contracteur responsable.
     */
    protected function contractorAssignedTrainingsQuery()
    {
        return AssignedTraining::query()
            ->where('assigned_training.company_id', $this->company->id)
            ->join('users', 'users.id', '=', 'assigned_training.user_id')
            ->join('training', 'training.id', '=', 'assigned_training.training_id')
            ->where('users.is_deleted', 0)
            ->where('training.contractor_assign', 1)
            ->when(
                !empty($this->user->employer_id),
                fn ($query) => $query->where('users.employer_id', $this->user->employer_id),
                fn ($query) => $query->whereRaw('0 = 1')
            )
            ->select('assigned_training.*');
    }

    /**
     * Données mensuelles pour le graphique Formations du contracteur responsable.
     *
     * @return array<int, int>
     */
    protected function buildContractorTrainingChartData($assigned_trainings): array
    {
        $months = [];
        for ($i = 7; $i >= 0; $i--) {
            $months[] = now()->subMonths($i)->format('Y-m');
        }

        $counts = array_fill_keys($months, 0);

        foreach ($assigned_trainings as $assigned_training) {
            $dateValue = $assigned_training->start_date ?: $assigned_training->created_at;
            if (!$dateValue) {
                continue;
            }

            $monthKey = Carbon::parse($dateValue)->format('Y-m');
            if (array_key_exists($monthKey, $counts)) {
                $counts[$monthKey]++;
            }
        }

        return array_values($counts);
    }

    /**
     * supervisor
     */
    public function supervisor(Request $request, $locale)
    {
        $data = $this->set_data('supervisor');
        
        $request_data = $request->all();
        $parameters = $request_data;
        $parameters['locale'] = $locale;

        $data = $this->set_result('supervisor', $request_data, $data);
        
        $data['parameters'] = $parameters;

        return view('admin.dashboard.supervisor', $data);
    }

    /**
     * user_detail
     */
    public function user_detail(Request $request, $locale)
    {
        $data = array();

        $user_id = $request->user_id;
        $user = User::find($user_id);
        if ($user)
        {
            $this->check_company($user);

            $data['user_line'] = $user;
            $data['is_assign'] = false;

            $categories = Category::where('id', '<=', 9)->orderBy('id', 'ASC')->get();
            $data["categories"] = $categories;
            foreach ($categories as $category) 
            {
                $data['user_trainings_' . $category->id] = [];
            }
            foreach ($user->user_trainings as $user_training) 
            {
                if ($user_training->training->platform_id != 2) 
                {
                    $user_training->training->duration = $this->sec_to_time($user_training->training->duration_pr + $user_training->training->duration_pr);
                    $data['user_trainings_' . $user_training->training->category_id][] = $user_training;
                }
            }

            $user_presentiel_trainings = $user->user_trainings()->where('platform_id', 2)->get();
            foreach ($user_presentiel_trainings as $user_training) 
            {
                $presentiel = Presentiel::find($user_training->training_id);
                if ($presentiel) 
                {
                    $original_training = Training::find($presentiel->training_id);
                    if ($original_training) 
                    {
                        $user_training->training = $original_training;
                        $user_training->training->duration = $this->sec_to_time($original_training->duration_pr + $original_training->duration_th);
                    }
                }
            }
            $data['user_presentiel_trainings'] = $user_presentiel_trainings;

            $data['user_forms_7'] = [];
            $data['user_forms_9'] = [];
            foreach ($user->user_forms as $user_form) 
            {
                if ($user_form->form->category_id == 7) 
                {
                    $data['user_forms_7'][] = $user_form;
                }
                if ($user_form->form->category_id == 9) 
                {
                    $data['user_forms_9'][] = $user_form;
                }
            }
            $data['user_reports'] = $user->user_reports;

            $competencyUsers = CompetencyUser::with(['competency', 'service', 'user'])->where('company_id', $this->company->id)->where('user_id', $user_id)->get();
            $competencies = Competency::where('company_id', $this->company->id)->get();
            $services = TrainingService::where('company_id', $this->company->id)->get();
            $users = User::where('company_id', $this->company->id)->get();
            $data['competencyUsers'] = $competencyUsers;
            $data['competencies'] = $competencies;
            $data['services'] = $services;
            $data['users'] = $users;

            return view('lib.user-detail', $data);
        }
        else
        {
            $this->not_found();
        }
    }

    /**
     * supervisor_export_csv
     */
    public function supervisor_export_csv(Request $request)
    {
        $data = $this->supervisor_export_data(false);

        $filename = "export_dashboard_supervisor_" . date('Ymd_His') . ".csv";
        $handle = fopen($filename, 'w+');
        foreach ($data as $row) 
        {
            fputcsv($handle, $row);
        }
        fclose($handle);

        return Response::download($filename)->deleteFileAfterSend();
    }

    /**
     * supervisor_export_excel
     */
    public function supervisor_export_excel(Request $request)
    {
        $data = $this->supervisor_export_data(true);

        $spreadSheet = new Spreadsheet();
        $sheet = $spreadSheet->getActiveSheet();
        $sheet->setTitle(__("app.supervisor_dashboard"));
        
        $columns = [];
        $i = 1;
        while (count($columns) < count(reset($data)))
        {
            $columns[$i] = Coordinate::stringFromColumnIndex($i);
            $i++;
        }
        
        $col = 1;
        foreach ($data as $line)
        {
            $row = 1;
            foreach ($line as $state)
            {
                $sheet->getColumnDimension($columns[$row])->setAutoSize(true);
                $coordinate = $columns[$row].$col;
                if ($row > 2)
                {
                    if ($state)
                    {
                        if (is_array($state))
                        {
                            $value = $state['value'] . '%';
                            $color = $state['color'];
                            $sheet->getStyle($coordinate)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        }
                        else 
                        {
                            $value = $state;
                            $color = '';
                        }
                    }
                    else
                    {
                        $value = '';
                        $color = '';
                    }
                    switch ($color)
                    {
                        case 'bg-danger' : $color = 'FFFF0000'; break;
                        case 'bg-warning' : $color = 'FFFFFF00'; break;
                        case 'bg-success' : $color = 'FF28A745'; break;
                        default : $color = 'FFF8F9FA';
                    }
                    $sheet->getStyle($coordinate)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($color);
                }
                else 
                {
                    $value = $state;
                }
                $sheet->setCellValue($coordinate, $value);
                $row++;
            }
            $col++;
        }
        $sheet->freezePane('E3');
        $sheet->getStyle('A1:' . end($columns) . $col - 1)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('1:2')->getFont()->setBold(true);
        
        $col_user = $this->col_user;
        $sheet->getStyle('A1:' . $columns[$col_user] . $col - 1)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFCCFFFF');
        if (isset($columns[$col_user + 1]))
        {
            $sheet->getStyle($columns[$col_user + 1] . '1:' . end($columns) . '2')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFCCFFCC');
        }

        $filename = "export_dashboard_supervisor_" . date('Ymd_His') . ".xlsx";

        $writer = new Xlsx($spreadSheet);
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit();
    }

    /**
     * supervisor_export_data
     */
    protected function supervisor_export_data($is_excel=false)
    {
        $result_categories = Session::get('result_categories', []);
        $result_trainings = Session::get('result_trainings', []);
        $result_users = Session::get('result_users', []);
        $result = Session::get('result', []);
        $company_work_statuses = WorkStatus::where('company_id', $this->company->id)->get();
        $jobs_status = $company_work_statuses->count() > 0 ? $company_work_statuses : WorkStatus::where('company_id', 1)->get();
        $sexes = [0 => __('users.male'), 1 => __('users.female'), -1 => __('app.other')];
        $procedures = [0 => __('app.no'), 1 => __('app.yes')];
        $lockouts = [0 => __('app.no'), 1 => __('app.yes')];
        $user_status = [0 => __('users.inactive'), 1 => __('users.active')];
        $minorities = [0 => __('app.no'), 1 => __('app.yes')];

        $is_visible_list = TableView::is_visible('visible');
        $col_user_visible = 0;
        foreach ($is_visible_list as $var => $val)
        {
            $str = '$' . $var . ' = ' . $val . ';';
            eval($str);
            if ($val)
            {
                $col_user_visible++;
            }
        }
        $col_user = (!in_array($this->user->role_user->role->id, [2, 3, 5])) ? $col_user_visible : $col_user_visible - 5;
        $this->col_user = $col_user;

        $data = [];
        $data['type'] = [];
        $data['head'] = [
            __("app.matricule_id"),
            __("app.last_name"),
            __("app.first_name"),
            __("users.username")
        ];
        if ($is_visible_person_id ?? 0) $data['head'][] = __("users.person_id");
        if (!in_array($this->user->role_user->role->id, [2, 3, 5]))
        {
            if ($is_visible_email ?? 0) $data['head'][] = __("users.corporate_e_mail");
            if ($is_visible_email2 ?? 0) $data['head'][] = __("users.personal_e_mail");
        }
        if ($is_visible_status ?? 0) $data['head'][] = __("app.user_status");
        // Informations personnelles sensibles : réservées au super_formateur (role_id = 1) uniquement
        if ($this->user->role_user->role->id === 1)
        {
            if ($is_visible_place_of_birth_id ?? 0) $data['head'][] = __("users.place_of_birth");
            if ($is_visible_dateofbirth ?? 0) $data['head'][] = __("users.date_of_birth");
            if ($is_visible_seniority_date ?? 0) $data['head'][] = __("users.seniority_date");
        }
        if ($is_visible_sex ?? 0) $data['head'][] = __("users.sex");
        if ($is_visible_datestart ?? 0) $data['head'][] = __("users.start_date");
        if ($is_visible_datestop ?? 0) $data['head'][] = __("users.stop_date");
        if ($is_visible_department_id ?? 0) $data['head'][] = __("users.department");
        if ($is_visible_subdepartment_id ?? 0) $data['head'][] = __("users.sub_department");
        if ($is_visible_employer_id ?? 0) $data['head'][] = __("users.employer");
        if ($is_visible_supervisor ?? 0) $data['head'][] = __("users.supervisor");
        if ($is_visible_location_id ?? 0) $data['head'][] = __("users.location_division");
        if ($is_visible_team_id ?? 0) $data['head'][] = __("users.team");
        if ($is_visible_employe_category_id ?? 0) $data['head'][] = __("app.employee_category");
        if ($is_visible_minority ?? 0) $data['head'][] = __("app.minority");
        if ($is_visible_is_procedure_resp ?? 0) $data['head'][] = __("app.procedure_responsible");
        if ($is_visible_is_lockout_resp ?? 0) $data['head'][] = __("app.lockout_responsible");
        if ($is_visible_job_status ?? 0) $data['head'][] = __("users.job_status");
        if ($is_visible_section_id ?? 0) $data['head'][] = __("users.section");
        if ($is_visible_work_id ?? 0) $data['head'][] = __("users.job");
        if ($is_visible_sub_job_id ?? 0) $data['head'][] = __("users.sub_posts");
        if ($is_visible_job_family_id ?? 0) $data['head'][] = __("users.job_family");
        if ($is_visible_lang ?? 0) $data['head'][] = __("users.lang");
        if ($is_visible_role ?? 0) $data['head'][] = __("users.role");
        if ($is_visible_company_id ?? 0) $data['head'][] = __("users.company");
        if ($is_visible_nap ?? 0) $data['head'][] = __("users.nas");
        if ($is_visible_port_attach_id ?? 0) $data['head'][] = __("users.portofregistry");

        for ($i = 1; $i <= $col_user; $i++) $data['type'][] = __('app.user');
        foreach ($result_categories as $type_id => $type)
        {
            $category = $type['category']; 
            $platform = $type['platform'];
            foreach ($result_trainings[$type_id] as $training)
            {
                $data['type'][] = __('menus.' . $category->code) .  ($platform ? ' | ' . $platform->type : '');
                $data['head'][] = $training->name ;
            }
        }
        
        foreach ($result_users as $user_id => $line_user)
        {
            $assigned_trainings = $result[$user_id];
            $data[$user_id] = [
                $line_user->uid,
                $line_user->lname,
                $line_user->fname,
                $line_user->username
            ];
            if ($is_visible_person_id ?? 0) $data[$user_id][] = $line_user->person_id;
            if (!in_array($this->user->role_user->role->id, [2, 3, 5]))
            {
                if ($is_visible_email ?? 0) $data[$user_id][] = $line_user->email;
                if ($is_visible_email2 ?? 0) $data[$user_id][] = $line_user->email2;
            }
            if ($is_visible_status ?? 0) $data[$user_id][] = User::statusLabel((int) $line_user->status);
            // Informations personnelles sensibles : réservées au super_formateur (role_id = 1) uniquement
            if ($this->user->role_user->role->id === 1)
            {
                if ($is_visible_place_of_birth_id ?? 0) $data[$user_id][] = $line_user->place_of_birth->name ?? '';
                if ($is_visible_dateofbirth ?? 0) $data[$user_id][] = $line_user->dateofbirth ?? '';
                if ($is_visible_seniority_date ?? 0) $data[$user_id][] = $line_user->seniority_date ?? '';
            }
            if ($is_visible_sex ?? 0) $data[$user_id][] = $sexes[$line_user->sex] ?? '';
            if ($is_visible_datestart ?? 0) $data[$user_id][] = $line_user->datestart;
            if ($is_visible_datestop ?? 0) $data[$user_id][] = $line_user->datestop;
            if ($is_visible_department_id ?? 0) $data[$user_id][] = $line_user->department->name;
            if ($is_visible_subdepartment_id ?? 0) $data[$user_id][] = $line_user->subdepartment->name;
            if ($is_visible_employer_id ?? 0) $data[$user_id][] = $line_user->employer->name;
            if ($is_visible_supervisor ?? 0) $data[$user_id][] = collect($line_user->supervisors)->pluck('fullnames')->implode(';');
            if ($is_visible_location_id ?? 0) $data[$user_id][] = $line_user->location->name;
            if ($is_visible_team_id ?? 0) $data[$user_id][] = $line_user->team->name;
            if ($is_visible_employe_category_id ?? 0) $data[$user_id][] = $line_user->employee_category->name ?? '';
            if ($is_visible_minority ?? 0) $data[$user_id][] = $minorities[$line_user->minority] ?? '';
            if ($is_visible_is_procedure_resp ?? 0) $data[$user_id][] = $procedures[$line_user->is_procedure_resp] ?? '';
            if ($is_visible_is_lockout_resp ?? 0) $data[$user_id][] = $lockouts[$line_user->is_lockout_resp];
            if ($is_visible_job_status ?? 0) $data[$user_id][] = $jobs_status[$line_user->job_status]->name ?? '';
            if ($is_visible_section_id ?? 0) $data[$user_id][] = $line_user->section->name;
            if ($is_visible_work_id ?? 0) $data[$user_id][] = $line_user->work->name ?? '';
            if ($is_visible_sub_job_id ?? 0) $data[$user_id][] = $line_user->subjob->name ?? '';
            if ($is_visible_job_family_id ?? 0) $data[$user_id][] = $line_user->job_family->name ?? '';
            if ($is_visible_lang ?? 0) $data[$user_id][] = $line_user->LangCode;
            if ($is_visible_role ?? 0) $data[$user_id][] = $line_user->role_user->role->name ?? '';
            if ($is_visible_company_id ?? 0) $data[$user_id][] = $line_user->company->name ?? '';
            if ($is_visible_nap ?? 0) $data[$user_id][] = $line_user->nas;
            if ($is_visible_port_attach_id ?? 0) $data[$user_id][] = $line_user->port_attach->port_name ?? '';

            foreach ($result_categories as $category_id => $category)
            {
                foreach ($result_trainings[$category_id] as $training_id => $training)
                {
                    $state = $assigned_trainings[$category_id][$training_id] ?? false;
                    if ($is_excel)
                    {
                        $data[$user_id][] = $state;
                    }
                    else 
                    {
                        if ($state)
                        {
                            $data[$user_id][] = $state['value'] . '%';
                        }
                        else
                        {
                            $data[$user_id][] = '';
                        }
                    }
                }
            }
        }

        return $data;
    }

    /**
     * itinerary_job
     */
    public function itinerary_job(Request $request, $locale)
    {
        // Augmenter le timeout pour cette requête complexe (matrice croisée)
        set_time_limit(120);

        $data = $this->set_data('itinerary_job');
        
        $request_data = $request->all();
        $parameters = $request_data;
        $parameters['locale'] = $locale;

        $data = $this->set_result('itinerary_job', $request_data, $data);
        
        $data['parameters'] = $parameters;

        // Ne garder que les utilisateurs assignés à au moins un itinéraire affiché
        $allUsers = $data['result_users'] ?? [];
        $resultItineraryJob = $data['result_itinerary_job'] ?? [];
        $filteredJtgIds = array_keys($data['result_job_training_groups'] ?? []);

        if (count($filteredJtgIds) > 0) {
            $allUsers = array_filter($allUsers, function ($user, $userId) use ($resultItineraryJob, $filteredJtgIds) {
                $userItineraryIds = array_keys($resultItineraryJob[$userId] ?? []);
                return !empty(array_intersect($userItineraryIds, $filteredJtgIds));
            }, ARRAY_FILTER_USE_BOTH);
        }

        // Compter les utilisateurs par itinéraire (sur les utilisateurs filtrés)
        $jtgUserCounts = [];
        foreach ($allUsers as $userId => $user) {
            $userJtgIds = array_keys($resultItineraryJob[$userId] ?? []);
            foreach ($userJtgIds as $jtgId) {
                if (in_array($jtgId, $filteredJtgIds)) {
                    $jtgUserCounts[$jtgId] = ($jtgUserCounts[$jtgId] ?? 0) + 1;
                }
            }
        }
        $data['jtg_user_counts'] = $jtgUserCounts;

        // Pagination des utilisateurs — l'utilisateur peut saisir le nombre voulu
        $perPage = (int) $request->input('per_page', 100);
        $perPage = in_array($perPage, [10, 50, 100, 200, 300, 400, 500]) ? $perPage : 100;
        $currentPage = (int) ($request->input('page', 1));
        $totalUsers = count($allUsers);
        $offset = ($currentPage - 1) * $perPage;
        $pagedUsers = array_slice($allUsers, $offset, $perPage, true);

        $data['result_users'] = $pagedUsers;
        $data['pagination'] = new \Illuminate\Pagination\LengthAwarePaginator(
            $pagedUsers,
            $totalUsers,
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->except('page')]
        );

        return view('admin.dashboard.itinerary-job', $data);
    }

    /**
     * itinerary_job_export_csv
     */
    public function itinerary_job_export_csv(Request $request)
    {
        $data = $this->itinerary_job_export_data(false);

        $filename = "export_dashboard_itinerary_job_" . date('Ymd_His') . ".csv";
        $handle = fopen($filename, 'w+');
        foreach ($data as $row) 
        {
            fputcsv($handle, $row);
        }
        fclose($handle);

        return Response::download($filename)->deleteFileAfterSend();
    }

    /**
     * itinerary_job_export_excel
     */
    public function itinerary_job_export_excel(Request $request)
    {
        $data = $this->itinerary_job_export_data(true);

        $spreadSheet = new Spreadsheet();
        $sheet = $spreadSheet->getActiveSheet();
        $sheet->setTitle(__("app.itinerary_job_dashboard"));

        $columns = [];
        $i = 1;
        while (count($columns) < count(reset($data)))
        {
            $columns[$i] = Coordinate::stringFromColumnIndex($i);
            $i++;
        }
        
        $col = 1;
        foreach ($data as $line)
        {
            $row = 1;
            foreach ($line as $state)
            {
                $sheet->getColumnDimension($columns[$row])->setAutoSize(true);
                $coordinate = $columns[$row].$col;
                if ($row > 2)
                {
                    [$value, $fillColor] = $this->itineraryJobExportCellStyle($state);
                    $sheet->getStyle($coordinate)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle($coordinate)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($fillColor);
                }
                else 
                {
                    $value = $state;
                }
                $sheet->setCellValue($coordinate, $value);
                $row++;
            }
            $col++;
        }
        $sheet->freezePane('E3');
        $sheet->getStyle('A1:' . end($columns) . $col - 1)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('1:2')->getFont()->setBold(true);
        
        $col_user = $this->col_user;
        $sheet->getStyle('A1:' . $columns[$col_user] . $col - 1)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFCCFFFF');
        if (isset($columns[$col_user + 1]))
        {
            $sheet->getStyle($columns[$col_user + 1] . '1:' . end($columns) . '2')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFCCFFCC');
        }

        $filename = "export_dashboard_itinerary_job_" . date('Ymd_His') . ".xlsx";

        $writer = new Xlsx($spreadSheet);
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit();
    }

    /**
     * Valeur et couleur de fond d'une cellule formation / compétence pour l'export Excel.
     *
     * @return array{0: string, 1: string} [valeur, ARGB]
     */
    protected function itineraryJobExportCellStyle(mixed $state): array
    {
        $value = '';
        $color = '';

        if ($state) {
            if (is_array($state)) {
                $color = $state['color'] ?? '';
                if (isset($state['value']) && $state['value'] !== '' && $state['value'] !== null) {
                    $value = $state['value'] . '%';
                }
            } else {
                $value = (string) $state;
            }
        }

        $fillColor = match ($color) {
            'bg-danger' => 'FFFF0000',
            'bg-warning' => 'FFFFFF00',
            'bg-success' => 'FF28A745',
            default => 'FFFFFFFF',
        };

        return [$value, $fillColor];
    }

    /**
     * itinerary_job_export_data
     */
    protected function itinerary_job_export_data($is_excel=false)
    {
        $result_job_training_groups = Session::get('result_job_training_groups', []);
        $result_trainings_vals = Session::get('result_trainings_vals', []);
        $result_itinerary_job = Session::get('result_itinerary_job', []);
        $result_users = Session::get('result_users', []);
        $col_user = (!in_array($this->user->role_user->role->id, [2, 3, 5])) ? 29 : 24;
        $this->col_user = $col_user;
        $company_work_statuses = WorkStatus::where('company_id', $this->company->id)->get();
        $jobs_status = $company_work_statuses->count() > 0 ? $company_work_statuses : WorkStatus::where('company_id', 1)->get();
        $procedures = [0 => __('app.no'), 1 => __('app.yes')];
        $lockouts = [0 => __('app.no'), 1 => __('app.yes')];
        $user_status = [0 => __('users.inactive'), 1 => __('users.active')];
        $minorities = [0 => __('app.no'), 1 => __('app.yes')];

        $data = [];
        $data['grop'] = [];
        $data['type'] = [];
        $data['head'] = [
            __("app.matricule_id"),
            __("app.last_name"),
            __("app.first_name"),
            __("users.username"),
            __("users.person_id"),
            __('users.corporate_e_mail'),
            __('users.personal_e_mail'),
            __('app.user_status'),
            __('users.start_date'),
            __('users.stop_date'),
            __('users.department'),
            __('users.sub_department'),
            __('users.employer'),
            __('users.location_division'),
            __('users.team'),
            __('app.employee_category'),
            __("users.supervisor"),
            __('app.minority'),
            __('app.procedure_responsible'),
            __('app.lockout_responsible'),
            __('users.job_status'),
            __("users.section"),
            __("users.job"),
            __("users.sub_posts"),
            __("users.job_family"),
            __("users.role")
        ];
        // Informations personnelles sensibles : réservées au super_formateur (role_id = 1) uniquement
        if ($this->user->role_user->role->id === 1) {
            array_splice($data['head'], 8, 0, [
                __('users.place_of_birth'),
                __('users.date_of_birth'),
                __('users.seniority_date'),
            ]);
        }
        if (in_array($this->user->role_user->role->id, [2, 3, 5]))
        {
            unset($data['head'][5]);
            unset($data['head'][6]);
        }
        for ($i = 1; $i <= $col_user; $i++) $data['grop'][] = __('app.user');
        for ($i = 1; $i <= $col_user; $i++) $data['type'][] = __('app.user');
        foreach ($result_job_training_groups as $job_training_group_id => $job_training_group_data)
        {
            $job_training_group_name = $job_training_group_data['name'];
            $job_training_group_vals = $job_training_group_data['vals'];
            foreach ($job_training_group_vals as $type_id => $categories)
            {
                $category_name = $categories['name'];
                $category_vals = $categories['vals'];
                    foreach ($category_vals as $training)
                    {
                        $data['grop'][] = $job_training_group_name;
                        $data['type'][] = $category_name;
                        $head_label = $training->name;
                        if ($type_id === JobTrainingGroup::COMPETENCY_TYPE_ID && !empty($training->prefix)) {
                            $head_label = $training->prefix . ' — ' . $training->name;
                        }
                        $data['head'][] = $head_label;
                    }
            }
        }

        foreach ($result_users as $user_id => $line_user)
        {
            $isAdmin = $this->user->role_user->role->id === 1;
            $isRestricted = in_array($this->user->role_user->role->id, [2, 3, 5]);

            $row = [
                $line_user->uid,
                $line_user->lname,
                $line_user->fname,
                $line_user->username,
                $line_user->person_id,
                $isRestricted ? '' : $line_user->email,
                $isRestricted ? '' : $line_user->email2,
                in_array((int) $line_user->status, User::STATUSES_ACTIVE) ? __('users.active') : __('users.inactive'),
            ];

            // Informations personnelles sensibles : réservées au super_formateur (role_id = 1) uniquement
            if ($isAdmin) {
                $row[] = $line_user->place_of_birth->name ?? '';
                $row[] = $line_user->dateofbirth ?? '';
                $row[] = $line_user->seniority_date ?? '';
            }

            $row = array_merge($row, [
                $line_user->datestart,
                $line_user->datestop,
                $line_user->department->name ?? '',
                $line_user->subdepartment->name ?? '',
                $line_user->employer->name ?? '',
                $line_user->location->name ?? '',
                $line_user->team->name ?? '',
                $line_user->employee_category->name ?? '',
                collect($line_user->supervisors)->pluck('fullnames')->implode(';'),
                $minorities[$line_user->minority] ?? '',
                $procedures[$line_user->is_procedure_resp] ?? '',
                $lockouts[$line_user->is_lockout_resp] ?? '',
                ($jobs_status[$line_user->job_status]->name ?? '') ? __('app.' . ($jobs_status[$line_user->job_status]->name ?? '')) : '',
                $line_user->section->name ?? '',
                $line_user->work->name ?? '',
                $line_user->subjob->name ?? '',
                $line_user->job_family->name ?? '',
            ]);

            // Ajouter le rôle en dernière colonne
            $row[] = $line_user->role_user->role->name ?? '';
            $data[$user_id] = $row;

            foreach ($result_job_training_groups as $job_training_group_id => $job_training_group_data)
            {
                $job_training_group_name = $job_training_group_data['name'];
                $job_training_group_vals = $job_training_group_data['vals'];
                foreach ($job_training_group_vals as $type_id => $categories)
                {
                    $category_name = $categories['name'];
                    $category_vals = $categories['vals'];
                    foreach ($category_vals as $training)
                    {
                        // $state = $result_itinerary_job[$user_id][$job_training_group_id][$type_id][$training->id] ?? false;
                        $state = $type_id === JobTrainingGroup::COMPETENCY_TYPE_ID
                            ? ($result_itinerary_job[$user_id][$job_training_group_id][$type_id][$training->id] ?? false)
                            : ($result_trainings_vals[$user_id][$type_id][$training->id] ?? false);

                        if ($type_id === JobTrainingGroup::COMPETENCY_TYPE_ID) {
                            $data[$user_id][] = $is_excel ? ($state ?: '') : '';
                        } elseif ($is_excel) {
                            $data[$user_id][] = $state;
                        } else {
                            if ($state) {
                                $data[$user_id][] = ($state['value'] ?? '') . '%';
                            } else {
                                $data[$user_id][] = '';
                            }
                        }
                    }
                }
            }
        }
        
        return $data;
    }

    /**
     * set_result
     */
    public function set_result($type, $request_data, $data, $user_id = false)
    {
        $request_data = $this->set_request_data($request_data);
        Log::info('TMController::set_result request_data', ['type' => $type, 'request_data' => $request_data, 'user_id' => $user_id]);
        Log::info('TMController::set_result job_family_id', ['job_family_id' => $request_data['job_family_id'] ?? null]);

        $supervisor_id = $request_data['supervisor_id'] ?? 0;
        $data['supervisors'] = User::where('id', $supervisor_id)->get();

        Log::info('TMController::set_result get_qb', ['type' => $type]);
        $assigned_trainings_qb = $this->get_qb($type);
        
        if ($user_id)
        {
            $assigned_trainings_qb = $assigned_trainings_qb->where('assigned_training.user_id', $user_id);
            $assigned_trainings =  $assigned_trainings_qb->distinct('assigned_training.id')->get();
        }
        else 
        {
            if (count($request_data))
            {
                if ($type == 'itinerary_job')
                {
                    $assigned_trainings =  $assigned_trainings_qb->get();
                }
                else 
                {
                    $assigned_trainings =  $assigned_trainings_qb->distinct('assigned_training.id')->get();
                }
            }
            else 
            {
                $assigned_trainings =  $assigned_trainings_qb->where('assigned_training.id', 0)->get();
            }
        }

        /*
        $sql = \Illuminate\Support\Str::replaceArray(
            '?',
            array_map(function ($value) {
                return is_numeric($value) ? $value : "'" . addslashes($value) . "'";
            }, $assigned_trainings_qb->getBindings()),
            $assigned_trainings_qb->toSql()
        );
        var_dump($sql);
        */

        Log::info('TMController::set_result get', ['type' => $type]);

        $job_training_groups_ids = [];
        $users_trainings = [];
        $categories = [];
        $trainings = [];
        $users = [];
        // Collecter les user_training_ids pour le calcul SQL du progress
        $user_training_ids = [];
        foreach ($assigned_trainings as $assigned_training)
        {
            $user = $assigned_training->user;
            $training = $assigned_training->training;
            $category = $training->category;
            $platform = $training->platform;
            $category_id = $category->id;
            $platform_id = $platform->id;
            $type_id = $category_id . "|" . $platform_id;
            if ($category_id)
            {
                $users_trainings[$user->id][$type_id][$training->id] = $assigned_training;
                $trainings[$type_id][$training->id] = $training;
                $categories[$type_id] = ['category' => $category, 'platform' => $platform];
            }
            if ($type == 'itinerary_job')
            {
                $job_training_groups_ids[$assigned_training->job_training_group_id] = $assigned_training->job_training_group_id;
            }
            $users[$user->id] = $user;
            if ($assigned_training->user_training_id) 
            {
                $user_training_ids[$assigned_training->user_training_id] = $assigned_training->user_training_id;
            }
        }
        ksort($categories);
        Log::info('TMController::set_result assigned_trainings', ['type' => $type]);

        // Calculer le progress en SQL en une seule requête — remplace completed_info() en boucle
        $progress_map = $this->_buildProgressMap(array_keys($user_training_ids));

        $result = [];
        $result_itinerary_job = [];
        $result_legend = [
            'not_assigned' => 0,
            'assigned_but_no_activity_done' => 0,
            'assigned_and_in_progress' => 0,
            'finished' => 0,
            'all_assigned' => 0
        ];
        $result_stats = [
            'users' => [],
            'trainings' => []
        ];
        $result_trainings_vals = [];
        foreach ($users as $user_id => $user)
        {
            $result_stats['users'][$user_id] = $user_id;
            $result[$user_id] = [];
            foreach (($users_trainings[$user_id] ?? []) as $type_id => $users_training)
            {
                foreach ($users_training as $training_id => $assigned_training)
                {
                    $value = '';
                    $color = "";
                    $result_legend['all_assigned']++;
                    if ($assigned_training)
                    {
                        $ut    = $assigned_training->user_training;
                        $ut_id = $assigned_training->user_training_id;

                        // Utiliser la map SQL au lieu de completed_info() en boucle
                        $value = $progress_map[$ut_id] ?? 0;

                        // Surcharge si attestation/certification directe (logique de completed_info)
                        if ($ut && $ut->training) {
                            $tr = $ut->training;
                            if ($tr->result == 1 && $ut->attestation && $ut->attest_date) {
                                $value = 100;
                            } elseif ($tr->result == 2 && $ut->certification && $ut->cert_date) {
                                $value = 100;
                            } elseif (($ut->attestation && $ut->attest_date) || ($ut->certification && $ut->cert_date)) {
                                $value = 100;
                            }
                        }

                        if ($value == 0)
                        {
                            $color = "bg-danger";
                            $result_legend['assigned_but_no_activity_done']++;
                        }
                        elseif ($value != 0 && $value != 100)
                        {
                            $color = "bg-warning";
                            $result_legend['assigned_and_in_progress']++;
                        }
                        elseif ($value == 100)
                        {
                            $color = "bg-success";
                            $result_legend['finished']++;
                        }
                    }
                    $result[$user_id][$type_id][$training_id] = ['value' => $value, 'color' => $color];
                    if (!empty($assigned_training->job_training_group_id)) 
                    {
                        $result_itinerary_job[$user_id][$assigned_training->job_training_group_id][$type_id][$training_id] = ['value' => $value, 'color' => $color];
                    }
                    $result_trainings_vals[$user_id][$type_id][$training_id] = ['value' => $value, 'color' => $color];
                    $result_stats['trainings'][$training_id] = $training_id;
                }
            }
        }
        Log::info('TMController::set_result users', ['type' => $type]);

        $result_legend['not_assigned'] = count($result_stats['users']) * count($result_stats['trainings']) - $result_legend['all_assigned'];

        if ($type == 'itinerary_job')
        {
            $new_job_training_groups = [];
            $job_training_groups = JobTrainingGroup::whereIn('id', $job_training_groups_ids)
                ->with(['trainings:id,name,category_id,platform_id', 'trainings.category:id,code', 'trainings.platform:id,type'])
                ->get();

            // --- Pré-charger tous les UserTrainingJob en une seule requête ---
            $all_user_ids = array_keys($users);
            $all_jtg_ids  = array_keys($job_training_groups_ids);

            // Map [user_id][job_training_group_id] => true
            $utj_map = UserTrainingJob::whereIn('user_id', $all_user_ids)
                ->whereIn('job_training_group_id', $all_jtg_ids)
                ->get(['user_id', 'job_training_group_id'])
                ->groupBy('user_id')
                ->map(fn ($rows) => $rows->pluck('job_training_group_id')->flip()->all());
            
            foreach ($job_training_groups as $job_training_group)
            {
                $job_training_group_id = $job_training_group->id;

                // Utiliser la map pré-chargée au lieu d'une requête individuelle
                $user_has_jtg = isset($utj_map[$user_id][$job_training_group_id]);
                if ($user_id && !$user_has_jtg)
                {
                    if (!count($request_data))
                    {
                        continue;
                    }
                }

                $new_job_training_groups[$job_training_group_id] = [
                    'name' => $job_training_group->name,
                    'vals' => []
                ];
                $new_categories = [];
                foreach ($job_training_group->trainings as $training)
                {
                    $category = $training->category;
                    $platform = $training->platform;
                    $category_id = $training->category->id;
                    $platform_id = $training->platform->id;
                    $type_id = $category_id . "|" . $platform_id;
                    $new_categories[$type_id]['name'] = __('menus.' . $category->code) . ($platform ? ' | ' . $platform->type : '');
                    $new_categories[$type_id]['vals'][$training->id] = $training;
                }
                ksort($new_categories);
                $new_job_training_groups[$job_training_group_id]['vals'] = $new_categories;
            }
            $job_training_groups = $new_job_training_groups;
            $result_stats['job_training_group'] = count($job_training_groups);
            
            $job_training_group_prefix_ids = $this->request_data['job_training_group_prefix_id'] ?? [];
            $job_training_group_ids = $this->request_data['job_training_group_id'] ?? [];
            
            // Supprimer les utilisateurs qui ne font pas partis
            // Utiliser la map pré-chargée — plus de requête dans la boucle
            $exist_job_training_group_ids = [];
            foreach ($result_itinerary_job as $user_id => $itinerary_jobs)
            {
                foreach ($itinerary_jobs as $job_training_group_id => $itinerary_job)
                {
                    $user_has_jtg = isset($utj_map[$user_id][$job_training_group_id]);
                    if (!$user_has_jtg)
                    {
                        unset($result_itinerary_job[$user_id][$job_training_group_id]);
                    }
                    else 
                    {
                        $exist_job_training_group_ids[$job_training_group_id] = $job_training_group_id;
                    }
                }
                if (!count($result_itinerary_job[$user_id] ?? []))
                {
                    if (count($request_data))
                    {
                        if (count($job_training_group_prefix_ids) == 0 && count($job_training_group_ids) == 0)
                        {
                            /*
                            unset($result_itinerary_job[$user_id]);
                            unset($result[$user_id]);
                            unset($users[$user_id]);
                            */
                        }
                    }
                }
            }

            // Supprimer les itineraires par poste qui ne font pas partis
            foreach ($job_training_groups as $job_training_group_id => $job_training_group)
            {
                if (!in_array($job_training_group_id, $exist_job_training_group_ids))
                {
                    if (count($job_training_group_prefix_ids) == 0 && count($job_training_group_ids) == 0)
                    {
                        unset($job_training_groups[$job_training_group_id]);
                    }
                }
            }

            $req_job_training_group_prefix_id = $request_data['job_training_group_prefix_id'] ?? false;
            $req_job_training_group_id = $request_data['job_training_group_id'] ?? false;
            if (!count($request_data) || (!$req_job_training_group_prefix_id && !$req_job_training_group_id))
            {
                // Pré-charger tous les UserTrainingJob des users résultants en une seule requête
                $result_user_ids = array_keys($result_itinerary_job);
                $all_utj = UserTrainingJob::whereIn('user_id', $result_user_ids)
                    ->with(['job_training_group:id,name', 'job_training_group.trainings:id,name,category_id,platform_id', 'job_training_group.trainings.category:id,code', 'job_training_group.trainings.platform:id,type'])
                    ->get()
                    ->groupBy('user_id');

                foreach ($result_itinerary_job as $user_id => $itinerary_job)
                {
                    $user_training_jobs = $all_utj->get($user_id, collect());
                    foreach ($user_training_jobs as $user_training_job) 
                    {
                        $job_training_group = $user_training_job->job_training_group;
                        if (!$job_training_group) {
                            continue;
                        }
                        $job_training_group_id = $job_training_group->id;
                        if (!array_key_exists($job_training_group_id, $job_training_groups)) 
                        {
                            $vals_categories = [];
                            foreach ($job_training_group->trainings as $training) 
                            {
                                $type_id = $training->category_id . '|' . $training->platform_id;
                                $vals_categories[$type_id]['name'] = __('menus.' . $training->category->code) . ' | ' . $training->platform->type;
                                $vals_categories[$type_id]['vals'][] = $training;
                            }
                            $job_training_groups[$job_training_group_id] = [
                                'name' => $user_training_job->job_training_group->name,
                                'vals' => $vals_categories
                            ];
                            
                            $result_itinerary_job[$user_id][$job_training_group_id][$type_id][$training->id] = data_get($result_trainings_vals, $user_id . '.' . $type_id . '.' . $training->id, false);
                        }
                    }
                }
            }
            
            // dd($result_trainings_vals);
            foreach ($result_itinerary_job as $user_id => $itinerary_job)
            {
                foreach ($itinerary_job as $job_training_group_id => $categories)
                {
                    foreach ($categories as $type_id => $trainings)
                    {
                        if ($type_id === JobTrainingGroup::COMPETENCY_TYPE_ID) {
                            continue;
                        }
                        foreach ($trainings as $training_id => $vals)
                        {
                            $result_itinerary_job[$user_id][$job_training_group_id][$type_id][$training_id] = data_get($result_trainings_vals, $user_id . '.' . $type_id . '.' . $training_id, false);
                        }
                    }
                }
            }
            Log::info('TMController::set_result result', ['type' => $type]);

            JobTrainingGroup::enrichItineraryDashboard($job_training_groups, $result_itinerary_job, array_keys($users));

            $data['result_trainings_vals'] = $result_trainings_vals;
            $data['result_itinerary_job'] = $result_itinerary_job;
            $data['result_job_training_groups'] = $job_training_groups;

            Session::put('result_trainings_vals', $data['result_trainings_vals']);
            Session::put('result_itinerary_job', $data['result_itinerary_job']);
            Session::put('result_job_training_groups', $data['result_job_training_groups']);
        }

        if ($type == 'supervisor')
        {
            $data['result'] = $result;
            $data['result_categories'] = $categories;
            $data['result_trainings'] = $trainings;

            Session::put('result_categories', $data['result_categories']);
            Session::put('result_trainings', $data['result_trainings']);
            Session::put('result', $data['result']);
        }
        
        $data['result_users'] = $users;
        $data['result_stats'] = $result_stats;
        $data['result_legend'] = $result_legend;
        
        Session::put('result_users', $data['result_users']);

        return $data;
    }

    /**
     * set_data
     */
    protected function set_data($type)
    {
        $data = [];

        // Utilisateurs : pas mis en cache car dépend du filtre actif
        $data['users'] = User::where('company_id', $this->company->id)
            ->whereIn('status', User::STATUSES_ACTIVE)
            ->where('is_deleted', 0)
            ->select('id', 'lname', 'fname', 'ref', 'uid')
            ->get();

        // Données de filtres : mises en cache 5 min (évite ~18 requêtes répétées)
        $cached = $this->_getFilterDataCached();
        $data = array_merge($data, $cached);

        $data['minorities']     = [0 => __('app.no'), 1 => __('app.yes')];
        $data['sexes']          = [0 => __('users.male'), 1 => __('users.female'), -1 => __('app.other')];
        $data['procedures']     = [0 => __('app.no'), 1 => __('app.yes')];
        $data['lockouts']       = [0 => __('app.no'), 1 => __('app.yes')];
        $data['user_status']    = [0 => __('users.inactive'), 1 => __('users.active')];
        $data['training_valid'] = [0 => __('app.no'), 1 => __('app.yes')];
        $data['training_status']= ['In Progress' => __('app.in_progress'), 'Need for Practice' => __('app.need_for_practice'), 'Completed' => __('app.completed')];
        $data['supervisors']    = [];

        if ($type == 'itinerary_job')
        {
            $data['job_training_groups_prefix'] = JobTrainingGroup::where('company_id', $this->company->id)
                ->whereNotNull('prefix')->where('prefix', '!=', '')->get();
            $data['job_training_groups'] = JobTrainingGroup::where('company_id', $this->company->id)->get();
        }

        return $data;
    }

    /**
     * get_qb
     */
    protected function get_qb($type)
    {
        $is_training_administrator = $this->user->role_user->role_id == 8;
        
        if ($type == 'supervisor')
        {
            $assigned_trainings_qb = AssignedTraining::select('assigned_training.*');
        }
        if ($type == 'itinerary_job')
        {
            $assigned_trainings_qb = AssignedTraining::select(
                'assigned_training.*', 
                'job_training_group.id AS job_training_group_id', 
                'job_training_group.prefix AS job_training_group_prefix', 
                'job_training_group.name AS job_training_group_name'
            );
        }
        // On ne charge plus user_training.track_records ni user_training_modules via with().
        // Le progress est calculé en SQL (voir _buildProgressMap) — beaucoup plus rapide.
        $assigned_trainings_qb = $assigned_trainings_qb->with([
            'user:*',
            'training:id,name,prefix,category_id,platform_id,result',
            'training.category:id,code',
            'training.platform:id,type',
            'job_training_group:id,name,prefix',
            'user_training:id,attestation,attest_date,certification,cert_date,training_id',
            'user_training.training:id,result,category_id',
        ]);
        $assigned_trainings_qb = $assigned_trainings_qb->leftJoin('users', 'users.id', '=', 'assigned_training.user_id');
        $assigned_trainings_qb = $assigned_trainings_qb->leftJoin('users_roles', 'users_roles.user_id', '=', 'assigned_training.user_id');
        $assigned_trainings_qb = $assigned_trainings_qb->leftJoin('training', 'training.id', '=', 'assigned_training.training_id');

        $assigned_trainings_qb = $assigned_trainings_qb->where('users.is_deleted', 0);
        if ($type == 'supervisor')
        {
           
            $assigned_trainings_qb = $assigned_trainings_qb->leftJoin('activities', 'activities.assigned_training_id', '=', 'assigned_training.id');
            $assigned_trainings_qb = $assigned_trainings_qb->leftJoin('training_demand', 'training_demand.id', '=', 'assigned_training.training_demand_id');
        }
        if ($type == 'itinerary_job')
        {
            $assigned_trainings_qb = $assigned_trainings_qb->leftJoin('job_training_selection', 'job_training_selection.training_id', '=', 'assigned_training.training_id');
            $assigned_trainings_qb = $assigned_trainings_qb->leftJoin('job_training_group', 'job_training_group.id', '=', 'job_training_selection.job_training_group_id');
            // $assigned_trainings_qb = $assigned_trainings_qb->whereNotNull('job_training_selection.id');
        }
        if (!$is_training_administrator)
        {
            $assigned_trainings_qb = $assigned_trainings_qb->where('assigned_training.company_id', $this->company->id);
        }
        else 
        {
            $this->set_qb('company_id', 'assigned_training.company_id', '=', $assigned_trainings_qb);
        }
        $this->set_qb('matricule_id', 'users.uid', 'like', $assigned_trainings_qb);
        $this->set_qb('user_id', 'users.id', '=', $assigned_trainings_qb);
        $this->set_qb('username', 'users.username', 'like', $assigned_trainings_qb);
        $this->set_qb('role_id', 'users_roles.role_id', '=', $assigned_trainings_qb);
        $this->set_qb('department_id', 'users.department_id', '=', $assigned_trainings_qb);
        $this->set_qb('subdepartment_id', 'users.subdepartment_id', '=', $assigned_trainings_qb);
        $this->set_qb('employer_id', 'users.employer_id', '=', $assigned_trainings_qb);
        $this->set_qb('location_id', 'users.location_id', '=', $assigned_trainings_qb);
        $this->set_qb('team_id', 'users.team_id', '=', $assigned_trainings_qb);
        $this->set_qb('employe_category_id', 'users.employe_category_id', '=', $assigned_trainings_qb);
        $this->set_qb('place_of_birth_id', 'users.place_of_birth_id', '=', $assigned_trainings_qb);
        $this->set_qb('minority', 'users.minority', '=', $assigned_trainings_qb);
        $this->set_qb('sex', 'users.sex', '=', $assigned_trainings_qb);
        $this->set_qb('job_status', 'users.job_status', '=', $assigned_trainings_qb);
        $this->set_qb('procedure', 'users.is_procedure_resp', '=', $assigned_trainings_qb);
        $this->set_qb('lockout', 'users.is_lockout_resp', '=', $assigned_trainings_qb);
        $this->set_qb('lang', 'users.lang', '=', $assigned_trainings_qb);
        // Filtre statut utilisateur : actif (1,-10,2,3) / inactif (-2,-1,0)
        $user_status_filter = $this->request_data['user_status'] ?? '';
        if ($user_status_filter !== '' && $user_status_filter !== null) {
            if ((string) $user_status_filter === '1') {
                $assigned_trainings_qb = $assigned_trainings_qb->whereIn('users.status', User::STATUSES_ACTIVE);
            } elseif ((string) $user_status_filter === '0') {
                $assigned_trainings_qb = $assigned_trainings_qb->whereIn('users.status', User::STATUSES_INACTIVE);
            }
        }
        $this->set_qb('section_id', 'users.section_id', '=', $assigned_trainings_qb);
        $this->set_qb('subjob_id', 'users.subjob_id', '=', $assigned_trainings_qb);
        $this->set_qb('job_family_id', 'users.job_family_id', '=', $assigned_trainings_qb);
        $this->set_qb('work_id', 'users.work_id', '=', $assigned_trainings_qb);
        $supervisor_id = $this->request_data['supervisor_id'] ?? false;
        if ($supervisor_id)
        {
            $assigned_trainings_qb = $assigned_trainings_qb->whereRaw('FIND_IN_SET(?, users.supervisor)', [$supervisor_id]);
        }
        
        $this->set_qb('platform_id', 'training.platform_id', '=', $assigned_trainings_qb);
        $this->set_qb('category_id', 'training.category_id', '=', $assigned_trainings_qb);
        $this->set_qb('training_id', 'training.id', '=', $assigned_trainings_qb);
        $this->set_qb('training_prefix', 'training.prefix', 'like', $assigned_trainings_qb);
        $this->set_qb('assigned_date', 'assigned_training.start_date', 'between', $assigned_trainings_qb);
        $this->set_qb('due_date', 'assigned_training.due_date', 'between', $assigned_trainings_qb);
        $this->set_qb('completion_date', 'assigned_training.completion_date', 'between', $assigned_trainings_qb);
        $this->set_qb('refresh_date', 'assigned_training.refresh_date', 'between', $assigned_trainings_qb);
        $this->set_qb('activity_date', 'activities.date', 'between', $assigned_trainings_qb);
        $this->set_qb('training_status', 'assigned_training.status', '=', $assigned_trainings_qb);
        $this->set_qb('training_department_id', 'training.department_id', '=', $assigned_trainings_qb);
        $this->set_qb('training_subdepartment_id', 'training.subdepartment_id', '=', $assigned_trainings_qb);
        $this->set_qb('training_location_id', 'training.location_id', '=', $assigned_trainings_qb);
        $this->set_qb('trainer_id', 'assigned_training.trainer_id', '=', $assigned_trainings_qb);
        $this->set_qb('training_demand_team_id', 'training_demand.team_id', '=', $assigned_trainings_qb);
        $this->set_qb('training_demand_id', 'assigned_training.training_demand_id', '=', $assigned_trainings_qb);
        $this->set_qb('comments', 'assigned_training.comments', '=', $assigned_trainings_qb);
        $this->set_qb('result', 'training.result', '=', $assigned_trainings_qb);
        $this->set_qb('equipement_id', 'training.equipement_id', '=', $assigned_trainings_qb);

        if ($type == 'itinerary_job') 
        {
            $job_training_group_prefix_ids = $this->request_data['job_training_group_prefix_id'] ?? [];
            $job_training_group_ids = $this->request_data['job_training_group_id'] ?? [];

            if (in_array('select_all', $job_training_group_prefix_ids))
            {
                unset($job_training_group_prefix_ids[array_search('select_all', $job_training_group_prefix_ids)]);
            }
            if (in_array('select_all', $job_training_group_ids))
            {
                unset($job_training_group_ids[array_search('select_all', $job_training_group_ids)]);
            }
            
            if (count($job_training_group_prefix_ids))
            {
                $assigned_trainings_qb = $assigned_trainings_qb->whereIn('job_training_selection.job_training_group_id', $job_training_group_prefix_ids);
            }
            if (count($job_training_group_ids))
            {
                $assigned_trainings_qb = $assigned_trainings_qb->whereIn('job_training_selection.job_training_group_id', $job_training_group_ids);
            }
        }

        if ($this->user->role_user && $this->user->role_user->role_id == 6)
        {
            $assigned_trainings_qb->where('users.employer_id', $this->user->employer_id);
        }

        return $assigned_trainings_qb;
    }

    /**
     * _buildProgressMap
     *
     * Calcule le progress de chaque user_training en SQL (une seule requête agrégée)
     * au lieu d'appeler completed_info() en boucle PHP.
     *
     * Retourne : [user_training_id => progress_percentage (0-100)]
     */
    protected function _buildProgressMap(array $user_training_ids): array
    {
        if (empty($user_training_ids)) {
            return [];
        }

        // Agrégation SQL : total de track_records et nombre de complétés par user_training_id
        // Un track_record est "complété" si answer_points != -1 et != null (catégorie 1)
        // ou si trainee != 0 (catégorie 2)
        // On utilise une approche générique : COUNT total vs COUNT complétés
        $rows = \DB::table('track_record')
            ->selectRaw('
                user_training_id,
                COUNT(*) AS total,
                SUM(CASE WHEN answer_points IS NOT NULL AND answer_points != -1 THEN 1
                         WHEN trainee != 0 AND trainee IS NOT NULL THEN 1
                         ELSE 0 END) AS completed
            ')
            ->whereIn('user_training_id', $user_training_ids)
            ->groupBy('user_training_id')
            ->get()
            ->keyBy('user_training_id');

        // Score moyen des modules Exam par user_training_id
        $scores = \DB::table('user_training_modules')
            ->selectRaw('user_training_id, AVG(CASE WHEN score > 0 THEN score ELSE 0 END) AS avg_score')
            ->whereIn('user_training_id', $user_training_ids)
            ->where('type', 'Exam')
            ->groupBy('user_training_id')
            ->get()
            ->keyBy('user_training_id');

        $map = [];
        foreach ($user_training_ids as $ut_id) {
            $row   = $rows->get($ut_id);
            $score = $scores->get($ut_id);

            $avg_score = $score ? (float) $score->avg_score : 100;

            // Si score exam < 80, la formation n'est pas complétée
            if ($avg_score < 80 && $score) {
                $map[$ut_id] = 0;
                continue;
            }

            if (! $row || $row->total == 0) {
                $map[$ut_id] = 0;
                continue;
            }

            $map[$ut_id] = (int) round(($row->completed / $row->total) * 100);
        }

        return $map;
    }

    /**
     * _getFilterDataCached
     *
     * Retourne les données de filtres avec cache court (5 min) pour éviter
     * de refaire ~20 requêtes à chaque chargement de page.
     */
    protected function _getFilterDataCached(): array
    {
        $cacheKey = 'tm_filter_data_' . $this->company->id;

        return \Cache::store('file')->remember($cacheKey, 300, function () {
            $company_ids = \App\Models\Company::where('is_admin_paid_training', 1)
                ->orWhere('id', $this->company->id)
                ->pluck('id');

            $company_work_statuses = \App\Models\WorkStatus::where('company_id', $this->company->id)->orderBy('name')->get();

            return [
                'employers'         => \App\Models\Employer::where('company_id', $this->company->id)->orderBy('name')->get(),
                'roles'             => \App\Models\Role::where('status', 1)->get(),
                'departments'       => \App\Models\Department::where('company_id', $this->company->id)->orderBy('name')->get(),
                'subdepartments'    => \App\Models\Subdepartment::where('company_id', $this->company->id)->orderBy('name')->get(),
                'locations'         => \App\Models\Location::where('company_id', $this->company->id)->orderBy('name')->get(),
                'teams'             => \App\Models\Team::where('company_id', $this->company->id)->orderBy('name')->get(),
                'employe_categories'=> \App\Models\EmployeCategory::where('company_id', $this->company->id)->orderBy('name')->get(),
                'place_of_births'   => \App\Models\PlaceOfBirth::where('company_id', $this->company->id)->orderBy('name')->get(),
                'jobs_status'       => $company_work_statuses->count() > 0
                                        ? $company_work_statuses
                                        : \App\Models\WorkStatus::where('company_id', 1)->orderBy('name')->get(),
                'langs'             => \App\Models\Langs::all(),
                'sections'          => \App\Models\Section::where('company_id', $this->company->id)->orderBy('name')->get(),
                'subjobs'           => \App\Models\Subjob::where('company_id', $this->company->id)->orderBy('name')->get(),
                'job_families'      => \App\Models\JobFamily::where('company_id', $this->company->id)->orderBy('name')->get(),
                'platforms'         => \App\Models\Platform::whereIn('id', [1, 2, 5])->get(),
                'categories'        => \App\Models\Category::whereIn('id', [1, 2, 3, 4, 5, 6])->get(),
                'trainings'         => \App\Models\Training::whereIn('company_id', $company_ids)->where('active', 1)->select('id', 'name', 'prefix')->orderBy('name')->get(),
                'trainers'          => \App\Models\Trainer::where('company_id', $this->company->id)->get(),
                'equipements'       => \App\Models\Equipement::where('company_id', $this->company->id)->orderBy('name')->get(),
                'works'             => \App\Models\Work::where('company_id', $this->company->id)->orderBy('name')->get(),
            ];
        });
    }
}
