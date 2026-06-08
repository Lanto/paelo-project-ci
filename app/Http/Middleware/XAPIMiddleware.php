<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class XAPIMiddleware
{
    /**
     * Handle an incoming request.
     * 
     * This middleware allows xAPI requests to bypass normal auth/access middleware
     * and use their own Basic Auth header authentication instead.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        \Illuminate\Support\Facades\Log::info('XAPIMiddleware: ' . $request->method() . ' ' . $request->path());
        
        // xAPI routes use their own authentication via Authorization: Basic header
        // No additional middleware processing needed
        return $next($request); 
    }
}
