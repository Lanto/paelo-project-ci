<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class MicrosoftController extends Controller
{
    /**
     * Redirige l'utilisateur vers Microsoft pour authentification
     */
    public function redirect($locale)
    {
        app()->setLocale($locale); // Gère la locale si nécessaire
        return Socialite::driver('microsoft')->redirect();
    }

    /**
     * Callback après authentification Microsoft
     */
    public function callback($locale)
    {
        app()->setLocale($locale);

        try {
            $microsoftUser = Socialite::driver('microsoft')->user();

            // Vérifie si l'utilisateur existe déjà
            $user = User::firstOrCreate(
                ['email' => $microsoftUser->getEmail()],
                [
                    'name' => $microsoftUser->getName() ?? $microsoftUser->getNickname(),
                    'password' => bcrypt(Str::random(16)), // mot de passe aléatoire
                    'avatar' => $microsoftUser->getAvatar(),
                ]
            );

            Auth::login($user, true);

            return redirect()->intended('/dashboard'); // redirige vers tableau de bord

        } catch (\Exception $e) {
            return redirect("/$locale/login")->withErrors('Impossible de se connecter via Microsoft.');
        }
    }
}
