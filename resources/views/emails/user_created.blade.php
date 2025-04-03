@extends('emails.base')

@section('content')
<div class="header">
    <h1>{{__("other.bienvenue_sur_notre_plateforme")}}</h1>
</div>

<div class="content">
    <h2>{{__("other.bonjour")}} {{ $user->fname }},</h2>
    
    <p>{{__("other.nous_sommes_ravis_de_vous_accueillir")}} ! {{__("other.votre_compte_a_ete_cree_avec_succes")}}.</p>
    
    <p>{{__("other.voici_vos_informations")}} :</p>
    <ul>
        <li>{{__("other.login")}} : {{ $user->username }}</li>
        <li>{{__("other.mot_de_passe")}} : {{ $password }}</li>
    </ul>

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ url('/login') }}" class="button">{{__("other.se_connecter_maintenant")}}</a>
    </p>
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