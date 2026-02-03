<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class AccessMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {   
        if (Auth::check())
        {
            $route = $request->route();
            
            // Si la route n'existe pas ou n'a pas de nom, autoriser l'accès
            if (!$route || !$route->getName()) {
                return $next($request);
            }
            
            $route_name = $route->getName();
            $user_id = Auth::user()->id;
            
            // Récupérer le rôle directement depuis la base de données (plus fiable)
            $userRole = DB::table('users_roles')
                ->where('user_id', $user_id)
                ->value('role_id');
            
            $role_id = $userRole;
            
            // Si le rôle n'est pas défini, autoriser l'accès (évite les erreurs)
            if (!$role_id) {
                return $next($request);
            }
            
            $routes = DB::table('routes')
                            ->leftJoin('roles_routes', 'roles_routes.route_id', 'routes.id')
                            ->leftJoin('users_roles', 'users_roles.role_id', 'roles_routes.role_id')
                            ->where('users_roles.user_id', '=', $user_id)
                            ->where('routes.name', '=', $route_name)
                            ->select('routes.id')
                            ->first();
            if (!$routes)
            {
                // 403 - Interdit si le rôle n'est pas dans la liste autorisée
                if (!in_array($role_id, array(1, 2, 3, 4, 5, 6, 7, 8)))
                {
                    abort(403, __("message.unauthorized_access"));
                }
            }
        }
        return $next($request);
    }
}
