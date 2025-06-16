<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Department;
use App\Models\User;
use App\Models\UserTraining;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserAssignController extends Controller
{
    /**
     * users
     */
    public function users(Request $request, $locale)
    {
        $data = array();

        /*
        $users = DB::table('users')
                    ->leftJoin('users_roles', 'users_roles.user_id', 'users.id')
                    ->whereIn('users_roles.role_id', [4])
                    ->where('users.status', '=', 1)
                    ->where('users.company_id', $this->company->id)
                    ->select(['users.*'])
                    ->orderBy('users.fname', 'asc')
                    ->orderBy('users.lname', 'asc')
                    ->orderBy('users.id', 'asc')
                    ->get();
        */

        $request_data = $request->all();
        $this->request_data = $request_data;
        $parameters = $request_data;
        $parameters['locale'] = $locale;

        $paginate = $this->setting->paginate;
        $users_qb = User::where('company_id', $this->company->id);
        if (auth()->user()->role_user->role->id == 6) {
            $users_qb->where('employer_id', auth()->user()->employer_id);
        }
        $this->set_qb('uid', 'users.uid', 'like', $users_qb);
        $this->set_qb('nas', 'users.nas', 'like', $users_qb);
        $this->set_qb('fname', 'users.fname', 'like', $users_qb);
        $this->set_qb('lname', 'users.lname', 'like', $users_qb);
        $this->set_qb('username', 'users.username', 'like', $users_qb);
        $this->set_qb('department_id', 'users.department_id', '=', $users_qb);
        $this->set_qb('user_status', 'users.status', '=', $users_qb);
        $users = $users_qb->paginate($paginate);

        

        $data['users'] = $users;
        $data['user_status'] = [0 => __('users.inactive'), 1 => __('users.active')];
        $data['departments'] = Department::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $data['parameters'] = $parameters;


        return view('training.user-assign.users', $data);
    }

    /**
     * view
     */
    public function view(Request $request)
    {
        $data = array();

        $id = $request->id;
        $user = User::find($id);
        if ($user)
        {
            $this->check_company($user);
            $data["user"] = $user;

            $categories = Category::where('id', '<=', 9)
                            ->orderBy('id', 'ASC')
                            ->get();
            foreach ($categories as $category)
            {
                if ($category->id <= 6)
                {
                    $data['user_trainings_' . $category->id] = [];
                }
            }
            $data["categories"] = $categories;
            foreach ($user->user_trainings as $user_training)
            {
                $user_training->training->duration = $this->sec_to_time($user_training->training->duration_pr + $user_training->training->duration_pr);
                $data['user_trainings_' . $user_training->training->category_id][] = $user_training;
            }

            $data['user_forms_7'] = [];
            $data['user_forms_9'] = [];
            foreach ($user->user_forms as $user_form)
            {
                if ($user_form->form->category_id == 7)
                {
                    $data['user_forms_7'][] = $user_form;
                }
                if ($user_form->form->category_id == 9)
                {
                    $data['user_forms_9'][] = $user_form;
                }
            }
            $data['user_reports'] = $user->user_reports;

            $data['is_assign'] = true;
        }
        else
        {
            $this->not_found();
        }
        return view('training.user-assign.view', $data);
    }

    /**
     * groups
     */
    public function groups(Request $request)
    {
        $data = array();

        return view('training.user-assign.groups', $data);
    }
}
