<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Models\UserTraining;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrainingStatisticController extends Controller
{
    /**
     * contruct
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

        $filter_month = $request->input('filter_month');
        $filter_year = $request->input('filter_year');
        $filter_company_id = $request->input('filter_company_id');

        $month_list = [
            "01" => __("calendar.January"),
            "02" => __("calendar.February"),
            "03" => __("calendar.March"),
            "04" => __("calendar.April"),
            "05" => __("calendar.May"),
            "05" => __("calendar.June"),
            "07" => __("calendar.July"),
            "08" => __("calendar.August"),
            "09" => __("calendar.September"),
            "10" => __("calendar.October"),
            "11" => __("calendar.November"),
            "12" => __("calendar.December")
        ];
        
        $group_company_id = $this->company->group_company_id;
        $groups_companies = [];

        $company_ids = [$this->company->id => $this->company->id];
        $company_list = [$this->company->id => $this->company];
        $training_stats_graph_company = [];
        if ($group_company_id)
        {
            $groups_companies = Company::where('group_company_id', $group_company_id)->orderBy('name', 'asc')->get();
            foreach ($groups_companies as $company)
            {
                $company_ids[$company->id] = $company->id;
                $company_list[$company->id] = $company;
                $qb_user_trainings = UserTraining::where('company_id', $company->id)->where('active', 1);
                $qb_user_trainings = $filter_month ? $qb_user_trainings->whereMonth('assigned_date', $filter_month) : $qb_user_trainings;
                $qb_user_trainings = $filter_year ? $qb_user_trainings->whereYear('assigned_date', $filter_year) : $qb_user_trainings;
                $qb_user_trainings = $filter_company_id ? $qb_user_trainings->where('company_id', $filter_company_id) : $qb_user_trainings;
                $user_trainings = $qb_user_trainings->get();
                $user_trainings_graph = $user_trainings;
                $training_stats_graph = AdminController::training_stats_graph($user_trainings_graph);
                $training_stats_graph['duration'] = round(array_sum($training_stats_graph['duration']) / 3600, 1);
                $training_stats_graph['assigned'] = array_sum($training_stats_graph['assigned']);
                $training_stats_graph['completed'] = array_sum($training_stats_graph['completed']);
                $training_stats_graph['in_progress'] = array_sum($training_stats_graph['in_progress']);
                $training_stats_graph['not_started'] = array_sum($training_stats_graph['not_started']);
                $training_stats_graph['users'] = User::where('company_id', $company->id)->count();
                $training_stats_graph_company[$company->id] = $training_stats_graph;
            }
        }

        $qb_user_trainings = UserTraining::whereIn('company_id', $company_ids)->where('active', 1);
        $qb_user_trainings = $filter_month ? $qb_user_trainings->whereMonth('assigned_date', $filter_month) : $qb_user_trainings;
        $qb_user_trainings = $filter_year ? $qb_user_trainings->whereYear('assigned_date', $filter_year) : $qb_user_trainings;
        $qb_user_trainings = $filter_company_id ? $qb_user_trainings->where('company_id', $filter_company_id) : $qb_user_trainings;
        $user_trainings = $qb_user_trainings->get();
        $user_trainings_graph = $user_trainings;
        $training_stats_graph = AdminController::training_stats_graph($user_trainings_graph);
        $duration_all_company = 0;
        foreach ($training_stats_graph['duration'] as $duration)
        {
            $duration_all_company += $duration;
        }
        $curent_year = date('Y');
        $min_year = $curent_year - 5;
        $year_list = [];
        for ($i = $curent_year; $i > $min_year; $i--)
        {
            $year_list[$i] = $i;
        }
        
        $company_ids = implode(", ", $company_ids);
        $query_training_statistic = "
            SELECT 
                SUM(CASE WHEN a.category_id != 1 AND a.platform_id = 2 THEN 1 ELSE 0 END) AS 'external_presentiel',
                SUM(CASE WHEN a.category_id = 1 AND a.platform_id != 2 THEN 1 ELSE 0 END) AS 'online_training_and_evaluation',
                SUM(CASE WHEN a.category_id = 2 THEN 1 ELSE 0 END) AS 'online_reading_procedures',
                SUM(CASE WHEN a.category_id = 3 THEN 1 ELSE 0 END) AS 'interactive_apprentice_booklet',
                SUM(CASE WHEN a.category_id = 4 THEN 1 ELSE 0 END) AS 'interactive_survey',
                SUM(CASE WHEN a.category_id = 5 THEN 1 ELSE 0 END) AS 'personal_survey',
                SUM(CASE WHEN a.category_id = 6 THEN 1 ELSE 0 END) AS 'inspection_of_equipment_in_3d',
                (SELECT COUNT(*) FROM user_forms uf LEFT JOIN forms f ON f.id = uf.form_id WHERE f.company_id IN ($company_ids)) AS 'form'
            FROM assigned_training a
            WHERE a.company_id IN ($company_ids)
        ";
        $query_training_statistic = $filter_month ? $query_training_statistic . " AND MONTH(a.start_date) = $filter_month" : $query_training_statistic;
        $query_training_statistic = $filter_year ? $query_training_statistic . " AND YEAR(a.start_date) = $filter_year" : $query_training_statistic;
        $query_training_statistic = $filter_company_id ? $query_training_statistic . " AND a.company_id = $filter_company_id" : $query_training_statistic;
        $result_training_statistic = DB::select($query_training_statistic);
        $training_statistic = (array) $result_training_statistic[0];
        $array_training_statistic = [];
        foreach ($training_statistic as $key => $val)
        {
            $key = __("menus.$key");
            $array_training_statistic[$key] = $val;
        }
        $color_training_statistic = ['warning', 'danger', 'primary', 'secondary', 'success', 'warning', 'info', 'danger'];
        $data['groups_companies'] = $groups_companies;
        $data['training_stats_graph'] = $training_stats_graph;
        $data['training_stats_graph_company'] = $training_stats_graph_company;
        $data['duration_all_company'] = round($duration_all_company / 3600, 1);
        $data['training_statistic'] = $array_training_statistic;
        $data['color_training_statistic'] = $color_training_statistic;
        $data['company_list'] = $company_list;
        $data['month_list'] = $month_list;
        $data['year_list'] = $year_list;
        $data['filter_month'] = $filter_month;
        $data['filter_year'] = $filter_year;
        $data['filter_company_id'] = $filter_company_id;

        return view('training.statistic.index', $data);
    }
}
