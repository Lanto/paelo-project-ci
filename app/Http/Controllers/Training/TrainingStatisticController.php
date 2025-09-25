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

        $group_company_id = $this->company->group_company_id;
        $groups_companies = [];

        $company_ids = [$this->company->id => $this->company->id];
        $training_stats_graph_company = [];
        if ($group_company_id)
        {
            $groups_companies = Company::where('group_company_id', $group_company_id)->orderBy('name', 'asc')->get();
            foreach ($groups_companies as $company)
            {
                $company_ids[$company->id] = $company->id;
                $user_trainings = UserTraining::where('company_id', $company->id)->where('active', 1)->get();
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

        $user_trainings = UserTraining::whereIn('company_id', $company_ids)->where('active', 1)->get();
        $user_trainings_graph = $user_trainings;
        $training_stats_graph = AdminController::training_stats_graph($user_trainings_graph);
        $duration_all_company = 0;
        foreach ($training_stats_graph['duration'] as $duration)
        {
            $duration_all_company += $duration;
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

        return view('training.statistic.index', $data);
    }
}
