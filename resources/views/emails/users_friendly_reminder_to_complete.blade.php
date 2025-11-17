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
    <h1>Rappel d'accès à l'application / App Access Reminder</h1>
</div>

<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <h2>Bonjour {{ $user->fname }},</h2>

    <p>Ceci est un aimable rappel que vous avez des formations qui doivent être complétées dans PAELO.</p>

    <p>Nous vous invitons à vous connecter et à compléter vos formations, en cliquant sur le lien suivant:</p>

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ $loginUrlFr }}" class="button">Se connecter maintenant</a>
    </p>

    <p>Voici vos informations :</p>
    <ul>
        <li>{{ __("other.company_name", [], 'fr') }} : {{ $user->company->name }}</li>
        <li>{{ __("auth.login_code", [], 'fr') }} : {{ $user->company->login_code }}</li>
        <li>Nom de l'entreprise : {{ $user->company->name }}</li>
        <li>Login : {{ $user->username }}</li>
    </ul>

    <p>Merci et bon succès.</p>

    <p>Si vous avez des questions, n'hésitez pas à nous contacter.</p>
</div>

<div class="content" style="padding: 20px 0;">
    <h2>Hello {{ $user->fname }},</h2>

    <p>This is a friendly reminder that you have training courses that must be completed in PAELO.</p>

    <p>We invite you to log in and complete your training courses by clicking on the following link:</p>

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ $loginUrlEn }}" class="button">Login now</a>
    </p>

    <p>Here are your information :</p>
    <ul>
        <li>Company : {{ $user->company->name }}</li>
        <li>{{ __("auth.login_code", [], 'en') }} : {{ $user->company->login_code }}</li>
        <li>Login : {{ $user->username }}</li>
    </ul>

    <p>Thank you and good success.</p>

    <p>If you have any questions, please contact us.</p>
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