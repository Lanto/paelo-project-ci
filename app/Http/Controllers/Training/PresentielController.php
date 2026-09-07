<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\User\TrackRecordController;
use App\Jobs\TrainingEmailJob;
use App\Jobs\TrainingEmailPresentielJob;
use App\Mail\CancelPresentielTrainingEmail;
use App\Models\Activity;
use App\Models\ActivityPresentiel;
use App\Models\AssignedTraining;
use App\Models\Form;
use App\Models\Location;
use App\Models\Presentiel;
use App\Models\Trainer;
use App\Models\Training;
use App\Models\TrainingCost;
use App\Models\TrainingLocation;
use App\Models\User;
use App\Models\UserForm;
use Barryvdh\DomPDF\Facade\Pdf;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use App\Models\UserTraining;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class PresentielController extends Controller
{
    /**
     * index
     */
    public function index(Request $request, $locale)
    {
        $request_data = request()->all();
        $search = $request_data['search'] ?? [];
        $data = array();

        $is_archive = $request->is_archive ?? 0;

        if ($request->has('reset')) {
        Session::forget('presentiel_search');
        Session::put('presentiel_search_reset', true); // Flag : l'utilisateur a reset
        $search = [];
        }
        elseif ($request->has('search')) {
            Session::forget('presentiel_search_reset'); // L'utilisateur filtre → on retire le flag
            Session::put('presentiel_search', $search);
        }
        elseif (Session::has('presentiel_search')) {
            $search = Session::get('presentiel_search');
        }
        elseif (Session::get('presentiel_search_reset')) {
            // L'utilisateur a déjà reset → on ne met pas de dates par défaut
            $search = [];
        }
        else {
            // Première vraie visite → dates par défaut
            $defaultStart = Carbon::today()->startOfMonth()->subMonth()->format('d/m/Y');
            $defaultEnd   = Carbon::today()->endOfMonth()->addMonth()->format('d/m/Y');
            $search = ['start_date' => $defaultStart . ' - ' . $defaultEnd];
            Session::put('presentiel_search', $search);
        }
        if (count($search))
        {
            $new_search = $search;
            $request_data = $this->set_request_data($new_search);
        }
        $qb_presentiels = $this->get_qb('training', $is_archive);
        $presentiels = $qb_presentiels->paginate($this->setting->paginate);

        $data['presentiels_trainee'] = [];
        foreach ($presentiels as $i => $presentiel)
        {
            $trainees = $this->unserialize($presentiel->trainees);
            $trainees = User::whereIn('id', $trainees)->get();
            $data['presentiels_trainee'][$presentiel->id] = $trainees;
        }

        $data['current_route_name'] = Route::currentRouteName();
        $data['trainers'] = Trainer::where('company_id', $this->company->id)->get();
        $data['training_locations'] = TrainingLocation::where('company_id', $this->company->id)->get();
        $data['followups'] = ["0" => __('app.no'), "1" => __('app.yes')];
        $data['search'] = $search;
        $data['presentiels'] = $presentiels;
        $data['is_archive'] = $is_archive;
        $data['format']  = ['csv' => __('app.CSV'), 'html' => __('app.HTML'), 'txt' => __('app.Text'), 'pdf' => __('app.PDF'), 'xls' => __('app.Excel_95'), 'xlsx' => __('app.Excel_2007')];

        $mapping_costs = $this->get_mapping_costs($request);
        $maps_costs = $mapping_costs['maps'];
        $data['maps_costs'] = $maps_costs;

        $mapping_trainings = $this->get_mapping_trainings($request);
        $maps_trainings = $mapping_trainings['maps'];
        $data['maps_trainings'] = $maps_trainings;

        return view('training.presentiel.index', $data);
    }

    /**
     * reset
     * Vide tous les filtres de session et redirige vers la liste sans filtre
     */
    public function reset(Request $request, $locale)
    {
        Session::forget('presentiel_search');
        return redirect()->route('presentiel.list', $locale);
    }

    /**
     * create
     */
    public function create(Request $request, $locale)
    {
        $data = array();

        $data['trainings'] = Training::select('id', 'name', 'prefix', 'max_attendancy')
                                    ->where('company_id', $this->company->id)
                                    ->where('active', 1)
                                    ->where('is_archived', 0)
                                    // ->where('disable', 0)
                                    ->where('platform_id', 2)
                                    ->get();
        $training_max_attendancy = [];
        foreach ($data['trainings'] as $training)
        {
            $training_max_attendancy[$training->id] = $training->max_attendancy;
        }
        $data['training_max_attendancy'] = $training_max_attendancy;
        $data['trainers'] = Trainer::where('company_id', $this->company->id)->get();
        $data['training_locations'] = TrainingLocation::where('company_id', $this->company->id)->get();
        /*
        $data['trainees'] = DB::table('users')
                            // ->leftJoin('users_roles', 'users_roles.user_id', 'users.id')
                            // ->whereIn('users_roles.role_id', [4])
                            ->whereIn('users.status', User::STATUSES_ACTIVE)
                            ->where('users.company_id', $this->company->id)
                            ->select(['users.id', 'users.fname', 'users.lname', 'users.uid'])
                            ->orderBy('users.fname', 'asc')
                            ->orderBy('users.lname', 'asc')
                            ->orderBy('users.id', 'asc')
                            ->get();
        */
        $data['intervals'] = [
            1 => __('app.every_month'),
            2 => __('app.every_two_weeks'),
            4 => __('app.every_week')
        ];
        $data['durations'] = [
            1 => __('app.for_one_month'),
            2 => __('app.for_two_months'),
            3 => __('app.for_three_months'),
            6 => __('app.for_six_months'),
            12 => __('app.for_one_year')
        ];

        return view('training.presentiel.edit', $data);
    }

    /**
     * view
     */
    public function view(Request $request, $locale)
    {
        $data = array();

        $id = $request->id;
        $presentiel = Presentiel::find($id);    
        if ($presentiel)
        {
            $this->check_company($presentiel);
        }
        else
        {
            $this->not_found();
        }
        $presentiel->duration = $this->minute_to_time($presentiel->duration);
        $documents = $this->unserialize($presentiel->documents);
        $data['documents'] = $documents;
        Session::put('downloads' . $id, $documents);
        $trainees = $this->unserialize($presentiel->trainees);
        $presentiel->trainees = User::whereIn('id', $trainees)->get();

        $data['trainers'] = Trainer::where('company_id', $this->company->id)->get();
        $data['training_locations'] = TrainingLocation::where('company_id', 0)->get();

        $data['presentiel'] = $presentiel;
        $data['activities_presentiel'] = [];
        $data['assigned_training'] = [];
        foreach ($presentiel->activities_presentiel as $i => $activity_presentiel)
        {
            $activity_presentiel->duration = $this->minute_to_time($activity_presentiel->duration); // #conversion-time (minute_to_time) (sec_to_time_full)
            $data['activities_presentiel'][$i] = $activity_presentiel;
            foreach ($activity_presentiel->activities as $activity)
            {
                if ($activity->assigned_training)
                {
                    $data['assigned_training'][$activity->assigned_training->id] = $activity->assigned_training;
                }
            }
        }
        foreach ($presentiel->assigned_training as $assigned_training)
        {
            $data['assigned_training'][$assigned_training->id] = $assigned_training;
        }

        // $data['trainers'] = Trainer::where('company_id', $this->company->id)->get();
        $data['training_locations'] = TrainingLocation::where('company_id', 0)->orWhere('company_id', $this->company->id)->get();
        /*
        $data['trainees'] = DB::table('users')
                            // ->leftJoin('users_roles', 'users_roles.user_id', 'users.id')
                            // ->whereIn('users_roles.role_id', [4])
                            ->whereIn('users.status', User::STATUSES_ACTIVE)
                            ->where('users.company_id', $this->company->id)
                            ->select(['users.id', 'users.fname', 'users.lname', 'users.ref', 'users.uid'])
                            ->orderBy('users.fname', 'asc')
                            ->orderBy('users.lname', 'asc')
                            ->orderBy('users.id', 'asc')
                            ->get();
        */
        $data['selected_trainees'] = [];
        foreach ($data['assigned_training'] as $assign_training)
        {
            $data['selected_trainees'][$assign_training->user_id] = $assign_training->user_id;
        }
        $data['selected_trainees'] = User::whereIn('id', $data['selected_trainees'])->get();
        $data['form'] = Form::where('training_id', $presentiel->training_id)->where('presentiel', 1)->first();

        return view('training.presentiel.view', $data);
    }

    /**
     * store
     */
    public function store(Request $request, $locale)
    {
        $id = $request->input('id') ?? false; // modal
        $presentiel_id = $request->input('presentiel_id') ?? false; // view
        $trainees = $request->input('trainees');

        if ($presentiel_id)
        {
            $presentiel = Presentiel::find($presentiel_id);

            if (!$presentiel)
            {
                $this->not_found();
            }

            $this->check_company($presentiel);

            $data = $request->all();
            unset($data['_token']);
            unset($data['presentiel_id']);
            unset($data['max_attendancy']);
            $data['followup'] = isset($data['followup']) && $data['followup'] ? $data['followup'] : 0;
            $data['duration'] = $this->time_to_minute($data['duration']);

            $presentiel->update($data);

            return redirect()->route('presentiel.view', [$locale, $presentiel_id])->with('success', __('message.successfully_registered'));
        }
        else
        {
            $presentiel = Presentiel::find($id);

            $validation = [
                'start_date' => 'required',
                'end_date' => 'required'
            ];
            $request->validate($validation);

            $data = $request->all();
            unset($data['_token']);
            unset($data['id']);

            if (!$presentiel)
            {
                $data['company_id'] = $this->company->id;
            }
            $do_not_send_notification_to_trainees = $data['do_not_send_notification_to_trainees'] ?? 0;
            $do_not_send_notification_to_trainer = $data['do_not_send_notification_to_trainer'] ?? 0;
            unset($data['do_not_send_notification_to_trainees']);
            unset($data['do_not_send_notification_to_trainer']);
            $trainees = $data['trainees'] ?? [];
            if ($trainees)
            {
                $data['trainees'] = serialize($trainees);
            }
            else 
            {
                $data['trainees'] = serialize([]);
            }

            // Validation du nombre maximum de participants
            $training_id = $data['training_id'] ?? null;
            if ($training_id && !empty($trainees)) {
                $training = Training::find($training_id);
                if ($training && $training->max_attendancy > 0 && count($trainees) > $training->max_attendancy) {
                    return redirect()->back()->withInput()
                        ->with('error', __('app.max_attendancy_exceeded', [
                            'max' => $training->max_attendancy,
                            'current' => count($trainees)
                        ]));
                }
            }

            if ($presentiel)
            {
                $data = $this->get_not_null($data);
                $this->check_company($presentiel);
                $presentiel->update($data);
            }
            else
            {
                $training_id = $data["training_id"] ?? false;
                $training = Training::where('id', $training_id)
                    ->where('company_id', $this->company->id)
                    ->where('active', 1)
                    ->where('is_archived', 0)
                    ->where('platform_id', 2)
                    ->first();

                if (!$training) {
                    return redirect()->back()->with('error', __('app.no_valid_trainings_selected'));
                }

                $data = $this->get_not_null($data);
                
                $data['is_grantable'] = $data['is_grantable'] ?? 0;
                $data['cost_redistribution'] = $data['cost_redistribution'] ?? 0;
                $data['reccuring_calendar'] = $data['reccuring_calendar'] ?? 0;
                $dont_show_to_calendar = $data['show_to_calendar'] ?? 0;
                $data['show_to_calendar'] = !$dont_show_to_calendar;
                $data['duration'] = $training->duration_th + $training->duration_pr;

                $reccuring_calendar = $data['reccuring_calendar'];
                $start_date = $data['start_date'];
                $end_date = $data['end_date'];
                $interval = (int) $request->input('interval', null);
                $duration = (int) $request->input('duration', null);
                if ($reccuring_calendar && $start_date && $interval && $duration)
                {
                    $start_dates = CalendarController::generate_recurent_dates($start_date, $interval, $duration);
                }
                else 
                {
                    $start_dates = [$start_date];
                }
                $date1 = Carbon::parse($start_date);
                $date2 = Carbon::parse($end_date);
                $days = (int) $date1->diffInDays($date2);
                
                foreach ($start_dates as $i => $start_date)
                {
                    $start_date_c = Carbon::parse($start_date);
                    $end_date_c = $start_date_c->copy()->addDays($days);
                    $end_date = $end_date_c->format('Y-m-d');

                    $data['start_date'] = $start_date;
                    $data['end_date'] = $end_date;

                    $presentiel = Presentiel::create($data);
                    if ($presentiel)
                    {
                        if (!$do_not_send_notification_to_trainer)
                        {
                            $trainer = $presentiel->trainer;
                            $training_location_name = $presentiel->training_location->name ?? '';
                            $trainee = $trainer->user_id ?? false;
                            if ($trainee)
                            {
                                $data_mail = [
                                    'training_name' => $training->name,
                                    'trainer_name' => $trainer->fname . ' ' . $trainer->lname,
                                    'start_date' => $presentiel->start_date,
                                    'end_date' => $presentiel->end_date,
                                    'time_start' => $presentiel->time_start,
                                    'time_stop' => $presentiel->time_stop,
                                    'training_location_name' => $training_location_name,
                                ];
                                TrainingEmailPresentielJob::dispatch($trainee, $data_mail);
                            }
                        }

                        if ($i > 0)
                        {
                            $presentiel->trainees = serialize([]);
                            $presentiel->save();

                            continue;
                        }

                        $assigned_trainings = $this->create_assigned_training($presentiel, $trainees, true);
                        $activities_presentiel = $this->create_activities_presentiel($presentiel);
                        // $user_trainings = $this->create_user_training($presentiel, $trainees);

                        foreach ($activities_presentiel as $activity_presentiel)
                        {
                            foreach ($assigned_trainings as $assigned_training)
                            {
                                $this->create_activity($activity_presentiel, $assigned_training);
                            }
                        }

                        if (!$do_not_send_notification_to_trainees)
                        {
                            $trainer = $presentiel->trainer;
                            $training_location_name = $presentiel->training_location->name ?? '';
                            foreach ($trainees as $trainee)
                            {
                                $data_mail = [
                                    'training_name' => $training->name,
                                    'trainer_name' => $trainer->fname . ' ' . $trainer->lname,
                                    'start_date' => $presentiel->start_date,
                                    'end_date' => $presentiel->end_date,
                                    'time_start' => $presentiel->time_start,
                                    'time_stop' => $presentiel->time_stop,
                                    'training_location_name' => $training_location_name,
                                ];
                                TrainingEmailPresentielJob::dispatch($trainee, $data_mail);
                            }
                        }
                    }
                }
            }

            return redirect()->route('presentiel.list', $locale)->with('success', __('message.successfully_registered'));
        }
    }

    /**
     * store_trainee
     */
    public function store_trainee(Request $request, $locale)
    {
        $trainee_id = $request->input('trainee_id') ?? [];
        $presentiel_id = $request->input('presentiel_id');
        $skip_notification = $request->input('skip_notification') ?? 0;
        $presentiel = Presentiel::find($presentiel_id);

        if ($presentiel)
        {
            $this->check_company($presentiel);

            // Valider que trainee_id est un tableau
            if (!is_array($trainee_id)) {
                $trainee_id = [];
            }

            // Validation côté serveur : ne pas dépasser le nombre maximum de participants
            $max_attendancy = $presentiel->training->max_attendancy ?? 0;
            if ($max_attendancy > 0 && count($trainee_id) > $max_attendancy) {
                return redirect()->route('presentiel.view', [$locale, $presentiel_id])
                    ->with('error', __('app.max_attendancy_exceeded', ['max' => $max_attendancy, 'current' => count($trainee_id)]));
            }

            $presentiel->trainees = serialize($trainee_id);
            $presentiel->save();
            
            foreach ($presentiel->assigned_training as $assign_training)
            {
                $user_id = $assign_training->user_id;
                if (!in_array($user_id, $trainee_id))
                {
                    $activities = Activity::where('assigned_training_id', $assign_training->id)->get();
                    foreach ($activities as $activity)
                    {
                        $activity->delete();
                    }
                    if ($assign_training->user_form && $assign_training->user_form->id) {
                        $assign_training->user_form->delete();
                    }
                    $assign_training->delete();
                }
                else
                {
                    $key = array_search($user_id, $trainee_id);
                    unset($trainee_id[$key]);
                }
            }

            $assigned_trainings = $this->create_assigned_training($presentiel, $trainee_id, true);
            // $user_trainings = $this->create_user_training($presentiel, $trainee_id);
            $activities_presentiel = $presentiel->activities_presentiel;
            foreach ($activities_presentiel as $activity_presentiel)
            {
                foreach ($assigned_trainings as $assigned_training)
                {
                    $this->create_activity($activity_presentiel, $assigned_training);
                }
            }

            if (!$skip_notification)
            {
                $training = $presentiel->training;
                $trainer = $presentiel->trainer;
                $training_location_name = $presentiel->training_location->name ?? '';
                foreach ($trainee_id as $trainee)
                {
                    $data = [
                        'training_name' => $training->name,
                        'trainer_name' => $trainer->fname . ' ' . $trainer->lname,
                        'start_date' => $presentiel->start_date,
                        'end_date' => $presentiel->end_date,
                        'time_start' => $presentiel->time_start,
                        'time_stop' => $presentiel->time_stop,
                        'training_location_name' => $training_location_name,
                    ];
                    TrainingEmailPresentielJob::dispatch($trainee, $data);
                }
            }
        }
        else
        {
            $this->not_found();
        }

        return redirect()->route('presentiel.view', [$locale, $presentiel_id])->with('success', __('message.successfully_registered'));
    }

    /**
     * create_assigned_training
     */
    public function create_assigned_training($presentiel, $trainees, $add_user_training = false)
    {
        $assigned_trainings = [];

        $form = Form::where('training_id', $presentiel->training_id)->where('presentiel', 1)->first();
        
        foreach ($trainees as $trainee_id)
        {
            $assigned_training = new AssignedTraining();
            $assigned_training->platform_id = $presentiel->training->platform_id;
            $assigned_training->category_id = $presentiel->training->category_id;
            $assigned_training->training_id = $presentiel->training_id;
            $assigned_training->user_id = $trainee_id;
            $assigned_training->trainer_id = $presentiel->trainer_id;
            $assigned_training->start_date = $presentiel->start_date;
            $assigned_training->comments = '';
            $assigned_training->status = 'In Progress';
            $assigned_training->training_passed = 0;
            $assigned_training->presentiel_id = $presentiel->id;
            $assigned_training->company_id = $presentiel->company_id;
            $assigned_training->save();

            if ($form)
            {
                $data_user_form = array(
                    'user_id' => $assigned_training->user_id,
                    'form_id' => $form->id,
                    'category_id' => $assigned_training->training->category_id,
                    'assigned_training_id' => $assigned_training->id
                );
                $user_form = UserForm::create($data_user_form);
                $assigned_training->user_form_id = $user_form->id;
                $assigned_training->save();
            }

            if ($add_user_training)
            {
                $user_training = new UserTraining();
                $user_training->platform_id = $presentiel->training->platform_id;
                $user_training->name = $presentiel->training->name;
                $user_training->fname = User::find($trainee_id)->fname;
                $user_training->lname = User::find($trainee_id)->lname;
                $user_training->category_id = $presentiel->training->category_id;
                $user_training->training_id = $presentiel->training->id;
                $user_training->presentiel_id = $presentiel->id;
                $user_training->user_id = $trainee_id;           
                $user_training->attestation = 0;
                $user_training->certification = 0;
                $user_training->company_id = $presentiel->company_id;
                $user_training->assigned_date = $presentiel->start_date;
                $user_training->activate_on = $presentiel->start_date;
                $user_training->due_date = $presentiel->end_date;
                $user_training->active = 1;
                $user_training->save();

                $refresh = $presentiel->training->refresh;
                $refresh_date = $refresh ? date('Y-m-d', strtotime("+$refresh year")) : null;
                $completed_assigned_trainings = AssignedTraining::where('user_id', $user_training->user_id)
                    ->where('training_id', $presentiel->training_id)
                    ->where('user_training_id', '!=', $user_training->id)
                    ->get();
                $completed_user_trainings = [];
                foreach ($completed_assigned_trainings as $completed_assigned_training)
                {
                    $completed_user_training = $completed_assigned_training->user_training;
                    if ($completed_user_training->exists())
                    {
                        if ($completed_user_training->category_id)
                        {
                            $completed_user_training->expired = 0;
                            $completed_user_training->save();
                            $completed_user_trainings[] = $completed_user_training;
                        }
                    }
                }
                if (count($completed_user_trainings))
                {
                    $user_training->reassigned = 1;
                    $user_training->save();
                }
                
                $assigned_training->user_training_id = $user_training->id;

                $assigned_training->save();
            }

            $assigned_trainings[$trainee_id] = $assigned_training;
        }

        return $assigned_trainings;
    }

    /**
     * create_user_training
     */
    public function create_user_training($presentiel, $trainees)
    {
        $user_trainings = [];

        foreach ($trainees as $trainee_id)
        {
            $user = User::find($trainee_id);
            if (!$user) continue;

            $user_training = new UserTraining();
            $user_training->platform_id = $presentiel->training->platform_id;
            $user_training->name = $presentiel->training->name;
            $user_training->fname = $user->fname;
            $user_training->lname = $user->lname;
            $user_training->category_id = $presentiel->training->category_id;
            $user_training->training_id = $presentiel->training->id; // ✅ ID de la formation originale (table training)
            $user_training->presentiel_id = $presentiel->id;         // ✅ ID de la session présentielle (table presentiel)
            $user_training->user_id = $trainee_id;
            $user_training->attestation = 0;
            $user_training->certification = 0;
            $user_training->company_id = $presentiel->company_id;
            $user_training->assigned_date = $presentiel->start_date;
            $user_training->activate_on = $presentiel->start_date;
            $user_training->due_date = $presentiel->end_date;
            $user_training->active = 1;

            $user_training->save();

            $user_trainings[$trainee_id] = $user_training;
        }



        return $user_trainings;
    }

    /**
     * create_activities_presentiel
     */
    public function create_activities_presentiel($presentiel)
    {
        $training = $presentiel->training;
        $types = [];
        if ($training->requires_theory)
        {
            $types ["Theory"] = $training->duration_th;
        }
        if ($training->requires_practice)
        {
            $types ["Practice"] = $training->duration_pr;
        }

        $activities_presentiel = [];
        foreach ($types as $type => $duration)
        {
            $activity_presentiel = new ActivityPresentiel();
            $activity_presentiel->presentiel_id = $presentiel->id;
            $activity_presentiel->name = $training->name;
            $activity_presentiel->date =$presentiel->start_date;
            $activity_presentiel->type = $type;
            $activity_presentiel->completed = 0;
            $activity_presentiel->trainer_id = $presentiel->trainer_id;
            $activity_presentiel->duration = $duration;
            $activity_presentiel->status = "Not Completed";
            $activity_presentiel->notes = null;
            $activity_presentiel->save();

            $activities_presentiel[$type] = $activity_presentiel;
        }

        return $activities_presentiel;
    }

    /**
     * create_activity
     */
    public function create_activity($activity_presentiel, $assigned_training)
    {
        $activity = new Activity();
        $activity->assigned_training_id = $assigned_training->id;
        $activity->date = $activity_presentiel->date;
        $activity->type = $activity_presentiel->type;
        $activity->completed = $activity_presentiel->completed;
        $activity->trainer_id = $activity_presentiel->trainer_id;
        $activity->duration = $activity_presentiel->duration * 60; // #conversion-time-v2 (to second)
        $activity->status = $activity_presentiel->status;
        $activity->notes = $activity_presentiel->notes;
        $activity->activity_presentiel_id = $activity_presentiel->id;
        $activity->save();
    }

    /**
     * store_document
     */
    public function store_document(Request $request, $locale)
    {
        $presentiel_id = $request->input('presentiel_id');
        $presentiel = Presentiel::find($presentiel_id);

        if ($presentiel)
        {
            $this->check_company($presentiel);

            if ($request->hasFile('documents'))
            {
                $request->validate([
                    'documents.*' => 'file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt',
                ]);

                $file_paths = $this->store_files($request->file('documents'), 'documents');

                $data = [];
                $documents = unserialize($presentiel->documents);
                foreach ($file_paths as $key => $val)
                {
                    $documents[$key] = $val;
                }
                $data['documents'] = serialize($documents);

                $presentiel->update($data);
            }
        }
        else
        {
            $this->not_found();
        }

        return redirect()->route('presentiel.view', [$locale, $presentiel_id])->with('success', __('message.successfully_registered'));
    }

    /**
     * complete
     */
    public function complete(Request $request, $locale)
    {
        $presentiel_id = $request->id;
        $presentiel = Presentiel::find($presentiel_id);

        if ($presentiel)
        {
            $this->check_company($presentiel);

            // Récupérer la date et le formateur depuis le formulaire
            $attestation_date = $request->input('attestation_date', date('Y-m-d'));
            $trainer_id = $request->input('trainer_id', $presentiel->trainer_id);

            $presentiel->completed = 1;
            $presentiel->save();

            foreach ($presentiel->activities_presentiel as $activity_presentiel)
            {
                $activity_presentiel->completed = 1;
                $activity_presentiel->status = 'Completed';
                $activity_presentiel->save();

                foreach ($activity_presentiel->activities as $activity)
                {
                    // Ne ré-attester que les activités non complétées
                    if (!$activity->completed)
                    {
                        $activity->status = 'Completed';
                        $activity->completed = 1;
                        $activity->save();
                        
                        AssignedTrainingController::complete($activity->assigned_training_id);
                    }
                }
            }

            foreach ($presentiel->assigned_training as $assigned_training)
            {
                // Ne ré-attester que les participants non encore complétés
                if ($assigned_training->completed)
                {
                    continue;
                }

                $user_training = $assigned_training->user_training;
                $user_id = $assigned_training->user_id;
                $date = $attestation_date;
                AppController::save_training($user_training, $assigned_training, $trainer_id, $date);
                if ($user_training->reassigned)
                {
                    TrackRecordController::reassign($user_training, $presentiel->training_id);
                }
            }
        }
        else
        {
            $this->not_found();
        }
        
        return redirect()->back()->with('success', __('message.successfully_registered'));
    }

    /**
     * destroy
     */
    public function destroy(Request $request, $locale)
    {
        $id = $request->id;
        $presentiel = Presentiel::find($id);

        if ($presentiel)
        {
            $this->check_company($presentiel);
            foreach ($presentiel->activities_presentiel as $activity_presentiel)
            {
                foreach ($activity_presentiel->activities as $activity)
                {
                    $activity->delete();
                }
                $activity_presentiel->delete();
            }
            foreach ($presentiel->assigned_training as $assigned_training)
            {
                $user_training = $assigned_training->user_training;
                $user_training->delete();
                $assigned_training->delete();
            }
            foreach ($presentiel->training_costs as $training_cost)
            {
                $training_cost->delete();
            }
            $presentiel->delete();

            return redirect()->route('presentiel.list', [$locale])->with('success', __('message.successfully_deleted'));
        }
        else
        {
            return redirect()->route('presentiel.list', [$locale])->with('error', __('message.error_deleting'));
        }
    }

    /**
     * destroy_trainee
     */
    public function destroy_trainee(Request $request, $locale)
    {
        $id = $request->id;
        $presentiel_id = $request->presentiel_id;
        $cancel = $request->cancel ?? 0;
        $presentiel = Presentiel::find($presentiel_id);

        if ($presentiel)
        {
            $this->check_company($presentiel);

            if ($id)
            {
                $assigned_training = AssignedTraining::find($id);
                $assigned_trainings[] = $assigned_training;
            }
            else 
            {
                $assigned_trainings = $presentiel->assigned_training;
            }

            foreach ($assigned_trainings as $assigned_training)
            {
                if ($assigned_training)
                {
                    $this->check_company($assigned_training);

                    $user = $assigned_training->user;
                    if($cancel)
                    {
                        $recipients = array_filter([$user->email, $user->email2]);
                        $recipients = array_unique($recipients);
                        if (!empty($recipients)) {
                            $training = $assigned_training->training;
                            $data = ['training_name' => $training->name];
                            Mail::to($recipients)->send(new CancelPresentielTrainingEmail($user, $data));
                        }
                    }

                    Activity::where('assigned_training_id', $assigned_training->id)->delete();
                    $assigned_training->user_form->delete();
                    UserTrainingController::destroy_related($assigned_training->user_training, $assigned_training);
                }
            }

            if ($id)
            {
                return redirect()->route('presentiel.view', [$locale, $presentiel_id])->with('success', __('message.successfully_deleted'));
            }
            else 
            {
                foreach ($presentiel->activities_presentiel as $activity_presentiel)
                {
                    foreach ($activity_presentiel->activities as $activity)
                    {
                        $activity->delete();
                    }
                    $activity_presentiel->delete();
                }
                foreach ($presentiel->assigned_training as $assigned_training)
                {
                    $user_training = $assigned_training->user_training;
                    $user_training->delete();
                    $assigned_training->delete();
                }
                foreach ($presentiel->training_costs as $training_cost)
                {
                    $training_cost->delete();
                }
                $presentiel->delete();

                return redirect()->route('presentiel.list', [$locale])->with('success', __('message.successfully_deleted'));
            }
        }
        return redirect()->route('presentiel.view', [$locale, $presentiel_id])->with('error', __('message.error_deleting'));
    }

    /**
     * destroy_user_form
     */
    public function destroy_user_form(Request $request, $locale)
    {
        $id = $request->id;
        $presentiel_id = $request->presentiel_id;
        $presentiel = Presentiel::find($presentiel_id);

        if ($presentiel)
        {
            $this->check_company($presentiel);

            $user_form = UserForm::find($id);
            if ($user_form)
            {
                $assigned_training = $user_form->assigned_training;
                $assigned_training->user_form_id = 0;
                $assigned_training->save();

                $user_form->delete();

                return redirect()->route('presentiel.view', [$locale, $presentiel_id])->with('success', __('message.successfully_deleted'));
            }
        }
        return redirect()->route('presentiel.view', [$locale, $presentiel_id])->with('error', __('message.error_deleting'));
    }

    /**
     * delete_file
     */
    public function delete_file(Request $request, $locale, $filename)
    {
        $presentiel_id = $request->id;
        $presentiel = Presentiel::find($presentiel_id);

        if ($presentiel)
        {
            $this->check_company($presentiel);

            $documents = $this->unserialize($presentiel->documents);

            if (array_key_exists($filename, $documents))
            {
                if (Storage::exists($documents[$filename]))
                {
                    Storage::delete($documents[$filename]);
                }
                unset($documents[$filename]);
                $presentiel->update(["documents" => serialize($documents)]);

                return redirect()->route('presentiel.view', [$locale, $presentiel_id])->with('success', __('message.successfully_deleted'));
            }
            return redirect()->route('presentiel.view', [$locale, $presentiel_id])->with('warning', __('message.not_found'));
        }
        else
        {
            return redirect()->route('presentiel.list', $locale)->with('error', __('message.error_deleting'));
        }
    }

    /**
     * update_cost
     */
    public static function update_cost($presentiel)
    {
        $cost = 0;
        foreach ($presentiel->training_costs as $training_cost)
        {
            $cost += $training_cost->cost;
        }

        $presentiel->cost = $cost;
        $presentiel->save();

        return $cost;
    }

    /**
     * export_costs
     */
    public function export_costs(Request $request, $locale)
    {
        $format = $request->input('format');
        
        $is_archive = $request->is_archive ?? 0;
        $this->request_data = Session::get('request_data_csv', []);
        $training_costs = $this->get_qb('cost', $is_archive)->distinct('training_costs.id')->get();

        $mapping = $this->get_mapping_costs($request);
        $mapping_keys = $mapping['keys'];
        $mapping_vals = $mapping['vals'];

        $data = [];
        $data['head'] = $mapping_keys;

        foreach ($training_costs as $num => $training_cost)
        {
            $presentiel = $training_cost->presentiel;
            foreach ($mapping_vals as $i => $val)
            {
                $str = '$val = ' . $val . ';';
                eval($str);
                $data[$training_cost->id][$i] = $val;
            }
        }

        $filename = "export_presentiel_cost_" . date('Ymd_His') . "." . $format;

        if ($format != 'pdf')
        {
            $handle = fopen($filename, 'w+');
        }

        if ($format == 'csv')
        {
            foreach ($data as $row)
            {
                fputcsv($handle, $row);
            }
        }
        if ($format == 'html' || $format == 'pdf')
        {
            $html = '
                <!DOCTYPE html>
                <html lang="'.$locale.'">
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <meta name="description" content="' . __('app.export_presentiel_cost') . '" />
                    <meta name="company" content="Paelo" />
                    <meta name="lastModifiedBy" content="Paelo" />
                    <meta name="created" content="' . date('Y-m-d H:i:s') . '" />
                    <meta name="modified" content="' . date('Y-m-d H:i:s') . '" />
                    <title>' . __('app.export_presentiel_cost') . '</title>
                    <style>th{background-color:#E5E5E5;}' . ($format == 'pdf' ? 'body {font-size: 5px;}' : '') . '</style>
                </head>
                <body>
            ';
            $html .= "<table border='1' cellspacing='0' width='100%'>";
            $html .= "<thead><tr>";
            foreach ($mapping_keys as $key)
            {
                $html .= "<th>" . htmlspecialchars($key) . "</th>";
            }
            $html .= "</tr></thead>";
            $html .= "<tbody>";
            foreach ($data as $k => $row)
            {
                if (in_array($k, array('head')))
                {
                    continue;
                }
                $html .= "<tr>";
                foreach ($row as $cell)
                {
                    $html .= "<td>" . htmlspecialchars($cell) . "</td>";
                }
                $html .= "</tr>";
            }
            $html .= "</tbody>";
            $html .= "</table>";
            $html .= "</body></html>";
            if ($format == 'html')
            {
                fwrite($handle, $html);
            }
        }
        if ($format == 'txt')
        {
            foreach ($data as $row) 
            {
                fputcsv($handle, $row, "\t");
            }
        }
        if ($format == 'pdf')
        {
            $pdf = Pdf::loadHTML($html);
            $pdf->setPaper('A4', 'landscape');
            return $pdf->download($filename);
        }
        if ($format == 'xls')
        {
            foreach ($data as $row) 
            {
                fputcsv($handle, $row, "\t");
            }
        }
        if ($format == 'xlsx')
        {
            foreach ($data as $row) 
            {
                fputcsv($handle, $row, "\t");
            }
        }

        if ($format != 'pdf')
        {
            fclose($handle);
        }

        return Response::download($filename)->deleteFileAfterSend();
    }

    /**
     * export_trainings
     */
    public function export_trainings(Request $request, $locale)
    {
        $format = $request->input('format');
        
        $is_archive = $request->is_archive ?? 0;
        $this->request_data = Session::get('request_data_csv', []);
        $presentiels = $this->get_qb('training', $is_archive)->distinct('presentiel.id')->get();

        $mapping = $this->get_mapping_trainings($request);
        $mapping_keys = $mapping['keys'];
        $mapping_vals = $mapping['vals'];

        $data = [];
        $data['head'] = $mapping_keys;

        foreach ($presentiels as $num => $presentiel)
        {
            foreach ($mapping_vals as $i => $val)
            {
                $str = '$val = ' . $val . ';';
                eval($str);
                $data[$presentiel->id][$i] = $val;
            }
        }

        $filename = "export_presentiel_" . date('Ymd_His') . "." . $format;

        if ($format != 'pdf')
        {
            $handle = fopen($filename, 'w+');
        }

        if ($format == 'csv')
        {
            foreach ($data as $row) 
            {
                fputcsv($handle, $row);
            }
        }
        if ($format == 'html' || $format == 'pdf')
        {
            $html = '
                <!DOCTYPE html>
                <html lang="'.$locale.'">
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <meta name="description" content="' . __('app.export_presentiel') . '" />
                    <meta name="company" content="Paelo" />
                    <meta name="lastModifiedBy" content="Paelo" />
                    <meta name="created" content="' . date('Y-m-d H:i:s') . '" />
                    <meta name="modified" content="' . date('Y-m-d H:i:s') . '" />
                    <title>' . __('app.export_presentiel') . '</title>
                    <style>th{background-color:#E5E5E5;}' . ($format == 'pdf' ? 'body {font-size: 5px;}' : '') . '</style>
                </head>
                <body>
            ';
            $html .= "<table border='1' cellspacing='0' width='100%'>";
            $html .= "<thead><tr>";
            foreach ($mapping_keys as $key)
            {
                $html .= "<th>" . htmlspecialchars($key) . "</th>";
            }
            $html .= "</tr></thead>";
            $html .= "<tbody>";
            foreach ($data as $k => $row) 
            {
                if (in_array($k, array('head')))
                {
                    continue;
                }
                $html .= "<tr>";
                foreach ($row as $cell) 
                {
                    $html .= "<td>" . htmlspecialchars($cell) . "</td>";
                }
                $html .= "</tr>";
            }
            $html .= "</tbody>";
            $html .= "</table>";
            $html .= "</body></html>";
            if ($format == 'html')
            {
                fwrite($handle, $html);
            }
        }
        if ($format == 'txt')
        {
            foreach ($data as $row) 
            {
                fputcsv($handle, $row, "\t");
            }
        }
        if ($format == 'pdf')
        {
            $pdf = Pdf::loadHTML($html);
            $pdf->setPaper('A4', 'landscape');
            return $pdf->download($filename);
        }
        if ($format == 'xls')
        {
            foreach ($data as $row) 
            {
                fputcsv($handle, $row, "\t");
            }
        }
        if ($format == 'xlsx')
        {
            foreach ($data as $row) 
            {
                fputcsv($handle, $row, "\t");
            }
        }

        if ($format != 'pdf')
        {
            fclose($handle);
        }

        return Response::download($filename)->deleteFileAfterSend();
    }

    /**
     * get_qb
     */
    public function get_qb($export='training', $is_archive=0)
    {
        if ($export == 'cost')
        {
            $presentiel_qb = TrainingCost:: select('training_costs.*');
            $presentiel_qb = $presentiel_qb->leftJoin('presentiel', 'presentiel.id', '=', 'training_costs.presentiel_id');
        }
        else
        {
            $presentiel_qb = Presentiel::select('presentiel.*');
        }
        $presentiel_qb = $presentiel_qb->leftJoin('training', 'training.id', '=', 'presentiel.training_id');
        $presentiel_qb = $presentiel_qb->where('presentiel.completed', $is_archive);
        $presentiel_qb = $presentiel_qb->where('presentiel.company_id', $this->company->id);

        $presentiel_qb = $this->set_qb('prefix', 'training.prefix', 'like', $presentiel_qb);
        $presentiel_qb = $this->set_qb('name', 'training.name', 'like', $presentiel_qb);
        $presentiel_qb = $this->set_qb('start_date', 'presentiel.start_date', 'between', $presentiel_qb);
        $presentiel_qb = $this->set_qb('end_date', 'presentiel.end_date', 'between', $presentiel_qb);
        $presentiel_qb = $this->set_qb('training_location_id', 'presentiel.training_location_id', '=', $presentiel_qb);
        $presentiel_qb = $this->set_qb('trainer_id', 'presentiel.trainer_id', '=', $presentiel_qb);
        $presentiel_qb = $this->set_qb('followup', 'presentiel.followup', '=', $presentiel_qb);

        $presentiel_qb = $presentiel_qb->orderBy('presentiel.start_date', 'desc');

        return $presentiel_qb;
    }

    /**
     * get_mapping_costs
     */
    private function get_mapping_costs($request)
    {
        $alls = [
            '#' => '$num + 1',
            'ID' => '$training_cost->id',
            'app.cost' => '$training_cost->cost',
            'app.training_cost' => '$training_cost->cost_type->name',
            'app.date' => '$training_cost->date',
            'app.prefix' => '$presentiel->training->prefix',
            'app.training' => '$presentiel->training->name',
            'app.assignment_date' => '$presentiel->start_date',
            'app.due_date' => '$presentiel->end_date',
            'app.start_time' => '$presentiel->time_start',
            'app.stop_time' => '$presentiel->time_stop',
            'app.trainer' => '$presentiel->trainer->lname . " " . $presentiel->trainer->fname',
            'app.trainees' => 'count($this->unserialize($presentiel->trainees))',
            'app.activities_duration_hours' => '$presentiel->duration',
            'app.activities_duration_minutes' => '0',
            'app.notes' => '$training_cost->notes'
        ];
        $request_data = $request->all();
        $format = $request_data['format'] ?? '';
        unset($request_data['_token']);
        unset($request_data['format']);
        $alls_new = [];
        if (count($request_data) && $format)
        {
            foreach ($alls as $key => $val)
            {
                if (in_array($key, $request_data))
                {
                    $alls_new[$key] = $val;
                }
            }
            $alls = $alls_new;
        }
        
        $keys = [];
        $vals = [];
        $maps = [];
        foreach ($alls as $key => $val)
        {
            $keys[] = __($key);
            $vals[] = $val;
            $maps[$key] = __($key);
        }
        return [
            'alls' => $alls,
            'keys' => $keys,
            'vals' => $vals,
            'maps' => $maps
        ];
    }
    
    /**
     * get_mapping_trainings
     */
    private function get_mapping_trainings($request)
    {
        $alls = [
            '#' => '$num + 1',
            'ID' => '$presentiel->id',
            'app.prefix' => '$presentiel->training->prefix',
            'app.training' => '$presentiel->training->name',
            'app.assignment_date' => '$presentiel->start_date',
            'app.due_date' => '$presentiel->end_date',
            'app.start_time' => '$presentiel->time_start',
            'app.stop_time' => '$presentiel->time_stop',
            'app.training_location' => '$presentiel->training_location->name',
            'app.trainer' => '$presentiel->trainer->lname . " " . $presentiel->trainer->fname',
            'app.trainees' => 'count($this->unserialize($presentiel->trainees))',
            'app.activities_duration_hours' => '$presentiel->duration',
            'app.activities_duration_minutes' => '0',
            'app.completed_follow_up_actions' => '$presentiel->followup',
            'app.total_cost' => '$presentiel->cost',
            'app.comments_notes' => '$presentiel->comments'
        ];
        $request_data = $request->all();
        $format = $request_data['format'] ?? '';
        unset($request_data['_token']);
        unset($request_data['format']);
        $alls_new = [];
        if (count($request_data) && $format)
        {
            foreach ($alls as $key => $val)
            {
                if (in_array($key, $request_data))
                {
                    $alls_new[$key] = $val;
                }
            }
            $alls = $alls_new;
        }
        
        $keys = [];
        $vals = [];
        $maps = [];
        foreach ($alls as $key => $val)
        {
            $keys[] = __($key);
            $vals[] = $val;
            $maps[$key] = __($key);
        }
        return [
            'alls' => $alls,
            'keys' => $keys,
            'vals' => $vals,
            'maps' => $maps
        ];
    }
}
