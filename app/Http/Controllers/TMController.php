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
            // Pour le graphique, on ne charge que les colonnes nécessaires
            // (start_date, created_at) au lieu de toutes les colonnes/objets complets.
            $assigned_trainings = $this->contractorAssignedTrainingsQuery()
                ->select('assigned_training.id', 'assigned_training.start_date', 'assigned_training.created_at')
                ->get();
            $assign_trainings = $assigned_trainings->count();

            $contractorUsersQuery = User::query()
                ->where('company_id', $this->company->id)
                ->where('is_deleted', 0)
                ->when(
                    !empty($this->user->employer_id),
                    fn ($query) => $query->where('employer_id', $this->user->employer_id),
                    fn ($query) => $query->whereRaw('0 = 1')
                );
            // Compter en SQL plutôt que d'hydrater toutes les lignes en mémoire.
            $users_trainings = UserTraining::query()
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
                ->count();
            $users = (clone $contractorUsersQuery)
                ->whereIn('status', [User::STATUS_ACTIVE, User::STATUS_PASSWORDRESET, User::STATUS_PASSWORDCHANGE])
                ->count();
            $usersTemporary = (clone $contractorUsersQuery)
                ->where('status', User::STATUS_AUTHORIZED)
                ->count();
            $training_chart_data = $this->buildContractorTrainingChartData($assigned_trainings);
        } else {
            // Compter directement en SQL (COUNT) au lieu de charger des tables
            // entières en mémoire : ces jeux de données ne servaient qu'à ->count().
            $assign_trainings = AssignedTraining::where('company_id', $this->company->id)->count();
            $users_trainings = UserTraining::where('company_id', $this->company->id)->count();
            $users = User::where('company_id', $this->company->id)->count();
            $usersTemporary = User::where('company_id', $this->company->id)
                ->where('temporary_log', 1)
                ->where('status', -1)
                ->where('is_deleted', 0)
                ->count();
            $training_chart_data = [];
        }

        // Comptages (COUNT en SQL, pas de chargement en mémoire)
        $presentiels = Presentiel::where('company_id', $this->company->id)->count();
        $training_demandes = TrainingDemand::where('company_id', $this->company->id)->count();
        $competancy_cards = CompetencyCard::where('company_id', $this->company->id)->count();
        $training_reports = TrainingReport::where('company_id', $this->company->id)->count();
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

        // Préférences d'affichage des champs de formation (section/poste de formation)
        $is_visible_training_list = TableView::is_visible_training('visible_dashboard');
        $is_visible_training_section_id = $is_visible_training_list['is_visible_training_section_id'] ?? 0;
        $is_visible_training_work_id = $is_visible_training_list['is_visible_training_work_id'] ?? 0;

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
                $head_label = $training->name;
                if ($is_visible_training_section_id && !empty($training->section->name)) {
                    $head_label .= ' | ' . __('app.training_section') . ' : ' . $training->section->name;
                }
                if ($is_visible_training_work_id && !empty($training->work->name)) {
                    $head_label .= ' | ' . __('app.training_work') . ' : ' . $training->work->name;
                }
                $data['head'][] = $head_label;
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
        // Augmenter le timeout et la mémoire pour le serveur en ligne
        set_time_limit(300);
        if ((int) ini_get('memory_limit') < 512) {
            ini_set('memory_limit', '512M');
        }

        // Paramètres compacts de l'URL (avant expansion) : réutilisés par la pagination
        // pour éviter l'erreur 414 « Request-URI Too Long »
        $compactQuery = $request->query();
        $this->expandItineraryJobFilters($request);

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

        // Pagination des utilisateurs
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
            ['path' => $request->url(), 'query' => \Illuminate\Support\Arr::except($compactQuery, ['page'])]
        );

        return view('admin.dashboard.itinerary-job', $data);
    }

    /**
     * Décode les filtres d'itinéraires envoyés sous forme compacte :
     *  - "all"      : tous les itinéraires de l'entreprise
     *  - "1,2,3"    : liste d'IDs séparés par des virgules
     *  - [1, 2, 3]  : ancien format tableau (toujours accepté)
     * La valeur technique "select_all" de l'option « Tout sélectionner » est ignorée.
     */
    protected function expandItineraryJobFilters(Request $request): void
    {
        $merge = [];
        foreach (['job_training_group_prefix_id', 'job_training_group_id'] as $key)
        {
            if (!$request->has($key))
            {
                continue;
            }
            $value = $request->input($key);

            if ($value === 'all')
            {
                $query = JobTrainingGroup::where('company_id', $this->company->id);
                if ($key === 'job_training_group_prefix_id')
                {
                    $query->whereNotNull('prefix')->where('prefix', '!=', '');
                }
                $ids = $query->pluck('id')->all();
            }
            else
            {
                $ids = is_array($value) ? $value : explode(',', (string) $value);
            }

            $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
            $merge[$key] = $ids;
        }

        if ($merge)
        {
            $request->merge($merge);
        }
    }

    /**
     * itinerary_job_export_csv
     */
    public function itinerary_job_export_csv(Request $request)
    {
        $data = $this->itinerary_job_export_data(false);

        $filename = "export_dashboard_itinerary_job_" . date('Ymd_His') . ".csv";
        $handle = fopen($filename, 'w+');
        // BOM UTF-8 pour que Excel affiche correctement les accents
        fwrite($handle, "\xEF\xBB\xBF");
        foreach ($data as $row) 
        {
            fputcsv($handle, $row, ';');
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
     */
    protected function itineraryJobExportCellStyle(mixed $state): array
    {
        $value = '';
        $color = '';

        if ($state) {
            if (is_array($state)) {
                $color = $state['color'] ?? '';
                if (isset($state['value']) && $state['value'] !== '' && $state['value'] !== null) {
                    if ($state['value'] === 'N/A') {
                        $value = 'N/A';
                    } elseif ($state['value'] === __('app.session_to_schedule')) {
                        $value = $state['value'];
                    } else {
                        $value = $state['value'] . '%';
                    }
                }
            } else {
                $value = (string) $state;
            }
        }

        $fillColor = match ($color) {
            'bg-danger' => 'FFFF0000',
            'bg-warning' => 'FFFFFF00',
            'bg-success' => 'FF28A745',
            'bg-secondary' => 'FFD3D3D3',
            default => 'FFFFFFFF',
        };

        // Style gris pour N/A
        if ($value === 'N/A') {
            $fillColor = 'FFF7FAFC';
        }

        return [$value, $fillColor];
    }

    /**
     * itinerary_job_export_data
     */
    protected function itinerary_job_export_data($is_excel=false)
    {
        set_time_limit(300);
        if ((int) ini_get('memory_limit') < 512) {
            ini_set('memory_limit', '512M');
        }

        $result_job_training_groups = Session::get('result_job_training_groups', []);
        $result_trainings_vals = Session::get('result_trainings_vals', []);
        $result_itinerary_job = Session::get('result_itinerary_job', []);
        $result_users = Session::get('result_users', []);

        // Ne garder que les utilisateurs assignés à au moins un itinéraire affiché
        $filteredJtgIds = array_keys($result_job_training_groups);
        if (count($filteredJtgIds) > 0) {
            $result_users = array_filter($result_users, function ($user, $userId) use ($result_itinerary_job, $filteredJtgIds) {
                $userItineraryIds = array_keys($result_itinerary_job[$userId] ?? []);
                return !empty(array_intersect($userItineraryIds, $filteredJtgIds));
            }, ARRAY_FILTER_USE_BOTH);
        }

        // Charger les préférences de visibilité des colonnes
        $is_visible_list = TableView::is_visible('visible_total');
        foreach ($is_visible_list as $var => $val) {
            $$var = $val;
        }

        $company_work_statuses = WorkStatus::where('company_id', $this->company->id)->get();
        $jobs_status = $company_work_statuses->count() > 0 ? $company_work_statuses : WorkStatus::where('company_id', 1)->get();
        $procedures = [0 => __('app.no'), 1 => __('app.yes')];
        $lockouts = [0 => __('app.no'), 1 => __('app.yes')];
        $minorities = [0 => __('app.no'), 1 => __('app.yes')];
        $sexes = ['M' => __('users.male'), 'F' => __('users.female')];
        $isAdmin = $this->user->role_user->role->id === 1;
        $isRestricted = in_array($this->user->role_user->role->id, [2, 3, 5]);

        $data = [];
        $data['grop'] = [];
        $data['type'] = [];

        // Construire le header en respectant les colonnes visibles
        $data['head'] = [
            __("app.matricule_id"),
            __("app.last_name"),
            __("app.first_name"),
            __("users.username"),
            __("app.job_itinerary"),
        ];
        if ($is_visible_person_id ?? true) $data['head'][] = __("users.person_id");
        if (!$isRestricted) {
            if ($is_visible_email ?? true) $data['head'][] = __('users.corporate_e_mail');
            if ($is_visible_email2 ?? true) $data['head'][] = __('users.personal_e_mail');
        }
        if ($is_visible_status ?? true) $data['head'][] = __('app.user_status');
        if (!$isRestricted) {
            if ($is_visible_place_of_birth_id ?? true) $data['head'][] = __('users.place_of_birth');
            if ($is_visible_dateofbirth ?? true) $data['head'][] = __('users.date_of_birth');
            if ($is_visible_seniority_date ?? true) $data['head'][] = __('users.seniority_date');
        }
        if ($is_visible_sex ?? true) $data['head'][] = __("users.sex");
        if ($is_visible_datestart ?? true) $data['head'][] = __('users.start_date');
        if ($is_visible_datestop ?? true) $data['head'][] = __('users.stop_date');
        if ($is_visible_department_id ?? true) $data['head'][] = __('users.department');
        if ($is_visible_subdepartment_id ?? true) $data['head'][] = __('users.sub_department');
        if ($is_visible_employer_id ?? true) $data['head'][] = __('users.employer');
        if ($is_visible_supervisor ?? true) $data['head'][] = __("users.supervisor");
        if ($is_visible_location_id ?? true) $data['head'][] = __('users.location_division');
        if ($is_visible_team_id ?? true) $data['head'][] = __('users.team');
        if ($is_visible_employe_category_id ?? true) $data['head'][] = __('app.employee_category');
        if ($is_visible_minority ?? true) $data['head'][] = __('app.minority');
        if ($is_visible_is_procedure_resp ?? true) $data['head'][] = __('app.procedure_responsible');
        if ($is_visible_is_lockout_resp ?? true) $data['head'][] = __('app.lockout_responsible');
        if ($is_visible_job_status ?? true) $data['head'][] = __('users.job_status');
        if ($is_visible_section_id ?? true) $data['head'][] = __("users.section");
        if ($is_visible_work_id ?? true) $data['head'][] = __("users.job");
        if ($is_visible_sub_job_id ?? true) $data['head'][] = __("users.sub_posts");
        if ($is_visible_job_family_id ?? true) $data['head'][] = __("users.job_family");
        if ($is_visible_lang ?? true) $data['head'][] = __("users.lang");
        if ($is_visible_role ?? true) $data['head'][] = __("users.role");
        if ($is_visible_company_id ?? true) $data['head'][] = __("users.company");
        if ($is_visible_nap ?? true) $data['head'][] = __("users.nas");
        if ($is_visible_port_attach_id ?? true) $data['head'][] = __("users.portofregistry");

        $col_user = count($data['head']);
        $this->col_user = $col_user;

        for ($i = 1; $i <= $col_user; $i++) $data['grop'][] = __('app.user');
        for ($i = 1; $i <= $col_user; $i++) $data['type'][] = __('app.user');

        foreach ($result_job_training_groups as $job_training_group_id => $job_training_group_data)
        {
            $job_training_group_prefix = $job_training_group_data['prefix'] ?? '';
            $job_training_group_name = $job_training_group_data['name'];
            $job_training_group_label = $job_training_group_prefix ? $job_training_group_prefix . ' - ' . $job_training_group_name : $job_training_group_name;
            $job_training_group_vals = $job_training_group_data['vals'];
            foreach ($job_training_group_vals as $type_id => $categories)
            {
                $category_name = $categories['name'];
                $category_vals = $categories['vals'];
                    foreach ($category_vals as $training)
                    {
                        $data['grop'][] = $job_training_group_label;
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
            // Colonne itinéraire par poste
            $user_jtg_ids = array_keys($result_itinerary_job[$user_id] ?? []);
            $user_jtg_labels = [];
            foreach ($user_jtg_ids as $jtg_id) {
                if (isset($result_job_training_groups[$jtg_id])) {
                    $p = $result_job_training_groups[$jtg_id]['prefix'] ?? '';
                    $n = $result_job_training_groups[$jtg_id]['name'] ?? '';
                    $user_jtg_labels[] = $p ? $p . ' - ' . $n : $n;
                }
            }

            $row = [
                $line_user->uid,
                $line_user->lname,
                $line_user->fname,
                $line_user->username,
                implode(' | ', $user_jtg_labels),
            ];
            if ($is_visible_person_id ?? true) $row[] = $line_user->person_id;
            if (!$isRestricted) {
                if ($is_visible_email ?? true) $row[] = $line_user->email;
                if ($is_visible_email2 ?? true) $row[] = $line_user->email2;
            }
            if ($is_visible_status ?? true) $row[] = in_array((int) $line_user->status, User::STATUSES_ACTIVE) ? __('users.active') : __('users.inactive');
            if (!$isRestricted) {
                if ($is_visible_place_of_birth_id ?? true) $row[] = $line_user->place_of_birth->name ?? '';
                if ($is_visible_dateofbirth ?? true) $row[] = $line_user->dateofbirth ?? '';
                if ($is_visible_seniority_date ?? true) $row[] = $line_user->seniority_date ?? '';
            }
            if ($is_visible_sex ?? true) $row[] = $sexes[$line_user->sex] ?? '';
            if ($is_visible_datestart ?? true) $row[] = $line_user->datestart;
            if ($is_visible_datestop ?? true) $row[] = $line_user->datestop;
            if ($is_visible_department_id ?? true) $row[] = $line_user->department->name ?? '';
            if ($is_visible_subdepartment_id ?? true) $row[] = $line_user->subdepartment->name ?? '';
            if ($is_visible_employer_id ?? true) $row[] = $line_user->employer->name ?? '';
            if ($is_visible_supervisor ?? true) $row[] = collect($line_user->supervisors)->pluck('fullnames')->implode(';');
            if ($is_visible_location_id ?? true) $row[] = $line_user->location->name ?? '';
            if ($is_visible_team_id ?? true) $row[] = $line_user->team->name ?? '';
            if ($is_visible_employe_category_id ?? true) $row[] = $line_user->employee_category->name ?? '';
            if ($is_visible_minority ?? true) $row[] = $minorities[$line_user->minority] ?? '';
            if ($is_visible_is_procedure_resp ?? true) $row[] = $procedures[$line_user->is_procedure_resp] ?? '';
            if ($is_visible_is_lockout_resp ?? true) $row[] = $lockouts[$line_user->is_lockout_resp] ?? '';
            if ($is_visible_job_status ?? true) $row[] = ($jobs_status[$line_user->job_status]->name ?? '') ? __('app.' . ($jobs_status[$line_user->job_status]->name ?? '')) : '';
            if ($is_visible_section_id ?? true) $row[] = $line_user->section->name ?? '';
            if ($is_visible_work_id ?? true) $row[] = $line_user->work->name ?? '';
            if ($is_visible_sub_job_id ?? true) $row[] = $line_user->subjob->name ?? '';
            if ($is_visible_job_family_id ?? true) $row[] = $line_user->job_family->name ?? '';
            if ($is_visible_lang ?? true) $row[] = $line_user->LangCode ?? '';
            if ($is_visible_role ?? true) $row[] = $line_user->role_user->role->name ?? '';
            if ($is_visible_company_id ?? true) $row[] = $line_user->company->name ?? '';
            if ($is_visible_nap ?? true) $row[] = $line_user->nas ?? '';
            if ($is_visible_port_attach_id ?? true) $row[] = $line_user->port_attach->name ?? '';

            $data[$user_id] = $row;

            foreach ($result_job_training_groups as $job_training_group_id => $job_training_group_data)
            {
                $job_training_group_vals = $job_training_group_data['vals'];
                $user_is_assigned_to_jtg = isset($result_itinerary_job[$user_id][$job_training_group_id]);
                foreach ($job_training_group_vals as $type_id => $categories)
                {
                    $category_vals = $categories['vals'];
                    foreach ($category_vals as $training)
                    {
                        if (!$user_is_assigned_to_jtg) {
                            $data[$user_id][] = $is_excel ? ['value' => 'N/A', 'color' => ''] : 'N/A';
                        } else {
                            $state = $type_id === JobTrainingGroup::COMPETENCY_TYPE_ID
                                ? ($result_itinerary_job[$user_id][$job_training_group_id][$type_id][$training->id] ?? false)
                                : ($result_trainings_vals[$user_id][$type_id][$training->id] ?? false);

                            if ($type_id === JobTrainingGroup::COMPETENCY_TYPE_ID) {
                                $cell_value = $state ? ($state['value'] ?? '') : '';
                                $data[$user_id][] = $is_excel ? ['value' => $cell_value, 'color' => ''] : $cell_value;
                            } else {
                                if ($state) {
                                    $data[$user_id][] = $is_excel ? $state : (($state['value'] ?? '') . '%');
                                } else {
                                    // Détecter une formation présentielle (platform_id = 2) sans session planifiée
                                    $type_parts = explode('|', (string) $type_id);
                                    $is_presentiel = isset($type_parts[1]) && (int) $type_parts[1] === 2;
                                    if ($is_presentiel) {
                                        // "Session à planifier" : fond gris (comme sur la page)
                                        $data[$user_id][] = $is_excel
                                            ? ['value' => __('app.session_to_schedule'), 'color' => 'bg-secondary']
                                            : __('app.session_to_schedule');
                                    } else {
                                        $data[$user_id][] = $is_excel ? ['value' => '', 'color' => ''] : '';
                                    }
                                }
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
   /**
 * set_result — VERSION OPTIMISÉE MÉMOIRE
 * Ne stocke que des scalaires, pas d'objets Eloquent.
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

    $job_training_groups_ids = [];
    $users_trainings = [];
    $categories = [];
    $trainings = [];
    $users = [];
    $user_training_ids = [];

    if ($user_id)
    {
        $assigned_trainings_qb = $assigned_trainings_qb->where('assigned_training.user_id', $user_id)->distinct('assigned_training.id');
        foreach ($assigned_trainings_qb->lazy(1000) as $assigned_training) {
            $this->_processAssignedTraining($assigned_training, $type, $job_training_groups_ids, $users_trainings, $categories, $trainings, $users, $user_training_ids);
        }
    }
    else
    {
        if (count($request_data))
        {
            if ($type == 'itinerary_job')
            {
                foreach ($assigned_trainings_qb->lazy(1000) as $assigned_training) {
                    $this->_processAssignedTraining($assigned_training, $type, $job_training_groups_ids, $users_trainings, $categories, $trainings, $users, $user_training_ids);
                }
            }
            else
            {
                foreach ($assigned_trainings_qb->distinct('assigned_training.id')->lazy(1000) as $assigned_training) {
                    $this->_processAssignedTraining($assigned_training, $type, $job_training_groups_ids, $users_trainings, $categories, $trainings, $users, $user_training_ids);
                }
            }
        }
    }
    unset($assigned_trainings_qb);

    ksort($categories);
    Log::info('TMController::set_result assigned_trainings', ['type' => $type]);

    $progress_map = $this->_buildProgressMap(array_keys($user_training_ids));
    unset($user_training_ids);

    // Progression des formations EN PRÉSENTIEL (plateforme != 1) : elle est basée sur
    // les activités (status "Completed"), pas sur track_record. On construit donc une
    // carte de progression dédiée, indexée par assigned_training.id.
    $presentiel_at_ids = [];
    foreach ($users_trainings as $user_trainings_by_type) {
        foreach ($user_trainings_by_type as $trainings_by_id) {
            foreach ($trainings_by_id as $at) {
                if (($at['platform_id'] ?? null) != 1 && !empty($at['at_id'])) {
                    $presentiel_at_ids[$at['at_id']] = $at['at_id'];
                }
            }
        }
    }
    $presentiel_progress_map = $this->_buildPresentielProgressMap(array_values($presentiel_at_ids));
    unset($presentiel_at_ids);

    $isSupervisor = ($type == 'supervisor');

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

    // Itinéraires réellement affectés à chaque utilisateur (user_training_job).
    // Calculé AVANT la boucle principale pour n'insérer dans $result_itinerary_job
    // que les couples (user, itinéraire) valides, au lieu de tout remplir puis nettoyer
    // (très coûteux avec "Sélectionner tous").
    $utj_map = [];
    if ($type == 'itinerary_job' && !empty($users) && !empty($job_training_groups_ids))
    {
        $utj_map = UserTrainingJob::whereIn('user_id', array_keys($users))
            ->whereIn('job_training_group_id', array_keys($job_training_groups_ids))
            ->get(['user_id', 'job_training_group_id'])
            ->groupBy('user_id')
            ->map(fn ($rows) => $rows->pluck('job_training_group_id')->flip()->all())
            ->all();
    }

    foreach ($users as $user_id => $user)
    {
        $result_stats['users'][$user_id] = $user_id;
        if ($isSupervisor) {
            $result[$user_id] = [];   // ✅ $result ne sert que pour supervisor
        }

        foreach (($users_trainings[$user_id] ?? []) as $type_id => $users_training)
        {
            foreach ($users_training as $training_id => $at)   // ✅ $at = petit tableau scalaire
            {
                $value = '';
                $color = "";
                $result_legend['all_assigned']++;

                $ut_id = $at['ut_id'];
                // Présentiel (plateforme != 1) : progression basée sur les activités.
                // En ligne (plateforme == 1) : progression basée sur track_record.
                if (($at['platform_id'] ?? null) != 1 && !empty($at['at_id'])) {
                    $value = $presentiel_progress_map[$at['at_id']] ?? 0;
                } else {
                    $value = $progress_map[$ut_id] ?? 0;
                }

                // Surcharge attestation/certification (logique identique à l'original)
                if ($ut_id) {
                    if ($at['tr_result'] == 1 && $at['attestation'] && $at['attest_date']) {
                        $value = 100;
                    } elseif ($at['tr_result'] == 2 && $at['certification'] && $at['cert_date']) {
                        $value = 100;
                    } elseif (($at['attestation'] && $at['attest_date']) || ($at['certification'] && $at['cert_date'])) {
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

                if ($isSupervisor) {
                    $result[$user_id][$type_id][$training_id] = ['value' => $value, 'color' => $color];
                }
                // Renseigner TOUS les itinéraires auxquels cette formation appartient
                // (et non un seul jtg_id arbitraire), afin que le filtre "Sélectionner
                // tous" reste cohérent. Le nettoyage ultérieur via utj_map ne conservera
                // que les itinéraires réellement affectés à l'utilisateur.
                $jtg_ids = $at['jtg_ids'] ?? [];
                if (empty($jtg_ids) && !empty($at['jtg_id'])) {
                    $jtg_ids = [$at['jtg_id'] => $at['jtg_id']];
                }
                $user_utj = $utj_map[$user_id] ?? [];
                foreach ($jtg_ids as $jtg_id)
                {
                    if (!isset($user_utj[$jtg_id])) {
                        continue; // itinéraire non affecté à l'utilisateur (nettoyé plus bas de toute façon)
                    }
                    $result_itinerary_job[$user_id][$jtg_id][$type_id][$training_id] = ['value' => $value, 'color' => $color];
                }
                $result_trainings_vals[$user_id][$type_id][$training_id] = ['value' => $value, 'color' => $color];
                $result_stats['trainings'][$training_id] = $training_id;
            }
        }
    }
    unset($users_trainings); // ✅ libère la mémoire avant la suite
    Log::info('TMController::set_result users', ['type' => $type]);

    $result_legend['not_assigned'] = count($result_stats['users']) * count($result_stats['trainings']) - $result_legend['all_assigned'];

    if ($type == 'itinerary_job')
    {
        $new_job_training_groups = [];
        $job_training_groups = JobTrainingGroup::whereIn('id', $job_training_groups_ids)
            ->with(['trainings:id,name,category_id,platform_id', 'trainings.category:id,code', 'trainings.platform:id,type'])
            ->get();

        // $utj_map déjà calculé avant la boucle principale

        foreach ($job_training_groups as $job_training_group)
        {
            $job_training_group_id = $job_training_group->id;

            $user_has_jtg = isset($utj_map[$user_id][$job_training_group_id]);
            if ($user_id && !$user_has_jtg)
            {
                if (!count($request_data))
                {
                    continue;
                }
            }

            $new_job_training_groups[$job_training_group_id] = [
                'prefix' => $job_training_group->prefix,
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
        }

        foreach ($job_training_groups as $job_training_group_id => $job_training_group)
        {
            if (!isset($exist_job_training_group_ids[$job_training_group_id]))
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
                            'prefix' => $user_training_job->job_training_group->prefix ?? '',
                            'name' => $user_training_job->job_training_group->name,
                            'vals' => $vals_categories
                        ];

                        $result_itinerary_job[$user_id][$job_training_group_id][$type_id][$training->id] = data_get($result_trainings_vals, $user_id . '.' . $type_id . '.' . $training->id, false);
                    }
                }
            }
        }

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
                        // Accès direct (data_get avec chemin texte est très lent sur de gros volumes)
                        $result_itinerary_job[$user_id][$job_training_group_id][$type_id][$training_id] = $result_trainings_vals[$user_id][$type_id][$training_id] ?? false;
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

    if ($isSupervisor)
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
 * ✅ OPTIMISÉ : ne garde que les scalaires nécessaires (quelques octets par ligne),
 * au lieu de l'objet Eloquent complet (plusieurs Ko par ligne).
 */
private function _processAssignedTraining(
    $assigned_training,
    $type,
    &$job_training_groups_ids,
    &$users_trainings,
    &$categories,
    &$trainings,
    &$users,
    &$user_training_ids
): void {
    $user = $assigned_training->user;
    if (!$user) {
        return;
    }
    $training = $assigned_training->training;
    if (!$training || !$training->category) {
        return;
    }
    $category = $training->category;
    $platform = $training->platform;
    $category_id = $category->id;
    $platform_id = $platform ? $platform->id : null;
    $type_id = $category_id . "|" . $platform_id;

    if ($category_id) {
        $ut = $assigned_training->user_training;
        $current_jtg_id = $assigned_training->job_training_group_id ?? null;

        // Une même formation peut appartenir à PLUSIEURS itinéraires (job_training_group).
        // Le JOIN sur job_training_selection produit alors plusieurs lignes pour le même
        // couple (user, training). Il ne faut donc PAS écraser l'entrée : on cumule tous
        // les jtg_id rencontrés dans 'jtg_ids' au lieu de n'en garder qu'un seul.
        if (isset($users_trainings[$user->id][$type_id][$training->id])) {
            if ($current_jtg_id) {
                $users_trainings[$user->id][$type_id][$training->id]['jtg_ids'][$current_jtg_id] = $current_jtg_id;
            }
        } else {
            $users_trainings[$user->id][$type_id][$training->id] = [
                'ut_id'         => $assigned_training->user_training_id,
                'at_id'         => $assigned_training->id, // id d'assigned_training (activités présentiel)
                'platform_id'   => $platform_id,
                'jtg_id'        => $current_jtg_id, // conservé pour rétrocompatibilité
                'jtg_ids'       => $current_jtg_id ? [$current_jtg_id => $current_jtg_id] : [],
                'attestation'   => $ut->attestation ?? null,
                'attest_date'   => $ut->attest_date ?? null,
                'certification' => $ut->certification ?? null,
                'cert_date'     => $ut->cert_date ?? null,
                'tr_result'     => $ut->training->result ?? null,
            ];
        }
        $trainings[$type_id][$training->id] = $training;
        $categories[$type_id] = ['category' => $category, 'platform' => $platform];
    }
    if ($type == 'itinerary_job') {
        $jtg_id = $assigned_training->job_training_group_id ?? null;
        if ($jtg_id) {
            $job_training_groups_ids[$jtg_id] = $jtg_id;
        }
    }
    $users[$user->id] = $user;
    if ($assigned_training->user_training_id) {
        $user_training_ids[$assigned_training->user_training_id] = $assigned_training->user_training_id;
    }
}
    /**
     * set_data
     */
    protected function set_data($type)
    {
        $data = [];

        $data['users'] = User::where('company_id', $this->company->id)
            ->whereIn('status', User::STATUSES_ACTIVE)
            ->where('is_deleted', 0)
            ->select('id', 'lname', 'fname', 'ref', 'uid')
            ->get();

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

        // Optimisation : user:id,... au lieu de user:* pour ne charger que les colonnes nécessaires
        // Pour itinerary_job, on ne charge PAS job_training_group en eager load (déjà fait via JOIN)
        $withRelations = [
            'user:id,uid,username,lname,fname,status,is_deleted,employer_id,department_id,subdepartment_id,location_id,team_id,employe_category_id,place_of_birth_id,minority,sex,job_status,is_procedure_resp,is_lockout_resp,lang,section_id,subjob_id,job_family_id,work_id,supervisor,person_id,email,email2,datestart,datestop,nas,port_attach_id,company_id,dateofbirth,seniority_date',
            'training:id,name,prefix,category_id,platform_id,result,department_id,section_id,work_id,subdepartment_id,location_id,equipement_id',
            'training.section:id,name',
            'training.work:id,name',
            'training.category:id,code',
            'training.platform:id,type',
            'user_training:id,attestation,attest_date,certification,cert_date,training_id',
            'user_training.training:id,result,category_id',
        ];
        
        if ($type !== 'itinerary_job') {
            $withRelations[] = 'job_training_group:id,name,prefix';
        }

        $assigned_trainings_qb = $assigned_trainings_qb->with($withRelations);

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
        $this->set_qb('training_section_id', 'training.section_id', '=', $assigned_trainings_qb);
        $this->set_qb('training_work_id', 'training.work_id', '=', $assigned_trainings_qb);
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

            // Les deux filtres (préfixe et nom d'itinéraire) ciblent la MÊME colonne
            // job_training_selection.job_training_group_id. Deux whereIn séparés
            // produiraient un ET (intersection), ce qui vidait le résultat lorsque
            // "Sélectionner tous" remplit les deux listes avec des ensembles différents.
            //
            // Solution : fusionner les deux listes en un seul whereIn (union / OU),
            // en ignorant le marqueur 'select_all'.
            $jtg_ids = array_merge(
                is_array($job_training_group_prefix_ids) ? $job_training_group_prefix_ids : [],
                is_array($job_training_group_ids) ? $job_training_group_ids : []
            );

            // Retirer le marqueur 'select_all' et les valeurs vides, puis dédupliquer.
            $jtg_ids = array_values(array_unique(array_filter($jtg_ids, function ($id) {
                return $id !== 'select_all' && $id !== '' && $id !== null;
            })));

            if (count($jtg_ids))
            {
                $assigned_trainings_qb = $assigned_trainings_qb->whereIn('job_training_selection.job_training_group_id', $jtg_ids);

                // Performance : le JOIN job_training_selection (par training_id) duplique chaque
                // assignation pour CHAQUE itinéraire contenant la formation, même si l'utilisateur
                // n'est pas affecté à cet itinéraire (ex. 17k assignations -> 305k lignes avec
                // "Sélectionner tous"). Ces lignes étaient ensuite jetées par le nettoyage utj_map
                // dans set_result. On ne garde donc en SQL que les couples (utilisateur, itinéraire)
                // réellement affectés (user_training_job), index idx_utj_user_jtg.
                $assigned_trainings_qb = $assigned_trainings_qb->join('user_training_job', function ($join) {
                    $join->on('user_training_job.user_id', '=', 'assigned_training.user_id')
                         ->on('user_training_job.job_training_group_id', '=', 'job_training_selection.job_training_group_id');
                });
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
     */
    protected function _buildProgressMap(array $user_training_ids): array
    {
        if (empty($user_training_ids)) {
            return [];
        }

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
     * _buildPresentielProgressMap
     *
     * Calcule la progression des formations EN PRÉSENTIEL à partir des activités
     * (status "Completed"), indexée par assigned_training.id. Cohérent avec
     * UserController::calculateTrainingProgress pour les plateformes != 1.
     */
    protected function _buildPresentielProgressMap(array $assigned_training_ids): array
    {
        if (empty($assigned_training_ids)) {
            return [];
        }

        $rows = \DB::table('activities')
            ->selectRaw('
                assigned_training_id,
                COUNT(*) AS total,
                SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS completed
            ', ['Completed'])
            ->whereIn('assigned_training_id', $assigned_training_ids)
            ->groupBy('assigned_training_id')
            ->get()
            ->keyBy('assigned_training_id');

        $map = [];
        foreach ($assigned_training_ids as $at_id) {
            $row = $rows->get($at_id);
            if (!$row || $row->total == 0) {
                $map[$at_id] = 0;
                continue;
            }
            $map[$at_id] = (int) round(($row->completed / $row->total) * 100);
        }

        return $map;
    }

    /**
     * _getFilterDataCached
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