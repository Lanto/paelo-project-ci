@extends('emails.base')

@section('content')


<div class="header">
    <h1>{{ __('Temporary Profile Authorization / Autorisation de profil temporaire') }}</h1>
</div>

<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <p>{{ __('Bonjour,') }}</p>
    
    <p>{{ __('Un profile temporaire qui nécessite votre autorisation vient d\'être créé') }}</p>
    
    <p>{{ __('Prénom') }} : {{ $user->fname }}</p>
    <p>{{ __('Nom') }} : {{ $user->lname }}</p>
    
    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ route('login', ['locale' => $locale]) }}" class="button">{{ __('Cliquez ici pour vous connecter') }}</a>
    </p>

    <p>{{ __('Merci.') }}</p>
</div>

<div class="content" style="padding: 20px 0;">
    <p>{{ __('Hello,') }}</p>
    
    <p>{{ __('A temporary profile that requires your authorization has just been created') }}</p>
    
    <p>{{ __('Firstname') }} : {{ $user->fname }}</p>
    <p>{{ __('Lastname') }} : {{ $user->lname }}</p>
    
    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ route('login', ['locale' => $locale]) }}" class="button">{{ __('Click here to login') }}</a>
    </p>

    <p>{{ __('Thank you') }}</p>
</div>

<div class="footer">
    <p>© {{ date('Y') }} {{ config('app.name') }}. {{ __('All rights reserved / Tous droits réservés.') }}</p>
</div>
@endsection 