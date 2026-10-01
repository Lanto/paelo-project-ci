<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Langs;
use App\Mail\ContactFormMail;
use App\Rules\CaptchaRule;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ContactFormController extends Controller
{
    public function cantConnect(Request $request, $locale)
    {
        $langs = Langs::all();
        $uri = str_replace('/'.$locale, '', $request->getRequestUri());

        return view('auth.cant-connect', [
            'langs' => $langs,
            'uri' => $uri,
        ]);
    }

    public function create()
    {
        $companies = Company::orderBy('name')->get();
        return view('auth.contact-form', compact('companies'));
    }

    public function store(Request $request)
    {
        $this->setCompanyByCode($request);
        
        // Validate the request data
        $validated = $request->validate([
            'company' => 'required|exists:companies,id',
            'lname' => 'required|string|max:255',
            'fname' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'username' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'captcha' => ['required', new CaptchaRule()]
        ], [
            'captcha.required' => __('auth.captcha_required'),
        ]);

        // Get company name
        $company = Company::find($validated['company']);
        $validated['company_name'] = $company->name;

        // Send email to support
        $this->sendContactForm('support@paelo.ca', $validated);

        // Redirect back with success message
        return redirect()->back()->with([
            'status' => 'Votre message a été envoyé à support@paelo.ca. Nous nous en occuperons et vous recevrez une réponse dans votre boîte de réception bientôt.',
            'status_type' => 'success'
        ]);
    }

    private function sendContactForm($email, $data)
    {
        Mail::to($email)->send(new ContactFormMail($email, $data));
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

