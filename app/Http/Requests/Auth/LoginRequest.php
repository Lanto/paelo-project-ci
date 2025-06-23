<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class LoginRequest extends FormRequest
{
    protected $inputType;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'company_id' => ['required', 'exists:companies,id'],
            'email' => ['required_without:username', 'string', 'email', 'exists:users,email'],
            'username' => ['required_without:email', 'string', 'exists:users,username'],
            'password' => ['nullable', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        // Vérifier si l'utilisateur existe avec le bon company_id
        $user = User::where($this->inputType, $this->input($this->inputType))
                    ->where('company_id', $this->input('company_id'))
                    ->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'password' => trans('auth.failed'),
            ]);
        }

        // Vérifier si l'utilisateur est inactif (status = 0)
        if ($user->status == 0) {
            throw ValidationException::withMessages([
                'status' => 'Attention: Your company has temporarily stopped your connection to PAELO, please contact your supervisor for more information. Thank you !'
            ])->redirectTo(route('login', ['locale' => app()->getLocale()]));
        }

        // Vérifier si l'utilisateur est bloqué
        if ($user->status == -10) {
            throw ValidationException::withMessages([
                'password' => __('auth.account_locked'),
            ]);
        }

        // Si c'est le premier login (first_login = 1), on ne vérifie pas le mot de passe
        if ($user->first_login == 1) {
            // Connecter l'utilisateur directement par son ID, peu importe le mot de passe saisi
            Auth::loginUsingId($user->id, $this->boolean('remember'));

            // Réinitialiser les tentatives échouées
            $user->failed_logins = 0;
            $user->save();

            RateLimiter::clear($this->throttleKey());
            return;
        }

        // Pour les connexions normales, vérifier le mot de passe
        if (empty($this->input('password'))) {
            throw ValidationException::withMessages([
                'password' => 'Le mot de passe est requis.',
            ]);
        }

        // Tentative d'authentification avec username/password + company_id
        if (!Auth::attempt([
            $this->inputType => $this->input($this->inputType),
            'password' => $this->input('password'),
            'company_id' => $this->input('company_id')
        ], $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            // Ajouter une tentative échouée et bloquer le compte après 3 échecs
            $user->failed_logins = ($user->failed_logins ?? 0) + 1;

            // Bloquer le compte après 3 tentatives échouées
            if ($user->failed_logins >= 3) {
                $user->status = -10; // Status de compte bloqué
            }

            $user->save();

            // Si le compte vient d'être bloqué, afficher un message spécifique
            if ($user->status == -10) {
                throw ValidationException::withMessages([
                    'password' => __('auth.account_locked_after_attempts'),
                ]);
            }

            // Messages personnalisés selon le nombre de tentatives
            switch ($user->failed_logins) {
                case 1:
                    throw ValidationException::withMessages([
                        'password' => __('auth.failed_two_attempts_left'),
                    ]);
                    break;
                case 2:
                    throw ValidationException::withMessages([
                        'password' => __('auth.failed_one_attempt_left'),
                    ]);
                    break;
                default:
                    throw ValidationException::withMessages([
                        'password' => trans('auth.failed'),
                    ]);
                    break;
            }
        }

        // Vérification de l'entreprise
        $user = Auth::user();
        if ($user->company_id != $this->input('company_id')) {
            Auth::logout();
            throw ValidationException::withMessages([
                'company_id' => __('The selected company does not match your account.'),
            ]);
        }

        // Réinitialiser les tentatives échouées après une connexion réussie
        $user->failed_logins = 0;
        $user->save();

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string($this->inputType)) . '|' . $this->ip());
    }

    protected function prepareForValidation()
    {
        $this->inputType = filter_var($this->input('input_type'), FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $this->merge([$this->inputType => $this->input('input_type')]);
    }
}
