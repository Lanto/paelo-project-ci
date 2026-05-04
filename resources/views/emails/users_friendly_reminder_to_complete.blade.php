@extends('emails.base')

@section('header-title')
    Rappel d'accès à l'application / App Access Reminder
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

<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <h2>Bonjour {{ $user->fname }},</h2>

    <p>Ceci est un aimable rappel que vous avez des formations qui doivent être complétées dans PAELO.</p>

    <p>Nous vous invitons à vous connecter et à compléter vos formations, en cliquant sur le lien suivant:</p>

    @if(!empty($managerMessage ?? null))
        <p style="margin-top: 24px;"><strong>Message du responsable de la compagnie&nbsp;:</strong></p>
        <p style="white-space: pre-wrap; margin-top: 8px;">{{ $managerMessage }}</p>
    @endif

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ $loginUrlFr }}" class="button">Se connecter maintenant</a>
    </p>

    <p>Voici vos informations :</p>
    <ul>
        <li>{{ __("other.company_name", [], 'fr') }} : {{ $user->company->name }}</li>
        <li>{{ __("auth.login_code", [], 'fr') }} : {{ $user->company->login_code }}</li>
        <li>{{ __("app.username", [], 'fr') }} : {{ $user->username }}</li>
    </ul>

    <p>Merci et bon succès.</p>

    <p>Si vous avez des questions, n'hésitez pas à nous contacter.</p>
</div>

<div class="content" style="padding: 20px 0;">
    <h2>Hello {{ $user->fname }},</h2>

    <p>This is a friendly reminder that you have training courses that must be completed in PAELO.</p>

    <p>We invite you to log in and complete your training courses by clicking on the following link:</p>

    @if(!empty($managerMessage ?? null))
        <p style="margin-top: 24px;"><strong>Message from the company manager:</strong></p>
        <p style="white-space: pre-wrap; margin-top: 8px;">{{ $managerMessage }}</p>
    @endif

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ $loginUrlEn }}" class="button">Login now</a>
    </p>

    <p>Here are your information :</p>
    <ul>
        <li>{{ __("other.company_name", [], 'en') }} : {{ $user->company->name }}</li>
        <li>{{ __("auth.login_code", [], 'en') }} : {{ $user->company->login_code }}</li>
        <li>{{ __("app.username", [], 'en') }} : {{ $user->username }}</li>
    </ul>

    <p>Thank you and good success.</p>

    <p>If you have any questions, please contact us.</p>
</div>
@endsection