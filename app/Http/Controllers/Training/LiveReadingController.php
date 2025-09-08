<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\AppController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\User\TrackRecordController;
use App\Models\AssignedTraining;
use App\Models\LiveReading;
use App\Models\UserTraining;
use App\Models\Category;
use App\Models\Department;
use App\Models\Group;
use App\Models\Location;
use App\Models\Subdepartment;
use App\Models\TrackRecord;
use App\Models\Trainer;
use App\Models\Training;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LiveReadingController extends Controller
{
    /**
     
     
    public function index(Request $request)
    {
        $data = [];

        $request_data = request()->all();
        $category_id = $request_data['category_id'] ?? false;
        $training_id = $request_data['training_id'] ?? false;

        $category_ids = [1, 2];
        $categories = Category::whereIn('id', $category_ids)->get();
        $category_meet = new Category();
        $category_meet->id = 100;
        $category_meet->code = 'meeting_presentation';
        $categories[] = $category_meet;
        
        if ($category_id)
        {
            // $trainer = Trainer::where('company_id', $this->company->id)->where('user_id', $this->user->id)->first();
            $trainer_id = $this->user->id;
            $qb_trainings = Training::select('training.id', 'training.name', 'training.prefix')
                ->leftJoin('live_readings', 'live_readings.training_id', '=', 'training.id')
                ->where(function ($query) use ($trainer_id)
                {
                    $query->where(function ($query) use ($trainer_id)
                    {
                        $query->where('live_readings.trainer_id', '=', $trainer_id)
                            ->where('live_readings.completed', 1);
                    })
                    ->orWhere('live_readings.trainer_id', '!=', $trainer_id)
                    ->orWhereNull('live_readings.id');
                })
                ->where('training.company_id', $this->company->id)
                ->where('training.active', 1)
                ->whereNotIn('platform_id', [2])
                ->where('training.paid', 0)
                ->groupBy('training.id')
                ->groupBy('training.name')
                ->groupBy('training.prefix')
                ->orderBy('training.name')
                ->orderBy('training.prefix');
            switch ($category_id)
            {
                case 1:
                    $qb_trainings = $qb_trainings->where('category_id', 1);
                    $qb_trainings = $qb_trainings->whereIn('platform_id', [1, 2, 3, 4]);
                    break;
                case 2:
                    $qb_trainings = $qb_trainings->where('category_id', 2);
                    $qb_trainings = $qb_trainings->whereIn('platform_id', [1]);
                    break;
                case 100:
                    $qb_trainings = $qb_trainings->where('category_id', 1);
                    $qb_trainings = $qb_trainings->whereIn('platform_id', [5]);
                    break;
            }
            $trainings = $qb_trainings->get();
            $data['trainings'] = $trainings;
        }

        $search_trainings = Training::select('id', 'name', 'prefix')
                    ->where('company_id', $this->company->id)
                    ->where('active', 1)
                    // ->where('disable', 0)
                    ->whereIn('category_id', [1, 2])
                    ->get();
        $data['search_trainings'] = $search_trainings;
        /*
        $trainers = Trainer::where('company_id', $this->company->id)
                ->orWhereNull('company_id')
                ->get();
        
        $trainers = DB::table('users')
                    ->leftJoin('users_roles', 'users_roles.user_id', 'users.id')
                    ->whereIn('users_roles.role_id', [1, 2, 3, 5 , 6, 7])
                    ->where('users.status', '=', 1)
                    ->where('users.company_id', $this->company->id)
                    ->select(['users.id', 'users.fname', 'users.lname'])
                    ->orderBy('users.fname', 'asc')
                    ->orderBy('users.lname', 'asc')
                    ->orderBy('users.id', 'asc')
                    ->get();
        $data['trainers'] = $trainers;
        $data['completeds'] = ["1" => __('app.yes'), "0" => __('app.no')];

        $data['category_id'] = $category_id;
        $data['training_id'] = $training_id;

        $qb_live_reading = LiveReading::select('live_readings.*');
        $qb_live_reading = $qb_live_reading->leftJoin('training', 'training.id', '=', 'live_readings.training_id');
        $search = $request_data['search'] ?? [];
        if (count($search))
        {
            $category_id = $search['category_id'] ?? false;
            $training_id = $search['training_id'] ?? false;
            $trainer_id = $search['trainer_id'] ?? false;
            $date = $search['date'] ?? false;
            $completed = $search['completed'] ?? false;
            $completed = $completed == '-' ? false : $completed;
            $qb_live_reading = $category_id ? $qb_live_reading->where('training.category_id', $category_id) : $qb_live_reading;
            $qb_live_reading = $training_id ? $qb_live_reading->where('live_readings.training_id', $training_id) : $qb_live_reading;
            $qb_live_reading = $trainer_id ? $qb_live_reading->where('live_readings.trainer_id', $trainer_id) : $qb_live_reading;
            $qb_live_reading = $date ? $qb_live_reading->where('live_readings.date', $date) : $qb_live_reading;
            $qb_live_reading = $completed !== false ? $qb_live_reading->where('live_readings.completed', $completed) : $qb_live_reading;
        }
        $live_readings = $qb_live_reading->orderBy('id', 'desc')->paginate($this->setting->paginate);
        $track_records = [];
        foreach ($live_readings as $live_reading)
        {
            $track_records[$live_reading->id] = $this->get_last_track_record($live_reading->trainer_id, $live_reading->training_id, $live_reading->training->category_id);
        }

        $data['search'] = $search;
        $data['live_readings'] = $live_readings;
        $data['categories'] = $categories;
        $data['track_records'] = $track_records;
        
        return view('training.live-reading.index', $data);
    }
     */
    public function index(Request $request)
    {
        $data = [];

        $request_data = $request->all();
        $category_id = $request_data['category_id'] ?? false;
        $training_id = $request_data['training_id'] ?? false;

        $category_ids = [1, 2];
        $categories = Category::whereIn('id', $category_ids)->get();
        $category_meet = new Category();
        $category_meet->id = 100;
        $category_meet->code = 'meeting_presentation';
        $categories[] = $category_meet;

        if ($category_id) {
            $trainer_id = $this->user->id;
            $qb_trainings = Training::select('training.id', 'training.name', 'training.prefix')
                ->leftJoin('live_readings', 'live_readings.training_id', '=', 'training.id')
                ->where(function ($query) use ($trainer_id) {
                    $query->where(function ($query) use ($trainer_id) {
                        $query->where('live_readings.trainer_id', '=', $trainer_id)
                            ->where('live_readings.completed', 1);
                    })
                        ->orWhere('live_readings.trainer_id', '!=', $trainer_id)
                        ->orWhereNull('live_readings.id');
                })
                ->where('training.company_id', $this->company->id)
                ->where('training.active', 1)
                ->whereNotIn('platform_id', [2])
                ->where('training.paid', 0)
                ->groupBy('training.id', 'training.name', 'training.prefix')
                ->orderBy('training.name')
                ->orderBy('training.prefix');

            switch ($category_id) {
                case 1:
                    $qb_trainings = $qb_trainings->where('category_id', 1)
                        ->whereIn('platform_id', [1, 2, 3, 4]);
                    break;
                case 2:
                    $qb_trainings = $qb_trainings->where('category_id', 2)
                        ->whereIn('platform_id', [1]);
                    break;
                case 100:
                    $qb_trainings = $qb_trainings->where('category_id', 1)
                        ->whereIn('platform_id', [5]);
                    break;
            }

            $trainings = $qb_trainings->get();
            $data['trainings'] = $trainings;
        }

        $search_trainings = Training::select('id', 'name', 'prefix')
            ->where('company_id', $this->company->id)
            ->where('active', 1)
            ->whereIn('category_id', [1, 2])
            ->get();
        $data['search_trainings'] = $search_trainings;

        $trainers = DB::table('users')
            ->leftJoin('users_roles', 'users_roles.user_id', 'users.id')
            ->whereIn('users_roles.role_id', [1, 2, 3, 5, 6, 7])
            ->where('users.status', '=', 1)
            ->where('users.company_id', $this->company->id)
            ->select(['users.id', 'users.fname', 'users.lname'])
            ->orderBy('users.fname', 'asc')
            ->orderBy('users.lname', 'asc')
            ->get();
        $data['trainers'] = $trainers;
        $data['completeds'] = ["1" => __('app.yes'), "0" => __('app.no')];

        $data['category_id'] = $category_id;
        $data['training_id'] = $training_id;

        // 🔒 Filtrer l'historique (live_readings) par company_id
        $qb_live_reading = LiveReading::select('live_readings.*')
            ->leftJoin('training', 'training.id', '=', 'live_readings.training_id')
            ->where('training.company_id', $this->company->id); // ✅ FILTRE PAR COMPANY

        $search = $request_data['search'] ?? [];

        if (count($search)) {
            $category_id = $search['category_id'] ?? false;
            $training_id = $search['training_id'] ?? false;
            $trainer_id = $search['trainer_id'] ?? false;
            $date = $search['date'] ?? false;
            $completed = $search['completed'] ?? false;
            $completed = $completed == '-' ? false : $completed;

            $qb_live_reading = $category_id ? $qb_live_reading->where('training.category_id', $category_id) : $qb_live_reading;
            $qb_live_reading = $training_id ? $qb_live_reading->where('live_readings.training_id', $training_id) : $qb_live_reading;
            $qb_live_reading = $trainer_id ? $qb_live_reading->where('live_readings.trainer_id', $trainer_id) : $qb_live_reading;
            $qb_live_reading = $date ? $qb_live_reading->where('live_readings.date', $date) : $qb_live_reading;
            $qb_live_reading = $completed !== false ? $qb_live_reading->where('live_readings.completed', $completed) : $qb_live_reading;
        }

        $live_readings = $qb_live_reading->orderBy('id', 'desc')->paginate($this->setting->paginate);

        $track_records = [];
        foreach ($live_readings as $live_reading) {
            $track_records[$live_reading->id] = $this->get_last_track_record(
                $live_reading->trainer_id,
                $live_reading->training_id,
                $live_reading->training->category_id
            );
        }

        $data['search'] = $search;
        $data['live_readings'] = $live_readings;
        $data['categories'] = $categories;
        $data['track_records'] = $track_records;

        return view('training.live-reading.index', $data);
    }
    /**
     * select_trainees
     */
    public function select_trainees(Request $request)
    {
        $data = array();

        $training_id = $request->training_id;
        $department_id = $request->department_id;
        $subdepartment_id = $request->subdepartment_id;
        $location_id = $request->location_id;
        $training = Training::find($training_id);

        if ($training) {
            $this->check_company($training);

            $users_in_group_id = session()->get("users_in_group_$training_id", []);
            $users_in_group = User::select('id', 'lname', 'fname', 'ref', 'nas', 'uid')->whereIn('id', $users_in_group_id)->get();

            $qb_available_users = User::select('users.id', 'users.lname', 'users.fname', 'users.ref', 'users.nas', 'users.uid');
            $qb_available_users = $qb_available_users->where('users.company_id', $this->company->id);
            $qb_available_users = $qb_available_users->where('users.status', '>=', 1);
            $qb_available_users = $qb_available_users->whereNotIn('users.id', $users_in_group_id);
            $qb_available_users = $department_id ? $qb_available_users->where('users.department_id', $department_id) : $qb_available_users;
            $qb_available_users = $subdepartment_id ? $qb_available_users->where('users.subdepartment_id', $subdepartment_id) : $qb_available_users;
            $qb_available_users = $location_id ? $qb_available_users->where('users.location_id', $location_id) : $qb_available_users;
            $available_users = $qb_available_users->get();

            $departments = Department::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
            $subdepartments = Subdepartment::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
            $locations = Location::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
            $groups = Group::where('company_id', $this->company->id)->orWhereNull('company_id')->get();

            $data['users_in_group'] = $users_in_group;
            $data['available_users'] = $available_users;
            $data['departments'] = $departments;
            $data['subdepartments'] = $subdepartments;
            $data['locations'] = $locations;
            $data['groups'] = $groups;
            $data['department_id'] = $department_id;
            $data['subdepartment_id'] = $subdepartment_id;
            $data['location_id'] = $location_id;
            $data['training'] = $training;

            return view('training.live-reading.select-trainees', $data);
        } else {
            $this->not_found();
        }
    }

    /**
     * store_temporary
     */
    public function store_temporary(Request $request, $locale)
    {
        $request_data = $request->all();
        $training_id = $request_data['training_id'];
        $action = $request_data['action'] ?? [];
        $available_users = $request_data['available_users'] ?? [];
        $users_in_group = $request_data['users_in_group'] ?? [];
        $group_id = $request_data['group_id'] ?? false;
        $result_qrcode = $request_data['result_qrcode'] ?? false;
        $start_live_reading = $request_data['start_live_reading'] ?? false;

        if ($training_id) {
            $users_in_group_existing = session()->get("users_in_group_$training_id", []);
            if ($start_live_reading) {
                $training = Training::find($training_id);
                $this->check_company($training);
                $user = $this->user;
                $start_date = date('Y-m-d');
                $end_date = null;

                $live_reading = new LiveReading();
                $live_reading->company_id = $this->company->id;
                $live_reading->training_id = $training_id;
                $live_reading->date = $start_date;
                $live_reading->trainees = serialize($users_in_group_existing);
                $user_id = $this->user->id;
                $trainer = false /*Trainer::where('user_id', $user_id)->first()*/;
                $live_reading->trainer_id = $trainer ? $trainer->id : $user_id;
                $live_reading->completed = 0;
                $live_reading->duration = 0;

                $user_training = UserTraining::where('user_id', $this->user->id)->where('training_id', $training_id)->first();
                if ($user_training) {
                    $user_training->activate_on = $start_date;
                    $user_training->due_date = $end_date;
                    $user_training->save();

                    foreach ($user_training->track_records as $track_record) {
                        $track_record->answer_points = -1;
                        $track_record->last_stop = 0;
                        $track_record->duration = 0;
                        $track_record->trainee = 0;
                        $track_record->trainee_date = null;
                        $track_record->save();
                    }

                    $assigned_training = AssignedTraining::where('user_training_id', $user_training->id)->first();
                    if ($assigned_training) {
                        $assigned_training->start_date = $start_date;
                        $assigned_training->due_date = $end_date;
                        $assigned_training->status = 'In Progress';
                        $assigned_training->training_passed = 0;
                        $assigned_training->save();
                    } else {
                        $userTrainingController = new UserTrainingController($request);
                        list($user_training, $assigned_training) = $userTrainingController->store_template($training, $user, $start_date, $end_date, $trainer, [], $user_training);
                    }
                } else {
                    $userTrainingController = new UserTrainingController($request);
                    list($user_training, $assigned_training) = $userTrainingController->store_template($training, $user, $start_date, $end_date, $trainer);
                }

                $live_reading->save();
                if ($live_reading) {
                    session()->forget("users_in_group_$training_id");

                    session()->put('live_reading_id', $live_reading->id);
                    $resume = $this->redirect_live_reading($locale);
                    if ($resume) {
                        return $resume;
                    }
                }
                return redirect()->route('training.live-reading.index', [$locale])->with('success', __('message.successfully_registered'));
            } else if ($group_id) {
                $group = Group::find($group_id);
                $user_ids = [];
                foreach ($group->users as $user_grp) {
                    $user_ids[] = $user_grp->id;
                }
                $users_in_group_existing = array_merge($users_in_group_existing, $user_ids);
            } else if ($action == 'remove') {
                $users_in_group_existing = array_diff($users_in_group_existing, $users_in_group);
            } else if ($action == 'add') {
                $users_in_group_existing = array_merge($users_in_group_existing, $available_users);
            } else if ($result_qrcode) {
                $result_qrcode_list = explode('_', $result_qrcode);
                if (count($result_qrcode_list)) {
                    $result_id = trim($result_qrcode_list[0]);
                    $user_qrcode = User::select('id')->where('uid', $result_id)->orWhere('id', $result_id)->first();
                    if ($user_qrcode && $user_qrcode->id) {
                        $users_in_group_existing[] = $user_qrcode->id;
                    }
                }
            }
            session()->put("users_in_group_$training_id", $users_in_group_existing);

            return redirect()->route('training.live-reading.select-trainees', ['locale' => $locale, 'training_id' => $training_id])->with('success', __('message.successfully_registered'));
        } else {
            $this->not_found();
        }
    }

    /**
     * scan_qrcode
     */
    public function scan_qrcode(Request $request, $locale)
    {
        $request_data = $request->all();
        $result_qrcode = $request_data['result_qrcode'] ?? false;
        $training_id = $request_data['training_id'];

        $user_id = 0;
        $user_name = "";
        if ($training_id) {
            $users_in_group_existing = session()->get("users_in_group_$training_id", []);
            if ($result_qrcode) {
                $result_qrcode_list = explode('_', $result_qrcode);
                if (count($result_qrcode_list)) {
                    $result_id = trim($result_qrcode_list[0]);
                    $user_qrcode = User::select('id', 'fname', 'lname', 'uid')->where('uid', $result_id)->orWhere('id', $result_id)->first();
                    if ($user_qrcode && $user_qrcode->id) {
                        $user_id = $user_qrcode->id;
                        $user_name = $user_qrcode->fname . ' ' . $user_qrcode->lname . ' [' . $user_qrcode->uid . ']';
                        $users_in_group_existing[] = $user_qrcode->id;
                    }
                }
            }
            session()->put("users_in_group_$training_id", $users_in_group_existing);
        }

        $return = [
            'user_id' => $user_id,
            'user_name' => $user_name
        ];

        echo json_encode($return);
    }

    /**
     * attestation
     */
    public function attestation(Request $request, $locale, $id = false)
    {
        $id = $request->id ?? $id;
        $live_reading = LiveReading::find($id);

        if ($live_reading) {
            $this->check_company($live_reading);
            $training = $live_reading->training;

            $userTrainingController = new UserTrainingController($request);
            $trainees = $this->unserialize($live_reading->trainees);
            if (isset($this->user)) {
                if (count($trainees) > 10) // app:live-reading-queue
                {
                    $users = [];
                    $live_reading->queue = count($trainees);
                } else {
                    $users = User::whereIn('id', $trainees)->get();
                }
            } else {
                $users = User::whereIn('id', $trainees)->get();
            }
            $start_date = date('Y-m-d');
            $end_date = null;
            $trainer = Trainer::where('user_id', $live_reading->trainer_id)->first();
            foreach ($users as $user) {
                if ($user->id == $live_reading->trainer_id/*$trainer->user->id*/) {
                    continue;
                }

                $user_trainings = UserTraining::where('user_id', $user->id)
                    ->where('training_id', $training->id)
                    ->orderBy('assigned_date', 'desc')
                    ->get();
                if (!count($user_trainings)) {
                    list($user_training, $assigned_training) = $userTrainingController->store_template($training, $user, $start_date, $end_date, $trainer);
                } else {
                    $is_completed = true;
                    $exist_user_training = false;
                    $exist_assigned_training = false;
                    foreach ($user_trainings as $user_training) {
                        $assigned_training = AssignedTraining::where('user_training_id', $user_training->id)->first();
                        if ($assigned_training->status != 'Completed' && $assigned_training->completed != 1) {
                            $is_completed = false;
                            $exist_user_training = $user_training;
                            $exist_assigned_training = $assigned_training;
                            break;
                        }
                    }

                    if ($is_completed) {
                        list($user_training, $assigned_training) = $userTrainingController->store_template($training, $user, $start_date, $end_date, $trainer);
                    } else {
                        list($user_training, $assigned_training) = [$exist_user_training, $exist_assigned_training];
                    }
                    $reassign = true;
                }

                if ($user_training && $assigned_training) {
                    AppController::save_training($user_training, $assigned_training, $live_reading->trainer_id, $start_date);

                    foreach ($user_training->track_records as $track_record) {
                        $track_record = AppController::save_track_record($track_record);
                    }

                    if (isset($reassign) && $reassign) {
                        TrackRecordController::reassign($user_training);
                    }
                }
            }

            if (isset($this->user)) {
                $track_records = TrackRecord::select('track_record.*')
                    ->leftJoin('user_training', 'user_training.id', '=', 'track_record.user_training_id')
                    ->where('user_training.user_id', $this->user->id)
                    ->where('user_training.training_id', $live_reading->training_id)
                    ->get();
                $duration = 0;
                foreach ($track_records as $track_record) {
                    $user_training = $track_record->user_training;
                    $track_record->answer_points = $track_record->id;
                    if ($user_training->category_id == 2) {
                        $track_record->trainee = 1;
                    }
                    $track_record->trainee_date = date('Y-m-d');
                    $track_record->last_start = $track_record->last_start ?? strtotime('now');
                    $track_record->last_stop = $track_record->last_stop ?? strtotime('now');
                    $track_record->save();
                    $duration += $track_record->duration;
                }
                $live_reading->duration = $duration;
                $live_reading->completed = 1;
                $live_reading->save();
            }

            return redirect()->route('training.live-reading.index', [$locale])->with('success_stay', __('message.live_reading_training_queued_assignment'));
        } else {
            return redirect()->back()->with('error_stay', __('message.not_found'));
        }
    }

    /**
     * upload
     */
    public function upload(Request $request, $locale)
    {
        $data = [];

        $id = $request->id;

        $live_reading = LiveReading::find($id);

        if (!$live_reading) {
            $this->not_found();
        }

        $this->check_company($live_reading);

        $data["live_reading"] = $live_reading;

        return view('training.live-reading.upload', $data);
    }

    /**
     * store_upload
     */
    public function store_upload(Request $request, $locale)
    {
        $live_reading_id = $request->input('live_reading_id');
        $live_reading = LiveReading::find($live_reading_id);

        if ($live_reading) {
            if ($request->hasFile('documents')) {
                $trainees = $this->unserialize($live_reading->trainees);
                $user_ids = $trainees;
                $user_ids[] = $live_reading->trainer_id;
                $user_trainings = UserTraining::where('training_id', $live_reading->training_id)
                    ->whereIn('user_id', $user_ids)
                    ->get();
                $file_paths = $this->store_files($request->file('documents'), 'documents');
                foreach ($user_trainings as $user_training) {
                    $documents = $this->unserialize($user_training->documents);
                    $documents = array_merge($documents, $file_paths);
                    $user_training->documents = serialize($documents);
                    $user_training->save();
                }
            }

            return redirect()->route('training.live-reading.index', [$locale])->with('success', __('message.successfully_registered'));
        } else {
            $this->not_found();
        }
    }

    /**
     * resume
     */
    public function resume(Request $request, $locale)
    {
        $id = $request->id;

        $live_reading = LiveReading::find($id);

        if (!$live_reading) {
            $this->not_found();
        }

        $this->check_company($live_reading);

        if ($live_reading->training) {
            $training = $live_reading->training;
            $count_tasks = 0;
            foreach ($training->modules as $module) {
                $count_tasks += count($module->tasks);
            }
            if ($count_tasks == 0) {
                return redirect()->route('training.live-reading.index', [$locale])->with('warning_stay', __('message.module_task_not_found'));
            }
        }

        session()->put('live_reading_id', $live_reading->id);

        $track_record = $this->get_last_track_record($this->user->id, $live_reading->training_id, $live_reading->training->category_id);
        if ($track_record) {
            if ($live_reading->training->category_id == 2) {
                return redirect()->route('track-record.read', ['locale' => $locale, 'track_record_id' => $track_record->id]);
            } else {
                return redirect()->route('track-record.exam', ['locale' => $locale, 'track_record_id' => $track_record->id]);
            }
        } else {
            $duration = TrackRecord::leftJoin('user_training', 'user_training.id', '=', 'track_record.user_training_id')
                ->where('user_training.user_id', $this->user->id)
                ->where('user_training.training_id', $live_reading->training_id)
                ->sum('duration');
            $live_reading->duration = $duration;
            $live_reading->completed = 1;

            $trainees = $this->unserialize($live_reading->trainees);
            $user_ids = $trainees;

            $user_trainings = UserTraining::select('user_id')
                ->whereIn('user_id', $user_ids)
                ->where('training_id', $live_reading->training_id)
                ->get();
            $queue_ids = $user_ids;
            foreach ($user_trainings as $user_training) {
                if (in_array($user_training->user_id, $queue_ids)) {
                    $key = array_search($user_training->user_id, $queue_ids);
                    unset($queue_ids[$key]);
                }
            }
            if (count($user_ids) <= 10) {
                $this->attestation($request, $locale, $live_reading->id);
            } else {
                $live_reading->queue = count($queue_ids);
            }

            $live_reading->save();
        }
        return redirect()->route('training.live-reading.index', [$locale]);
    }

    /**
     * 
     */
    public function get_last_track_record($user_id, $training_id, $category_id)
    {
        if ($category_id == 2) {
            $track_record = TrackRecord::select('track_record.*')
                ->leftJoin('user_training', 'user_training.id', '=', 'track_record.user_training_id')
                ->where('user_training.user_id', $user_id)
                ->where('user_training.training_id', $training_id)
                ->where('track_record.trainee', '=', 0)
                ->orderBy('track_record.module_order', 'asc')
                ->orderBy('track_record.task_order', 'asc')
                ->first();
        } else {
            $track_record = TrackRecord::select('track_record.*')
                ->leftJoin('user_training', 'user_training.id', '=', 'track_record.user_training_id')
                ->where('user_training.user_id', $user_id)
                ->where('user_training.training_id', $training_id)
                ->where('track_record.answer_points', '<=', 0)
                ->orderBy('track_record.module_order', 'asc')
                ->orderBy('track_record.task_order', 'asc')
                ->first();
        }
        return $track_record;
    }

    /**
     * redirect_live_reading
     */
    public function redirect_live_reading($locale)
    {
        $live_reading_id = session()->get('live_reading_id', false);
        if ($live_reading_id) {
            $data = [
                'locale' => $locale,
                'id' => $live_reading_id
            ];
            return redirect()->route('training.live-reading.resume', $data);
        }
        return false;
    }

    /**
     * destroy
     */
    public function destroy(Request $request, $locale)
    {
        $id = $request->id;
        $live_reading = LiveReading::find($id);

        if ($live_reading) {
            $this->check_company($live_reading);

            if (!$live_reading->completed) {
                $trainees = $this->unserialize($live_reading->trainees);
                $user_ids = $trainees;
                $user_ids[] = $live_reading->trainer_id;

                foreach ($user_ids as $user_id) {
                    $user_training = Usertraining::where('training_id', $live_reading->training_id)
                        ->where('attestation', 0)
                        ->where('certification', 0)
                        ->where('user_id', $user_id)
                        ->first();

                    if ($user_training) {
                        $this->check_company($user_training);
                        $user_training->delete();
                    }
                }
            }

            $live_reading->delete();

            return redirect()->route('training.live-reading.index', [$locale])->with('success', __('message.successfully_deleted'));
        }

        return redirect()->route('training.live-reading.index', [$locale])->with('error', __('message.error_deleting'));
    }
}
