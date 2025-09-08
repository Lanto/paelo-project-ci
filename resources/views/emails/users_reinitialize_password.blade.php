@extends('emails.base')

@section('content')
{{-- Version française --}}
<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <div class="header">
        <h1>Réinitialisation du mot de passe / Password Reset</h1>
    </div>

    <h2 style="color: #333; font-size: 20px; margin-bottom: 25px;">Bonjour <span style="color: #1976d2;">{{ $user->fname }}</span>,</h2>

    <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">Bienvenue dans votre application Paelo.</p>
    <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">Votre compte a été déverrouillé et votre mot de passe réinitialisé.</p>

    <div style="background-color: #e3f2fd; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #1976d2; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <p style="font-size: 18px; color: #1976d2; font-weight: bold; margin: 0;">Informations de connexion :</p>
        <p style="margin: 5px 0;"><strong>{{__("auth.login_code", [], 'fr')}}</strong> : {{ $user->company->login_code }}</p>
        <p style="font-size: 16px; margin: 10px 0 0 0; color: #333;"><strong>Nom de l'entreprise :</strong> {{ $user->company->name }}</p>
        <p style="font-size: 16px; margin: 5px 0 0 0; color: #333;"><strong>Nom d'utilisateur :</strong> {{ $user->username }}</p>
        <p style="font-size: 16px; margin: 5px 0 0 0; color: #333;"><strong>Mot de passe temporaire :</strong> {{ $tempPassword }}</p>
    </div>

    <div style="margin: 30px 0;">
        <p style="font-size: 16px; margin-bottom: 15px;">Nous vous invitons à vous connecter en cliquant sur le lien suivant :</p>
        
        <div style="text-align: center; margin: 25px 0;">
            <a href="{{ route('login', ['locale' => 'fr']) }}" style="background-color: #1976d2; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">Se connecter</a>
        </div>
    </div>

    <div style="background-color: #fff3e0; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #f57c00;">
        <p style="color: #f57c00; font-weight: bold; margin: 0 0 15px 0; font-size: 16px;">IMPORTANT :</p>
        <ul style="margin: 0; padding-left: 20px; color: #333;">
            <li style="margin-bottom: 10px;">Veuillez utiliser votre mot de passe temporaire pour votre première connexion dans PAELO.</li>
            <li style="margin-bottom: 10px;">Veuillez faire une copie coller de votre mot de passe pour éviter les erreurs de frappe.</li>
            <li>On vous demandera de changer ce mot de passe et vous devez utiliser votre propre mot de passe pour les prochaines connexions dans PAELO.</li>
        </ul>
    </div>

    <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">Merci et bon succès.</p>
</div>

{{-- English Version --}}
<div class="content" style="padding: 20px 0;">
    <h2 style="color: #333; font-size: 20px; margin-bottom: 25px;">Hello <span style="color: #1976d2;">{{ $user->fname }}</span>,</h2>

    <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">Welcome to your application Paelo.</p>
    <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">Your account has been unlocked and your password reset.</p>

    <div style="background-color: #e3f2fd; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #1976d2; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <p style="font-size: 18px; color: #1976d2; font-weight: bold; margin: 0;">Login Information:</p>
        <p style="margin: 5px 0;"><strong>{{__("auth.login_code", [], 'en')}}</strong> : {{ $user->company->login_code }}</p>
        <p style="font-size: 16px; margin: 10px 0 0 0; color: #333;"><strong>Company:</strong> {{ $user->company->name }}</p>
        <p style="font-size: 16px; margin: 5px 0 0 0; color: #333;"><strong>Username:</strong> {{ $user->username }}</p>
        <p style="font-size: 16px; margin: 5px 0 0 0; color: #333;"><strong>Temporary password:</strong> {{ $tempPassword }}</p>
    </div>

    <div style="margin: 30px 0;">
        <p style="font-size: 16px; margin-bottom: 15px;">We invite you to log in by clicking on the following link:</p>
        
        <div style="text-align: center; margin: 25px 0;">
            <a href="{{ route('login', ['locale' => 'en']) }}" style="background-color: #1976d2; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">Login</a>
        </div>
    </div>

    <div style="background-color: #fff3e0; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #f57c00;">
        <p style="color: #f57c00; font-weight: bold; margin: 0 0 15px 0; font-size: 16px;">IMPORTANT:</p>
        <ul style="margin: 0; padding-left: 20px; color: #333;">
            <li style="margin-bottom: 10px;">Please use your temporary password for your first login in PAELO.</li>
            <li style="margin-bottom: 10px;">Please make a copy and paste of your password to avoid typing errors.</li>
            <li>You will be asked to change this password and you must use your own password for future logins into PAELO.</li>
        </ul>
    </div>

    <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">Thank you and good luck.</p>
</div>

<div class="footer" style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee; text-align: center; color: #666;">
    <p style="margin: 0;">© {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.</p>
    <p style="margin: 10px 0 0 0; font-size: 12px;">
        <a href="{{ url('/unsubscribe?email=' . $user->email) }}" style="color: #666; text-decoration: underline;">Cliquez ici pour vous désabonner</a>
    </p>
</div>
@endsection