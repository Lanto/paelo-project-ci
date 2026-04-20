<?php

namespace App\Http\Controllers\Training;

use App\Helper\SpreadSheet;
use App\Http\Controllers\Controller;
use App\Jobs\TrainingDemandEmailJob;
use App\Jobs\TrainingEmailJob;
use App\Mail\TrainingDemandNotificationEmail;
use App\Models\Category;
use App\Models\Form;
use App\Models\Location;
use App\Models\Platform;
use App\Models\Presentiel;
use App\Models\Report;
use App\Models\Team;
use App\Models\Trainer;
use App\Models\Training;
use App\Models\TrainingDemand;
use App\Models\TrainingDemandLevel;
use App\Models\TrainingLocation;
use App\Models\User;
use App\Models\UserTraining;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\Reader\Csv;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class TrainingDemandController extends Controller
{
    protected $request_data;
    protected $training_category_ids = [1, 2, 3, 4, 5, 6];
    protected $form_category_ids = [7, 9];
    protected $report_category_ids = [8];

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
    public function index(Request $request, $locale)
    {
        $data = array();
        
        $is_closed = $request->is_closed ?? false;
        $is_closed = $request->input('is_closed') ?? $is_closed;

        $users_qb = User::where('company_id', $this->company->id)
                ->whereIn('status', [1, 3, -10, 0])->where('is_deleted', 0)
                ->select('id', 'lname', 'fname', 'ref', 'nas', 'uid');
        if (in_array($this->user->role_user->role_id, [2]))
        {
            $users_qb = $users_qb->where('id', $this->user->id);
        }
        $users_qb = $users_qb->orderBy('lname', 'asc')->orderBy('fname', 'asc');
        $data['users'] = $users_qb->get();
        $data['platforms'] = Platform::whereIn('id', [1, 2])->get();
        $data['categories'] = Category::whereIn("id", [1, 2, 3, 6])->get();
        $data['trainings'] = Training::where('company_id', $this->company->id)->where('active', 1)->select('id', 'name', 'prefix')->get();
        $training_demand_levels = TrainingDemandLevel::select('training_demand_levels.*')
            ->leftJoin('users', 'users.id', '=', 'training_demand_levels.user_id')
            ->where('training_demand_levels.company_id', $this->company->id)
            ->orderBy('users.lname', 'asc')->orderBy('users.fname', 'asc')
            ->get();
        $data['users_level1'] = [];
        $data['users_level2'] = [];
        $data['users_level3'] = [];
        foreach ($training_demand_levels as $training_demand_level)
        {
            $data['users_level' . $training_demand_level->level][$training_demand_level->user_id] = $training_demand_level->user;
        }
        $data['training_locations'] = TrainingLocation::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $data['teams'] = Team::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $data['decision_status'] = [0 => __('app.Pending'), 1 => __('app.Approved'), -1 => __('app.Declined')];

        $request_data = $request->all();
        $this->request_data = $request_data;
        $parameters = $request_data;
        $parameters['locale'] = $locale;
        $data['parameters'] = $parameters;
        Session::put('training_demand_filter', $request_data);
        
        $training_demands = $this->get_qb($is_closed)->paginate($this->setting->paginate);
        foreach ($training_demands as $i => $training_demand)
        {
            $training_demand = $this->set_level($training_demand);
            $training_demands[$i] = $training_demand;
        }
        
        $count_training_demand = TrainingDemand::where('company_id', $this->company->id)
            ->where(DB::raw('IFNULL(is_closed, 0)'), $is_closed)
            ->selectRaw('
                SUM(status = 0) as pending,
                SUM(status = 1) as approved,
                SUM(status = -1) as declined
            ')
            ->first();
        $count_approved = $count_training_demand->approved;
        $count_declined = $count_training_demand->declined;
        $count_pending = $count_training_demand->pending;

        $data['decision_status'] = [0 => __('app.Pending'), 1 => __('app.Approved'), -1 => __('app.Declined')];
        $data['training_demands'] = $training_demands;
        $data['count_approved'] = $count_approved;
        $data['count_declined'] = $count_declined;
        $data['count_pending'] = $count_pending;
        $data['is_closed'] = $is_closed;
        
        $data['training_demand_level1'] = TrainingDemandLevel::where('user_id', $this->user->id)->where('level', 1)->first();
        $data['training_demand_level2'] = TrainingDemandLevel::where('user_id', $this->user->id)->where('level', 2)->first();
        $data['training_demand_level3'] = TrainingDemandLevel::where('user_id', $this->user->id)->where('level', 3)->first();
        $data['training_demand_level4'] = TrainingDemandLevel::where('user_id', $this->user->id)->where('level', 4)->first();
        $data['has_create_training_demande'] = $data['training_demand_level1'] || $data['training_demand_level2'] || $data['training_demand_level3'] || $data['training_demand_level4'];

        return view('training.demand.index', $data);
    }

    /**
     * get_qb
     */
    public function get_qb($is_closed)
    {
        $training_demands_qb = TrainingDemand::select('training_demand.*');

        $training_demands_qb = $training_demands_qb->leftJoin('training', 'training.id', '=', 'training_demand.training_id');
        $training_demands_qb = $training_demands_qb->where('training_demand.company_id', $this->company->id);
        $training_demands_qb = $training_demands_qb->where(DB::raw('IFNULL(training_demand.is_closed, 0)'), $is_closed);

        $this->set_qb('id', 'training_demand.id', '=', $training_demands_qb);
        $this->set_qb('applicant_id', 'training_demand.applicant_id', '=', $training_demands_qb);
        $this->set_qb('level2', 'training_demand.level2', 'like', $training_demands_qb);
        $this->set_qb('level3', 'training_demand.level3', 'like', $training_demands_qb);
        $this->set_qb('status', 'training_demand.status', '=', $training_demands_qb);
        $this->set_qb('decision_made', 'training_demand.decision_made', '=', $training_demands_qb);
        $this->set_qb('demand_date', 'training_demand.demand_date', '=', $training_demands_qb);
        $this->set_qb('user_id', 'training_demand.user_id', '=', $training_demands_qb);
        $this->set_qb('platform_id', 'training.platform_id', '=', $training_demands_qb);
        $this->set_qb('training_name', 'training.name', 'like', $training_demands_qb);
        $this->set_qb('team_id', 'training_demand.team_id', '=', $training_demands_qb);

        $training_demands_qb = $training_demands_qb->orderBy('training_demand.demand_date', 'desc')
            ->orderBy('training_demand.id', 'desc');

        return $training_demands_qb;
    }

    /**
     * create
     */
    public function create(Request $request)
    {
        $data = array();
        
        $training_id = $request->training_id ?? false;
        $presentiel_id = $request->presentiel_id ?? false;
        $training = false;
        $presentiel = false;
        if ($training_id && $presentiel_id)
        {
            $training = Training::find($training_id);    
            if ($training)
            {
                $this->check_company($training);
            }
            else
            {
                $this->not_found();
            }

            $presentiel = Presentiel::find($presentiel_id);    
            if ($presentiel)
            {
                $this->check_company($presentiel);
            }
            else
            {
                $this->not_found();
            }

            if (!$training || !$presentiel)
            {
                $this->not_found();
            }
        }
        $data['training_p'] = $training;
        $data['presentiel'] = $presentiel;
        $data['training_id'] = $training_id;
        $data['presentiel_id'] = $presentiel_id;

        $data['users'] = User::where('company_id', $this->company->id)->whereIn('status', [1, 3, -10, 0])->where('is_deleted', 0)->select('id', 'lname', 'fname', 'ref', 'nas', 'uid')->get();
        $data['platforms'] = Platform::whereIn('id', [1, 2])->get();
        $data['categories'] = Category::whereIn("id", [1, 2, 3, 6])->get();
        $data['trainings'] = Training::where('company_id', $this->company->id)->where('active', 1)->select('id', 'name', 'prefix')->get();
        $training_demand_levels = TrainingDemandLevel::where('company_id', $this->company->id)->get();
        $data['users_level1'] = [];
        $data['users_level2'] = [];
        $data['users_level3'] = [];
        foreach ($training_demand_levels as $training_demand_level)
        {
            $data['users_level' . $training_demand_level->level][$training_demand_level->user_id] = $training_demand_level->user;
        }
        $data['training_locations'] = TrainingLocation::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $data['teams'] = Team::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $data['decision_status'] = [0 => __('app.Pending'), 1 => __('app.Approved'), -1 => __('app.Declined')];
        $data['training_demand_level1'] = TrainingDemandLevel::where('user_id', $this->user->id)->where('level', 1)->first();
        $data['training_demand_level2'] = TrainingDemandLevel::where('user_id', $this->user->id)->where('level', 2)->first();
        $data['training_demand_level3'] = TrainingDemandLevel::where('user_id', $this->user->id)->where('level', 3)->first();
        $data['training_demand_level4'] = TrainingDemandLevel::where('user_id', $this->user->id)->where('level', 4)->first();
        $data['has_create_training_demande'] = $data['training_demand_level1'] || $data['training_demand_level2'] || $data['training_demand_level3'] || $data['training_demand_level4'];
        $data['locations'] = Location::where('company_id', $this->company->id)->get();
        
        if (!$data['has_create_training_demande'])
        {
            return redirect()->back()->with('error', __('message.unauthorized_access'));
        }

        return view('training.demand.add', $data);
    }

    /**
     * view
     */
    public function view(Request $request)
    {
        $data = array();
        $id = $request->id;

        $training_demand = TrainingDemand::find($id);
        if ($training_demand)
        {
            $this->check_company($training_demand);
            $training_demand = $this->set_level($training_demand);
            $data['decision_status'] = [0 => __('app.Pending'), 1 => __('app.Approved'), -1 => __('app.Declined')];
            $data['training_demand'] = $training_demand;
        }
        else
        {
            $this->not_found();
        }

        return view('training.demand.view', $data);
    }

    /**
     * edit
     */
    public function edit(Request $request)
    {
        $data = array();
        $id = $request->id;

        $training_demand = TrainingDemand::find($id);
        if ($training_demand)
        {
            $this->check_company($training_demand);

            $training_demand_level2 = TrainingDemandLevel::where('user_id', $this->user->id)->where('level', 2)->first();
            $training_demand_level3 = TrainingDemandLevel::where('user_id', $this->user->id)->where('level', 3)->first();
            if ($training_demand_level2)
            {
                $training_demand->decision_date = date("Y-m-d");
            }
            if ($training_demand_level3)
            {
                $training_demand->completed_date = date("Y-m-d");
            }
            $training_demand = $this->set_level($training_demand);
            $data['decision_status'] = [0 => __('app.Pending'), 1 => __('app.Approved'), -1 => __('app.Declined')];
            $data['training_demand'] = $training_demand;
            $data['training_demand_level2'] = $training_demand_level2;
            $data['training_demand_level3'] = $training_demand_level3;
            $data['training_demand_level2_only'] = $training_demand_level2 && !$training_demand_level3;

            $training_demand_levels = TrainingDemandLevel::where('company_id', $this->company->id)->get();
            $data['users_level1'] = [];
            $data['users_level2'] = [];
            $data['users_level3'] = [];
            foreach ($training_demand_levels as $training_demand_level)
            {
                $data['users_level' . $training_demand_level->level][$training_demand_level->user_id] = $training_demand_level->user;
            }
        }
        else
        {
            $this->not_found();
        }

        return view('training.demand.edit', $data);
    }

    /**
     * store
     */
    public function store(Request $request, $locale)
    {
        $data = $request->all();
        $id = $request->input('id') ?? false;

        if (!$id)
        {
            $user_ids = $data["user_ids"] ?? [];
            $training_ids = $data["training_ids"] ?? [];
            $level2 = $data["level2"] ?? [];
            $level3 = $data["level3"] ?? [];
            
            unset($data['_token']);
            unset($data['id']);
            unset($data['user_ids']);
            unset($data['training_ids']);
            unset($data['level2']);
            unset($data['level3']);
            if (array_search('select_all', $level2)) unset($level2[array_search('select_all', $level2)]);
            if (array_search('select_all', $level3)) unset($level3[array_search('select_all', $level3)]);
            if (array_search('select_all', $user_ids)) unset($user_ids[array_search('select_all', $user_ids)]);
            if (array_search('select_all', $training_ids)) unset($training_ids[array_search('select_all', $training_ids)]);

            $training_demand_level1 = TrainingDemandLevel::where('user_id', $this->user->id)->where('level', 1)->first();
            $training_demand_level2 = TrainingDemandLevel::where('user_id', $this->user->id)->where('level', 2)->first();
            $training_demand_level3 = TrainingDemandLevel::where('user_id', $this->user->id)->where('level', 3)->first();

            foreach ($user_ids as $user_id)
            {
                foreach ($training_ids as $training_id)
                {
                    $data['training_id'] = $training_id;
                    $data = $this->get_not_null($data);
                    
                    if ($level2)
                    {
                        $data['level2'] = serialize($level2);
                    }
                    if ($level3)
                    {
                        $data['level3'] = serialize($level3);
                    }

                    $data['company_id'] = $this->company->id;
                    $data['applicant_id'] = $this->user->id;
                    $data['user_id'] = $user_id;
                    $data['decision_made'] = 0;
                    $data['status'] = 0;
                    $training_demand = TrainingDemand::create($data);

                    if ($training_demand && $user_id)
                    {
                        $training_demand->users()->attach([$user_id]);
                        if ($training_demand_level3)
                        {
                            $training_demand->decision_date = date('Y-m-d');
                            $training_demand->decision_made = 1;
                            $training_demand->completed_date = date('Y-m-d');
                            $training_demand->status = 1;
                            $training_demand->is_closed = 1;
                            $training_demand->save();

                            $this->assignTraining($request, $training_demand);
                        }
                        else if ($training_demand_level2)
                        {
                            $training_demand->decision_date = date('Y-m-d');
                            $training_demand->decision_made = 1;
                            $training_demand->save();

                            $this->send_notification_email('emails.training_demand_req_l2_to_l3', $training_demand);
                        }
                        else if ($training_demand_level1)
                        {
                            if (count($level2))
                            {
                                $this->send_notification_email('emails.training_demand_req_l1_to_l2', $training_demand);
                            }
                            else if (count($level3))
                            {
                                $this->send_notification_email('emails.training_demand_req_l1_to_l3', $training_demand);
                            }
                        }

                        if (!count($level2) && count($level3))
                        {
                            $training_demand->decision_date = date('Y-m-d');
                            $training_demand->decision_made = 1;
                            $training_demand->save();
                        }
                    }
                }
            }
        }
        else
        {
            $submit_level2 = $data["submit_level2"] ?? 0;
            $submit_level3 = $data["submit_level3"] ?? 0;
            $training_demand = TrainingDemand::find($id);
            $training_demand->start_date = $data['start_date'] ?? date("Y-m-d");
            $level3 = $data["level3"] ?? [];
            if (array_search('select_all', $level3)) unset($level3[array_search('select_all', $level3)]);
            $training_demand->level3 = serialize($level3);
            
            if ($submit_level2)
            {
                $training_demand->refusal_raison_level2 = $data['refusal_raison_level2'] ?? '';
                $training_demand->decision_made = $data['decision_made'] ?? 0;
                if ($training_demand->decision_made == 1)
                {
                    if (!$training_demand->decision_date)
                    {
                        $training_demand->decision_date = date("Y-m-d");
                    }

                    $this->send_notification_email('emails.training_demand_app_l2_to_l1', $training_demand);
                    $this->send_notification_email('emails.training_demand_req_l2_to_l3', $training_demand);
                }
                else 
                {
                    if ($training_demand->decision_made == -1)
                    {
                        $this->send_notification_email('emails.training_demand_ref_l2l3_to_l1l2', $training_demand);
                    }
                    $training_demand->decision_date = null;
                }
            }
            if ($submit_level3)
            {
                $training_demand->refusal_raison_level3 = $data['refusal_raison_level3'] ?? '';
                $training_demand->status = $data['status'] ?? 0;
                if ($training_demand->status == 1)
                {
                    if (!$training_demand->completed_date)
                    {
                        $training_demand->completed_date = date("Y-m-d");
                        $this->assignTraining($request, $training_demand);
                    }
                    $training_demand->is_closed = 1;
                    
                    $this->send_notification_email('emails.training_demand_app_l3_to_l1l2', $training_demand);
                }
                else 
                {
                    if ($training_demand->status == -1)
                    {
                        $training_demand->is_closed = 1;

                        $this->send_notification_email('emails.training_demand_ref_l2l3_to_l1l2', $training_demand);
                    }
                    $training_demand->completed_date = null;
                }
            }

            $level3 = $data["level3"] ?? [];
            if (array_search('select_all', $level3)) unset($level3[array_search('select_all', $level3)]);
            $training_demand->level3 = serialize($level3);
            $training_demand->save();
        }
        
        return redirect()->route('training-demand.list', [$locale])->with('success', __('message.successfully_registered'));
    }

    /**
     * close
     */
    public function close(Request $request, $locale)
    {
        $id = $request->input('id');
        $training_demand = TrainingDemand::find($id);

        if ($training_demand) 
        {
            $this->check_company($training_demand);
            $training_demand->is_closed = 1;
            $training_demand->completed_date = date("Y-m-d");
            $training_demand->save();

            return redirect()->route('training-demand.list', [$locale])->with('success', __('message.successfully_registered'));
        } 
        else
        {
            return redirect()->route('training-demand.list', [$locale])->with('error', __('message.error_registered'));
        }
    }

    /**
     * destroy
     */
    public function destroy(Request $request, $locale)
    {
        $id = $request->id;
        $training_demand = TrainingDemand::find($id);

        if ($training_demand) 
        {
            $this->check_company($training_demand);
            $training_demand->delete();

            return redirect()->route('training-demand.list', [$locale])->with('success', __('message.successfully_deleted'));
        } 
        else 
        {
            return redirect()->route('training-demand.list', [$locale])->with('error', __('message.error_deleting'));
        }
    }

    /**
     * set_level
     */
    protected function set_level($training_demand)
    {
        $level2 = $this->unserialize($training_demand->level2);
        $level3 = $this->unserialize($training_demand->level3);
        $training_demand->level2 = '';
        $training_demand->level3 = '';
        $training_demand->level2_approval = false;
        $training_demand->level3_approval = false;
        if (count($level2))
        {
            foreach (User::whereIn('id', $level2)->get() as $user)
            {
                if ($training_demand->level2 != '')
                {
                    $training_demand->level2 .= ' - ';
                }
                $training_demand->level2 .= $user->fname . ' ' . $user->lname;
            }
            if (in_array($this->user->id, $level2))
            {
                $training_demand->level2_approval = true;
            }
        }
        $training_demand->level2_ids = $level2;
        if (count($level3))
        {
            foreach (User::whereIn('id', $level3)->get() as $user)
            {
                if ($training_demand->level3 != '')
                {
                    $training_demand->level3 .= ' - ';
                }
                $training_demand->level3 .= $user->fname . ' ' . $user->lname;
            }
            if (in_array($this->user->id, $level3))
            {
                $training_demand->level3_approval = true;
            }
        }
        $training_demand->level3_ids = $level3;
        return $training_demand;
    }

    /**
     * training_list
     */
    public function training_list(Request $request)
    {
        $platform_id = $request->platform_id;
        $category_id = $request->category_id;
        
        if ($platform_id == 1)
        {
            if (in_array($category_id, $this->training_category_ids))
            {
                $trainings_qb = Training::select('id', 'name', 'prefix')->where('company_id', $this->company->id)->where('active', 1);
                if ($platform_id)
                {
                    $trainings_qb = $trainings_qb->where('platform_id', $platform_id);
                }
                if ($category_id)
                {
                    $trainings_qb = $trainings_qb->where('category_id', $category_id);
                }
            }
            else if (in_array($category_id, $this->form_category_ids))
            {
                $trainings_qb = Form::select('id', 'name')->where('company_id', $this->company->id);
                if ($category_id)
                {
                    $trainings_qb = $trainings_qb->where('category_id', $category_id);
                }
            }
            else if (in_array($category_id, $this->report_category_ids))
            {
                $trainings_qb = Report::select('id', 'name')->where('company_id', $this->company->id);
            }
        }
        else
        {
            $trainings_qb = Training::select('id', 'name', 'prefix')->where('company_id', $this->company->id)->where('active', 1);
            if ($platform_id)
            {
                $trainings_qb = $trainings_qb->where('platform_id', $platform_id);
            }
        }   
        $trainings = isset($trainings_qb) ? $trainings_qb->get() : [];
        $data['trainings'] = $trainings;

        return view('training.demand.training-list', $data);
    }

    /**
     * assignTraining
     */
    private function assignTraining($request, $training_demand)
    {
        $training = $training_demand->training;
        $start_date = $training_demand->start_date;
        $end_date = null;
        $trainer = false;
        $presentielController = new PresentielController($request);

        if (in_array($training->platform_id, [2]) && !$training_demand->presentiel_id)
        {
            $trainer = Trainer::where('company_id', $this->company->id)->where('user_id', $this->user->id)->first();
            $trainer_id = $trainer ? $trainer->id : 0;
            $trainees = [];
            foreach ($training_demand->users as $user) 
            {
                $trainees[] = $user->id;
            }

            $presentiel = Presentiel::where('training_id', $training->id)
                ->where('company_id', $this->company->id)
                ->where('start_date', $start_date)
                ->where('completed', 0)
                ->first();
            
            if ($presentiel)
            {
                $trainees_presentiel = $this->unserialize($presentiel->trainees);
                $trainees = array_merge($trainees, $trainees_presentiel);
                $trainees = array_unique($trainees);
                $presentiel->trainees = serialize($trainees);
                $presentiel->save();
            }
            else
            {
                $presentiel = new Presentiel();
                $presentiel->company_id = $this->company->id;
                $presentiel->training_id = $training->id;
                $presentiel->cost = $training->cost;
                $presentiel->duration = $training->duration_th + $training->duration_pr;
                $presentiel->start_date = $training_demand->start_date;
                $presentiel->trainees = serialize($trainees);
                $presentiel->trainer_id = $trainer_id;
                $presentiel->training_demand_id = $training_demand->id;
                $presentiel->training_location_id = $training_demand->training_location_id;
                $presentiel->show_to_calendar = 1;
                $presentiel->save();

                $activities_presentiel = $presentielController->create_activities_presentiel($presentiel);
            }

            $training_demand->presentiel_id = $presentiel->id;
            $training_demand->save();
        }

        foreach ($training_demand->users as $user)
        {
            if (in_array($training->platform_id, [1]))
            {
                $existing_assignment = UserTraining::where('user_id', $user->id)
                    ->where('training_id', $training->id)
                    ->where('attestation', '!=', 1)
                    ->where('certification', '!=', 1)
                    ->first();
                if ($existing_assignment)
                {
                    continue;
                }

                if (in_array($training->category_id, $this->training_category_ids))
                {
                    $userTrainingController = new UserTrainingController($request);
                    list($user_training, $assigned_training) = $userTrainingController->store_template($training, $user, $start_date, $end_date, $trainer);

                    LogService::logTrainingAssignment($user, $training);
                    dispatch(new TrainingEmailJob('new_training', $user, $training, null));
                }
                else if (in_array($training->category_id, $this->form_category_ids))
                {

                }
                else if (in_array($training->category_id, $this->report_category_ids))
                {
                    
                }
            }
            else if (in_array($training->platform_id, [2]))
            {
                $presentiel = $training_demand->presentiel;
                
                $existing_assignment = false;
                foreach ($presentiel->assigned_training as $assigned_training)
                {
                    if ($assigned_training->user_id == $user->id)
                    {
                        $existing_assignment = true;
                    }
                }
                if ($existing_assignment)
                {
                    continue;
                }
                
                $trainees = [$user->id];
                $assigned_trainings = $presentielController->create_assigned_training($presentiel, $trainees, true);

                $activities_presentiel = $presentiel->activities_presentiel;
                foreach ($activities_presentiel as $activity_presentiel)
                {
                    foreach ($assigned_trainings as $assigned_training)
                    {
                        $presentielController->create_activity($activity_presentiel, $assigned_training);
                    }
                }

                LogService::logTrainingAssignment($user, $training);
                dispatch(new TrainingEmailJob('new_training', $user, $training, null));
            }
        }
    }

    /**
     * export
     */
    public function export(Request $request)
    {
        $this->request_data = Session::get('training_demand_filter', []);
        
        $type = $request->type;
        $decision_status = [0 => __('app.Pending'), 1 => __('app.Approved'), -1 => __('app.Declined')];

        $is_closed = 0;
        $training_demands = $this->get_qb($is_closed)->get();

        $data = [
            [
                __("#"), 
                __("app.applicant_1st_level"),
                __("app.2nd_level_treatment"),
                __("app.3rd_level_treatment"),
                __("app.2nd_level_status"),
                __("app.final_status"),
                __("app.demand_date"),
                __("app.user"),
                __("app.platform"),
                __("app.training"),
                __("app.description"),
                __("app.team"),
                __("app.date_of_training"),
                __("app.training_location")
            ]
        ];
        
        foreach ($training_demands as $training_demand)
        {
            $training_demand = $this->set_level($training_demand);
            $data[$training_demand->id] = [
                $training_demand->id,
                $training_demand->applicant->fname . ' ' . $training_demand->applicant->lname,
                $training_demand->level2,
                $training_demand->level3,
                $training_demand->status == -1 ? $training_demand->refusal_raison_level2 : ($training_demand->status == 1 ? $training_demand->completed_date : ($training_demand->status == 0 ? $decision_status[$training_demand->status] : '')),
                $training_demand->decision_made == -1 ? $training_demand->refusal_raison_level3 : ($training_demand->decision_made == 1 ? $training_demand->decision_date : ($training_demand->decision_made == 0 ? ($decision_status[$training_demand->decision_made] ?? '') : '')),
                $training_demand->demand_date,
                $training_demand->user->fname . ' ' . $training_demand->user->lname,
                $training_demand->training->platform->type,
                $training_demand->training->name,
                $training_demand->description,
                $training_demand->team->name,
                $training_demand->start_date,
                $training_demand->training_location->name
            ];
        }

        $filename = "export_training_demande_" . date('Ymd_His') . "." . $type;

        $handle = fopen($filename, 'w+');
        foreach ($data as $row) 
        {
            if ($type == "csv")
            {
                fputcsv($handle, $row);
            }
            else
            {
                fputcsv($handle, $row, "\t");
            }
        }
        fclose($handle);

        if (in_array($type, ["xls", "xlsx"]))
        {
            $reader = new Csv();
            $spreadsheet = $reader->load($filename);

            $writer = new Xlsx($spreadsheet);
            $sheet = $spreadsheet->getActiveSheet();

            $sheet = SpreadSheet::setBold($sheet, 1);
            $sheet = SpreadSheet::setAutoSize($sheet);

            $writer->save($filename);
        }

        return Response::download($filename)->deleteFileAfterSend();
    }

    /**
     * send_notification_email
     */
    protected function send_notification_email($model, $training_demand)
    {
        $level1 = [$training_demand->applicant_id];
        $level2 = $this->unserialize($training_demand->level2);
        $level3 = $this->unserialize($training_demand->level3);

        $user_level1 = User::whereIn('id', $level1)->get();
        $user_level2 = User::whereIn('id', $level2)->get();
        $user_level3 = User::whereIn('id', $level3)->get();

        $training_demand_level1 = TrainingDemandLevel::where('user_id', $this->user->id)->where('level', 1)->first();
        $training_demand_level2 = TrainingDemandLevel::where('user_id', $this->user->id)->where('level', 2)->first();
        $training_demand_level3 = TrainingDemandLevel::where('user_id', $this->user->id)->where('level', 3)->first();

        $reason_refusal = "";

        $user_level1_ids = [];
        $user_level2_ids = [];
        $user_level3_ids = [];

        switch ($model) 
        {
            // Demande de formation soumise par un 1er niveau : à envoyer au 2ème niveau
            case 'emails.training_demand_req_l1_to_l2':
                $subject = "PAELO - Nouvelle demande de formation / New training request";
                $users = $user_level2;
                $levels = [2];
                $user_level2_ids = $level2;
                break;

            // Demande de formation soumise par un 1er niveau : à envoyer au 3ème niveau
            case 'emails.training_demand_req_l1_to_l3':
                $subject = "PAELO - Nouvelle demande de formation / New training request";
                $users = $user_level3;
                $levels = [3];
                $user_level3_ids = $level3;
                break;
            
            // Demande de formation soumise par un 2er niveau : à envoyer au 3ème niveau
            case 'emails.training_demand_req_l2_to_l3':
                $subject = "PAELO - Nouvelle demande de formation / New training request";
                $users = $user_level3;
                $levels = [3];
                $user_level3_ids = $level3;
                break;

            // Demande de formation approuvée par le 2ème niveau : à envoyer au 1er niveau
            case 'emails.training_demand_app_l2_to_l1':
                $subject = "PAELO - Approbation d'une demande de formation / Training request approval";
                $users = $user_level1;
                $levels = [1];
                $user_level1_ids = $level1;
                break;

            // Demande de formation approuvée par le 3ème niveau : à envoyer au 1er et 2ème niveau
            case 'emails.training_demand_app_l3_to_l1l2':
                $subject = "PAELO - Approbation d'une demande de formation / Training request approval";
                $users = $user_level1->merge($user_level2);
                $levels = [1, 2];
                $user_level1_ids = $level1;
                $user_level2_ids = $level2;
                break;

            // Demande de formation refusée au 2ème ou 3ème niveau : à envoyer au 1er et 2ème niveau
            case 'emails.training_demand_ref_l2l3_to_l1l2':
                $subject = "PAELO - Refus d'une demande de formation / Training request refusal";
                $users = $training_demand_level3 ? $user_level1->merge($user_level2) : $user_level1;
                $levels = $training_demand_level3 ? [1, 2] : [1];
                $reason_refusal = $training_demand_level3 ? $training_demand->refusal_raison_level3 : $training_demand->refusal_raison_level2;
                $user_level1_ids = $level1;
                $user_level2_ids = $training_demand_level3 ? $level2 : [];
                break;
            
            default:
                $subject = null;
                $users = [];
                $levels = [];
                break;
        }

        $data = [];
        $data['model'] = $model;
        $data['subject'] = $subject;
        $data['training_name'] = $training_demand->training->name;
        $data['trainee_name'] = collect($training_demand->users)->map(fn($u) => $u->fname.' '.$u->lname)->implode(', ');
        $data['applicant_name'] = $training_demand->applicant->fname . ' ' . $training_demand->applicant->lname;
        $data['second_level_approval_name'] = collect($user_level2)->map(fn($u) => $u->fname.' '.$u->lname)->implode(', ');
        $data['third_level_approval_name'] = collect($user_level3)->map(fn($u) => $u->fname.' '.$u->lname)->implode(', ');
        $data['reason_refusal'] = $reason_refusal;
        
        $level_action = $training_demand_level3 ? 3 : ($training_demand_level2 ? 2 : ($training_demand_level1 ? 1 : 0));

        foreach ($users as $user)
        {
            $data['user'] = $user;
            $training_demand_level = TrainingDemandLevel::where('user_id', $user->id)->first();
            $req_notification = false;
            if ($training_demand_level)
            {
                switch ($level_action) 
                {
                    case 1:
                        $req_notification = $training_demand_level->req_step1_notification;
                        break;
                    case 2:
                        $req_notification = $training_demand_level->req_step2_notification;
                        break;
                    case 3:
                        $req_notification = $training_demand_level->req_step3_notification;
                        break;
                    default:
                        $req_notification = false;
                        break;
                }
            }

            if ($req_notification)
            {
                $email = $user->email ? $user->email : $user->email2;
                if ($email)
                {
                    $mailBuilder = Mail::to($email);

                    if($mailBuilder != null && !is_null($user->email2) && $email != $user->email2) 
                    {
                        $mailBuilder->cc($user->email2);
                    }

                    if($mailBuilder != null) 
                    {
                        $mailBuilder->send(new TrainingDemandNotificationEmail($data));
                    } 
                }
            }
        }

        return $users;
    }
}
