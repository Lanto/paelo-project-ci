@extends('emails.base')

@section('header-title')
    Demande de devis pour ajout de crédits / Request a quote to add credits
@endsection

@section('content')
<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <h2 style="color: #333; font-size: 20px; margin-bottom: 25px;">{{__("mail_training.bonjour", [], 'fr')}},</h2>

    <div style="margin: 30px 0;">
        <div style="background-color: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;">
            <p style="margin: 5px 0;"><strong>{{__("app.company_name", [], 'fr')}}</strong> : {{ $company_name }}</p>
            <p style="margin: 5px 0;"><strong>{{__("app.applicant_name", [], 'fr')}}</strong> : {{ $name }}</p>
            <p style="margin: 5px 0;"><strong>{{__("app.purchase_credit_dollar_amounts", [], 'fr')}} </strong>: {{ $amount }}</p>
            <p style="margin: 5px 0;">
                <strong>{{__("app.email", [], 'fr')}} </strong>: 
                <a href="mailto:{{ $email_request }}" style="color: #1a73e8; text-decoration: none;">{{ $email_request }}</a>
            </p>
            <p style="margin: 5px 0;"><strong>{{__("app.applicant_message", [], 'fr')}}</strong> : {{ $applicant_message }}</p>
        </div>
    </div>
</div>
@endsection