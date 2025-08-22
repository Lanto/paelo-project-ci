<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route as FacadesRoute;

class RouteController extends Controller
{
    /**
     * index
     */
    public function index(Request $request)
    {
        $roles = Role::select('*')->whereIn('status', [1, 2, 3])->get();

        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");
        $paginate = $this->setting->paginate;
        $qb_routes = Route::select('routes.*')->leftJoin('roles_routes', 'roles_routes.route_id', '=', 'routes.id');

        $request_data = request()->all();
        $search = $request_data['search'] ?? [];
        $name = '';
        $method = '';
        $uri = '';
        $role_id = '';
        if (count($search))
        {
            $name = $search['name'] ?? false;
            $method = $search['method'] ?? false;
            $uri = $search['uri'] ?? false;
            $role_id = $search['role_id'];
            if ($name)
            {
                $qb_routes = $qb_routes->where('routes.name', 'like', '%' . $name . '%');
            }
            if ($method)
            {
                $qb_routes = $qb_routes->where('routes.method', 'like', '%' . $method . '%');
            }
            if ($uri)
            {
                $qb_routes = $qb_routes->where('routes.uri', 'like', '%' . $uri . '%');
            }
            if ($role_id !== '' && $role_id !== null)
            {
                if ($role_id == '0')
                {
                    $qb_routes = $qb_routes->whereNull('roles_routes.role_id');
                }
                else
                {
                    $qb_routes = $qb_routes->where('roles_routes.role_id', $role_id);
                }
            }
        }

        $qb_routes = $qb_routes->groupBy('routes.id');
        $routes = $qb_routes->paginate($paginate);

        $data = compact('routes', 'roles', 'name', 'method', 'uri', 'role_id');

        return view('admin.route.index', $data);
    }

    /**
     * view
     */
    public function view(Request $request)
    {
        $id = $request->id;
        if ($id)
        {
            $route = Route::find($id);
            if ($route)
            {
                $selected_roles = $route->roles;
                $selected_roles_ids = collect($selected_roles)->pluck('id')->all();
                $available_roles = Role::select('*')
                                    ->whereIn('status', [1, 2, 3])
                                    ->whereNotIn('id', $selected_roles_ids)
                                    ->get();

                $data = compact(
                    'route', 
                    'selected_roles',
                    'available_roles'
                );
                return view('admin.route.view', $data);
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
            $route = Route::find($id);
            if ($route)
            {
                $existing_roles = [];
                foreach ($route->roles as $role)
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

                $route->roles()->sync($existing_roles);
                $route->save();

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
        $route = Route::find($id);

        if ($route) 
        {
            foreach ($route->roles_routes as $roles_routes)
            {
                $roles_routes->delete();
            }
            $route->delete();
            return redirect()->back()->with('success', __('message.successfully_deleted'));
        } 
        return redirect()->back()->with('warning', __('message.error_deleting'));
    }

    /**
     * sync
     */
    public function sync(Request $request)
    {
        $facades_routes = FacadesRoute::getRoutes();
        $routes_name = [];
        foreach ($facades_routes as $facade_route) 
        {
            $name = $facade_route->getName();
            $methods = $facade_route->methods();
            $method = implode('|', $methods);
            $uri = $facade_route->uri();
            $uri = '/' . ltrim($uri, '/');
            $action = $facade_route->getActionName();

            if (!$name) continue;

            $route = Route::where('name', $name)->first();
            if (!$route)
            {
                $route = new Route();
            }
            $route->name = $name;
            $route->method = $method;
            $route->uri = $uri;
            $route->action = $action;
            $route->save();

            $routes_name[] = $name;
        }

        $routes_to_remove = Route::whereNotIn('name', $routes_name)->get();
        foreach ($routes_to_remove as $route)
        {
            foreach ($route->roles_routes as $roles_routes)
            {
                $roles_routes->delete();
            }
            $route->delete();
        }

        return redirect()->back()->with('success', __('message.successfully_registered'));
    }
}
