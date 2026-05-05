<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AppController;
use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Models\AssignedTraining;
use App\Models\Company;
use App\Models\Training;
use App\Models\UserForm;
use App\Models\UserReport;
use App\Models\UserTraining;
use Carbon\Carbon;
use App\Models\UserInspection;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * index
     */
    public function index(Request $request, $locale)
    {
        $categories = Category::orderBy('cat_num', 'asc')
            ->select('cat_num', 'new_name', 'image', 'id', 'code')
            ->get();
        $tutorial_video = "videos/$locale-tutorial.mp4";
        $tutorial_video = Storage::url($tutorial_video);

        $trainings = Training::where('paid', 1)->where('active', 1)
            ->select('id', 'name', 'prefix', 'image', 'disable', 'category_id', 'platform_id', 'cost')
            ->get();
        $company = Company::where('id', $this->company->id)
            ->select('logo', 'logo2') // logo pour dark-mode, logo2 pour light-mode
            ->first(); // Utilisez first() au lieu de get() car vous attendez un seul rÃ©sultat

        $end_year = Carbon::now()->year;
        $start_year = $end_year - 1;

        $user_trainings = UserTraining::where('user_id', $this->user->id)
                                    ->where('company_id', $this->company->id)
                                    ->where('active', 1)
                                    // ->whereBetween(DB::raw('YEAR(created_at)'), [$start_year, $end_year])
                                    ->get();
        $user_trainings_graph = $user_trainings;
        /*
        if (in_array($this->user->role_user->role_id, [1]))
        {
            $user_trainings_graph = UserTraining::where('company_id', $this->company->id)
                                        ->where('active', 1)
                                        ->whereBetween(DB::raw('YEAR(created_at)'), [$start_year, $end_year])
                                        ->get();
        }
        */

        $training_stats_graph = AdminController::training_stats_graph($user_trainings_graph);

        $online_training_and_evaluation = 0;
        $external_presentiel = 0;
        $online_reading_procedures = 0;
        $interactive_apprentice_booklet = 0;

        $training_catalogs = [];
        $training_ids = [];
        $i = 0;
        foreach ($trainings as $training) 
        {
            $training_ids[$training->id] = $training->id;
            if ($training->category->id == 1) 
            {
                $j = $i % 2;
                $image = $this->unserialize($training->image);
                $training->image = $image;
                $training_catalogs[$j][] = $training;
                $i++;
            }

            if ($training->active == 0) 
            {
                switch ($training->category->id) 
                {
                    case 1:
                        $online_training_and_evaluation++;
                        break;
                    case 2:
                        $online_reading_procedures++;
                        break;
                    case 3:
                        $interactive_apprentice_booklet++;
                        break;
                }
                if ($training->platform->id == 2) 
                {
                    $external_presentiel++;
                }
            }
        }

        $assign_trainings = $user_trainings->count();
        $completed_trainings = 0;
        $timespent = 0;

        $categories_stats = [];
        foreach ($categories as $category) {
            $categories_stats[$category->id] = [
                "completed" => 0,
                "in_progress" => 0,
                "not_started" => 0,
                "all" => 0
            ];
        }
        foreach ($user_trainings as $user_training) 
        {
            $training = $user_training->training;
            $completed_info = AppController::completed_info($user_training, true);
            $completed = $completed_info['completed'];
            $timespent += $completed_info['duration'];
            if (!$completed_info['duration'] && !$completed) 
            {
                if ($training->category->id) 
                {
                    $categories_stats[$training->category->id]['not_started'] += 1;
                }
            }
        }
        $timespent = $this->sec_to_time_full($timespent);

        foreach ($user_trainings as $user_training) 
        {
            $training = $user_training->training;
            $completed_info = AppController::completed_info($user_training, true);
            $completed = $completed_info['completed'];
            $duration = $completed_info['duration'];
            if ($training->category->id) 
            {
                $categories_stats[$training->category->id]['all'] += 1;
            }
            if ($completed) 
            {
                $completed_trainings++;
                if ($training->category->id) 
                {
                    $categories_stats[$training->category->id]['completed'] += 1;
                }
            } 
            else if ($duration) 
            {
                if ($training->category->id) 
                {
                    $categories_stats[$training->category->id]['in_progress'] += 1;
                }
            }
        }

        $user_forms = UserForm::where('user_id', $this->user->id)->get();
        foreach ($user_forms as $user_form)
        {
            $categories_stats[$user_form->form->category->id]['all'] += 1;
            if ($user_form->completed)
            {
                $categories_stats[$user_form->form->category->id]['completed'] += 1;
            }
            else
            {
                if ($user_form->created_at == $user_form->updated_at)
                {
                    $categories_stats[$user_form->form->category->id]['not_started'] += 1;
                }
                $categories_stats[$user_form->form->category->id]['in_progress'] += 1;
            }
        }
        
        $user_reports = UserReport::where('user_id', $this->user->id)->get();
        foreach ($user_reports as $user_report)
        {
            $user_report->report->category_id = 8;
            $categories_stats[$user_report->report->category_id]['all'] += 1;
            if ($user_report->completed)
            {
                $categories_stats[$user_report->report->category_id]['completed'] += 1;
            }
            else
            {
                if ($user_report->created_at == $user_report->updated_at)
                {
                    $categories_stats[$user_report->report->category_id]['not_started'] += 1;
                }
                $categories_stats[$user_report->report->category_id]['in_progress'] += 1;
            }
        }
        
        $categories_stats_new = [];
        foreach ($categories_stats as $category_id => $categories_stat) {
            $all = $categories_stat['all'];
            $not_started = $categories_stat['not_started'];
            $in_progress = $categories_stat['in_progress'];
            $completed = $categories_stat['completed'];
            if ($all == 0) 
            {
                $categories_stats_new[$category_id] = [
                    'legend' => 'primary',
                    'icon' => 'circle-check',
                    'value' => $all
                ];
            } 
            else if ($all == $not_started) 
            {
                $categories_stats_new[$category_id] = [
                    'legend' => 'danger',
                    'icon' => 'circle-minus',
                    'value' => $not_started
                ];
            } 
            else if ($all == $completed) 
            {
                $categories_stats_new[$category_id] = [
                    'legend' => 'success',
                    'icon' => 'circle-check',
                    'value' => $completed
                ];
            } 
            else if ($in_progress != 0) 
            {
                $categories_stats_new[$category_id] = [
                    'legend' => 'warning',
                    'icon' => 'alert-circle',
                    'value' => $in_progress
                ];
            } 
            else 
            {
                $categories_stats_new[$category_id] = [
                    'legend' => 'primary',
                    'icon' => 'circle-check',
                    'value' => 0
                ];
            }
        }
        $categories_stats_brute = $categories_stats;
        $categories_stats = $categories_stats_new;

        // Statistiques des inspections assignées à l'utilisateur
        $user_inspections = UserInspection::where('user_id', $this->user->id)
            ->where('company_id', $this->company->id)
            ->with('inspection')
            ->get();

        $inspections_stats = [
            'all' => $user_inspections->count(),
            'completed' => $user_inspections->where('status', 'Completed')->count(),
            'in_progress' => $user_inspections->where('status', 'In Progress')->count(),
            'not_started' => $user_inspections->where('status', 'Assigned')->count(),
        ];

        $inspections_stats_display = [];
        $all = $inspections_stats['all'];
        $not_started = $inspections_stats['not_started'];
        $in_progress = $inspections_stats['in_progress'];
        $completed = $inspections_stats['completed'];

        if ($all == 0) {
            $inspections_stats_display = [
                'legend' => 'primary',
                'icon' => 'circle-check',
                'value' => $all
            ];
        } else if ($all == $not_started) {
            $inspections_stats_display = [
                'legend' => 'danger',
                'icon' => 'circle-minus',
                'value' => $not_started
            ];
        } else if ($all == $completed) {
            $inspections_stats_display = [
                'legend' => 'success',
                'icon' => 'circle-check',
                'value' => $completed
            ];
        } else if ($in_progress != 0) {
            $inspections_stats_display = [
                'legend' => 'warning',
                'icon' => 'alert-circle',
                'value' => $in_progress
            ];
        } else {
            $inspections_stats_display = [
                'legend' => 'primary',
                'icon' => 'circle-check',
                'value' => 0
            ];
        }

        $inspections_pending = $inspections_stats['in_progress'] + $inspections_stats['not_started'];

        $nothing_assigned_category = 0;
        $nothing_assigned_training = 0;
        $not_started_category = 0;
        $not_started_training = 0;
        $in_progress_category = 0;
        $in_progress_training = 0;
        $all_done_category = 0;
        $all_done_training = 0;

        //qr code
        $user = auth()->user();
        $qrCode = $user->userQr($locale, $user->id);
        $qrCode->saveToFile(public_path('qr-code.png'));
        $user = auth()->user();
        $result = $user->userQr($locale, $user->id);
        $result->saveToFile(public_path('qr-code.png'));

        $qrCode = $result->getDataUri();

        $company = auth()->user()->company;

        $mdp = $user->username . '-' .
               str_replace(' ', '_', $company->name) . '_' .
               str_replace(' ', '_', $user->fname) . '_' .
               str_replace(' ', '_', $user->lname);

        // Create second password string from user name only
        $mdp2 = str_replace(' ', '_', $user->lname) . '_' .
                str_replace(' ', '_', $user->fname);


        // Check if user is new (status between -3 and 1)
        $showTutorial = false;
        if (auth()->check() && auth()->user()->status >= -3 && auth()->user()->status <= 1) {
            $showTutorial = true;
        }

      
        $data = compact(
            'categories',
            'categories_stats',
            'categories_stats_brute',
            'tutorial_video',
            'showTutorial',
            'nothing_assigned_category',
            'nothing_assigned_training',
            'not_started_category',
            'not_started_training',
            'in_progress_category',
            'in_progress_training',
            'all_done_category',
            'all_done_training',
            'assign_trainings',
            'completed_trainings',
            'timespent',
            'online_training_and_evaluation',
            'external_presentiel',
            'online_reading_procedures',
            'interactive_apprentice_booklet',
            'training_catalogs',
            'qrCode',
            'mdp',
            'mdp2',
            'qrCode',
            'company',
            'training_stats_graph',
            'user_inspections',
            'inspections_stats',
            'inspections_stats_display',
            'inspections_pending'
        );
        return view('admin.dashboard', $data);
    }

    /**
     * create
     */
    public function create(Request $request)
    {
        return view('admin.register');
    }

    /**
     * report
     */
    public function report(Request $request)
    {
        return view('admin.report');
    }

    /**
     * Page dédiée Entrix (liée depuis la tuile du tableau de bord admin).
     */
    public function entrix(Request $request)
    {
        return view('admin.entrix');
    }

    /**
     * training_stats_graph
     */
    public static function training_stats_graph($user_trainings_graph)
    {
        // Tableaux pour accumuler les stats, indexés par "Y-m" (ex: "2025-05")
        $aggregated = [];

        foreach ($user_trainings_graph as $user_training)
        {
            $assigned_date = new DateTime($user_training->assigned_date);
            $year_month = $assigned_date->format('Y-m'); // Clé de tri fiable : ex "2025-05"

            // Initialisation
            if (!isset($aggregated[$year_month]))
            {
                $aggregated[$year_month] = [
                    'assigned' => 0,
                    'not_started' => 0,
                    'in_progress' => 0,
                    'completed' => 0,
                    'duration' => 0,
                    'display_date' => '', // sera rempli après le tri
                ];
            }

            $aggregated[$year_month]['assigned']++;

            $completed_info = AppController::completed_info($user_training, true);
            $completed = $completed_info['completed'];
            $duration = $completed_info['duration'];

            if ($completed)
            {
                $aggregated[$year_month]['completed']++;
            }
            elseif ($duration)
            {
                $aggregated[$year_month]['in_progress']++;
            }
            else 
            {
                $aggregated[$year_month]['not_started']++;
            }

            $aggregated[$year_month]['duration'] += $duration;
        }

        // 🔑 Trier par clé Y-m (ex: "2024-10", "2024-11", "2024-12", "2025-01", ...)
        ksort($aggregated);

        // Maintenant, construire le tableau final avec les dates traduites
        $result = [
            'date' => [],
            'assigned' => [],
            'not_started' => [],
            'in_progress' => [],
            'completed' => [],
            'duration' => [],
        ];

        foreach ($aggregated as $year_month => $data)
        {
            // Recréer une date pour obtenir le mois en anglais (clé de traduction)
            [$year, $month_num] = explode('-', $year_month);
            $month_en_short = date('M', mktime(0, 0, 0, (int)$month_num, 1)); // Ex: "May"
            $month_translated = __('calendar.' . $month_en_short); // Ex: "mai" ou "May"
            $display_date = $month_translated . ' ' . $year;

            $result['date'][] = $display_date;
            $result['assigned'][] = $data['assigned'];
            $result['not_started'][] = $data['not_started'];
            $result['in_progress'][] = $data['in_progress'];
            $result['completed'][] = $data['completed'];
            $result['duration'][] = $data['duration'];
        }

        return $result;
    }
}