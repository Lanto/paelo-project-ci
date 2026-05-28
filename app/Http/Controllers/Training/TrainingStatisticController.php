<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrainingStatisticController extends Controller
{
    /**
     * construct
     */
    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    /**
     * index
     */
    public function index(Request $request)
    {
        $data = array();

        $filter_month      = $request->input('filter_month');
        $filter_year       = $request->input('filter_year');
        $filter_company_id = $request->input('filter_company_id');

        $month_list = [
            "01" => __("calendar.January"),
            "02" => __("calendar.February"),
            "03" => __("calendar.March"),
            "04" => __("calendar.April"),
            "05" => __("calendar.May"),
            "06" => __("calendar.June"),
            "07" => __("calendar.July"),
            "08" => __("calendar.August"),
            "09" => __("calendar.September"),
            "10" => __("calendar.October"),
            "11" => __("calendar.November"),
            "12" => __("calendar.December"),
        ];

        $group_company_id  = $this->company->group_company_id;
        $groups_companies  = [];
        $company_ids       = [$this->company->id];
        $company_list      = [$this->company->id => $this->company];

        if ($group_company_id) {
            $groups_companies = Company::where('group_company_id', $group_company_id)
                ->orderBy('name', 'asc')
                ->get();
            foreach ($groups_companies as $company) {
                $company_ids[]              = $company->id;
                $company_list[$company->id] = $company;
            }
        }

        // Company parente du groupe (is_parent_company = 1)
        $parent_company = null;
        if ($group_company_id) {
            $parent_company = Company::where('group_company_id', $group_company_id)
                ->where('is_parent_company', 1)
                ->first() ?? $this->company;
        } else {
            $parent_company = $this->company;
        }

        // ─── Graphique global (area spline) ──────────────────────────────────────
        $training_stats_graph = $this->buildStatsGraph(
            $company_ids, $filter_month, $filter_year, $filter_company_id
        );

        // ─── Stats par compagnie (cartes du bas) ─────────────────────────────────
        $training_stats_graph_company = [];
        foreach ($groups_companies as $company) {
            $stats = $this->buildCompanyStats(
                [$company->id], $filter_month, $filter_year, $filter_company_id
            );
            $stats['users'] = User::where('company_id', $company->id)->count();
            $training_stats_graph_company[$company->id] = $stats;
        }

        // ─── Durée totale toutes compagnies ──────────────────────────────────────
        $duration_all_company = array_sum($training_stats_graph['duration']);

        // ─── Compteurs par type de formation (barre) ─────────────────────────────
        $company_ids_sql = implode(',', array_map('intval', $company_ids));

        $where_month   = $filter_month   ? " AND MONTH(a.start_date) = " . (int)$filter_month   : '';
        $where_year    = $filter_year    ? " AND YEAR(a.start_date) = "  . (int)$filter_year    : '';
        $where_company = $filter_company_id ? " AND a.company_id = " . (int)$filter_company_id : '';

        $result_training_statistic = DB::select("
            SELECT
                SUM(CASE WHEN a.category_id = 1 AND a.platform_id = 2 THEN 1 ELSE 0 END)  AS 'external_presentiel',
                SUM(CASE WHEN a.category_id = 1 AND a.platform_id != 2 THEN 1 ELSE 0 END) AS 'online_training_and_evaluation',
                SUM(CASE WHEN a.category_id = 2 THEN 1 ELSE 0 END)                        AS 'online_reading_procedures',
                SUM(CASE WHEN a.category_id = 3 THEN 1 ELSE 0 END)                        AS 'interactive_apprentice_booklet',
                SUM(CASE WHEN a.category_id = 4 THEN 1 ELSE 0 END)                        AS 'interactive_survey',
                SUM(CASE WHEN a.category_id = 5 THEN 1 ELSE 0 END)                        AS 'personal_survey',
                SUM(CASE WHEN a.category_id = 6 THEN 1 ELSE 0 END)                        AS 'inspection_of_equipment_in_3d',
                (SELECT COUNT(*) FROM user_forms uf
                 LEFT JOIN forms f ON f.id = uf.form_id
                 WHERE f.company_id IN ($company_ids_sql))                                 AS 'form'
            FROM assigned_training a
            WHERE a.company_id IN ($company_ids_sql)
            $where_month $where_year $where_company
        ");

        $training_statistic    = (array) $result_training_statistic[0];
        $array_training_statistic = [];
        foreach ($training_statistic as $key => $val) {
            $array_training_statistic[__("menus.$key")] = $val;
        }

        $color_training_statistic = ['warning', 'danger', 'primary', 'secondary', 'success', 'warning', 'info', 'danger'];

        $curent_year = date('Y');
        $year_list   = [];
        for ($i = $curent_year; $i > $curent_year - 5; $i--) {
            $year_list[$i] = $i;
        }

        $data['groups_companies']             = $groups_companies;
        $data['parent_company']               = $parent_company;
        $data['training_stats_graph']       = $training_stats_graph;
        $data['training_stats_graph_company'] = $training_stats_graph_company;
        $data['duration_all_company']       = round($duration_all_company / 3600, 1);
        $data['training_statistic']         = $array_training_statistic;
        $data['color_training_statistic']   = $color_training_statistic;
        $data['company_list']               = $company_list;
        $data['month_list']                 = $month_list;
        $data['year_list']                  = $year_list;
        $data['filter_month']               = $filter_month;
        $data['filter_year']                = $filter_year;
        $data['filter_company_id']          = $filter_company_id;

        return view('training.statistic.index', $data);
    }

    // ─────────────────────────────────────────────────────────────────────────────
    // Helpers privés — tout en SQL, zéro chargement d'objets en mémoire
    // ─────────────────────────────────────────────────────────────────────────────

    /**
     * Construit le graphique area-spline (par mois) pour un ensemble de companies.
     * Remplace : UserTraining::get() + foreach + completed_info() (N+1 massif)
     */
    private function buildStatsGraph(
        array $company_ids,
        ?string $filter_month,
        ?string $filter_year,
        ?string $filter_company_id
    ): array {
        $ids_sql       = implode(',', array_map('intval', $company_ids));
        $where_month   = $filter_month      ? " AND MONTH(ut.assigned_date) = " . (int)$filter_month   : '';
        $where_year    = $filter_year       ? " AND YEAR(ut.assigned_date) = "  . (int)$filter_year    : '';
        $where_company = $filter_company_id ? " AND ut.company_id = " . (int)$filter_company_id        : '';

        // Une seule requête SQL avec agrégats par mois
        // Logique de complétion fidèle à completed_info() :
        //   completed   = attestation=1+attest_date OU certification=1+cert_date
        //   in_progress = a des track_record mais pas encore complété
        //   not_started = aucun track_record ET pas complété
        $rows = DB::select("
            SELECT
                DATE_FORMAT(ut.assigned_date, '%Y-%m')                              AS ym,
                COUNT(*)                                                             AS assigned,
                SUM(CASE
                    WHEN (ut.attestation = 1 AND ut.attest_date IS NOT NULL)
                      OR (ut.certification = 1 AND ut.cert_date IS NOT NULL)
                    THEN 1 ELSE 0 END)                                              AS completed,
                SUM(CASE
                    WHEN (ut.attestation = 1 AND ut.attest_date IS NOT NULL)
                      OR (ut.certification = 1 AND ut.cert_date IS NOT NULL)
                    THEN 0
                    WHEN tr.cnt > 0 THEN 1
                    ELSE 0 END)                                                     AS in_progress,
                SUM(CASE
                    WHEN (ut.attestation = 1 AND ut.attest_date IS NOT NULL)
                      OR (ut.certification = 1 AND ut.cert_date IS NOT NULL)
                    THEN 0
                    WHEN tr.cnt > 0 THEN 0
                    ELSE 1 END)                                                     AS not_started,
                SUM(COALESCE(tr.total_duration, 0))                                 AS duration
            FROM user_training ut
            LEFT JOIN (
                SELECT user_training_id,
                       COUNT(*)    AS cnt,
                       SUM(duration) AS total_duration
                FROM track_record
                GROUP BY user_training_id
            ) tr ON tr.user_training_id = ut.id
            WHERE ut.company_id IN ($ids_sql)
              AND ut.active = 1
              $where_month $where_year $where_company
            GROUP BY ym
            ORDER BY ym ASC
        ");

        $result = ['date' => [], 'assigned' => [], 'not_started' => [], 'in_progress' => [], 'completed' => [], 'duration' => []];

        foreach ($rows as $row) {
            [$year, $month_num] = explode('-', $row->ym);
            $month_en_short     = date('M', mktime(0, 0, 0, (int)$month_num, 1));
            $result['date'][]        = __('calendar.' . $month_en_short) . ' ' . $year;
            $result['assigned'][]    = (int) $row->assigned;
            $result['completed'][]   = (int) $row->completed;
            $result['in_progress'][] = (int) $row->in_progress;
            $result['not_started'][] = (int) $row->not_started;
            $result['duration'][]    = (float) $row->duration;
        }

        return $result;
    }

    /**
     * Construit les stats résumées (totaux) pour une company — pour les cartes du bas.
     */
    private function buildCompanyStats(
        array $company_ids,
        ?string $filter_month,
        ?string $filter_year,
        ?string $filter_company_id
    ): array {
        $graph = $this->buildStatsGraph($company_ids, $filter_month, $filter_year, $filter_company_id);

        return [
            'duration'    => round(array_sum($graph['duration']) / 3600, 1),
            'assigned'    => array_sum($graph['assigned']),
            'completed'   => array_sum($graph['completed']),
            'in_progress' => array_sum($graph['in_progress']),
            'not_started' => array_sum($graph['not_started']),
        ];
    }
}
