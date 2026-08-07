@extends('emails.base')

@section('header-title')
    Carnet complété par l'instructeur / Apprentice Booklet completed by the instructor
@endsection

@section('content')
@php
    $loginCode = null;
    $userCompany = optional($user)->company ?? null;
    if ($userCompany && !empty($userCompany->login_code) && $userCompany->azureConnection && $userCompany->azureConnection->enabled) {
        $loginCode = $userCompany->login_code;
    }
    $loginSuffix = $loginCode ? '?login_code=' . $loginCode : '';
    $loginUrlFr = url('/fr/login' . $loginSuffix);
    $loginUrlEn = url('/en/login' . $loginSuffix);
    $traineeName = trim(($trainee->fname ?? '') . ' ' . ($trainee->lname ?? ''));
@endphp

{{-- Version française --}}
<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <h2 style="color: #333; font-size: 20px; margin-bottom: 25px;">{{ __('mail_training.bonjour', [], 'fr') }} <span style="color: #1976d2;">{{ $user->fname }}</span>,</h2>

    <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
        {{ __('mail_training.booklet_completed_by_instructor_message', [], 'fr') }}
    </p>

    <div style="background-color: #e3f2fd; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #1976d2; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 15px;">
            <p style="margin: 5px 0;"><strong>{{ __('app.training_name', [], 'fr') }} :</strong><br>
            <span style="font-size: 16px; color: #333;">{{ $training->name }}</span></p>
        </div>

        <div style="margin-bottom: 0;">
            <p style="margin: 5px 0;"><strong>{{ __('app.trainee', [], 'fr') }} :</strong><br>
            <span style="font-size: 16px; color: #333;">{{ $traineeName }}</span></p>
        </div>
    </div>

    <div style="margin: 30px 0;">
        <p style="font-size: 16px; margin-bottom: 15px;">{{ __('mail_training.log_into_your_account_booklet_complete', [], 'fr') }}</p>

        <div style="background-color: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;">
            <p style="margin: 5px 0 10px 0;"><strong>{{ __('mail_training.vos_identifiants', [], 'fr') }} :</strong></p>
            <p style="margin: 5px 0;"><strong>{{ __('app.company_name', [], 'fr') }}</strong> : {{ $user->company->name ?? '' }}</p>
            <p style="margin: 5px 0;"><strong>{{ __('auth.login_code', [], 'fr') }}</strong> : {{ $user->company->login_code ?? '' }}</p>
            <p style="margin: 5px 0;"><strong>{{ __('app.username', [], 'fr') }}</strong> : {{ $user->username }}</p>
        </div>

        <div style="text-align: center; margin: 25px 0;">
            <a href="{{ $loginUrlFr }}" style="background-color: #1976d2; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">{{ __('mail_training.login', [], 'fr') }}</a>
        </div>
    </div>
</div>

{{-- English Version --}}
<div class="content" style="padding: 20px 0;">
    <h2 style="color: #333; font-size: 20px; margin-bottom: 25px;">{{ __('mail_training.bonjour', [], 'en') }} <span style="color: #1976d2;">{{ $user->fname }}</span>,</h2>

    <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
        {{ __('mail_training.booklet_completed_by_instructor_message', [], 'en') }}
    </p>

    <div style="background-color: #e3f2fd; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #1976d2; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 15px;">
            <p style="margin: 5px 0;"><strong>{{ __('app.training_name', [], 'en') }} :</strong><br>
            <span style="font-size: 16px; color: #333;">{{ $training->name }}</span></p>
        </div>

        <div style="margin-bottom: 0;">
            <p style="margin: 5px 0;"><strong>{{ __('app.trainee', [], 'en') }} :</strong><br>
            <span style="font-size: 16px; color: #333;">{{ $traineeName }}</span></p>
        </div>
    </div>

    <div style="margin: 30px 0;">
        <p style="font-size: 16px; margin-bottom: 15px;">{{ __('mail_training.log_into_your_account_booklet_complete', [], 'en') }}</p>

        <div style="background-color: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;">
            <p style="margin: 5px 0 10px 0;"><strong>{{ __('mail_training.vos_identifiants', [], 'en') }} :</strong></p>
            <p style="margin: 5px 0;"><strong>{{ __('app.company_name', [], 'en') }}</strong> : {{ $user->company->name ?? '' }}</p>
            <p style="margin: 5px 0;"><strong>{{ __('auth.login_code', [], 'en') }}</strong> : {{ $user->company->login_code ?? '' }}</p>
            <p style="margin: 5px 0;"><strong>{{ __('app.username', [], 'en') }}</strong> : {{ $user->username }}</p>
        </div>

        <div style="text-align: center; margin: 25px 0;">
            <a href="{{ $loginUrlEn }}" style="background-color: #1976d2; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">{{ __('mail_training.login', [], 'en') }}</a>
        </div>
    </div>
</div>
@endsection
