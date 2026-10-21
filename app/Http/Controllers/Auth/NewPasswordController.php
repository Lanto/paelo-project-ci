<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Langs;
use App\Models\User;
use App\Services\LogService;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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
            'login_code' => ['required', 'string'],
            'username' => ['required', 'string'],
            'security_question' => ['required', 'in:'.implode(',', array_keys(User::SECURITY_QUESTIONS))],
            'security_answer' => ['required', 'string', 'min:3', 'max:64'],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[0-9]).+$/',
                'confirmed'
            ],
        ], [
            'password.regex' => __('auth.password_must_contain_digit'),
            'password.min' => __('auth.password_min_8_chars'),
            'security_answer.min' => __('auth.security_answer_min'),
        ]);

        $company = Company::where('login_code', $request->login_code)->first();
        $user = $company
            ? User::where('password_reset_token', $request->token)
                ->where('company_id', $company->id)
                ->where('username', $request->username)
                ->where('is_deleted', 0)
                ->first()
            : null;

        if (!$user) {
            return back()
                ->withInput()
                ->withErrors(['username' => __('auth.invalid_credentials')]);
        }

        $attributes = [
            'password' => Hash::make($request->password),
            'remember_token' => Str::random(60),
            'password_plain' => $request->password,
            'password_reset_token' => null,
            'security_question_id' => $request->security_question,
            'security_answer' => $request->security_answer,
        ];

        // Le formulaire de réinitialisation a déjà recueilli le mot de passe
        // et la question de sécurité. Un statut 3 renverrait sinon vers ce formulaire.
        if ((int) $user->status === User::STATUS_PASSWORDCHANGE) {
            $attributes['status'] = User::STATUS_ACTIVE;
        }

        $user->update($attributes);

        if ($user->first_login == 1) {
            $user->first_login = 0;
            $user->save();
        }

        event(new PasswordReset($user));

        Auth::login($user);
        $request->session()->regenerate();

        $user->update([
            'last_login_at' => now()->toDateTimeString(),
            'last_login_ip' => $request->getClientIp(),
        ]);

        $locale = $request->route('locale') ?: app()->getLocale();
        if (!Langs::where('code', $locale)->exists()) {
            $locale = 'fr';
        }
        App::setLocale($locale);

        LogService::logLogin($user);

        if ($user->supervisor === 'Administrator') {
            return redirect(route('admin.dashboard', ['locale' => $locale]));
        }

        return redirect()->intended(route('admin.dashboard', ['locale' => $locale], absolute: false));
    }
}
