<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     */
    public function create($locale, $token, Request $request)
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    /**
     * Handle an incoming new password request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        
        $request->validate([
            'token' => ['required'],
            // 'security_question' => ['required'],
            // 'security_answer' => ['required'],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[0-9]).+$/',
                'confirmed'
            ],
        ], [
            'password.regex' => 'Le mot de passe doit contenir au moins 1 chiffre.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.'
        ]);

        // Récupérer l'utilisateur basé sur le token de réinitialisation
        $user = \App\Models\User::where('password_reset_token', $request->token)->first();
       
        
        // Vérifier si l'utilisateur existe et si la réponse à la question de sécurité est correcte
        // if (!$user || $user->security_question_id != $request->security_question || $user->security_answer != $request->security_answer) {
            if(!$user)
            {
                return back()
                    ->withErrors(['security_answer' => __('app.security_answer_incorrect')]);
            }
        // }

        // Mettre à jour le mot de passe de l'utilisateur sans toucher au status
        $user->update([
            'password' => Hash::make($request->password),
            'remember_token' => Str::random(60),
            'password_plain' => $request->password,
        ]);

        // Si c'était le premier login, mettre first_login à 0 (sans toucher au status)
        if ($user->first_login == 1) {
            $user->first_login = 0;
            $user->save();
        }

        event(new PasswordReset($user));

        return redirect()->route('login', ['locale' => app()->getLocale()])
                ->with('status', __('passwords.reset'));
    }
}
