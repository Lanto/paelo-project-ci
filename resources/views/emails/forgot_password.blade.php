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
    <h1>Mot de passe oublié / Forgotten Password</h1>
</div>

<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <h2>Bonjour {{ $user->fname }},</h2>

    <p>Nous avons reçu une demande de réinitialisation de mot de passe pour votre compte.</p>

    <p>Voici vos informations de connexion temporaires :</p>

    <ul>
        <li>Email : {{ $email }}</li>
        <li>{{ __("auth.login_code", [], 'fr') }} : {{ $user->company->login_code }}</li>
        <li>Nouveau mot de passe temporaire : {{ $password }}</li>
    </ul>

    <p>Pour des raisons de sécurité, nous vous recommandons fortement de changer ce mot de passe dès votre première connexion.</p>

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ $loginUrlFr }}" class="button">Se connecter maintenant</a>
    </p>

    <p>Si vous n'avez pas demandé cette réinitialisation, veuillez contacter immédiatement notre support.</p>
</div>

<div class="content" style="padding: 20px 0;">
    <h2>Hello {{ $user->fname }},</h2>

    <p>We have received a request to reset your password for your account.</p>

    <p>Here are your temporary login credentials:</p>

    <ul>
        <li>Email : {{ $email }}</li>
        <li>{{ __("auth.login_code", [], 'en') }} : {{ $user->company->login_code }}</li>
        <li>Temporary password : {{ $password }}</li>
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
            {{ __("other.si_vous_ne_souhaiter_plus_recevoir_nos_emails") }} ,
            <a href="{{ url('/unsubscribe?email=' . $user->email) }}" style="color: #666;">
                {{ __("other.cliquer_ici_pour_vous_desabonner") }}
            </a>
        </small>
    </p>
</div>
@endsection