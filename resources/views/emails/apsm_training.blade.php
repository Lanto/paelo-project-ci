@extends('emails.base')

@section('content')
<div class="header">
    <h1>Formation réussie / Training Completed</h1>
</div>

<div class="content"  style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <h2>Bonjour {{ $user->fname }},</h2>

    <p>Ceci est un message pour vous informer que vous avez achevé le cours: <strong>{{ $training->name }}</strong></p>

   

    <p>Si applicable, vous trouverez le certificat en pièce jointe</p>

    <p>Merci</p>
</div>

<div class="content" style="padding: 20px 0;">
    <h2>Hello {{ $user->fname }},</h2>

    <p>This is a message to inform you that you have completed the course: <strong>{{ $training->name }}</strong></p>

   

    <p>If applicable, you'll find the certificate attached</p>

    <p>Thank you</p>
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
