<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MicrosoftController extends Controller
{
    /**
     * Redirige l'utilisateur vers Microsoft pour authentification
     */
    public function redirect($locale)
    {
        try {
            app()->setLocale($locale);
            Log::info('Microsoft SSO redirect', ['locale' => $locale]);
            return Socialite::driver('microsoft')->redirect();
        } catch (\Exception $e) {
            Log::error('Microsoft redirect failed: ' . $e->getMessage());
            return redirect("/$locale/login")->withErrors('Microsoft redirection échouée.');
        }
    }

    /**
     * Callback après authentification Microsoft
     */
    public function callback($locale)
    {
        app()->setLocale($locale);

        try {
            $microsoftUser = Socialite::driver('microsoft')->user();

            Log::info('Microsoft SSO callback', [
                'email' => $microsoftUser->getEmail(),
                'name' => $microsoftUser->getName(),
            ]);

            // Chercher l'utilisateur par email
            $user = User::where('email', $microsoftUser->getEmail())->first();

            if (!$user) {
                // Créer automatiquement l'utilisateur
                $user = User::create([
                    'email' => $microsoftUser->getEmail(),
                    'fname' => $microsoftUser->getName() ?? 'User',
                    'lname' => '',
                    'username' => $microsoftUser->getEmail(),
                    'password' => bcrypt(Str::random(16)),
                    'status' => 1,
                    'is_deleted' => 0,
                    'company_id' => 1, // adapter selon ta logique
                ]);
                Log::info('New user created via Microsoft SSO', ['user_id' => $user->id]);
            }

            Auth::login($user, true);
            Log::info('User logged in via Microsoft SSO', ['user_id' => $user->id]);

            return redirect()->route('admin.dashboard', ['locale' => $locale])
                ->with('success', 'Connecté via Microsoft avec succès !');

        } catch (\Exception $e) {
            Log::error('Microsoft SSO Error: ' . $e->getMessage(), [
                'exception' => get_class($e),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect("/$locale/login")->withErrors('Connexion Microsoft échouée: ' . $e->getMessage());
        }
    }
}
