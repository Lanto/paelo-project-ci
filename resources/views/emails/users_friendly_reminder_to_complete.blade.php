@extends('emails.base')

@section('content')
<div class="header">
    <h1>Rappel d'accès à l'application / App Access Reminder</h1>
</div>

<div class="content">
    <h2>Bonjour {{ $user->fname }},</h2>

    <p>Ceci est un aimable rappel que vous avez des formations qui doivent être complétées dans PAELO.</p>

    <p>Nous vous invitons à vous connecter et à compléter vos formations, en cliquant sur le lien suivant:</p>

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ url('/login') }}" class="button">Se connecter maintenant</a>
    </p>

    <p>Voici vos informations :</p>
    <ul>
        <li>Société : {{ $user->company->name }}</li>
        <li>Login : {{ $user->username }}</li>
    </ul>

    <p>Merci et bon succès.</p>

    <p>Si vous avez des questions, n'hésitez pas à nous contacter.</p>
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
