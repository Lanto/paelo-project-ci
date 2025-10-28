<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use App\Models\ForbiddenRoute;

class AccessMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {   
        if (Auth::check()) {
            $user = Auth::user();
            $role_id = optional(optional($user->role_user)->role)->id;
            $route_name = $request->route()->getName();

            // ✅ Vérifier si cette route est bloquée pour ce rôle
            $isForbidden = ForbiddenRoute::where('route_name', $route_name)
                                         ->where('role_id', $role_id)
                                         ->exists();

            if ($isForbidden) {
                abort(403, __("message.unauthorized_access"));
                // ou : return redirect()->route('dashboard')->with('error', __("message.unauthorized_access"));
            }

            // ---- Ton code existant ----
            $user_id = $user->id;

            $routes = DB::table('routes')
                        ->leftJoin('roles_routes', 'roles_routes.route_id', 'routes.id')
                        ->leftJoin('users_roles', 'users_roles.role_id', 'roles_routes.role_id')
                        ->where('users_roles.user_id', '=', $user_id)
                        ->where('routes.name', '=', $route_name)
                        ->select('routes.id')
                        ->first();

            if (!$routes) {
                if (!in_array($role_id, [1, 2, 3, 4, 5, 6, 7, 8])) {
                    abort(403, __("message.unauthorized_access"));
                }
            }
        }

        return $next($request);
    }
}
