@extends('emails.base')

@section('header-title')
    Réinitialisation du mot de passe / Password Reset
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

    <p>Votre mot de passe a été réinitialisé avec succès.</p>

    <p>Voici vos nouvelles informations de connexion :</p>

    <ul>
        <li>Email : {{ $email }}</li>
        <li>{{ __("auth.login_code", [], 'fr') }} : {{ $user->company->login_code }}</li>
        <li>Nouveau mot de passe : {{ $password }}</li>
    </ul>

    <p>Pour des raisons de sécurité, nous vous recommandons de changer ce mot de passe lors de votre prochaine connexion.</p>

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ $loginUrlFr }}" class="button">Se connecter maintenant</a>
    </p>

    <p>Si vous n'êtes pas à l'origine de cette réinitialisation, veuillez contacter notre support immédiatement.</p>
</div>

<div class="content" style="padding: 20px 0;">
    <h2>Hello {{ $user->fname }},</h2>

    <p>Your password has been reset successfully.</p>

    <p>Here are your new login credentials:</p>

    <ul>
        <li>Email : {{ $email }}</li>
        <li>{{ __("auth.login_code", [], 'en') }} : {{ $user->company->login_code }}</li>
        <li>New password : {{ $password }}</li>
    </ul>

    <p>We recommend that you change your password as soon as you log in.</p>

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ $loginUrlEn }}" class="button">Login now</a>
    </p>

    <p>If you did not initiate this action or have any questions, please contact our support immediately.</p>
</div>
@endsection