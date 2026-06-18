<?php

namespace App\Http\Requests\Auth;

use App\Models\Company;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Services\LogService;
use Illuminate\Validation\Rule;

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
    /*
    public function rules(): array
    {
        return [
            'company_id' => ['required', 'exists:companies,id'],
            'email' => ['required_without:username', 'string', 'email', 'exists:users,email'],
            'username' => ['required_without:email', 'string', 'exists:users,username'],
            'password' => ['required', 'string'],
        ];
    }
*/

    public function rules(): array
    {
        $this->setCompanyByCode();

        return [
            'company_id' => ['required', 'exists:companies,id'],
            'email' => [
                'required_without:username',
                'string',
                'email',
                Rule::exists('users', 'email')->where(function ($query) {
                    return $query->where('company_id', $this->input('company_id'))
                                 ->where('is_deleted', 0);
                }),
            ],
            'username' => [
                'required_without:email',
                'string',
                Rule::exists('users', 'username')->where(function ($query) {
                    return $query->where('company_id', $this->input('company_id'))
                                 ->where('is_deleted', 0);
                }),
            ],
            'password' => ['required', 'string'],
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

        $this->setCompanyByCode();

        // Vérifier si l'email est utilisé par plusieurs utilisateurs dans la même compagnie
        if ($this->inputType === 'email') {
            $duplicateCount = User::where('email', $this->input('email'))
                ->where('company_id', $this->input('company_id'))
                ->where('is_deleted', 0)
                ->count();

            if ($duplicateCount > 1) {
                throw ValidationException::withMessages([
                    'duplicate_email' => __('auth.use_username_instead'),
                ])->redirectTo(route('login', ['locale' => app()->getLocale()]));
            }
        }

        // Vérifier le statut de la compagnie (licence expirée, fermeture temporaire)
        $company = Company::find($this->input('company_id'));
        if ($company && $company->disabled && $company->disabled != 0) {
            $username = $this->input('username') ?? $this->input('email') ?? $this->input('input_type');
            // Seul strainer1 et administrator peuvent se connecter si la compagnie est désactivée
                $protectedUsernames = ['strainer1', 'administrator'];
                if (!in_array(strtolower(trim($username)), $protectedUsernames)) {
                $disabledType = (int) $company->disabled;
                if ($disabledType === 1) {
                    // Licence expirée
                    throw ValidationException::withMessages([
                        'company_disabled' => 'licence_expired',
                    ])->redirectTo(route('login', ['locale' => app()->getLocale()]));
                } elseif ($disabledType === 2) {
                    // Problème technique (maintenance)
                    throw ValidationException::withMessages([
                        'company_disabled' => 'technical_problem',
                    ])->redirectTo(route('login', ['locale' => app()->getLocale()]));
                } else {
                    // Fermeture temporaire (3)
                    throw ValidationException::withMessages([
                        'company_disabled' => 'temporary_shutdown',
                    ])->redirectTo(route('login', ['locale' => app()->getLocale()]));
                }
            }
        }

        // Vérifier si l'utilisateur existe avec le bon company_id (exclure les supprimés)
        $user = User::where($this->inputType, $this->input($this->inputType))
            ->where('company_id', $this->input('company_id'))
            ->where('is_deleted', 0)
            ->first();

        // Vérifier si l'utilisateur est inactif (status = 0)
        if ($user && $user->status == 0) {
            throw ValidationException::withMessages([
                'status' => 'Attention: Your company has temporarily stopped your connection to PAELO, please contact your supervisor for more information. Thank you !'
            ])->redirectTo(route('login', ['locale' => app()->getLocale()]));
        }

        // Vérifier si l'utilisateur est bloqué
        if ($user && $user->status == -10) {
            throw ValidationException::withMessages([
                'password' => __('auth.account_locked'),
            ]);
        }

        // Tentative d'authentification avec username/password + company_id (exclure les supprimés)
        if (!Auth::attempt([
            $this->inputType => $this->input($this->inputType),
            'password' => $this->input('password'),
            'company_id' => $this->input('company_id'),
            'is_deleted' => 0,
        ], $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            // Ajouter une tentative échouée et bloquer le compte après 3 échecs
            if ($user) {
                $user->failed_logins = ($user->failed_logins ?? 0) + 1;

                // Bloquer le compte après 3 tentatives échouées
                if ($user->failed_logins >= 3) {
                    $user->status = -10; // Status de compte bloqué
                    LogService::logAccountBlocked($user);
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
                        LogService::logLoginFailed($user, request()->ip(), __('auth.failed_two_attempts_left'));
                        throw ValidationException::withMessages([
                            'password' => __('auth.failed_two_attempts_left'),
                        ]);
                        break;
                    case 2:
                        LogService::logLoginFailed($user, request()->ip(), __('auth.failed_one_attempt_left'));
                        throw ValidationException::withMessages([
                            'password' => __('auth.failed_one_attempt_left'),
                        ]);
                        break;
                    default:
                        LogService::logLoginFailed($user, request()->ip(), __('auth.failed'));
                        throw ValidationException::withMessages([
                            'password' => trans('auth.failed'),
                        ]);
                        break;
                }
            }

            throw ValidationException::withMessages([
                'password' => trans('auth.failed'),
            ]);
        }

        // Réinitialiser les tentatives échouées après une connexion réussie
        $user = Auth::user();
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

    /**
     * setCompanyByCode
     */
    protected function setCompanyByCode()
    {
        $company = Company::where('login_code', $this->input('input_code'))->first();
        $company_id = $company ? $company->id : false;
        $this->merge(['company_id' => $company_id]);
    }
}
