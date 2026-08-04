<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Route;
use App\Models\Update;
use App\Models\User;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * index
     */
    public function index(Request $request)
    {
        $paginate = $this->setting->paginate;
        $qb_roles = Role::where('status', 1);

        $request_data = request()->all();
        $search = $request_data['search'] ?? [];
        $name = '';
        if (count($search))
        {
            $name = $search['name'] ?? false;
            if ($name)
            {
                $qb_roles = $qb_roles->where('name', 'like', '%' . $name . '%');
            }
        }

        $roles = $qb_roles->paginate($paginate);

        $data = compact('roles', 'name');

        return view('admin.role.index', $data);
    }

    /**
     * view
     */
    public function view(Request $request)
    {
        $id = $request->id;
        if ($id)
        {
            $role = Role::find($id);
            if ($role)
            {
                $active_tab = session()->get("active_tab", "users");
                $users_tab = $active_tab == "users" ? "active" : "fade";
                $menus_tab = $active_tab == "menus" ? "active" : "fade";
                $routes_tab = $active_tab == "routes" ? "active" : "fade";
                $updates_tab = $active_tab == "updates" ? "active" : "fade";
                $permissions_tab = $active_tab == "permissions" ? "active" : "fade";

                $users_tab_name = $active_tab == "users" ? "active" : "";
                $menus_tab_name = $active_tab == "menus" ? "active" : "";
                $routes_tab_name = $active_tab == "routes" ? "active" : "";
                $updates_tab_name = $active_tab == "updates" ? "active" : "";
                $permissions_tab_name = $active_tab == "permissions" ? "active" : "";

                $selected_users = $role->users;
                $selected_users_ids = collect($selected_users)->pluck('id')->all();
                $available_users = User::select('id', 'lname', 'fname', 'ref', 'nas', 'uid')
                                    ->where('company_id', $this->company->id)
                                    ->whereIn('status', User::STATUSES_ACTIVE)->where('is_deleted', 0)
                                    ->whereNotIn('id', $selected_users_ids)
                                    ->get();

                $selected_menus = $role->menus;
                $selected_menus_ids = collect($selected_menus)->pluck('id')->all();
                $available_menus = Menu::select('*')
                                    ->whereNotIn('id', $selected_menus_ids)
                                    ->get();

                $selected_routes = $role->routes;
                $selected_routes_ids = collect($selected_routes)->pluck('id')->all();
                $available_routes = Route::select('*')
                                    ->whereNotIn('id', $selected_routes_ids)
                                    ->get();
                
                $selected_updates = $role->updates;
                $selected_updates_ids = collect($selected_updates)->pluck('id')->all();
                $available_updates = Update::select('*')
                                    ->whereNotIn('id', $selected_updates_ids)
                                    ->get();
                
                $selected_permissions = $role->permissions;
                $selected_permissions_ids = collect($selected_permissions)->pluck('id')->all();
                $available_permissions = Permission::select('*')
                                    ->whereNotIn('id', $selected_permissions_ids)
                                    ->get();

                $data = compact(
                    'role', 
                    'selected_users',
                    'available_users',
                    'selected_menus',
                    'available_menus',
                    'selected_routes',
                    'available_routes',
                    'selected_updates',
                    'available_updates',
                    'selected_permissions',
                    'available_permissions',
                    'users_tab',
                    'menus_tab',
                    'routes_tab',
                    'updates_tab',
                    'permissions_tab',
                    'users_tab_name',
                    'menus_tab_name',
                    'routes_tab_name',
                    'updates_tab_name',
                    'permissions_tab_name'
                );
                return view('admin.role.view', $data);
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

        if ($id) 
        {
            $role = Role::find($id);
            if ($role)
            {
                $role->name = $name;
                $role->save();
            }
        }
        else 
        {
            $role = new Role();
            $role->name = $name;
            $role->save();
        }
        return redirect()->back()->with('success', __('message.successfully_registered'));
    }

    /**
     * store_users
     */
    public function store_users(Request $request)
    {
        $id = $request->input('id') ?? false;
        $available_users = $request->input('available_users') ?? [];
        $selected_users = $request->input('selected_users') ?? [];
        $action = $request->input('action') ?? false;

        if ($id) 
        {
            $role = Role::find($id);
            if ($role)
            {
                $existing_users = [];
                foreach ($role->users as $user)
                {
                    $existing_users[$user->id] = $user->id;
                }

                if ($action == 'remove')
                {
                    $existing_users = array_diff($existing_users, $selected_users);
                }
                else if ($action == 'add')
                {
                    $existing_users = array_merge($existing_users, $available_users);
                }

                $role->users()->sync($existing_users);
                $role->save();

                return redirect()->back()->with('success', __('message.successfully_registered'));
            }
        }
        return redirect()->back()->with('success', __('message.error_registered'));
    }

    /**
     * store_menus
     */
    public function store_menus(Request $request)
    {
        $id = $request->input('id') ?? false;
        $available_menus = $request->input('available_menus') ?? [];
        $selected_menus = $request->input('selected_menus') ?? [];
        $action = $request->input('action') ?? false;

        if ($id) 
        {
            $role = Role::find($id);
            if ($role)
            {
                $existing_menus = [];
                foreach ($role->menus as $menu)
                {
                    $existing_menus[$menu->id] = $menu->id;
                }

                if ($action == 'remove')
                {
                    $existing_menus = array_diff($existing_menus, $selected_menus);
                }
                else if ($action == 'add')
                {
                    $existing_menus = array_merge($existing_menus, $available_menus);
                }

                $role->menus()->sync($existing_menus);
                $role->save();

                return redirect()->back()->with('success', __('message.successfully_registered'));
            }
        }
        return redirect()->back()->with('success', __('message.error_registered'));
    }

    /**
     * store_routes
     */
    public function store_routes(Request $request)
    {
        $id = $request->input('id') ?? false;
        $available_routes = $request->input('available_routes') ?? [];
        $selected_routes = $request->input('selected_routes') ?? [];
        $action = $request->input('action') ?? false;

        if ($id) 
        {
            $role = Role::find($id);
            if ($role)
            {
                $existing_routes = [];
                foreach ($role->routes as $route)
                {
                    $existing_routes[$route->id] = $route->id;
                }

                if ($action == 'remove')
                {
                    $existing_routes = array_diff($existing_routes, $selected_routes);
                }
                else if ($action == 'add')
                {
                    $existing_routes = array_merge($existing_routes, $available_routes);
                }

                $role->routes()->sync($existing_routes);
                $role->save();

                return redirect()->back()->with('success', __('message.successfully_registered'));
            }
        }
        return redirect()->back()->with('success', __('message.error_registered'));
    }

    /**
     * store_updates
     */
    public function store_updates(Request $request)
    {
        $id = $request->input('id') ?? false;
        $available_updates = $request->input('available_updates') ?? [];
        $selected_updates = $request->input('selected_updates') ?? [];
        $action = $request->input('action') ?? false;

        if ($id) 
        {
            $role = Role::find($id);
            if ($role)
            {
                $existing_updates = [];
                foreach ($role->updates as $update)
                {
                    $existing_updates[$update->id] = $update->id;
                }

                if ($action == 'remove')
                {
                    $existing_updates = array_diff($existing_updates, $selected_updates);
                }
                else if ($action == 'add')
                {
                    $existing_updates = array_merge($existing_updates, $available_updates);
                }

                $role->updates()->sync($existing_updates);
                $role->save();

                return redirect()->back()->with('success', __('message.successfully_registered'));
            }
        }
        return redirect()->back()->with('success', __('message.error_registered'));
    }

    /**
     * store_permissions
     */
    public function store_permissions(Request $request)
    {
        $id = $request->input('id') ?? false;
        $available_permissions = $request->input('available_permissions') ?? [];
        $selected_permissions = $request->input('selected_permissions') ?? [];
        $action = $request->input('action') ?? false;

        if ($id) 
        {
            $role = Role::find($id);
            if ($role)
            {
                $existing_permissions = [];
                foreach ($role->permissions as $permission)
                {
                    $existing_permissions[$permission->id] = $permission->id;
                }

                if ($action == 'remove')
                {
                    $existing_permissions = array_diff($existing_permissions, $selected_permissions);
                }
                else if ($action == 'add')
                {
                    $existing_permissions = array_merge($existing_permissions, $available_permissions);
                }

                $role->permissions()->sync($existing_permissions);
                $role->save();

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
        $role = Role::find($id);

        if ($role) 
        {
            if (!count($role->menus) && !count($role->routes) && !count($role->users) && !count($role->updates) && !count($role->permissions))
            {
                $role->delete();
                return redirect()->back()->with('success', __('message.successfully_deleted'));
            }
        } 
        return redirect()->back()->with('warning', __('message.error_deleting'));
    }

    /**
     * set_active_tab
     */
    public function set_active_tab(Request $request)
    {
        session()->put("active_tab", $request->active_tab);
        
        return session()->get("active_tab");
    }
}
