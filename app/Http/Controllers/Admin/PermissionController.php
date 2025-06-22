<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Route;
use App\Models\Update;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PermissionController extends Controller
{
    /**
     * index2
     */
    public function index2(Request $request)
    {
        $roles = Role::select('*')->where('status', 1)->get();

        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");
        $paginate = $this->setting->paginate;
        $qb_permissions = Permission::select('permissions.*')
                            ->leftJoin('roles_permissions', 'roles_permissions.permission_id', '=', 'permissions.id');

        $request_data = request()->all();
        $search = $request_data['search'] ?? [];
        $name = '';
        $description = '';
        $role_id = '';
        if (count($search))
        {
            $name = $search['name'] ?? false;
            $description = $search['description'] ?? false;
            $role_id = $search['role_id'];
            if ($name)
            {
                $qb_permissions = $qb_permissions->where('permissions.name', 'like', '%' . $name . '%');
            }
            if ($description)
            {
                $qb_permissions = $qb_permissions->where('permissions.description', 'like', '%' . $description . '%');
            }
            if ($role_id !== '' && $role_id !== null)
            {
                if ($role_id == '0')
                {
                    $qb_permissions = $qb_permissions->whereNull('roles_permissions.role_id');
                }
                else
                {
                    $qb_permissions = $qb_permissions->where('roles_permissions.role_id', $role_id);
                }
            }
        }

        $qb_permissions = $qb_permissions->groupBy('permissions.id');
        $permissions = $qb_permissions->paginate($paginate);

        $data = compact('permissions', 'roles', 'name', 'description', 'role_id');

        return view('admin.permission.index', $data);
    }

    /**
     * view
     */
    public function view(Request $request)
    {
        $id = $request->id;
        if ($id)
        {
            $permission = Permission::find($id);
            if ($permission)
            {
                $selected_roles = $permission->roles;
                $selected_roles_ids = collect($selected_roles)->pluck('id')->all();
                $available_roles = Role::select('*')
                                    ->where('status', 1)
                                    ->whereNotIn('id', $selected_roles_ids)
                                    ->get();

                $data = compact(
                    'permission', 
                    'selected_roles',
                    'available_roles'
                );
                return view('admin.permission.view', $data);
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
        $name = $request->input('name') ?? false;
        $description = $request->input('description') ?? false;

        if ($id) 
        {
            $permission = Permission::find($id);
            if ($permission)
            {
                $permission->name = $name;
                $permission->description = $description;
                $permission->save();
            }
        }
        else 
        {
            $permission = new Permission();
            $permission->name = $name;
            $permission->description = $description;
            $permission->save();
        }
        return redirect()->back()->with('success', __('message.successfully_registered'));
    }

    /**
     * store_roles
     */
    public function store_roles(Request $request)
    {
        $id = $request->input('id') ?? false;
        $available_roles = $request->input('available_roles') ?? [];
        $selected_roles = $request->input('selected_roles') ?? [];
        $action = $request->input('action') ?? false;

        if ($id) 
        {
            $permission = Permission::find($id);
            if ($permission)
            {
                $existing_roles = [];
                foreach ($permission->roles as $role)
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

                $permission->roles()->sync($existing_roles);
                $permission->save();

                return redirect()->back()->with('success', __('message.successfully_registered'));
            }
        }
        return redirect()->back()->with('success', __('message.error_registered'));
    }

    /**
     * destroy
     */
    public function destroy(Request $request)
    {
        $id = $request->id;
        $permission = Permission::find($id);

        if ($permission) 
        {
            foreach ($permission->roles_permissions as $roles_permissions)
            {
                $roles_permissions->delete();
            }
            $permission->delete();
            return redirect()->back()->with('success', __('message.successfully_deleted'));
        } 
        return redirect()->back()->with('warning', __('message.error_deleting'));
    }

    /**
     * permission (role, user, menu, route)
     */
    public function index()
    {
        $data = array();

        $roles = Role::where('status', '!=', -1)
                    ->orderBy('id', 'asc')
                    ->get();
        $data['roles'] = $roles;

        $menus = Menu::where('status', '!=', -1)
                    ->orderBy('position', 'asc')
                    ->orderBy('number', 'asc')
                    ->orderBy('id', 'asc')
                    ->get();
        $data['menus'] = $menus;

        $routes = Route::get();
        $data['routes'] = $routes;

        $updates = Update::where('status', '!=', -1)
                    ->get();
        $data['updates'] = $updates;

        return view('permission.index', $data);
    }
}
