@extends('emails.base')

@section('content')
<div class="header">
    <h1>Bienvenue sur notre plateforme</h1>
</div>

<div class="content">
    <h2>Bonjour {{ $user->fname }},</h2>
    
    <p>Nous sommes ravis de vous accueillir ! Votre compte a été créé avec succès.</p>
    
    <p>Voici vos informations :</p>
    <ul>
        <li>Login : {{ $user->username }}</li>
        <li>Mot de passe : {{ $password }}</li>
    </ul>

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ url('/login') }}" class="button">Se connecter maintenant</a>
    </p>
</div>

<div class="footer">
    <p>© {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.</p>
    <p>
        <small>
            Si vous ne souhaitez plus recevoir nos emails, 
            <a href="{{ url('/unsubscribe?email=' . $user->email) }}" style="color: #666;">
                cliquez ici pour vous désabonner
            </a>
        </small>
    </p>
</div>
@endsection