@extends('emails.base')

@section('content')
<div class="header">
    <h1>Réinitialisation du mot de passe / Password Reset</h1>
</div>
<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <p>Bienvenue dans votre application Paelo.</p>

    <p>Votre compte a été déverrouillé et votre mot de passe réinitialisé.</p>

    <p>Nous vous invitons à vous connecter en cliquant sur le lien suivant : <a href="{{ route('login', ['locale' => 'fr']) }}">{{ route('login', ['locale' => 'fr']) }}</a></p>

    <p>Société : {{ $user->company->name }}</p>

    <p>Nom d'utilisateur : {{ $user->username }}</p>

    <p>Mot de passe temporaire : {{ $tempPassword }}</p>

    <p>NOTE :</p>

    <p>Veuillez utiliser votre mot de passe temporaire pour votre première connexion dans PAELO.</p>

    <p>Veuillez faire une copie coller de votre mot de passe pour éviter les erreurs de frappe</p>

    <p>On vous demandera de changer ce mot de passe et vous devez utiliser votre propre mot de passe pour les prochaines connexion dans PAELO.</p>

    <p>Merci et bon succès.</p>
</div>

<div class="content" style="padding: 20px 0;">
    <p>Welcome to your application Paelo.</p>

    <p>Your account has been unlocked and your password reset.</p>

    <p>We invite you to log in by clicking on the following link: <a href="{{ route('login', ['locale' => 'en']) }}">{{ route('login', ['locale' => 'en']) }}</a></p>

    <p>Company : {{ $user->company->name }}</p>

    <p>Username : {{ $user->username }}</p>

    <p>Temporary password: {{ $tempPassword }}</p>

    <p>NOTE :</p>

    <p>Please use your temporary password for your first login in PAELO.</p>

    <p>Please make a copy and paste of your password to avoid typing errors.</p>

    <p>You will be asked to change this password and you must use your own password for future logins into PAELO.</p>

    <p>Thank you and good luck.</p>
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