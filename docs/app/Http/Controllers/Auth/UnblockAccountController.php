<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\UnblockAccountMail;
use App\Models\Company;
use App\Models\Langs;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;

class UnblockAccountController extends Controller
{
    /**
     * Affiche le formulaire de déblocage de compte.
     */
    public function showUnblockForm(Request $request, $locale)
    {  // Récupérer toutes les entreprises pour le dropdown triées par ordre alphabétique
        $companies = Company::orderBy('name')->get();
        
        // Récupérer toutes les langues pour le sélecteur de langue
        $langs = Langs::all();
        
        // Récupérer l'URI actuelle pour le sélecteur de langue
        $uri = str_replace('/'.$locale, '', $request->getRequestUri());
        
        return view('auth.unblock-account', [
            'companies' => $companies,
            'locale' => $locale,
            'langs' => $langs,
            'uri' => $uri,
            'user_id' => $request->user_id ?? null
        ]);
    }
    
    /**
     * Traite la demande de code de déblocage.
     */
    public function requestUnblockCode(Request $request, $locale)
    {
        $this->setCompanyByCode($request);
        
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'username' => 'required|string',
        ]);
        
        // Trouver l'utilisateur par entreprise et nom d'utilisateur
        $user = User::where('company_id', $validated['company_id'])
                    ->where('username', $validated['username'])
                    ->first();
        
        if (!$user) {
            return redirect()->back()->withInput()->with('error', __('auth.user_not_found'));
        }
        
        if ($user->status != -10) {
            return redirect()->back()->withInput()->with('error', __('auth.account_not_locked'));
        }
        
        // Générer et sauvegarder un nouveau code de déblocage
        $user->unblock_code = random_int(100000, 999999);
        $user->unblock_code_time = now();
        $user->save();
        
        // Envoyer le code par email
        if ($user->email) {
            Mail::to($user->email)->send(new UnblockAccountMail($user));
            return redirect()->route('unblock.account', [
                'locale' => $locale, 
                'code' => 1, 
                'user_id' => $user->id
            ])->with('success', __('auth.unblock_code_sent'));
        } else {
            return redirect()->back()->withInput()->with('error', __('auth.no_email_found'));
        }
    }
    
    /**
     * Vérifier le code de déblocage et débloquer le compte.
     */
    public function verifyUnblockCode(Request $request, $locale, $user_id)
    {
        $validated = $request->validate([
            'code' => 'required|numeric',
        ]);
        
        $user = User::find($user_id);
        
        if (!$user) {
            return redirect()->back()->with('error', __('auth.user_not_found'));
        }
        
        // Vérifier si le code est toujours valide (dans les 5 heures)
        if ($user->unblock_code_time && 
            strtotime($user->unblock_code_time) + (5 * 3600) > time()) {
            
            // Vérifier si le code correspond
            if ($validated['code'] == $user->unblock_code) {
                // Réinitialiser le verrouillage du compte
                $user->unblock_code = 0;
                $user->unblock_code_time = null;
                $user->failed_logins = 0;
                $user->status = 1; // Statut actif
                
                
                // Générer un nouveau mot de passe temporaire
                $tempPassword = $this->generateSecurePassword();
                $user->password = Hash::make($tempPassword);
                $user->password_plain = $tempPassword;
                
                $user->save();
                
                // Envoyer le mot de passe temporaire par email
                $this->sendReinitializePasswordEmail($user, $tempPassword);
                
                return redirect()->route('login', ['locale' => $locale])
                                ->with('success', __('auth.account_unblocked_password_sent'));
            }
            
            return redirect()->back()->with('error', __('auth.invalid_unblock_code'));
        }
        
        return redirect()->back()->with('error', __('auth.unblock_code_expired'));
    }
    
    /**
     * Générer un mot de passe sécurisé.
     */
    private function generateSecurePassword($length = 10)
    {
        $uppercaseChars = 'ABCDEFGHJKLMNPQRSTUVWXYZ'; // Sans 'O'
        $lowercaseChars = 'abcdefghijkmnpqrstuvwxyz'; // Sans 'o'
        $numbers = '123456789'; // Sans '0'
        
        // S'assurer d'avoir au moins un caractère de chaque type
        $password = '';
        $password .= $uppercaseChars[random_int(0, strlen($uppercaseChars) - 1)];
        $password .= $lowercaseChars[random_int(0, strlen($lowercaseChars) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];
        
        // Créer le reste du mot de passe
        $allChars = $uppercaseChars . $lowercaseChars . $numbers;
        for ($i = 3; $i < $length; $i++) {
            $password .= $allChars[random_int(0, strlen($allChars) - 1)];
        }
        
        // Mélanger le mot de passe pour éviter les modèles prévisibles
        $password = str_shuffle($password);
        
        return $password;
    }
    
    /**
     * Envoyer un email de réinitialisation de mot de passe.
     */
    private function sendReinitializePasswordEmail(User $user, $tempPassword)
    {
        Mail::to($user->email)->send(new \App\Mail\ReinitializePasswordMail($user, $tempPassword));
    }

    /**
     * setCompanyByCode
     */
    protected function setCompanyByCode($request)
    {
        $company = Company::where('login_code', $request->input('login_code'))->first();
        $company_id = $company ? $company->id : false;
        $request->merge(['company_id' => $company_id]);
    }
} 