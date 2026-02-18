@extends('layouts.app-pdf')
@section('title', $title)
@section('content')

<style>
    /* Définissez la taille exacte du conteneur selon vos dimensions d'image */
    .certificate-wrapper {
        position: relative;
        width: 1080px;
        height: 816px;
        font-family: 'Arial', sans-serif;
        color: #1a2b6d;
        padding: 0;
        margin: 0;
        box-sizing: border-box;
        overflow: hidden;
    }

    .background {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: none; /* Ne pas étirer, ne pas recadrer */
        object-position: top left;
        z-index: -1;
    }

    .title {
        position: absolute;
        top: 80px;
        left: 250px;
        font-size: 50px;
        font-weight: bold;
        color: #2c4bb7;
        text-align: center;
        line-height: 1.2;
        width: 60%;
        margin: 0;
        z-index: 1;
        text-transform: uppercase; 
    }

    .recipient {
        position: absolute;
        top: 300px;
        left: 120px;
        width: 80%;
        font-size: 25px;
        font-weight: bold;
        text-align: left;
        line-height: 1.4;
        z-index: 1;
    }

    .recipient h2 {
        margin: 0 0 10px 0;
        font-size: inherit;
        font-weight: inherit;
    }

    .description,
    .training {
        position: absolute;
        left: 120px;
        font-size: 25px;
        font-weight: bold;
        text-align: left;
        z-index: 1;
        text-transform: uppercase; 
    }

    .description {
        top: 350px;
    }

    .training {
        top: 380px;
    }

    .uppercase-text1 {
        position: absolute;
        top: 450px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 32px;
        font-weight: bold;
        color: #2c4bb7;
        text-align: center;
        z-index: 1;
        margin: 0;
    }

    .underline {
        position: absolute;
        top: 500px;
        left: 20%;
        width: 60%;
        height: 2px;
        background-color: #1a2b6d;
        z-index: 1;
    }

    .uppercase-text2,
    .uppercase-text3 {
        position: absolute;
        left: 120px;
        font-size: 16px;
        font-weight: bold;
        text-align: left;
        z-index: 1;
    }

    .uppercase-text2 {
        top: 550px;
    }

    .uppercase-text3 {
        top: 580px;
    }

    .uppercase-image {
        position: absolute;
        bottom: 70px;
        left: 120px;
        width: 200px;
        z-index: 1;

    }

    .signature-label {
        position: absolute;
        bottom: 80px;
        right: 120px;
        font-size: 16px;
        font-weight: bold;
        text-align: right;
        z-index: 1;
    }
</style>

<div class="certificate-wrapper">
    <!-- Image de fond à sa taille réelle -->
    <img src="{{ public_path('assets/images/pdf/Certificat.png') }}" class="background" />

    <h1 class="title">{{ __('pdf.Certificate_nemaska') }}<br>{{ __('pdf.of_success_nemaska') }}</h1>

    <div class="recipient">
        <h2>FORMATION : {{ $training->name }}</h2>
    </div>

    <p class="description">DATE DE RÉUSSITE : {{ date('d F Y', strtotime($attest_date)) }}</p>

    @if ($refresh_date)
    <p class="training">ÉCHÉANCE : {{ date('d F Y', strtotime($refresh_date)) }}</p>
    @endif

    <h2 class="uppercase-text1">{{ $user->fname }} {{ $user->lname }}</h2>
    <div class="underline"></div>

    <p class="uppercase-text2">NOM DU FORMATEUR : {{ $trainer_name }}</p>
    <p class="uppercase-text3">TITRE DU FORMATEUR : {{ strtoupper(__('users.' . $trainer_title)) }}</p>

    <img class="uppercase-image" src="{{ $logo_path }}" alt="Logo entreprise" style="width: 200px;" />
   
</div>

@endsection