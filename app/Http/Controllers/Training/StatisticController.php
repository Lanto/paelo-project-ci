<?php

namespace App\Http\Controllers\Training;

use App\Helper\Times;
use App\Http\Controllers\Controller;
use App\Models\AssignedTraining;
use App\Models\Category;
use App\Models\Training;
use App\Models\UserActivity;
use App\Models\UserTraining;
use App\Models\UserTrainingGroup;
use App\Models\UserForm;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class StatisticController extends Controller
{
    /**
     * counter
     */
    public function counter(Request $request)
    {
        $data = array();

        $data['filters'] = [
            1 => __('app.assigned_date'),
            2 => __('app.completion_date'),
            3 => __('app.renewal_date'),
            4 => __('app.due_date')
        ];

        return view('training.report.counter', $data);
    }

    /**
     * counter_result
     */
    public function counter_result(Request $request)
    {
        $data = array();

        $this->counter_query($request, $data);

        return view('training.report.counter-result', $data);
    }

    /**
     * counter_export
     */
    public function counter_export(Request $request)
    {
        $data = array();
        $assigned_trainings = $this->counter_query($request, $data);

        $data = [
            [
                __("#"), 
                __("app.category"),
                __("app.training_name"),
                __("app.cost"),
                __("app.duration_of_theory"),
                __("app.duration_of_practice"),
                __("app.employer"),
                __("app.training_level"),
                __("app.department"),
                __("app.sub_department"),
                __("users.last_name"),
                __("users.first_name"),
                __("users.id_matricule_num"),
                __("app.assigned_date"),
                __("app.due_date"),
                __("app.attestation_certification_date"),
                __("app.refresh_date")
            ]
        ];
        foreach ($assigned_trainings as $assigned_training)
        {
            $training = $assigned_training->training;
            $user = $assigned_training->user;
            if (!$training->name) continue;
            
            $data[$assigned_training->id] = [
                $assigned_training->id,
                __('menus.' . $training->category->code),
                $training->name,
                '$ ' . $training->cost,
                Times::minute_to_time($training->duration_th), // #conversion-time (sec_to_time)
                Times::minute_to_time($training->duration_pr),  // #conversion-time (sec_to_time)
                $user->employer->name,
                $training->training_level->name,
                $user->department->name,
                $user->subdepartment->name,
                $user->lname,
                $user->fname,
                $user->uid,
                $assigned_training->start_date,
                $assigned_training->due_date,
                $assigned_training->cert_date ?? $assigned_training->attest_date,
                $assigned_training->refresh_date,
            ];
        }

        $filename = "export_counter_" . date('Ymd_His') . ".csv";

        $handle = fopen($filename, 'w+');
        foreach ($data as $row) 
        {
            fputcsv($handle, $row);
        }
        fclose($handle);

        return Response::download($filename)->deleteFileAfterSend();
    }

    /**
     * counter_query
     */
    protected function counter_query(Request $request, &$data)
    {
        $filters = [
            1 => __('app.assigned_date'),
            2 => __('app.completion_date'),
            3 => __('app.renewal_date'),
            4 => __('app.due_date')
        ];

        $start_date = $request->input('start_date') ?? $request->start_date;
        $end_date = $request->input('end_date') ?? $request->end_date;
        $filter = $request->input('filter') ?? $request->filter;
        $sort_by = $request->sort_by ?? 'assigned_training.id';
        $sort_order = $request->sort_order ?? 'asc';
        $start = $start_date ?? date('Y-m-d');
        $end = $end_date ?? date('Y-m-d');

        $assigned_trainings_qb = AssignedTraining::select('assigned_training.*');
        $assigned_trainings_qb = $assigned_trainings_qb->where('assigned_training.company_id', $this->company->id);
        switch ($filter)
        {
            case 1:
                $assigned_trainings_qb = $assigned_trainings_qb->whereBetween('assigned_training.start_date', [$start, $end]);
                break;
            case 2:
                $assigned_trainings_qb = $assigned_trainings_qb->where(function ($query) use ($start, $end) {
                    $query->whereBetween('assigned_training.cert_date', [$start, $end])
                        ->orwhereBetween('assigned_training.attest_date', [$start, $end]);
                });
                break;
            case 3:
                $assigned_trainings_qb = $assigned_trainings_qb->whereBetween('assigned_training.due_date', [$start, $end]);
                break;
            case 4:
                $assigned_trainings_qb = $assigned_trainings_qb->whereBetween('assigned_training.refresh_date', [$start, $end]);
                break;
            default:
                $assigned_trainings_qb = $assigned_trainings_qb->where('assigned_training.id', 0);
        }
        $assigned_trainings_qb = $assigned_trainings_qb->orderBy($sort_by, $sort_order);
        $assigned_trainings = $assigned_trainings_qb->get();

        $data['start_date'] = $start_date;
        $data['end_date'] = $end_date;
        $data['filter'] = $filters[$filter];
        $data['assigned_trainings'] = $assigned_trainings;
        $data['sort_by'] = $sort_by;
        $data['sort_order'] = $sort_order;

        return $assigned_trainings;
    }

    /**
     * stats
     */
    public function stats(Request $request)
    {
        $data = array();
        
        $period = $request->period ?? $request->input('period');
        $period = $period ?: 'last_1_month';
        $start_date = $request->start_date ?? $request->input('start_date');
        $end_date = $request->end_date ?? $request->input('end_date');
        $period_calcul = str_replace('last_', '-', $period);
        $period_calcul = str_replace('_months', ' month', $period_calcul);
        $period_calcul = str_replace('_month', ' month', $period_calcul);
        $date = date('Y-m-d', strtotime($period_calcul));
        
        $start_date = $start_date ?: $date;
        $end_date = $end_date ?: date('Y-m-d');
        $start = new DateTime($start_date);
        $end = new DateTime($end_date);
        $diff = $start->diff($end);
        $days = $diff->days;
        
        $user_activities = UserActivity::where('company_id', $this->company->id)
                            ->whereBetween('date', [$start_date, $end_date])
                            ->orderBy('date', 'asc')
                            ->get();
        
        $list_date = [];
        $count_total = [];
        $count_active = [];
        $count_inactive = [];
        $count_temporary = [];
        foreach ($user_activities as $user_activity)
        {
            $date = $user_activity->date;
            $active = $user_activity->active ?: 0;
            $inactive = $user_activity->inactive ?: 0;
            $temporary = $user_activity->temporary ?: 0;

            if (!array_key_exists($date, $count_total)) $count_total[$date] = 0;
            if (!array_key_exists($date, $count_temporary)) $count_temporary[$date] = 0;
            if (!array_key_exists($date, $count_active)) $count_active[$date] = 0;
            if (!array_key_exists($date, $count_inactive)) $count_inactive[$date] = 0;

            $list_date[$date] = $date;
            $count_total[$date] = $active + $inactive + $temporary;
            $count_active[$date] = $active;
            $count_inactive[$date] += $inactive;
            $count_temporary[$date] += $temporary;
        }

        $data['period'] = $period ?? 'last_1_month';
        $data['start_date'] = $start_date;
        $data['end_date'] = $end_date;

        $data['list_date'] = json_encode(array_values($list_date));
        $data['count_total'] = json_encode(array_values($count_total));
        $data['count_active'] = json_encode(array_values($count_active));
        $data['count_inactive'] = json_encode(array_values($count_inactive));
        $data['count_temporary'] = json_encode(array_values($count_temporary));

        $data['count_min'] = $count_total ? min($count_total) : 0;
        $data['count_max'] = $count_total ? max($count_total) : 1;
        $data['days'] = $days;
        $data['average'] = round(($data['count_min'] + $data['count_max']) / 2);

        return view('training.report.stats', $data);
    }

    /**
     * user_training_result
     */
    public function user_training_result(Request $request)
    {
        $data = $request->all();
        
        $data = $this->get_not_null($data);

        $this->user_training_query($request, $data);

        return view('training.report.user-training-result', $data);
    }

    /**
     * user_form_result
     */
    public function user_form_result(Request $request)
    {
        $data = $request->all();

        $data = $this->get_not_null($data);

        $this->user_form_query($request, $data);

        return view('training.report.user-form-result', $data);
    }

    /**
     * user_form_export
     */
    public function user_form_export(Request $request)
    {
        $data = array();
        $user_forms = $this->user_form_query($request, $data, false);

        $rows = [
            [
                __("app.matricule"),
                __("app.trainee"),
                __("app.status"),
                __("app.attestation"),
                __("app.certification"),
                __("app.form_name"),
                __("app.form_type"),
                __("app.supervisor"),
            ]
        ];

        foreach ($user_forms as $user_form) {
            $form = $user_form->form;
            if (!$form->name) {
                continue;
            }

            $trainee = $user_form->getStatisticTrainee();
            $assigning_supervisor = $user_form->getAssigningSupervisor();

            $rows[] = [
                $trainee->uid ?: '',
                trim($trainee->lname . ' ' . $trainee->fname),
                $user_form->getFormStatusLabel(),
                $user_form->getStatisticAttestDate() ?: '',
                $user_form->getStatisticCertDate() ?: '',
                $form->name,
                $this->user_form_type_label($form),
                $assigning_supervisor
                    ? trim($assigning_supervisor->lname . ' ' . $assigning_supervisor->fname)
                    : '',
            ];
        }

        $filename = 'export_user_form_' . date('Ymd_His') . '.csv';
        $path = storage_path('app/' . $filename);

        $handle = fopen($path, 'w+');
        // BOM UTF-8 pour que Excel affiche correctement les accents
        fwrite($handle, "\xEF\xBB\xBF");
        foreach ($rows as $row) {
            fputcsv($handle, $row, ';');
        }
        fclose($handle);

        return Response::download($path, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ])->deleteFileAfterSend();
    }

    /**
     * user_form_query
     */
    protected function user_form_query(Request $request, &$data, bool $paginate = true)
    {
        $start_date = $request->input('start_date') ?? $request->start_date;
        $end_date = $request->input('end_date') ?? $request->end_date;
        $type = $request->input('type') ?? $request->type;
        $start = $start_date ?? date('Y-m-d');
        $end = $end_date ?? date('Y-m-d');

        $category = Category::where('code', $type)->first();
        if (!$category) {
            $data['start_date'] = $start_date;
            $data['end_date'] = $end_date;
            $data['type'] = $type;
            $data['user_forms'] = $paginate
                ? UserForm::whereRaw('1 = 0')->paginate($this->setting->paginate)
                : collect();

            return $data['user_forms'];
        }

        $user_form_qb = UserForm::with(['user', 'form.assigned_to_user', 'assigned_training', 'assigned_training_by_form'])
            ->whereHas('form', function ($query) use ($category) {
                $query->where('company_id', $this->company->id)
                    ->where('category_id', $category->id);
            })
            ->where(function ($query) use ($start, $end) {
                $query->whereBetween(DB::raw('DATE(user_forms.created_at)'), [$start, $end])
                    ->orWhereBetween(DB::raw('DATE(user_forms.completed_date)'), [$start, $end]);
            })
            ->where(function ($query) {
                $query->whereHas('form', function ($q) {
                    $q->where('is_supervisor', '!=', 1);
                })
                ->orWhere('user_forms.completed', 1)
                ->orWhere(function ($sub) {
                    $sub->whereNotNull('user_forms.answers')
                        ->where('user_forms.answers', '!=', '')
                        ->where('user_forms.answers', '!=', 'a:0:{}');
                });
            })
            ->orderBy('user_forms.created_at', 'desc');

        $user_forms = $paginate
            ? $user_form_qb->paginate($this->setting->paginate)
            : $user_form_qb->get();

        $data['start_date'] = $start_date;
        $data['end_date'] = $end_date;
        $data['type'] = $type;
        $data['user_forms'] = $user_forms;

        return $user_forms;
    }

    /**
     * Libellé du type de formulaire.
     */
    protected function user_form_type_label($form): string
    {
        if ($form->is_supervisor == 1) {
            return __('app.supervisor_s_form');
        }
        if ($form->is_meeting == 1) {
            return __('app.meeting_form');
        }

        return __('app.simple_form');
    }

    /**
     * user_training_export
     */
    public function user_training_export(Request $request)
    {
        $data = array();
        $user_trainings = $this->user_training_query($request, $data);

        $is_survey = ($request->input('type') ?? '') === 'personal_survey';
        $show_simple = $request->input('view_mode') === 'simple';
        $format = $request->input('format', 'csv');

        // Construire les données
        if ($show_simple || $is_survey) {
            $headers = [
                __("app.trainee"),
                __("app.status"),
                __("app.start"),
                __("app.progress") . ' (' . __("app.a") . ')',
                __("app.attestation"),
                __("app.training"),
            ];
        } else {
            $headers = [
                __("app.trainee"),
                __("app.status"),
                __("app.supervisors"),
                __("app.instructors"),
                __("app.start"),
                __("app.progress") . ' (' . __("app.a") . ')',
                __("app.progress") . ' (' . __("app.i") . ')',
                __("app.progress") . ' (' . __("app.s") . ')',
                __("app.attestation"),
                __("app.training"),
                __("app.time_taken"),
            ];
        }

        $rows = [];
        $row_colors = [];
        foreach ($user_trainings as $user_training)
        {
            $training = $user_training->training;
            $user = $user_training->user;
            if (!$training || !$training->name) continue;

            $progress = $user_training->progress;
            // Couleur selon le progrès
            if ($progress >= 91 && $progress <= 100) {
                $color = '00C853'; // vert
            } elseif ($progress >= 11 && $progress <= 90) {
                $color = 'FFAB00'; // jaune/orange
            } else {
                $color = 'FF1744'; // rouge
            }

            if ($show_simple || $is_survey) {
                $row = [
                    $user->fname . ' ' . $user->lname,
                    $user_training->active ? __('app.yes') : __('app.no'),
                    $user_training->assigned_date,
                    $progress . '%',
                    $user_training->attest_date ?? $user_training->cert_date ?? '',
                    $training->name,
                ];
            } else {
                $total_tracks = $user_training->track_records->count();
                $instructor_count = $user_training->track_records->where('instructor', 1)->count();
                $supervisor_count = $user_training->track_records->where('supervisor', 1)->count();
                $progress_i = $total_tracks > 0 ? round($instructor_count / $total_tracks * 100) : 0;
                $progress_s = $total_tracks > 0 ? round($supervisor_count / $total_tracks * 100) : 0;

                $supervisors = $user_training->supervisors->map(fn($s) => ($s->user->fname ?? '') . ' ' . ($s->user->lname ?? ''))->implode(', ');
                $instructors = $user_training->instructors->map(fn($i) => ($i->user->fname ?? '') . ' ' . ($i->user->lname ?? ''))->implode(', ');

                $row = [
                    $user->fname . ' ' . $user->lname,
                    $user_training->active ? __('app.yes') : __('app.no'),
                    $supervisors,
                    $instructors,
                    $user_training->assigned_date,
                    $progress . '%',
                    $progress_i . '%',
                    $progress_s . '%',
                    $user_training->attest_date ?? $user_training->cert_date ?? '',
                    $training->name,
                    Times::sec_to_time_full($user_training->track_records_duration_sum ?? ($user_training->th_duration_taken + $user_training->pr_duration_taken)),
                ];
            }
            $rows[] = $row;
            $row_colors[] = $color;
        }

        if ($format === 'excel') {
            return $this->exportExcel($headers, $rows, $row_colors, $request->input('type', 'training'));
        }

        return $this->exportCsv($headers, $rows, $request->input('type', 'training'));
    }

    /**
     * Export CSV avec encodage UTF-8 BOM
     */
    private function exportCsv(array $headers, array $rows, string $type): \Symfony\Component\HttpFoundation\Response
    {
        $filename = "export_{$type}_" . date('Ymd_His') . ".csv";
        $path = storage_path('app/' . $filename);

        $handle = fopen($path, 'w+');
        // BOM UTF-8 pour compatibilité Excel
        fwrite($handle, "\xEF\xBB\xBF");
        fputcsv($handle, $headers, ';');
        foreach ($rows as $row) {
            fputcsv($handle, $row, ';');
        }
        fclose($handle);

        return response()->download($path)->deleteFileAfterSend();
    }

    /**
     * Export Excel avec couleurs (PhpSpreadsheet)
     */
    private function exportExcel(array $headers, array $rows, array $row_colors, string $type): \Symfony\Component\HttpFoundation\Response
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // En-têtes
        $colCount = count($headers);
        foreach ($headers as $col => $header) {
            $coordinate = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1) . '1';
            $cell = $sheet->getCell($coordinate);
            $cell->setValue($header);
            $sheet->getStyle($coordinate)->getFont()->setBold(true);
            $sheet->getStyle($coordinate)->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('D6EAF8');
        }

        // Données avec couleurs
        foreach ($rows as $rowIndex => $row) {
            $color = $row_colors[$rowIndex] ?? 'FFFFFF';
            foreach ($row as $col => $value) {
                $coordinate = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1) . ($rowIndex + 2);
                $cell = $sheet->getCell($coordinate);
                $cell->setValue($value);
                $sheet->getStyle($coordinate)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setRGB($color);
                $sheet->getStyle($coordinate)->getFont()->getColor()->setRGB('FFFFFF');
            }
        }

        // Auto-dimensionner les colonnes
        for ($col = 1; $col <= $colCount; $col++) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        $filename = "export_{$type}_" . date('Ymd_His') . ".xlsx";
        $path = storage_path('app/' . $filename);

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save($path);

        return response()->download($path)->deleteFileAfterSend();
    }

    /**
     * user_training_query
     */
    protected function user_training_query(Request $request, &$data)
    {
        $start_date = $request->input('start_date') ?? $request->start_date;
        $end_date   = $request->input('end_date')   ?? $request->end_date;
        $type       = $request->input('type')       ?? $request->type;

        // ── Validation des dates ──────────────────────────────────────────
        $start = ($start_date && preg_match('/^\d{4}-\d{2}-\d{2}$/', $start_date))
            ? $start_date : date('Y-m-d');
        $end   = ($end_date && preg_match('/^\d{4}-\d{2}-\d{2}$/', $end_date))
            ? $end_date : date('Y-m-d');

        // ── Validation du type (whitelist) ────────────────────────────────
        $category = Category::where('code', $type)
                            ->where('id', '>', 0)
                            ->first();
        if (!$category) {
            $data['start_date']    = $start_date;
            $data['end_date']      = $end_date;
            $data['type']          = $type;
            $data['user_trainings'] = UserTraining::whereRaw('1 = 0')
                                        ->paginate($this->setting->paginate);
            return $data['user_trainings'];
        }

        // ── Requête basée sur assigned_training ───────────────────────────
        // Seuls les assigned_training de la company de l'utilisateur connecté
        // sont pris en compte (multi-tenant scoping via $this->company->id).
        $assigned_training_ids = \DB::table('assigned_training')
            ->leftJoin('users',    'users.id',    '=', 'assigned_training.user_id')
            ->leftJoin('training', 'training.id', '=', 'assigned_training.training_id')
            ->where('assigned_training.company_id', $this->company->id) // ← tenant scope
            ->where('users.is_deleted', 0)
            ->where('training.category_id', $category->id)
            ->where('training.platform_id', 1)
            ->whereBetween('assigned_training.start_date', [$start, $end])
            ->whereNotNull('assigned_training.user_training_id')
            ->where('assigned_training.user_training_id', '>', 0)
            ->distinct()
            ->pluck('assigned_training.user_training_id');

        // ── Récupérer les user_training correspondants ────────────────────
        // Le whereIn sur des IDs issus d'une requête filtrée par company_id
        // garantit qu'aucune donnée cross-tenant ne peut être exposée.
        $user_training_qb = UserTraining::select('user_training.*')
            ->withSum('track_records as track_records_duration_sum', 'duration')
            ->leftJoin('users',    'users.id',    'user_training.user_id')
            ->leftJoin('training', 'training.id', 'user_training.training_id')
            ->whereIn('user_training.id', $assigned_training_ids);

        // ── Filtre statut utilisateur (actif / inactif / tous) ────────────
        $user_status = $request->input('user_status');
        if ($user_status === 'active') {
            $user_training_qb->whereIn('users.status', \App\Models\User::STATUSES_ACTIVE);
        } elseif ($user_status === 'inactive') {
            $user_training_qb->whereIn('users.status', \App\Models\User::STATUSES_INACTIVE);
        }

        // ── Filtres colonnes server-side (recherche DataTable) ────────────
        if ($request->filled('filter_trainee')) {
            $filter = $request->input('filter_trainee');
            $user_training_qb->where(function ($q) use ($filter) {
                $q->where('users.fname', 'LIKE', '%' . $filter . '%')
                  ->orWhere('users.lname', 'LIKE', '%' . $filter . '%');
            });
        }
        if ($request->filled('filter_training')) {
            $user_training_qb->where('training.name', 'LIKE', '%' . $request->input('filter_training') . '%');
        }
        if ($request->filled('filter_start')) {
            $user_training_qb->where('user_training.assigned_date', 'LIKE', '%' . $request->input('filter_start') . '%');
        }
        if ($request->filled('filter_status')) {
            $statusFilter = $request->input('filter_status');
            if ($statusFilter === '1') {
                $user_training_qb->where('user_training.active', 1);
            } elseif ($statusFilter === '0') {
                $user_training_qb->where('user_training.active', 0);
            }
        }

        // ── Tri (whitelist des colonnes autorisées) ───────────────────────
        $sort      = $request->input('sort');
        $direction = in_array($request->input('direction'), ['asc', 'desc'])
            ? $request->input('direction') : 'asc';

        if ($sort === 'trainee') {
            $user_training_qb->orderBy('users.fname', $direction)->orderBy('users.lname', $direction);
        } elseif ($sort === 'start') {
            $user_training_qb->orderBy('user_training.assigned_date', $direction);
        } elseif ($sort === 'training') {
            $user_training_qb->orderBy('training.name', $direction);
        } else {
            $user_training_qb->orderBy('users.fname', 'asc');
        }

        // ── Pagination ────────────────────────────────────────────────────
        if ($request->input('show_all') === '1') {
            $user_trainings = $user_training_qb->get();
            $user_trainings = new \Illuminate\Pagination\LengthAwarePaginator(
                $user_trainings,
                $user_trainings->count(),
                $user_trainings->count() ?: 1,
                1
            );
        } else {
            $user_trainings = $user_training_qb->paginate($this->setting->paginate);
        }

        $data['start_date']    = $start_date;
        $data['end_date']      = $end_date;
        $data['type']          = $type;
        $data['user_trainings'] = $user_trainings;

        return $user_trainings;
    }

    /**
     * training_group_export
     */
    public function training_group_export(Request $request)
    {
        $data = array();
        $user_training_groups = $this->training_group_query($request, $data);

        $data = [
            [
                __("app.id"),
                __("app.fname"),
                __("app.lname"),
                __("app.username"),
                __("app.tr_group_name"),
                __("app.date")
            ]
        ];
        foreach ($user_training_groups as $user_training_group)
        {
            $training_group = $user_training_group->training_group;
            $user = $user_training_group->user;
            if (!$training_group->name) continue;
            
            $data[$user_training_group->id] = [
                $user->id,
                $user->fname,
                $user->lname,
                $user->username,
                $training_group->name,
                $user_training_group->date
            ];
        }

        $filename = "export_training_group_" . date('Ymd_His') . ".csv";

        $handle = fopen($filename, 'w+');
        foreach ($data as $row) 
        {
            fputcsv($handle, $row);
        }
        fclose($handle);

        return Response::download($filename)->deleteFileAfterSend();
    }

    /**
     * training_group_query
     */
    protected function training_group_query(Request $request, &$data)
    {
        $start_date = $request->input('start_date') ?? $request->start_date;
        $end_date = $request->input('end_date') ?? $request->end_date;
        $training_group_id = $request->input('training_group_id') ?? $request->training_group_id;
        $start = $start_date ?? date('Y-m-d');
        $end = $end_date ?? date('Y-m-d');

        $user_training_group_qb = UserTrainingGroup::select('user_training_group.*');
        $user_training_group_qb = $user_training_group_qb->leftJoin('training_group', 'training_group.id', 'user_training_group.training_group_id');
        $user_training_group_qb = $user_training_group_qb->where('training_group.company_id', $this->company->id);
        $user_training_group_qb = $training_group_id ? $user_training_group_qb->where('training_group.id', $training_group_id) : $user_training_group_qb;
        $user_training_group_qb = $user_training_group_qb->whereBetween('user_training_group.date', [$start, $end]);
        $user_training_groups = $user_training_group_qb->get();

        $data['user_training_groups'] = $user_training_groups;

        return $user_training_groups;
    }

    /**
     * job_training_export
     */
    public function job_training_export(Request $request)
    {
        $data = array();
        $user_training_jobs = $this->job_training_query($request, $data);

        $data = [
            [
                __("app.id"),
                __("app.fname"),
                __("app.lname"),
                __("app.username"),
                __("app.job_group_name"),
                __("app.date")
            ]
        ];
        foreach ($user_training_jobs as $user_training_job)
        {
            $job_training_group = $user_training_job->job_training_group;
            $user = $user_training_job->user;
            if (!$job_training_group->name) continue;
            
            $data[$user_training_job->id] = [
                $user->id,
                $user->fname,
                $user->lname,
                $user->username,
                $job_training_group->name,
                $user_training_job->date
            ];
        }

        $filename = "export_job_training_" . date('Ymd_His') . ".csv";

        $handle = fopen($filename, 'w+');
        foreach ($data as $row) 
        {
            fputcsv($handle, $row);
        }
        fclose($handle);

        return Response::download($filename)->deleteFileAfterSend();
    }

    /**
     * job_training_query
     */
    protected function job_training_query(Request $request, &$data)
    {
        $start_date = $request->input('start_date') ?? $request->start_date;
        $end_date = $request->input('end_date') ?? $request->end_date;
        $job_training_group_id = $request->input('job_training_group_id') ?? $request->job_training_group_id;
        $start = $start_date ?? date('Y-m-d');
        $end = $end_date ?? date('Y-m-d');

        $user_training_job_qb = UserTrainingJob::select('user_training_job.*');
        $user_training_job_qb = $user_training_job_qb->leftJoin('job_training_group', 'job_training_group.id', 'user_training_job.job_training_group_id');
        $user_training_job_qb = $user_training_job_qb->where('job_training_group.company_id', $this->company->id);
        $user_training_job_qb = $job_training_group_id ? $user_training_job_qb->where('job_training_group.id', $job_training_group_id) : $user_training_job_qb;
        $user_training_job_qb = $user_training_job_qb->whereBetween('user_training_job.date', [$start, $end]);
        $user_training_jobs = $user_training_job_qb->get();

        $data['user_training_jobs'] = $user_training_jobs;

        return $user_training_jobs;
    }
}
