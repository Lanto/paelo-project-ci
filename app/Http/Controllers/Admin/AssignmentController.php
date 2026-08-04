<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Models\UsersRoles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssignmentController extends Controller
{
    /**
     * index
     */
    public function index(Request $request)
    {
        $roles = Role::select('*')->whereIn('status', [1, 2, 3])->get();

        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");
        $paginate = $this->setting->paginate;
        $qb_users = User::select('users.*')
                    ->whereIn('users.status', User::STATUSES_ACTIVE)->where('users.is_deleted', 0)
                    ->leftJoin('users_roles', 'users_roles.user_id', '=', 'users.id');

        $request_data = request()->all();
        $search = $request_data['search'] ?? [];
        $username = '';
        $role_id = '';
        if (count($search))
        {
            $username = $search['username'] ?? false;
            $role_id = $search['role_id'];
            if ($username)
            {
                $qb_users = $qb_users->where('username', 'like', '%' . $username . '%');
            }
            if ($role_id !== '' && $role_id !== null)
            {
                if ($role_id == '0')
                {
                    $qb_users = $qb_users->whereNull('users_roles.role_id');
                }
                else
                {
                    $qb_users = $qb_users->where('users_roles.role_id', $role_id);
                }
            }
        }

        $qb_users = $qb_users->groupBy('users.id');
        $users = $qb_users->paginate($paginate);

        $data = compact('users', 'roles', 'username', 'role_id');

        return view('admin.assignment.index', $data);
    }

    /**
     * view
     */
    public function view(Request $request)
    {
        $id = $request->id;
        if ($id)
        {
            $user = User::find($id);
            if ($user)
            {
                $selected_roles = $user->roles;
                $selected_roles_ids = collect($selected_roles)->pluck('id')->all();
                $available_roles = Role::select('*')
                                    ->whereIn('status', [1, 2, 3])
                                    ->whereNotIn('id', $selected_roles_ids)
                                    ->get();

                $data = compact(
                    'user', 
                    'selected_roles',
                    'available_roles'
                );
                return view('admin.assignment.view', $data);
            }
        }
        return redirect()->back();
    }

    /**
     * store
     */
    public function store(Request $request)
    {
        $id = $request->input('id') ?? false;
        $available_roles = $request->input('available_roles') ?? [];
        $selected_roles = $request->input('selected_roles') ?? [];
        $action = $request->input('action') ?? false;

        if ($id) 
        {
            $user = User::find($id);
            if ($user)
            {
                $existing_roles = [];
                foreach ($user->roles as $role)
                {
                    $existing_roles[$role->id] = $role->id;
                }

                if ($action == 'remove')
                {
                    $existing_roles = array_diff($existing_roles, $selected_roles);
                }
                else if ($action == 'add')
                {
                    $existing_roles = array_merge($existing_roles, $available_roles);
                }

                $user->roles()->sync($existing_roles);
                $user->save();

                return redirect()->back()->with('success', __('message.successfully_registered'));
            }
        }
        return redirect()->back()->with('success', __('message.error_registered'));
    }
}
