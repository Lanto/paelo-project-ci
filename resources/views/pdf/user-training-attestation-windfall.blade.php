@extends('layouts.app-pdf')
@section('title', $title)
@section('content')
<style>
    @page {
        size: 1133px 801px;
    }
    /* Définissez la taille exacte du conteneur selon vos dimensions d'image */
    .certificate-wrapper {
        position: relative;
        page-break-inside: avoid;
        width: 1133px;
        height: 801px;
        font-family: 'Arial', sans-serif;
        color: #1a2b6d;
        padding: 0;
        margin: 0;
        box-sizing: border-box;
        overflow: hidden;
        max-width: 1133px;
        max-height: 801px;
    }

    .background {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: contain; /* Conserver les proportions sans déformation */
        object-position: top left;
        z-index: -1;
    }

    .title {
        position: absolute;
        top: 150px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 45px;
        font: calibri, sans-serif;
        font-weight: bold;
        color: white;
        text-align: center;
        line-height: 1.1;
        width: 90%;
        margin: 0;
        z-index: 1;
        /* text-transform: uppercase; */
    }

    .subtitle {
        position: absolute;
        top: 250px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 22px;
        font-weight: bold;
        color: #d4af37;
        text-align: center;
        line-height: 1.2;
        width: 90%;
        z-index: 1;
        /* text-transform: uppercase; */
    }

    .recipient {
        position: absolute;
        top: 350px;
        left: 50%;
        transform: translateX(-50%);
        width: 80%;
        color: #ffffff;
        font-family: 'Bangers', cursive;
        font-size: 40px;
        font-weight: bold;
        text-align: center;
        line-height: 1.2;
        z-index: 1;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .recipient h2 {
        margin: 0;
        font-size: inherit;
        font-weight: inherit;
    }

    .name-line-top,
    .name-line-bottom {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        width: 70%;
        height: 2px;
        background-color: #d4af37;
        z-index: 1;
    }

    .name-line-top {
        top: 240px;
    }

    .name-line-bottom {
        top: 335px;
    }

    .description,
    .training {
        position: absolute;
        
        left: 50%;
        transform: translateX(-50%);
        width: 90%;
        font-weight: bold;
        text-align: center;
        z-index: 1;
        
    }

    .description {
        top: 420px;
        font-size: 22px;
        color: #00b4a2;
    }

    .training {
        top: 450px;
        font-size: 22px;
        color: #d4af37;
    }

    .date {
        position: absolute;
        top: 590px;
        left: 70px;
        font-size: 22px;
        font-weight: bold;
        color: #d4af37;
        z-index: 1;
       
    }
    .dateName {
        position: absolute;
        top: 615px;
        left: 300px;
        font-size: 16px;
        font-weight: bold;
        color: #ffffff;
        z-index: 1;
       
    }

    .signature-label {
        position: absolute;
        bottom: 95px;
        left: 70px;
        font-size: 16px;
        font-weight: bold;
        text-align: right;
        color: #00b4a2;
        z-index: 1;
        
    }

    .uppercase-text1,
    .uppercase-text2,
    .uppercase-text3,
    .uppercase-image {
        display: none;
    }
</style>

<div class="certificate-wrapper">
     <img src="{{ public_path('assets/images/pdf/windfall2.png') }}" class="background" />
    <h1 class="title">{{ __('pdf.certificate_of_participation') }}</h1>
    <p class="subtitle">{{ __('pdf.awarded_to2') }}</p>
    
    <div class="recipient">
        <h2>{{ $user->fname }} {{ $user->lname }}</h2>
    </div>
   

    <p class="description">{{ __('pdf.participated_in_training') }}</p>
    <p class="training">{{ $training->prefix }} Rev.{{ $training->rev }} {{ $training->name }}</p>

    <p class="date">{{ __('pdf.certificate_date') }}</p> <span class="dateName">{{ $attest_date }}</span>
    <p class="signature-label">
    {{ __('pdf.signature_manager') }}<span style="color: #ffffff"> &nbsp;&nbsp;{{!empty($signer_name) ? '  ' . $signer_name : '' }}</span>
    </p>
</div>
@endsection


