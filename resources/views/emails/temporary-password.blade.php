@extends('emails.base')

@section('content')
<div class="header">
    <h1>Temporary Password / Mot de passe temporaire</h1>
</div>

<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <h2>Bonjour {{ $user->fname }},</h2>

    <p>Un mot de passe temporaire a été généré pour votre compte PAELO.</p>
     <p>{{__("auth.login_code", [], 'fr')}} : {{ $user->company->login_code }}</p>
    <p>Voici votre mot de passe temporaire :</p>
    
    <div style="background-color: #f4f4f4; padding: 15px; border-radius: 5px; text-align: center; margin: 20px 0; font-size: 18px; font-weight: bold;">
        {{ $tempPassword }}
    </div>
    
    <p>Veuillez utiliser ce mot de passe temporaire pour vous connecter à votre compte. Vous serez invité à le modifier lors de votre première connexion.</p>
    
    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ route('login', ['locale' => $locale]) }}" class="button">Se connecter à PAELO</a>
    </p>

    <p>Si vous n'avez pas demandé de réinitialisation de mot de passe, veuillez contacter votre administrateur immédiatement.</p>

    <p>Merci</p>
</div>

<div class="content" style="padding: 20px 0;">
    <h2>Hello {{ $user->fname }},</h2>

    <p>A temporary password has been generated for your PAELO account.</p>
     <p>{{__("auth.login_code", [], 'fr')}} : {{ $user->company->login_code }}</p>
    <p>Here is your temporary password:</p>
    
    <div style="background-color: #f4f4f4; padding: 15px; border-radius: 5px; text-align: center; margin: 20px 0; font-size: 18px; font-weight: bold;">
        {{ $tempPassword }}
    </div>
    
    <p>Please use this temporary password to log in to your account. You will be prompted to change it upon your first login.</p>
    
    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ route('login', ['locale' => $locale]) }}" class="button">Login to PAELO</a>
    </p>

    <p>If you didn't request a password reset, please contact your administrator immediately.</p>

    <p>Thank you</p>
</div>

<div class="footer">
    <p>© {{ date('Y') }} {{ config('app.name') }}. All rights reserved / Tous droits réservés.</p>
</div>
@endsection 