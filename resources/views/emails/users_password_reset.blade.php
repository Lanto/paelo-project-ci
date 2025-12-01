@extends('emails.base')

@section('header-title')
    Réinitialisation du mot de passe / Password Reset
@endsection

@section('content')
<?php 
    $token = $user->password_reset_token;
?>


<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <h2>Bonjour {{ $user->fname }},</h2>

    <p>Nous vous invitons à cliquer sur le lien qui suit, afin de pouvoir regénérer votre mot de passe</p>
    
    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ route('password.reset', ['locale' => 'fr', 'token' => $token]) }}" class="button">Lien de réinitialisation du mot de passe</a>
    </p>

    <p>Merci</p>
</div>

<div class="content" style="padding: 20px 0;">
    <h2>Hello {{ $user->fname }},</h2>

    <p>We invite you to click on the following link, in order to regenerate your password</p>
    
    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ route('password.reset', ['locale' => 'en', 'token' => $token]) }}" class="button">Password Reset Link</a>
    </p>

    <p>Thank you</p>
</div>
@endsection