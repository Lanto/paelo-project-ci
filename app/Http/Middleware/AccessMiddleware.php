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
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 🔒 Ne traiter que les utilisateurs authentifiés
        if (!Auth::check()) {
            return $next($request);
        }

        $route = $request->route();
        
        // ✅ Ignorer les routes sans nom (évite les erreurs sur routes anonymes/maintenance)
        if (!$route || !$routeName = $route->getName()) {
            return $next($request);
        }

        $userId = Auth::id();
        
        // 🔑 Récupération fiable du rôle via requête directe (évite les problèmes de relations Eloquent)
        $roleId = DB::table('users_roles')
            ->where('user_id', $userId)
            ->value('role_id');

        // ✅ Si rôle non trouvé : autoriser (évite le blocage en cas d'incohérence DB)
        if (empty($roleId)) {
            return $next($request);
        }

        // 🚫 VÉRIFICATION 1 : Route explicitement interdite pour ce rôle ?
        if (ForbiddenRoute::where('route_name', $routeName)
            ->where('role_id', $roleId)
            ->exists()) {
            abort(403, __("message.unauthorized_access"));
        }

        // 🔍 VÉRIFICATION 2 : Route présente dans les permissions autorisées ?
        $routeAuthorized = DB::table('routes')
            ->join('roles_routes', 'roles_routes.route_id', '=', 'routes.id')
            ->join('users_roles', function ($join) use ($userId) {
                $join->on('users_roles.role_id', '=', 'roles_routes.role_id')
                     ->where('users_roles.user_id', '=', $userId);
            })
            ->where('routes.name', '=', $routeName)
            ->exists();

        // ❌ Bloquer SI : route non autorisée ET rôle hors whitelist [1-8]
        if (!$routeAuthorized && !in_array($roleId, [1, 2, 3, 4, 5, 6, 7, 8], true)) {
            abort(403, __("message.unauthorized_access"));
        }

        return $next($request);
    }
}