<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Company;
use App\Models\Langs;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\User;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;
use App\Mail\PasswordResetMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use App\Services\LogService;
use Exception;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        // Récupérer toutes les entreprises depuis la base de données triées par ordre alphabétique
        $Companies = Company::orderBy('name')->get();

        // Récupérer toutes les langues
        $langs = Langs::all();

        $uri = App()->request->getRequestUri();
        $uris = explode("/", $uri);
        $lang = $uris[1];
        $lang = Langs::where("code", "=", $lang)->first();

        if (!$lang) {
            $lang = Lang::locale();
            $new_uri = $uri;
        } else {
            $lang = $lang->code;
            unset($uris[1]);
            $new_uri = implode("/", $uris);
        }
        $uri = $new_uri;
        App()->setlocale($lang);

        // Vérifier si l'utilisateur est redirigé avec le paramètre migrated=1
        $migrated = request()->query('migrated');
        $showMigrationMessage = $migrated == '1';

        $selectedCompany = old('company_id');
        if (!$selectedCompany) {
            $selectedCompany = session('selected_company');
        }

        // -----------------------------------------------------------
        // NOUVELLE LOGIQUE : VÉRIFICATION DU PARAMÈTRE D'URL
        // -----------------------------------------------------------
        $showMicrosoftSSO = false; // Par défaut, on cache le bouton

        // Définir le code spécifique requis dans l'URL
        $requiredCode = 'NEM2505bc';

        // Récupérer le paramètre 'login_code' de l'URL
        $currentLoginCode = request()->query('login_code');

        // Vérifier si le code actuel correspond au code spécifique
        if ($currentLoginCode === $requiredCode) {
            $showMicrosoftSSO = true;
        }

        // Passer les données à la vue
        return view('auth.login', compact('Companies', 'langs', 'uri', 'showMigrationMessage', 'selectedCompany', 'showMicrosoftSSO'));
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $user = $request->user();

        // Vérification du premier login (désactivé par défaut)
        if ($user->first_login == 1 && 0) {
            $user->password_reset_token = Str::random(60);
            $user->save();

            try {
                Mail::to($user->email)->send(new PasswordResetMail($user));
            } catch (Exception $e) {
                // Log erreur si besoin
            }

            /*
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login', ['locale' => app()->getLocale()])
            ->with('status', __("auth.first_login_message"));
        */
        }

        $request->session()->regenerate();

        // Mise à jour dernière connexion
        $user->update([
            'last_login_at' => now()->toDateTimeString(),
            'last_login_ip' => $request->getClientIp(),
        ]);

        // Fonction pour convertir lang (id ou code) en code (fr, en, pt...)
        $resolveLangCode = function ($lang) {
            if (is_numeric($lang)) {
                return \App\Models\Langs::where('id', $lang)->value('code') ?? 'fr';
            }
            return \App\Models\Langs::where('code', $lang)->value('code') ?? 'fr';
        };

        // Récupérer la langue choisie (input ou segment URL)
        $selectedLang = $request->input('lang') ?? $request->route('locale');

        if ($selectedLang && \App\Models\Langs::where('code', $selectedLang)->exists()) {
            $locale = $selectedLang;

            // Mettre à jour dans BDD si différent
            $currentLangCode = $resolveLangCode($user->lang);
            if ($currentLangCode !== $locale) {
                // On peut enregistrer soit l'id soit le code, ici on enregistre le code directement
                $user->lang = $locale;
                $user->save();
            }
        } elseif (!empty($user->lang)) {
            $locale = $resolveLangCode($user->lang);
        } else {
            $locale = 'fr';
            $user->lang = $locale;
            $user->save();
        }

        // Appliquer la langue dans l’app
        App::setLocale($locale);

        // Logger la connexion
        LogService::logLogin($user);

        // Redirection selon rôle
        if ($user->supervisor === 'Administrator') {
            return redirect(route('admin.dashboard', ['locale' => $locale]));
        }

        return redirect()->intended(route('admin.dashboard', ['locale' => $locale], absolute: false));
    }



    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // If we're logged in as another user, return to the original user instead of logging out
        if ($request->session()->has('original_user_id')) {
            $originalUser = User::find($request->session()->get('original_user_id'));
            Auth::login($originalUser);
            $request->session()->forget('original_user_id');
            return redirect()->route('admin.dashboard', ['locale' => App::currentLocale()]);
        }

        // Logger la déconnexion de l'utilisateur
        if (Auth::check()) {
            $user = Auth::user();
            if ($user instanceof \App\Models\User) {
                LogService::logLogout($user);
            }
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/' . App::currentLocale() . '');
    }
    protected function sendFailedLoginResponse(Request $request)
    {
        // Sauvegarder la compagnie sélectionnée en session
        if ($request->has('company_id')) {
            session(['selected_company' => $request->company_id]);
        }

        throw ValidationException::withMessages([
            $this->username() => [trans('auth.failed')],
        ]);
    }
    protected function authenticated(Request $request, $user)
    {
        // Nettoyer la session après connexion réussie
        session()->forget('selected_company');

        // Votre logique existante...
    }
}
