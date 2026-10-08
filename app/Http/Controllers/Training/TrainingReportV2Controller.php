<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Services\ReportV2Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class TrainingReportV2Controller extends Controller
{
    /**
     * Page de choix : rapport immédiat ou programmé
     */
    public function choice(Request $request, $locale)
    {
        $saved = \App\Models\ReportV2Config::where('company_id', $this->company->id)
            ->where('user_id', $this->user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('reporting-v2.choice', [
            'saved_reports' => $saved,
        ]);
    }

    /**
     * Builder : configuration du rapport
     */
    public function builder(Request $request, $locale)
    {
        // Nouveau rapport (depuis la page de choix) : réinitialiser les filtres
        // (aucune valeur mémorisée) et oublier tout rapport en cours d'édition.
        if ($request->boolean('fresh')) {
            Session::forget('report_v2_params');
            Session::forget('report_v2_editing_id');
        }

        // Paramètres mémorisés en session (non enregistrés de façon permanente),
        // pour pré-remplir le builder quand on clique sur "Modifier".
        $saved = Session::get('report_v2_params', []);
        $mode = $request->get('mode', $saved['mode'] ?? 'instant');

        $filterOptions = ReportV2Service::getFilterOptions($this->company->id);
        $trainingTypes = ReportV2Service::getTrainingTypes($this->company->id);
        $trainingsByType = ReportV2Service::getTrainingsByType($this->company->id);

        return view('reporting-v2.builder', [
            'mode' => $mode,
            'filter_options' => $filterOptions,
            'training_types' => $trainingTypes,
            'trainings_by_type' => $trainingsByType,
            // Pré-remplissage
            'prefill' => $saved,
            'editing_config_id' => Session::get('report_v2_editing_id'),
        ]);
    }

    /**
     * Générer le rapport et afficher les résultats
     */
    public function generate(Request $request, $locale)
    {
        $validator = Validator::make($request->all(), [
            'mode' => 'required|in:instant,scheduled',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date',
            'metrics' => 'required|array|min:1',
            'types' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $params = [
            'mode' => $request->input('mode'),
            'date_from' => $request->input('date_from'),
            'date_to' => $request->input('date_to'),
            'metrics' => $request->input('metrics', []),
            'types' => $request->input('types', []),
            'training_ids' => $request->input('training_ids', []),
            'filters' => $request->input('filters', []),
            'schedule' => $request->input('schedule', []),
        ];

        // Mode programmé : enregistrer et activer la programmation récurrente.
        if ($params['mode'] === 'scheduled') {
            return $this->activateSchedule($request, $locale, $params);
        }

        // Stocker les paramètres en session pour les réutiliser
        Session::put('report_v2_params', $params);

        $results = ReportV2Service::generate($params, $this->company->id);

        $filterOptions = ReportV2Service::getFilterOptions($this->company->id);
        $trainingTypes = ReportV2Service::getTrainingTypes($this->company->id);

        return view('reporting-v2.results', [
            'editing_config_id' => Session::get('report_v2_editing_id'),
            'results' => $results,
            'params' => $params,
            'filter_options' => $filterOptions,
            'training_types' => $trainingTypes,
        ]);
    }

    /**
     * Crée et active une programmation de rapport récurrent.
     */
    protected function activateSchedule(Request $request, $locale, array $params)
    {
        $validator = Validator::make($request->all(), [
            'schedule.name' => 'required|string|max:255',
            'schedule.recipient' => 'required|email|max:255',
            'schedule.frequency' => 'required|in:monthly,bimonthly,quarterly,semiannual,annual',
            'schedule.format' => 'nullable|in:pdf_csv,pdf,csv',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $schedule = $params['schedule'];
        $frequency = $schedule['frequency'];
        $periodMode = $request->input('period_mode', 'previous');
        $cumulativeStart = $request->input('cumulative_start');

        $nextRun = \App\Services\ReportScheduleService::computeNextRun($frequency);

        $config = \App\Models\ReportV2Config::create([
            'company_id' => $this->company->id,
            'user_id' => $this->user->id,
            'name' => $schedule['name'],
            'mode' => 'scheduled',
            'params' => $params,
            'recipient' => $schedule['recipient'],
            'frequency' => $frequency,
            'delivery_day' => $schedule['delivery_day'] ?? null,
            'format' => $schedule['format'] ?? 'pdf_csv',
            'period_mode' => $periodMode,
            'cumulative_start' => ($periodMode === 'cumulative' && $cumulativeStart) ? $cumulativeStart : null,
            'is_active' => true,
            'next_run_at' => $nextRun,
        ]);

        // Calculer la période couverte par le prochain envoi (pour l'aperçu).
        $period = \App\Services\ReportScheduleService::computePeriod(
            $frequency,
            $periodMode,
            null,
            ($periodMode === 'cumulative' && $cumulativeStart) ? \Carbon\Carbon::parse($cumulativeStart) : null
        );

        // Générer un aperçu immédiat du rapport sur cette période.
        $previewParams = $params;
        $previewParams['date_from'] = $period['from'];
        $previewParams['date_to'] = $period['to'];

        Session::put('report_v2_params', $previewParams);
        Session::put('report_v2_editing_id', $config->id);

        $results = ReportV2Service::generate($previewParams, $this->company->id);
        $filterOptions = ReportV2Service::getFilterOptions($this->company->id);
        $trainingTypes = ReportV2Service::getTrainingTypes($this->company->id);

        return view('reporting-v2.results', [
            'results' => $results,
            'params' => $previewParams,
            'filter_options' => $filterOptions,
            'training_types' => $trainingTypes,
            'editing_config_id' => $config->id,
            'editing_name' => $config->name,
            // Bannière d'information : programmation activée + prochaine exécution
            'schedule_activated' => [
                'name' => $config->name,
                'recipient' => $config->recipient,
                'next_run' => $nextRun->format('d/m/Y'),
                'frequency' => $frequency,
            ],
        ])->with('success', __('app.scheduled_report_activated', [
            'date' => $nextRun->format('d/m/Y'),
        ]));
    }

    /**
     * Retourne le détail (données brutes) des assignations d'une formation.
     * Utilisé par la modale "Voir les X assignations".
     */
    public function assignmentDetails(Request $request, $locale, $trainingId)
    {
        $params = Session::get('report_v2_params', []);
        if (empty($params)) {
            return response()->json(['error' => 'no_params'], 400);
        }

        $details = ReportV2Service::getAssignmentDetails((int) $trainingId, $params, $this->company->id);

        return response()->json($details);
    }

    /**
     * Exporte le détail (données brutes) des assignations d'une formation en CSV.
     */
    public function exportAssignmentDetails(Request $request, $locale, $trainingId)
    {
        $params = Session::get('report_v2_params', []);
        if (empty($params)) {
            return redirect()->route('reporting-v2.choice', ['locale' => $locale]);
        }

        $details = ReportV2Service::getAssignmentDetails((int) $trainingId, $params, $this->company->id);

        $filename = 'assignations_' . $trainingId . '_' . date('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        // Colonnes organisationnelles réellement filtrées (ex: ['department', 'team'])
        $orgColumns = $details['org_columns'] ?? [];
        $orgLabels = [
            'department' => __('app.department'),
            'subdepartment' => __('app.subdepartment'),
            'employer' => __('app.employer'),
            'team' => __('app.team'),
            'work' => __('users.job'),
        ];

        $callback = function () use ($details, $orgColumns, $orgLabels) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            // En-tête : nom/prénom séparés ; uniquement les colonnes org. filtrées
            $header = [__('app.matricule'), __('users.first_name'), __('users.last_name')];
            foreach ($orgColumns as $colKey) {
                $header[] = $orgLabels[$colKey] ?? $colKey;
            }
            $header[] = __('app.assignment_date');
            $header[] = __('app.completion_date');
            $header[] = __('app.status');
            fputcsv($handle, $header, ';');

            foreach ($details['rows'] as $row) {
                $line = [$row['matricule'], $row['fname'], $row['lname']];
                foreach ($orgColumns as $colKey) {
                    $line[] = $row[$colKey] ?? '-';
                }
                $line[] = $row['assign_date'];
                $line[] = $row['completion_date'];
                $line[] = $row['status_label'];
                fputcsv($handle, $line, ';');
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Exporter le rapport en HTML
     */
    public function export(Request $request, $locale)
    {
        $params = Session::get('report_v2_params', []);
        if (empty($params)) {
            return redirect()->route('reporting-v2.choice', ['locale' => $locale]);
        }

        $results = ReportV2Service::generate($params, $this->company->id);

        // Thème de l'entreprise : réglage de l'utilisateur courant, sinon
        // résolution automatique à partir du thème appliqué à l'entreprise.
        $colorTheme = $this->user_setting->color_theme
            ?? ReportV2Service::resolveCompanyColorTheme($this->company);

        return view('reporting-v2.export', array_merge([
            'results' => $results,
            'params' => $params,
            'company' => $this->company,
        ], ReportV2Service::exportThemeData($this->company, $colorTheme)));
    }

    /**
     * Exporter en CSV
     */
    public function exportCsv(Request $request, $locale)
    {
        $params = Session::get('report_v2_params', []);
        if (empty($params)) {
            return redirect()->route('reporting-v2.choice', ['locale' => $locale]);
        }

        $results = ReportV2Service::generate($params, $this->company->id);
        $tableData = $results['table_data'];

        $filename = 'rapport_formation_v2_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($tableData, $results) {
            $handle = fopen('php://output', 'w');
            // BOM UTF-8
            fwrite($handle, "\xEF\xBB\xBF");

            // En-tête
            $header = [
                __('app.training'),
                __('app.category'),
            ];
            // Colonnes dynamiques
            foreach ($results['dynamic_columns'] as $colKey => $col) {
                $header[] = $col['label'];
            }
            $header[] = __('app.assigned');
            $header[] = __('app.completed');
            $header[] = __('app.not_completed');
            $header[] = __('app.performance') . ' %';
            if (in_array('hours_scheduled', $results['metrics'])) {
                $header[] = __('app.scheduled_hours');
            }
            if (in_array('hours_real', $results['metrics'])) {
                $header[] = __('app.hours_real');
            }
            fputcsv($handle, $header, ';');

            // Données
            foreach ($tableData as $row) {
                $line = [
                    ($row['prefix'] ? $row['prefix'] . ' - ' : '') . $row['name'],
                    $row['category'],
                ];
                foreach ($results['dynamic_columns'] as $colKey => $col) {
                    $line[] = $row['dynamic_' . $colKey] ?? '-';
                }
                $line[] = $row['assigned'];
                $line[] = $row['completed'];
                $line[] = $row['not_completed'];
                $line[] = $row['performance'] . '%';
                if (in_array('hours_scheduled', $results['metrics'])) {
                    $line[] = $row['hours_scheduled'] ?? '';
                }
                if (in_array('hours_real', $results['metrics'])) {
                    $line[] = $row['hours_real'] ?? '';
                }
                fputcsv($handle, $line, ';');
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Exporter en Excel (XLSX)
     */
    public function exportExcel(Request $request, $locale)
    {
        $params = Session::get('report_v2_params', []);
        if (empty($params)) {
            return redirect()->route('reporting-v2.choice', ['locale' => $locale]);
        }

        $results = ReportV2Service::generate($params, $this->company->id);
        $tableData = $results['table_data'];

        $spreadSheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadSheet->getActiveSheet();
        $sheet->setTitle(__('app.training_report'));

        // Header
        $headers = [__('app.training'), __('app.category')];
        foreach ($results['dynamic_columns'] as $colKey => $col) {
            $headers[] = $col['label'];
        }
        $headers[] = __('app.assigned');
        $headers[] = __('app.completed');
        $headers[] = __('app.not_completed');
        $headers[] = __('app.performance') . ' %';
        if (in_array('hours_scheduled', $results['metrics'])) $headers[] = __('app.scheduled_hours');
        if (in_array('hours_real', $results['metrics'])) $headers[] = __('app.hours_real');

        foreach ($headers as $col => $header) {
            $sheet->setCellValue([$col + 1, 1], $header);
        }
        $sheet->getStyle('1:1')->getFont()->setBold(true);

        // Data
        $row = 2;
        foreach ($tableData as $data) {
            $col = 1;
            $sheet->setCellValue([$col++, $row], ($data['prefix'] ? $data['prefix'] . ' - ' : '') . $data['name']);
            $sheet->setCellValue([$col++, $row], $data['category']);
            foreach ($results['dynamic_columns'] as $colKey => $colDef) {
                $sheet->setCellValue([$col++, $row], $data['dynamic_' . $colKey] ?? '-');
            }
            $sheet->setCellValue([$col++, $row], $data['assigned']);
            $sheet->setCellValue([$col++, $row], $data['completed']);
            $sheet->setCellValue([$col++, $row], $data['not_completed']);
            $sheet->setCellValue([$col++, $row], $data['performance'] . '%');
            if (in_array('hours_scheduled', $results['metrics'])) $sheet->setCellValue([$col++, $row], $data['hours_scheduled'] ?? '');
            if (in_array('hours_real', $results['metrics'])) $sheet->setCellValue([$col++, $row], $data['hours_real'] ?? '');
            $row++;
        }

        // Auto-size columns
        foreach (range(1, count($headers)) as $col) {
            $sheet->getColumnDimensionByColumn($col)->setAutoSize(true);
        }

        $filename = 'rapport_formation_v2_' . date('Ymd_His') . '.xlsx';
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadSheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit();
    }

    /**
     * Sauvegarder la configuration du rapport
     */
    public function save(Request $request, $locale)
    {
        $params = Session::get('report_v2_params', []);
        $name = $request->input('name', __('app.training_report') . ' ' . date('d/m/Y H:i'));

        // Si on édite un rapport déjà enregistré (chargé ou précédemment sauvegardé),
        // mettre à jour cette configuration ; sinon en créer une nouvelle.
        $configId = $request->input('config_id') ?: Session::get('report_v2_editing_id');

        $existing = null;
        if ($configId) {
            $existing = \App\Models\ReportV2Config::where('company_id', $this->company->id)
                ->where('user_id', $this->user->id)
                ->where('id', $configId)
                ->first();
        }

        if ($existing) {
            $existing->update([
                'name' => $name,
                'mode' => $params['mode'] ?? 'instant',
                'params' => $params,
            ]);
            $saved = $existing;
        } else {
            $saved = \App\Models\ReportV2Config::create([
                'company_id' => $this->company->id,
                'user_id' => $this->user->id,
                'name' => $name,
                'mode' => $params['mode'] ?? 'instant',
                'params' => $params,
            ]);
        }

        // Mémoriser l'id édité pour pouvoir re-sauvegarder/modifier ensuite.
        Session::put('report_v2_editing_id', $saved->id);

        return redirect()->route('reporting-v2.choice', ['locale' => $locale])
            ->with('success', __('message.successfully_registered'));
    }

    /**
     * Charger un rapport sauvegardé
     */
    public function load(Request $request, $locale, $id)
    {
        $report = \App\Models\ReportV2Config::where('company_id', $this->company->id)
            ->where('id', $id)
            ->first();

        if (!$report) {
            return redirect()->route('reporting-v2.choice', ['locale' => $locale]);
        }

        Session::put('report_v2_params', $report->params);
        Session::put('report_v2_editing_id', $report->id);

        $results = ReportV2Service::generate($report->params, $this->company->id);
        $filterOptions = ReportV2Service::getFilterOptions($this->company->id);
        $trainingTypes = ReportV2Service::getTrainingTypes($this->company->id);

        return view('reporting-v2.results', [
            'results' => $results,
            'params' => $report->params,
            'filter_options' => $filterOptions,
            'training_types' => $trainingTypes,
            'editing_config_id' => $report->id,
            'editing_name' => $report->name,
        ]);
    }

    /**
     * Modifier un rapport sauvegardé : charger ses paramètres en session puis
     * ouvrir le builder pré-rempli (sans générer les résultats).
     */
    public function edit(Request $request, $locale, $id)
    {
        $report = \App\Models\ReportV2Config::where('company_id', $this->company->id)
            ->where('id', $id)
            ->first();

        if (!$report) {
            return redirect()->route('reporting-v2.choice', ['locale' => $locale]);
        }

        Session::put('report_v2_params', $report->params);
        Session::put('report_v2_editing_id', $report->id);

        return redirect()->route('reporting-v2.builder', [
            'locale' => $locale,
            'mode' => $report->mode ?? 'instant',
        ]);
    }

    /**
     * Supprimer un rapport sauvegardé
     */
    public function destroy(Request $request, $locale, $id)
    {
        $report = \App\Models\ReportV2Config::where('company_id', $this->company->id)
            ->where('user_id', $this->user->id)
            ->where('id', $id)
            ->first();

        if ($report) {
            $report->delete();
        }

        return redirect()->route('reporting-v2.choice', ['locale' => $locale])
            ->with('success', __('message.successfully_registered'));
    }
}
