<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;
use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\PasswordResetMail;
use Illuminate\Support\Str;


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
        $request->validate([
            'company' => ['required'],
            'username' => ['required', 'string'],
        ]);

        $user = User::where('username', $request->username)->first();
        $user->password_reset_token = Str::random(60);
        $user->save();

        if (!$user) {
            return back()->withInput()
                ->withErrors(['username' => __('We can\'t find a user with that username.')]);
        }

        $this->sendPasswordResetLink($user);

        return back()->with('status', __('WE HAVE SENT AN ACCOUNT RECOVERY LINK TO THE EMAIL ADDRESS ASSOCIATED WITH YOUR ACCOUNT. WE INVITE YOU TO CHECK YOUR INBOX AND ALSO YOUR JUNK MAIL IF NECESSARY.'));
                    
    }

    private function sendPasswordResetLink(User $user)
    {
        Mail::to($user->email)->send(new PasswordResetMail($user));
    }
    
}
