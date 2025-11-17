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

<div class="header">
    <h1>Compte bloqué<br>Account Blocked</h1>
</div>

<div class="content" style="padding: 20px 0;">
    <h2>Bonjour {{ $user->fname }},</h2>

    <p>Nous vous informons que votre compte a été temporairement bloqué pour des raisons de sécurité.</p>

    <p>Pour des raisons de sécurité, votre mot de passe a été réinitialisé. Voici vos nouvelles informations de connexion :</p>

    <ul>
        <li>Email : {{ $email }}</li>
        <li>{{__("auth.login_code", [], 'fr')}} : {{ $user->company->login_code }}</li>
        <li>Nouveau mot de passe : {{ $password }}</li>
    </ul>

    <p>Nous vous recommandons de changer votre mot de passe dès votre première connexion.</p>

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ $loginUrlFr }}" class="button">Se connecter maintenant</a>
    </p>

    <p>Si vous n'êtes pas à l'origine de cette action ou si vous avez des questions, veuillez contacter notre support immédiatement.</p>
</div>

<div class="content" style="padding: 20px 0;">
    <h2>Hello {{ $user->fname }},</h2>

    <p>We inform you that your account has been temporarily blocked for security reasons.</p>

    <p>For security reasons, your password has been reset. Here are your new login credentials:</p>

    <ul>
        <li>Email : {{ $email }}</li>
        <li>{{__("auth.login_code", [], 'en')}} : {{ $user->company->login_code }}</li>
        <li>New password : {{ $password }}</li>
    </ul>

    <p>We recommend that you change your password as soon as you log in.</p>

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ $loginUrlEn }}" class="button">Login now</a>
    </p>

    <p>If you did not initiate this action or have any questions, please contact our support immediately.</p>
</div>

<div class="footer">
    <p>© {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.</p>
    <p>
        <small>
            {{__("other.si_vous_ne_souhaiter_plus_recevoir_nos_emails")}} ,
            <a href="{{ url('/unsubscribe?email=' . $user->email) }}" style="color: #666;">
                {{__("other.cliquer_ici_pour_vous_desabonner")}}
            </a>
        </small>
    </p>
</div>
@endsection