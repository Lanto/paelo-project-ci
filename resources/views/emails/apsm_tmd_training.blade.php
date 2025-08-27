@extends('emails.base')

@section('content')
<div class="header">
    <h1>Formation TMD Malala réussie / TMD Malala Training Completed</h1>
</div>

<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <h2>Bonjour {{ $user->fname }},</h2>

    <p>Ceci est un message pour vous informer que vous avez achevé le cours: <strong>{{ $training->name }}</strong></p>

    <p>Vous trouverez le certificat en pièce jointe.</p>

    <p><strong>Veuillez signer le certificat, puis envoyer une copie du certificat signé à votre entreprise, et garder l'original en votre possession.</strong></p>

    <p>Merci</p>
</div>

<div class="content" style="padding: 20px 0;">
    <h2>Hello {{ $user->fname }},</h2>

    <p>This is a message to inform you that you have completed the course: <strong>{{ $training->name }}</strong></p>

    <p>You'll find the certificate attached.</p>

    <p><strong>Please sign the certificate, then send a copy of the signed certificate to your company, and keep the original in your possession.</strong></p>

    <p>Thank you</p>
</div>

<div class="footer" style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e0e0e0; text-align: center; color: #666;">
    <p>PAELO - Système de formation en ligne</p>
    <p>PAELO - Online Training System</p>
</div>
@endsection 