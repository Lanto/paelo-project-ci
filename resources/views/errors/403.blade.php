@extends('layouts.app-error')
@section('title', '403 - Accès Interdit')
@section('content')
<div  class="error-code"><img src="{{ url('assets/images/logos/logo_white.png') }}" alt="Logo" height="100%" /></div> 
<h1 class="error-code">🚫 403</h1>
<p class="error-message" id="typewriter">Accès Interdit</p>
<p class="error-subtext">Vous n’êtes pas autorisé à consulter cette page.</p>

<a href="{{ route('admin.dashboard', [$locale]) }}" class="btn btn-secondary"> 
    ← Retour à l’accueil
</a>
@endsection