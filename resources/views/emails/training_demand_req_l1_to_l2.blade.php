@extends('emails.base')

<!-- Demande de formation soumise par un 1er niveau : à envoyer au 2ème niveau --> 
 
@section('header-title')
    Nouvelle demande de formation / New training request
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

{{-- Version française --}}
<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">   
    <div style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
        <p>Une nouvelle demande de formation vient d'être soumise pour approbation.</p> 
        <p>Nom de la formation : {{ $training_name }}</p>
        <p>Nom de l'apprenti : {{ $trainee_name }}</p>
        <p>Nom du demandeur : {{ $applicant_name }}</p>
        <p>Traitement 2ème niveau : {{ $second_level_approval_name }}</p>
        <p>Traitement 3ème niveau : {{ $third_level_approval_name }}</p>
    </div>

    <div style="margin: 30px 0;">
        <p style="font-size: 16px; margin-bottom: 15px;">{{__("mail_training.log_into_your_account_approve_or_refuse", [], 'fr')}}</p>
        
        <div style="background-color: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;">
            <p style="margin: 5px 0;"><strong>{{__("app.company_name", [], 'fr')}}</strong> : {{ $user->company->name }}</p>
            <p style="margin: 5px 0;"><strong>{{__("auth.login_code", [], 'fr')}} </strong>: {{ $user->company->login_code }}</p>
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
<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">   
    <div style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
        <p>A new training demand has been submitted.</p> 
        <p>Training name : {{ $training_name }}</p>
        <p>Trainee : {{ $trainee_name }}</p>
        <p>Applicant : {{ $applicant_name }}</p>
        <p>2nd level treatment : {{ $second_level_approval_name }}</p>
        <p>3rd level treatment : {{ $third_level_approval_name }}</p>
    </div>

    <div style="margin: 30px 0;">
        <p style="font-size: 16px; margin-bottom: 15px;">{{__("mail_training.log_into_your_account_approve_or_refuse", [], 'en')}}</p>
        
        <div style="background-color: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;">
            <p style="margin: 5px 0;"><strong>{{__("app.company_name", [], 'en')}}</strong> : {{ $user->company->name }}</p>
            <p style="margin: 5px 0;"><strong>{{__("auth.login_code", [], 'en')}} </strong>: {{ $user->company->login_code }}</p>
            <p style="margin: 5px 0;"><strong>{{__("app.username", [], 'en')}}</strong> : {{ $user->username }}</p>
        </div>

        <div style="text-align: center; margin: 25px 0;">
            <a href="{{ $loginUrlFr }}" style="background-color: #1976d2; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">{{__("mail_training.login", [], 'en')}}</a>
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
@endsection