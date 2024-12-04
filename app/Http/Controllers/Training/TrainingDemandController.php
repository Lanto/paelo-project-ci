<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Location;
use App\Models\Platform;
use App\Models\Team;
use App\Models\Training;
use App\Models\TrainingDemand;
use App\Models\TrainingDemandLevel;
use App\Models\User;
use Illuminate\Http\Request;

class TrainingDemandController extends Controller
{
    /**
     * index
     */
    public function index(Request $request)
    {
        $data = array();
        
        $training_demands = TrainingDemand::where('company_id', $this->company->id)
                            ->paginate($this->setting->paginate);
        $count_approved = 0;
        $count_declined = 0;
        $count_pending = 0;
        foreach ($training_demands as $i => $training_demand)
        {
            switch ($training_demand->status)
            {
                case 'approved':
                    $count_approved++;
                    break;
                case 'declined':
                    $count_declined++;
                    break;
                case 'pending':
                    $count_pending++;
                    break;
            }
            $training_demand = $this->set_level($training_demand);
            $training_demands[$i] = $training_demand;
        }
        $data['decision_status'] = [0 => __('app.Pending'), 1 => __('app.Approved'), -1 => __('app.Declined')];
        $data['training_demands'] = $training_demands;
        $data['count_approved'] = $count_approved;
        $data['count_declined'] = $count_declined;
        $data['count_pending'] = $count_pending;
        $data['is_closed'] = false;

        return view('training.demand.index', $data);
    }

    /**
     * closed
     */
    public function closed(Request $request)
    {
        $data = array();
        
        $training_demands = TrainingDemand::where('company_id', $this->company->id)
                            ->where('is_closed', 1)
                            ->paginate($this->setting->paginate);
        
        foreach ($training_demands as $i => $training_demand)
        {
            $training_demand = $this->set_level($training_demand);
            $training_demands[$i] = $training_demand;
        }
        $data['decision_status'] = [0 => __('app.Pending'), 1 => __('app.Approved'), -1 => __('app.Declined')];
        $data['training_demands'] = $training_demands;
        $data['is_closed'] = true;

        return view('training.demand.index', $data);
    }

    /**
     * create
     */
    public function create(Request $request)
    {
        $data = array();
        
        $data['users'] = User::where('company_id', $this->company->id)->where('status', 1)->select('id', 'lname', 'fname', 'ref', 'nas')->get();
        $data['platforms'] = Platform::get();
        $data['categories'] = Category::whereIn("id", [1, 2, 3, 6])->get();
        $data['trainings'] = Training::where('company_id', $this->company->id)->where('active', 1)->select('id', 'name', 'prefix')->get();
        $training_demand_levels = TrainingDemandLevel::where('company_id', $this->company->id)->get();
        $data['users_level1'] = [];
        $data['users_level2'] = [];
        $data['users_level3'] = [];
        foreach ($training_demand_levels as $training_demand_level)
        {
            if ($training_demand_level->req_step1_notification)
            {
                $data['users_level1'][$training_demand_level->user_id] = $training_demand_level->user;
            }
            if ($training_demand_level->req_step2_notification)
            {
                $data['users_level2'][$training_demand_level->user_id] = $training_demand_level->user;
            }
            if ($training_demand_level->req_step3_notification)
            {
                $data['users_level3'][$training_demand_level->user_id] = $training_demand_level->user;
            }
        }
        $data['locations'] = Location::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $data['teams'] = Team::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $data['decision_status'] = [0 => __('app.Pending'), 1 => __('app.Approved'), -1 => __('app.Declined')];

        return view('training.demand.edit', $data);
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
     * store
     */
    public function store(Request $request, $locale)
    {
        $data = $request->all();
        $id = $request->input('id');
        $user_ids = $data["user_ids"] ?? [];
        $level2 = $data["level2"] ?? [];
        $level3 = $data["level3"] ?? [];

        unset($data['_token']);
        unset($data['id']);
        unset($data['user_ids']);
        unset($data['level2']);
        unset($data['level3']);
        unset($level2[array_search('select_all', $level2)]);
        unset($level3[array_search('select_all', $level3)]);
        unset($user_ids[array_search('select_all', $user_ids)]);
        
        $data = $this->get_not_null($data);
        
        if ($level2)
        {
            $data['level2'] = serialize($level2);
        }
        if ($level3)
        {
            $data['level3'] = serialize($level3);
        }
        if (isset($data['location']) && $data['location'])
        {
            $location = Location::find($data['location']);
            $data['location'] = $location->name;
        }

        $training_demand = TrainingDemand::find($id);
        if ($training_demand)
        {
            $this->check_company($training_demand);
            $training_demand->update($data);

            foreach ($training_demand->training_demand_users as $training_demand_user)
            {
                $training_demand_user->delete();
            }
        }
        else
        {
            $data['company_id'] = $this->company->id;
            $data['applicant_id'] = $this->user->id;
            $data['user_id'] = $this->user->id;
            $data['status'] = 0;
            $training_demand = TrainingDemand::create($data);
        }

        if ($training_demand && $user_ids)
        {
            $training_demand->users()->attach($user_ids);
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
        }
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
        }
        return $training_demand;
    }

    /**
     * training_list
     */
    public function training_list(Request $request)
    {
        $platform_id = $request->platform_id;
        $category_id = $request->category_id;

        $trainings_qb = Training::select('id', 'name', 'prefix')
                        ->where('company_id', $this->company->id)
                        ->where('active', 1);
        if ($platform_id)
        {
            $trainings_qb = $trainings_qb->where('platform_id', $platform_id);
        }
        if ($category_id)
        {
            $trainings_qb = $trainings_qb->where('category_id', $category_id);
        }
        $trainings = $trainings_qb->get();
        $data['trainings'] = $trainings;

        return view('training.demand.training-list', $data);
    }
}
