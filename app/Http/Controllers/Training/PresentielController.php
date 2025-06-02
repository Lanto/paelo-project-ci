<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\AppController;
use App\Http\Controllers\Controller;
use App\Jobs\TrainingEmailJob;
use App\Models\Activity;
use App\Models\ActivityPresentiel;
use App\Models\AssignedTraining;
use App\Models\Form;
use App\Models\Location;
use App\Models\Presentiel;
use App\Models\Trainer;
use App\Models\Training;
use App\Models\TrainingLocation;
use App\Models\User;
use App\Models\UserForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class PresentielController extends Controller
{
    /**
     * index
     */
    public function index(Request $request)
    {
        $data = array();

        $is_archive = $request->is_archive ?? 0;
        $qb_presentiels = Presentiel::where('company_id', $this->company->id);
        $qb_presentiels = $qb_presentiels->where('completed', $is_archive);
        $presentiels = $qb_presentiels->get();

        $data['presentiels'] = [];
        foreach ($presentiels as $i => $presentiel)
        {
            $trainees = $this->unserialize($presentiel->trainees);
            $trainees = User::whereIn('id', $trainees)->get();
            $presentiel->trainees = $trainees;
            $data['presentiels'][$i] = $presentiel;
        }

        $data['is_archive'] = $is_archive;

        return view('training.presentiel.index', $data);
    }

    /**
     * create
     */
    public function create(Request $request, $locale)
    {
        $data = array();

        $data['trainings'] = Training::select('id', 'name', 'prefix')
                                    ->where('company_id', $this->company->id)
                                    ->where('active', 1)
                                    ->where('disable', 0)
                                    ->where('platform_id', 2)
                                    ->get();
        $data['trainers'] = Trainer::where('company_id', $this->company->id)->get();
        $data['training_locations'] = TrainingLocation::where('company_id', 0)->get();
        $data['trainees'] = DB::table('users')
                            // ->leftJoin('users_roles', 'users_roles.user_id', 'users.id')
                            // ->whereIn('users_roles.role_id', [4])
                            ->where('users.status', '=', 1)
                            ->where('users.company_id', $this->company->id)
                            ->select(['users.id', 'users.fname', 'users.lname', 'users.ref'])
                            ->orderBy('users.fname', 'asc')
                            ->orderBy('users.lname', 'asc')
                            ->orderBy('users.id', 'asc')
                            ->get();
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
        Session::put('downloads', $documents);
        $trainees = $this->unserialize($presentiel->trainees);
        $presentiel->trainees = User::whereIn('id', $trainees)->get();

        $data['trainers'] = Trainer::where('company_id', $this->company->id)->get();
        $data['training_locations'] = TrainingLocation::where('company_id', 0)->get();

        $data['presentiel'] = $presentiel;
        $data['activities_presentiel'] = [];
        $data['assigned_training'] = [];
        foreach ($presentiel->activities_presentiel as $i => $activity_presentiel)
        {
            $activity_presentiel->duration = $this->minute_to_time($activity_presentiel->duration);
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

        $data['trainers'] = Trainer::where('company_id', $this->company->id)->get();
        $data['training_locations'] = TrainingLocation::where('company_id', 0)->get();
        $data['trainees'] = DB::table('users')
                            ->leftJoin('users_roles', 'users_roles.user_id', 'users.id')
                            ->whereIn('users_roles.role_id', [4])
                            ->where('users.status', '=', 1)
                            ->where('users.company_id', $this->company->id)
                            ->select(['users.id', 'users.fname', 'users.lname', 'users.ref'])
                            ->orderBy('users.fname', 'asc')
                            ->orderBy('users.lname', 'asc')
                            ->orderBy('users.id', 'asc')
                            ->get();
        $data['selected_trainees'] = [];
        foreach ($data['assigned_training'] as $assign_training)
        {
            $data['selected_trainees'][$assign_training->user_id] = $assign_training->user_id;
        }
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
        $skipNotification = isset($request->do_not_send_notification_to_trainees) && $request->do_not_send_notification_to_trainees === 1 ? true : false;
        $trainer = Trainer::find($request->input('trainer_id'))->select('fname', 'lname')->first();
        $location = Location::find($request->input('training_location_id'))->name;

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
                'end_date' => 'required',
            ];
            $request->validate($validation);

            $data = $request->all();
            unset($data['_token']);
            unset($data['id']);

            if (!$presentiel)
            {
                $data['company_id'] = $this->company->id;
            }
            unset($data['do_not_send_notification_to_trainees']);
            unset($data['do_not_send_notification_to_trainer']);
            $trainees = $data['trainees'] ?? [];
            if ($trainees)
            {
                $data['trainees'] = serialize($trainees);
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
                $training = Training::find($training_id);
                $data['is_grantable'] = $data['is_grantable'] ?? 0;
                $data['cost_redistribution'] = $data['cost_redistribution'] ?? 0;
                $data['reccuring_calendar'] = $data['reccuring_calendar'] ?? 0;
                $dont_show_to_calendar = $data['show_to_calendar'] ?? 0;
                $data['show_to_calendar'] = !$dont_show_to_calendar;
                $data['duration'] = $training->duration_th + $training->duration_pr;

                $do_not_send_notification_to_trainees = $data['do_not_send_notification_to_trainees'] ?? 0;
                if ($do_not_send_notification_to_trainees)
                {

                }

                $do_not_send_notification_to_trainer = $data['do_not_send_notification_to_trainer'] ?? 0;
                if ($do_not_send_notification_to_trainer)
                {

                }

                $data = $this->get_not_null($data);
                $presentiel = Presentiel::create($data);
                if ($presentiel)
                {
                    $assigned_trainings = $this->create_assigned_training($presentiel, $trainees);
                    $activities_presentiel = $this->create_activities_presentiel($presentiel);

                    foreach ($activities_presentiel as $activity_presentiel)
                    {
                        foreach ($assigned_trainings as $assigned_training)
                        {
                            $this->create_activity($activity_presentiel, $assigned_training);
                        }
                    }

                    if ($presentiel->show_to_calendar)
                    {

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
        $trainee_id = $request->input('trainee_id');
        $presentiel_id = $request->input('presentiel_id');
        $presentiel = Presentiel::find($presentiel_id);

        if ($presentiel)
        {
            $this->check_company($presentiel);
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
                    $assign_training->user_form->delete();
                    $assign_training->delete();
                }
                else
                {
                    $key = array_search($user_id, $trainee_id);
                    unset($trainee_id[$key]);
                }
            }

            $assigned_trainings = $this->create_assigned_training($presentiel, $trainee_id);
            $activities_presentiel = $presentiel->activities_presentiel;
            foreach ($activities_presentiel as $activity_presentiel)
            {
                foreach ($assigned_trainings as $assigned_training)
                {
                    $this->create_activity($activity_presentiel, $assigned_training);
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
    protected function create_assigned_training($presentiel, $trainees)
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

            $assigned_trainings[$trainee_id] = $assigned_training;
        }

        return $assigned_trainings;
    }

    /**
     * create_activities_presentiel
     */
    protected function create_activities_presentiel($presentiel)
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
    protected function create_activity($activity_presentiel, $assigned_training)
    {
        $activity = new Activity();
        $activity->assigned_training_id = $assigned_training->id;
        $activity->date = $activity_presentiel->date;
        $activity->type = $activity_presentiel->type;
        $activity->completed = $activity_presentiel->completed;
        $activity->trainer_id = $activity_presentiel->trainer_id;
        $activity->duration = $activity_presentiel->duration;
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

            $presentiel->completed = 1;
            $presentiel->save();

            foreach ($presentiel->activities_presentiel as $activity_presentiel)
            {
                $activity_presentiel->completed = 1;
                $activity_presentiel->status = 'Completed';
                $activity_presentiel->save();
            }

            foreach ($presentiel->assigned_training as $assigned_training)
            {
                AppController::save_training(false, $assigned_training, false, false);
            }
        }
        else
        {
            $this->not_found();
        }

        return redirect()->route('presentiel.list', [$locale])->with('success', __('message.successfully_registered'));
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
        $presentiel = Presentiel::find($presentiel_id);

        if ($presentiel)
        {
            $this->check_company($presentiel);

            $assigned_training = AssignedTraining::find($id);
            if ($assigned_training)
            {
                $this->check_company($assigned_training);

                Activity::where('assigned_training_id', $assigned_training->id)->delete();
                $assigned_training->user_form->delete();
                UserTrainingController::destroy_related($assigned_training->user_training, $assigned_training);
                // $assigned_training->user_training->delete();
                // $assigned_training->delete();

                return redirect()->route('presentiel.view', [$locale, $presentiel_id])->with('success', __('message.successfully_deleted'));
            }
            /*
            $trainees = $this->unserialize($presentiel->trainees);
            if (in_array($id, $trainees))
            {
                $key = array_search($id, $trainees);
                unset($trainees[$key]);
                $presentiel->trainees = serialize($trainees);
                $presentiel->save();
                return redirect()->route('presentiel.view', [$locale, $presentiel_id])->with('success', __('message.successfully_deleted'));
            }
            */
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
}
