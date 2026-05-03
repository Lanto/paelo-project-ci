<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, int ...$roleIds): Response
    {

        $user = Auth::user();

        $userRoleId = DB::table('users_roles')
            ->where('user_id', $user->id)
            ->value('role_id');

        if (!in_array($userRoleId, $roleIds, true)) {
            abort(403, __("message.unauthorized_access"));
        }

        return $next($request);
    }
}
