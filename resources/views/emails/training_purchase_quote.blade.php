@extends('emails.base')

@section('content')
<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <div class="header">
        <h1>{{ __("app.training_purchase_quote_subject", [], 'fr') }}</h1>
    </div>

    <h2 style="color: #333; font-size: 20px; margin-bottom: 25px;">{{__("mail_training.bonjour", [], 'fr')}},</h2>

    <div style="margin: 30px 0;">
        <div style="background-color: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;">
            <p style="margin: 5px 0;"><strong>{{__("app.company_name", [], 'fr')}}</strong> : {{ $company_name }}</p>
            <p style="margin: 5px 0;"><strong>{{__("app.applicant_name", [], 'fr')}}</strong> : {{ $name }}</p>
            <p style="margin: 5px 0;"><strong>{{__("app.purchase_credit_dollar_amounts", [], 'fr')}} </strong>: {{ $amount }}</p>
            <p style="margin: 5px 0;"><strong>{{__("app.applicant_message", [], 'fr')}}</strong> : {{ $message }}</p>
        </div>
    </div>

    <div class="footer" style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee; text-align: center; color: #666;">
        <p style="margin: 0;">© {{ date('Y') }} {{ config('app.name') }}. {{__("mail_training.tous_droits_reserves")}}</p>
    </div>
</div>
@endsection