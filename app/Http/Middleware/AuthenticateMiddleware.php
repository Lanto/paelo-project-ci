<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateMiddleware extends Authenticate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string[]  ...$guards
     * @return mixed
     *
     * @throws \Illuminate\Auth\AuthenticationException
     */
    public function handle($request, Closure $next, ...$guards)
    {
        if (!Auth::check())
        {
            $locale = $request->segment(1);
            if (!in_array($locale, config('languages')))
            {
                $locale = env('APP_LOCALE', 'en');
            }
            // return redirect()->route('login', $locale);
        }

        if (Auth::check() 
        && $this->checkUser()
        && $request->route()->getName() !== 'users.changePassword' 
        && $request->route()->getName() !== 'users.updatePassword' 
        && $request->route()->getName() !== 'logout') {
            // Si l'utilisateur est connecté et son status est 3
            // Rediriger vers la page de changement de mot de passe
            // Utiliser la langue de l'utilisateur connecté
            $userLang = Auth::user()->lang;
            
            // Si la langue est un ID numérique, récupérer le code de langue
            if (is_numeric($userLang)) {
                $langModel = \App\Models\Langs::find($userLang);
                $userLocale = $langModel ? $langModel->code : 'fr';
            } else {
                // Si c'est déjà un code de langue (fr, en, es, pt)
                $userLocale = $userLang ?: 'fr';
            }
            
            return redirect()->route('users.changePassword', [
                'locale' => $userLocale,
                'id' => Auth::user()->id
            ]);
        }
        $this->authenticate($request, $guards);

        return $next($request);
    }

    private function checkUser(){
        // Vérifier si l'utilisateur est connecté et son status est 3
        // complet champs security_question et security_answer
        if (Auth::user()->status === 3 || (Auth::user()->security_question_id === null && Auth::user()->security_answer === null)) {
            return true;
        }
        return false;
    }

    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            $locale = $request->segment(1) ?? config('app.locale', 'en');
            return route('login', ['locale' => $locale]);
        }
    }

}
