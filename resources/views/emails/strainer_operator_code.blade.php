@extends('emails.base')

@section('header-title')
    Code d'accès opérateur Strainer / Strainer operator access code
@endsection

@section('content')
{{-- Version française --}}
<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <h2>Bonjour {{ $operator->name }},</h2>

    @if ($isReset)
        <p>Un nouveau code temporaire a été généré pour votre accès au compte technique <strong>strainer1</strong>.</p>
    @else
        <p>Un accès nominatif au compte technique <strong>strainer1</strong> a été créé pour vous. Voici votre code temporaire individuel.</p>
    @endif

    <p>Votre code temporaire :</p>

    <div style="background-color: #f4f4f4; padding: 15px; border-radius: 5px; text-align: center; margin: 20px 0; font-size: 22px; font-weight: bold; letter-spacing: 3px;">
        {{ $temporaryCode }}
    </div>

    <p>Ce code est valide pendant <strong>{{ $validityHours }} heures</strong>.</p>

    <p><strong>Vous devrez obligatoirement changer ce code lors de votre première identification.</strong></p>

    <p>Ce code est strictement personnel : ne le partagez avec personne. Toute action réalisée avec le compte strainer1 après identification sera associée à votre nom.</p>

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ route('login', ['locale' => 'fr']) }}" class="button">Se connecter à PAELO</a>
    </p>

    <p>Après connexion avec le compte strainer1, vous serez invité à saisir votre email et ce code pour vous identifier.</p>

    <p>Si vous n'êtes pas à l'origine de cette demande, contactez immédiatement l'équipe IT.</p>

    <p>Merci</p>
</div>

{{-- English version --}}
<div class="content" style="padding: 20px 0;">
    <h2>Hello {{ $operator->name }},</h2>

    @if ($isReset)
        <p>A new temporary code has been generated for your access to the <strong>strainer1</strong> technical account.</p>
    @else
        <p>A named access to the <strong>strainer1</strong> technical account has been created for you. Here is your individual temporary code.</p>
    @endif

    <p>Your temporary code:</p>

    <div style="background-color: #f4f4f4; padding: 15px; border-radius: 5px; text-align: center; margin: 20px 0; font-size: 22px; font-weight: bold; letter-spacing: 3px;">
        {{ $temporaryCode }}
    </div>

    <p>This code is valid for <strong>{{ $validityHours }} hours</strong>.</p>

    <p><strong>You must change this code on your first identification.</strong></p>

    <p>This code is strictly personal: do not share it with anyone. Any action performed with the strainer1 account after identification will be linked to your name.</p>

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ route('login', ['locale' => 'en']) }}" class="button">Login to PAELO</a>
    </p>

    <p>After logging in with the strainer1 account, you will be asked to enter your email and this code to identify yourself.</p>

    <p>If you did not request this, please contact the IT team immediately.</p>

    <p>Thank you</p>
</div>
@endsection
