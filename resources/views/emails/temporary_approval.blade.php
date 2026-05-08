@extends('emails.base')

@section('header-title')
    Approbation de profil temporaire / Temporary Profile Approval
@endsection

@section('content')

<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <p>{{ __('Bonjour,') }}</p>
    
    <p>{{ __('Un profil temporaire qui nécessite votre approbation vient d\'être créé.') }}</p>
    
    <p>{{ __('Prénom') }} : {{ $user->fname }}</p>
    <p>{{ __('Nom') }} : {{ $user->lname }}</p>

    <p>{{ __('Vous trouverez le profil à approuver dans "Profils des utilisateurs temporaires".') }}</p>
    
    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ route('login', ['locale' => 'fr']) }}" class="button">{{ __('Cliquez ici pour vous connecter') }}</a>
    </p>

    <p>{{ __('Merci.') }}</p>
</div>

<div class="content" style="padding: 20px 0;">
    <p>{{ __('Hello,') }}</p>
    
    <p>{{ __('A temporary profile that requires your approval has just been created.') }}</p>
    
    <p>{{ __('Firstname') }} : {{ $user->fname }}</p>
    <p>{{ __('Lastname') }} : {{ $user->lname }}</p>
    
    <p>{{ __('You will find the profile to approve in "Temporary User Profiles".') }}</p>
    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ route('login', ['locale' =>'en']) }}" class="button">{{ __('Click here to login') }}</a>
    </p>

    <p>{{ __('Thank you') }}</p>
</div>
@endsection 