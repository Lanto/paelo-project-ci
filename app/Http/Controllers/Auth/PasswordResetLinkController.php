<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;
use App\Models\Company;
use App\Models\User;
use App\Helper\MailHelper;
use App\Mail\PasswordResetMail;
use App\Services\LogService;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;


class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        $companies = Company::orderBy('name')->get();
        return view('auth.forgot-password', compact('companies'));
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $this->setCompanyByCode($request);

        $request->validate([
            'company' => ['required', 'exists:companies,id'],
            'username' => ['required', 'string'],
        ]);
        
        $user = User::where('username', $request->username)
                   ->where('company_id', $request->company)
                   ->where('is_deleted', 0)
                   ->first();

        

        if (!$user) {
            return back()->withInput()
                ->withErrors(['username' => __('auth.user_not_found')]);
        }

        // Vérifier si l'utilisateur est inactif (status = 0)
        if ($user && $user->status == 0) {
            throw ValidationException::withMessages([
                'status' => __('auth.company_temporarily_stopped_connection')
            ]);
        }

        $user->password_reset_token = Str::random(60);
        $user->save();

        LogService::logAccountReinitializedPassword($user);

        try {
            $this->sendPasswordResetLink($user);
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('popup_warning', __('auth.unblock_notification_not_sent_invalid_email'));
        }

        return back()->with('status', __('WE HAVE SENT AN ACCOUNT RECOVERY LINK TO THE EMAIL ADDRESS ASSOCIATED WITH YOUR ACCOUNT. WE INVITE YOU TO CHECK YOUR INBOX AND ALSO YOUR JUNK MAIL IF NECESSARY.'));
                    
    }

    private function sendPasswordResetLink(User $user)
    {
        // Envoyer au courriel existant (email principal ou email2)
        $email = $user->email ?: $user->email2;
        $cc = null;
        
        // Si les deux emails existent et sont différents, mettre l'autre en CC
        if ($user->email && $user->email2 && $user->email !== $user->email2) {
            $cc = $user->email2;
        }

        if (!$email) {
            throw new \Exception(__('app.no_email_found'));
        }

        $result = MailHelper::send($email, new PasswordResetMail($user), $cc, 'Password reset - user: ' . $email);
        
        if (!$result['success']) {
            throw new \Exception($result['message']);
        }
    }
    
    /**
     * setCompanyByCode
     */
    protected function setCompanyByCode($request)
    {
        $company = Company::where('login_code', $request->input('login_code'))->first();
        $company_id = $company ? $company->id : false;
        $request->merge(['company' => $company_id]);
    }
}
