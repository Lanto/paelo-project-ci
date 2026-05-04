@extends('emails.base')

@section('header-title')
    @switch($training_type)
    @case('training_group')
        Nouvelle groupe de formation assignée / New group training assigned
        @break
    @case('job_itinerary')
        Nouvelle parcours de formation assignée / New job itinerary assigned
        @break
    @case('department')
        Nouvelle département de formation assignée / New department training assigned
        @break
    @default
        Nouvelle groupe de formation assignée / New group training assigned
    @endswitch
@endsection

@section('content')
@php
    // URLs de connexion — login_code uniquement si la company a une connexion Azure active
    $loginCode = null;
    $userCompany = optional($user)->company ?? null;
    if ($userCompany && !empty($userCompany->login_code) && $userCompany->azureConnection && $userCompany->azureConnection->enabled) {
        $loginCode = $userCompany->login_code;
    }
    $loginSuffix = $loginCode ? '?login_code=' . $loginCode : '';
    $loginUrlFr = url('/fr/login' . $loginSuffix);
    $loginUrlEn = url('/en/login' . $loginSuffix);
@endphp

<div class="content" style="padding: 20px 0;">
    {{-- Salutation personnalisée --}}
    <h2 style="color: #333; font-size: 20px; margin-bottom: 25px;">{{__("mail_training.bonjour", [], 'fr')}} <span style="color: #1976d2;">{{ $user->fname }}</span>,</h2>

    {{-- Message principal --}}
    @switch($training_type)
        @case('training_group')
            <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">{{__("mail_training.vous_avez_ete_assigne_a_la_groupe_formation", [], 'fr')}}</p>
            @break
        @case('job_itinerary')
            <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">{{__("mail_training.vous_avez_ete_assigne_au_parcours_de_formation", [], 'fr')}}</p>
            @break
        @case('department')
            <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">{{__("mail_training.vous_avez_ete_assigne_au_departement_de_formation", [], 'fr')}}</p>
            @break
    @endswitch

    {{-- Instructions de connexion --}}
    <div style="margin: 30px 0;">
        <p style="font-size: 16px; margin-bottom: 15px;">{{__("mail_training.log_into_your_account", [], 'fr')}}</p>
        
        {{-- Informations de connexion --}}
        <div style="background-color: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;">  
            <p style="margin: 5px 0;"><strong>{{__("auth.login_code", [], 'fr')}}</strong> : {{ $user->company->login_code }}</p>
            <p style="margin: 5px 0;"><strong>{{__("app.company_name", [], 'fr')}}</strong> : {{ $user->company->name }}</p>
            <p style="margin: 5px 0;"><strong>{{__("app.username", [], 'fr')}}</strong> : {{ $user->username }}</p>
        </div>

        {{-- Bouton login --}}
        <div style="text-align: center; margin: 25px 0;">
            <a href="{{ $loginUrlFr }}" style="background-color: #1976d2; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">{{__("mail_training.login", [], 'fr')}}</a>
        </div>
    </div>

    {{-- Note importante --}}
    <div style="background-color: #fff3e0; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #f57c00;">
        <p style="color: #f57c00; font-weight: bold; margin: 0 0 15px 0; font-size: 16px;">{{__("mail_training.important", [], 'fr')}} :</p>
        <ul style="margin: 0; padding-left: 20px; color: #333;">
            <li style="margin-bottom: 10px;">{{__("mail_training.first_connection_check_temp_password", [], 'fr')}}</li>
            <li style="margin-bottom: 10px;">{{__("mail_training.use_personal_password", [], 'fr')}}</li>
            <li>{{__("mail_training.forgot_password_click_link", [], 'fr')}}</li>
        </ul>
    </div>

    {{-- Support --}}
    <div style="text-align: center; margin-top: 30px; padding: 20px; background-color: #f5f5f5; border-radius: 8px;">
        <p style="margin: 0;">{{__("mail_training.si_vous_avez_des_questions", [], 'fr')}}</p>
        <a href="mailto:support@paelo.ca" style="color: #1976d2; text-decoration: none; font-weight: bold; display: inline-block; margin-top: 10px;">support@paelo.ca</a>
    </div>
</div>

<div class="content" style="padding: 20px 0;">
    {{-- Salutation personnalisée --}}
    <h2 style="color: #333; font-size: 20px; margin-bottom: 25px;">{{__("other.bonjour", [], 'en')}} <span style="color: #1976d2;">{{ $user->fname }}</span>,</h2>

    {{-- Message principal --}}
    @switch($training_type)
        @case('training_group')
            <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">{{__("mail_training.vous_avez_ete_assigne_a_la_groupe_formation", [], 'en')}}</p>
            @break
        @case('job_itinerary')
            <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">{{__("mail_training.vous_avez_ete_assigne_au_parcours_de_formation", [], 'en')}}</p>
            @break
        @case('department')
            <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">{{__("mail_training.vous_avez_ete_assigne_au_departement_de_formation", [], 'en')}}</p>
            @break
    @endswitch

    {{-- Instructions de connexion --}}
    <div style="margin: 30px 0;">
        <p style="font-size: 16px; margin-bottom: 15px;">{{__("mail_training.log_into_your_account", [], 'en')}}</p>
        
        {{-- Informations de connexion --}}
        <div style="background-color: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;">
            <p style="margin: 5px 0;"><strong>{{__("auth.login_code", [], 'en')}}</strong> : {{ $user->company->login_code }}</p>
            <p style="margin: 5px 0;"><strong>{{__("app.company_name", [], 'en')}}</strong> : {{ $user->company->name }}</p>
            <p style="margin: 5px 0;"><strong>{{__("app.username", [], 'en')}}</strong> : {{ $user->username }}</p>
        </div>

        {{-- Bouton login --}}
        <div style="text-align: center; margin: 25px 0;">
            <a href="{{ $loginUrlEn }}" style="background-color: #1976d2; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">{{__("mail_training.login", [], 'en')}}</a>
        </div>
    </div>

    {{-- Note importante --}}
    <div style="background-color: #fff3e0; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #f57c00;">
        <p style="color: #f57c00; font-weight: bold; margin: 0 0 15px 0; font-size: 16px;">{{__("mail_training.important", [], 'en')}} :</p>
        <ul style="margin: 0; padding-left: 20px; color: #333;">
            <li style="margin-bottom: 10px;">{{__("mail_training.first_connection_check_temp_password", [], 'en')}}</li>
            <li style="margin-bottom: 10px;">{{__("mail_training.use_personal_password", [], 'en')}}</li>
            <li>{{__("mail_training.forgot_password_click_link", [], 'en')}}</li>
        </ul>
    </div>

    {{-- Support --}}
    <div style="text-align: center; margin-top: 30px; padding: 20px; background-color: #f5f5f5; border-radius: 8px;">
        <p style="margin: 0;">{{__("mail_training.si_vous_avez_des_questions", [], 'en')}}</p>
        <a href="mailto:support@paelo.ca" style="color: #1976d2; text-decoration: none; font-weight: bold; display: inline-block; margin-top: 10px;">support@paelo.ca</a>
    </div>
</div>

@endsection