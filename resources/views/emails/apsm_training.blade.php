@extends('emails.base')

@section('header-title')
    Formation réussie / Training Completed
@endsection

@section('content')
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
@endsection
