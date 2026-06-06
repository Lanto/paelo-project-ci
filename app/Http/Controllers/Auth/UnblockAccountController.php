<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\UnblockAccountMail;
use App\Models\Company;
use App\Models\Langs;
use App\Models\User;
use App\Helper\MailHelper;
use Illuminate\Http\Request;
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
        
        // Trouver l'utilisateur par entreprise et nom d'utilisateur (exclure les supprimés)
        $user = User::where('company_id', $validated['company_id'])
                    ->where('username', $validated['username'])
                    ->where('is_deleted', 0)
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
        
        // Envoyer le code par email (email principal ou email2)
        $email = $user->email ?: $user->email2;
        $cc = null;
        if ($user->email && $user->email2 && $user->email !== $user->email2) {
            $cc = $user->email2;
        }

        if ($email) {
            $result = MailHelper::send($email, new UnblockAccountMail($user), $cc, 'Unblock account - user: ' . $email);
            
            if (!$result['success']) {
                return redirect()->back()
                    ->withInput()
                    ->with('popup_warning', $result['message']);
            }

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
                $user->status = User::STATUS_PASSWORDCHANGE; // Statut pour changement de mot de passe
                
                $user->save();
                
                // Rediriger vers la page de définition de mot de passe personnel
                return redirect()->route('unblock.set-password', [
                    'locale' => $locale,
                    'user_id' => $user_id
                ])->with('success', __('auth.account_unblocked_set_password'));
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
        $email = $user->email ?: $user->email2;
        $cc = ($user->email && $user->email2 && $user->email !== $user->email2) ? $user->email2 : null;
        
        if ($email) {
            MailHelper::send($email, new \App\Mail\ReinitializePasswordMail($user, $tempPassword), $cc, 'Reinitialize password - user: ' . $email);
        }
    }

    /**
     * Affiche la page de définition de mot de passe personnel après déblocage.
     */
    public function showSetPasswordForm(Request $request, $locale, $user_id)
    {
        $user = User::find($user_id);
        
        if (!$user) {
            return redirect()->route('login', ['locale' => $locale])
                           ->with('error', __('auth.user_not_found'));
        }
        
        // Vérifier que l'utilisateur est dans le bon statut
        if ($user->status != User::STATUS_PASSWORDCHANGE) {
            return redirect()->route('login', ['locale' => $locale])
                           ->with('error', __('auth.invalid_request'));
        }
        
        // Récupérer toutes les langues pour le sélecteur de langue
        $langs = Langs::all();
        
        // Récupérer l'URI actuelle pour le sélecteur de langue
        $uri = str_replace('/'.$locale, '', $request->getRequestUri());
        
        return view('auth.set-password-after-unblock', [
            'user' => $user,
            'locale' => $locale,
            'langs' => $langs,
            'uri' => $uri,
        ]);
    }
    
    /**
     * Traite la définition du mot de passe personnel après déblocage.
     */
    public function setPassword(Request $request, $locale, $user_id)
    {
        $validated = $request->validate([
            'security_question' => 'required|string|max:64',
            'security_answer' => 'required|string|max:64|min:3',
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[0-9]).+$/',
                'confirmed'
            ],
        ], [
            'password.regex' => 'Le mot de passe doit contenir au moins 1 chiffre.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'security_answer.min' => 'La réponse à la question de sécurité doit comporter au moins 3 caractères.',
        ]);
        
        $user = User::find($user_id);
        
        if (!$user) {
            return redirect()->back()->with('error', __('auth.user_not_found'));
        }
        
        // Vérifier que l'utilisateur est dans le bon statut
        if ($user->status != User::STATUS_PASSWORDCHANGE) {
            return redirect()->route('login', ['locale' => $locale])
                           ->with('error', __('auth.invalid_request'));
        }
        
        // Mettre à jour le mot de passe et la question de sécurité
        $user->password = Hash::make($validated['password']);
        $user->password_plain = $validated['password'];
        $user->security_question_id = $validated['security_question'];
        $user->security_answer = $validated['security_answer'];
        $user->status = 1; // Statut actif
        $user->first_login = 0; // Marquer comme n'étant plus le premier login
        
        $user->save();
        
        return redirect()->route('login', ['locale' => $locale])
                        ->with('success', __('auth.password_set_successfully'));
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