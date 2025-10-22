<?php

namespace App\Http\Controllers;

use App\Http\Controllers\AppController;
use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Models\AssignedTraining;
use App\Models\Company;
use App\Models\UserTraining;
use App\Models\Training;
use App\Models\Presentiel;
use App\Models\TrainingDemand;
use App\Models\TrainingReport;
use App\Models\CompetencyCard;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class TMController extends Controller
{
    //
    public function index(Request $request)
    {
        // Fetch categories
        $categories = Category::orderBy('cat_num', 'asc')
            ->select('cat_num', 'new_name', 'image', 'id', 'code')
            ->get();

        // Fetch trainings
        $trainings = Training::where('company_id', auth()->user()->company->id)
            ->select('id', 'name', 'prefix', 'image', 'disable', 'category_id', 'platform_id')
            ->get();

        // Fetch assigned trainings
        $assigned_trainings = AssignedTraining::where('company_id', $this->company->id)
            //->where('company_id', $this->company->id)
            ->get();
        $user_trainings = UserTraining::where('company_id', $this->company->id)
            //->where('company_id', $this->company->id)
            ->get();

        $presentiel = Presentiel::where('company_id', $this->company->id)
            //->where('company_id', $this->company->id)
            ->get();

        $training_demande = TrainingDemand::where('company_id', $this->company->id)
            //->where('company_id', $this->company->id)
            ->get();
        $competancy = CompetencyCard::where('company_id', $this->company->id)
            //->where('company_id', $this->company->id)
            ->get();
        $training_report = TrainingReport::where('company_id', $this->company->id)
            //->where('company_id', $this->company->id)
            ->get();
        $user = User::where('company_id', $this->company->id)
            //->where('company_id', $this->company->id)
            ->get();

        $usersTemporary = User::where('company_id', $this->company->id)
            ->where('temporary_log', 1)
            ->where('status', -1)
            ->where('is_deleted', 0)
            ->count();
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
        $company = auth()->user()->company;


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
            'users_temporary'
        );

        return view('admin.tm', $data);
    }
}
