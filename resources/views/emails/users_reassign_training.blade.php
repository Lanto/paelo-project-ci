@extends('emails.base')

@section('content')
@php
    // URLs par défaut
    $loginUrlFr = url('/fr/login');
    $loginUrlEn = url('/en/login');

    // Si company_id = 66 ou 69 → ajouter le login_code personnalisé
    if (isset($user->company_id) && in_array((string) $user->company_id, ['66', '69'])) {
        $loginUrlFr = url('/fr/login?login_code=NEM2505bc');
        $loginUrlEn = url('/en/login?login_code=NEM2505bc');
    }
@endphp

{{-- Version française --}}
<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <div class="header">
        <h1>{{__("mail_training.renouvellement_formation_assignee_title", [], 'fr')}} <br> {{__("mail_training.renouvellement_formation_assignee_title", [], 'en')}}</h1>
    </div>

    <h2 style="color: #333; font-size: 20px; margin-bottom: 25px;">{{__("mail_training.bonjour", [], 'fr')}} <span style="color: #1976d2;">{{ $user->fname }}</span>,</h2>

    <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">{{__("mail_training.renouvellement_formation_assignee", [], 'fr')}}</p>
    <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">{{__("mail_training.renouvellement_formation_description", [], 'fr')}}</p>

    <div style="background-color: #e3f2fd; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #1976d2; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <p style="font-size: 18px; color: #1976d2; font-weight: bold; margin: 0;">{{__("app.training_name", [], 'fr')}} :</p>
        <p style="font-size: 16px; margin: 10px 0 0 0; color: #333;">{{ $trainings->name }}</p>
    </div>

    <div style="margin: 30px 0;">
        <p style="font-size: 16px; margin-bottom: 15px;">{{__("mail_training.log_into_your_account", [], 'fr')}}</p>
        
        <div style="background-color: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;">
            <p style="margin: 5px 0;"><strong>{{__("auth.login_code", [], 'fr')}}</strong> : {{ $user->company->login_code }}</p>
            <p style="margin: 5px 0;"><strong>{{__("app.company_name", [], 'fr')}}</strong> : {{ $user->company->name }}</p>
            <p style="margin: 5px 0;"><strong>{{__("app.username", [], 'fr')}}</strong> : {{ $user->username }}</p>
        </div>

        <div style="text-align: center; margin: 25px 0;">
            <a href="{{ $loginUrlFr }}" style="background-color: #1976d2; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">{{__("mail_training.login", [], 'fr')}}</a>
        </div>
    </div>

    <div style="background-color: #fff3e0; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #f57c00;">
        <p style="color: #f57c00; font-weight: bold; margin: 0 0 15px 0; font-size: 16px;">{{__("mail_training.important", [], 'fr')}} :</p>
        <ul style="margin: 0; padding-left: 20px; color: #333;">
            <li style="margin-bottom: 10px;">{{__("mail_training.first_connection_check_temp_password", [], 'fr')}}</li>
            <li style="margin-bottom: 10px;">{{__("mail_training.use_personal_password", [], 'fr')}}</li>
            <li>{{__("mail_training.forgot_password_click_link", [], 'fr')}}</li>
        </ul>
    </div>
</div>

{{-- English Version --}}
<div class="content" style="padding: 20px 0;">
    <h2 style="color: #333; font-size: 20px; margin-bottom: 25px;">{{__("mail_training.bonjour", [], 'en')}} <span style="color: #1976d2;">{{ $user->fname }}</span>,</h2>

    <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">{{__("mail_training.renouvellement_formation_assignee", [], 'en')}}</p>
    <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">{{__("mail_training.renouvellement_formation_description", [], 'en')}}</p>

    <div style="background-color: #e3f2fd; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #1976d2; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <p style="font-size: 18px; color: #1976d2; font-weight: bold; margin: 0;">{{__("app.training_name", [], 'en')}} :</p>
        <p style="font-size: 16px; margin: 10px 0 0 0; color: #333;">{{ $trainings->name }}</p>
    </div>

    <div style="margin: 30px 0;">
        <p style="font-size: 16px; margin-bottom: 15px;">{{__("mail_training.log_into_your_account", [], 'en')}}</p>
        
        <div style="background-color: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;">
            <p style="margin: 5px 0;"><strong>{{__("auth.login_code", [], 'en')}}</strong> : {{ $user->company->login_code }}</p>
            <p style="margin: 5px 0;"><strong>{{__("app.company_name", [], 'en')}}</strong> : {{ $user->company->name }}</p>
            <p style="margin: 5px 0;"><strong>{{__("app.username", [], 'en')}}</strong> : {{ $user->username }}</p>
        </div>

        <div style="text-align: center; margin: 25px 0;">
            <a href="{{ $loginUrlEn }}" style="background-color: #1976d2; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">{{__("mail_training.login", [], 'en')}}</a>
        </div>
    </div>

    <div style="background-color: #fff3e0; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #f57c00;">
        <p style="color: #f57c00; font-weight: bold; margin: 0 0 15px 0; font-size: 16px;">{{__("mail_training.important", [], 'en')}} :</p>
        <ul style="margin: 0; padding-left: 20px; color: #333;">
            <li style="margin-bottom: 10px;">{{__("mail_training.first_connection_check_temp_password", [], 'en')}}</li>
            <li style="margin-bottom: 10px;">{{__("mail_training.use_personal_password", [], 'en')}}</li>
            <li>{{__("mail_training.forgot_password_click_link", [], 'en')}}</li>
        </ul>
    </div>
</div>

<div class="footer" style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee; text-align: center; color: #666;">
    <p style="margin: 0;">© {{ date('Y') }} {{ config('app.name') }}. {{__("mail_training.tous_droits_reserves")}}</p>
    <p style="margin: 10px 0 0 0; font-size: 12px;">
        <a href="{{ url('/unsubscribe?email=' . $user->email) }}" style="color: #666; text-decoration: underline;">{{__("other.cliquer_ici_pour_vous_desabonner")}}</a>
    </p>
</div>
@endsection