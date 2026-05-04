@extends('emails.base')

<!-- Demande de formation approuvée par le 2ème niveau : à envoyer au 1er niveau --> 
 
@section('header-title')
    Approbation d'une demande de formation / Training request approval
@endsection

@section('content')
@php
    // URLs de connexion — login_code uniquement si la company a une connexion Azure active
    $loginCode = null;
    $userCompany = optional($user)->company ?? null;
    if ($userCompany && !empty($userCompany->login_code) && $userCompany->azureConnection && $userCompany->azureConnection->enabled) {
        $loginCode = $userCompany->login_code;
    }
    $loginSuffix = $loginCode ? '?login_code=' . $loginCode : '';
    $loginUrlFr = url('/fr/login' . $loginSuffix);
    $loginUrlEn = url('/en/login' . $loginSuffix);
@endphp

{{-- Version française --}}
<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">   
    <div style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
        <p>Une nouvelle demande de formation a été approuvée par le 2ème niveau et a été envoyé au 3ème niveau pour une approbation final.</p> 
        <p>Nom de la formation : {{ $training_name }}</p>
        <p>Nom de l'apprenti : {{ $trainee_name }}</p>
        <p>Nom du demandeur : {{ $applicant_name }}</p>
        <p>Traitement 2ème niveau : {{ $second_level_approval_name }}</p>
        <p>Traitement 3ème niveau : {{ $third_level_approval_name }}</p>
    </div>
</div>

{{-- English Version --}}
<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">   
    <div style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
        <p>A new training demand has been approved by the 2nd level and sent to 3rd level for a final approval.</p> 
        <p>Training name : {{ $training_name }}</p>
        <p>Trainee : {{ $trainee_name }}</p>
        <p>Applicant : {{ $applicant_name }}</p>
        <p>2nd level treatment : {{ $second_level_approval_name }}</p>
        <p>3rd level treatment : {{ $third_level_approval_name }}</p>
    </div>
</div>
@endsection