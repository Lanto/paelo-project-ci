@extends('layouts.app-pdf')
@section('title', $title)
@section('content')
<style>
    @page {
        size: A4 landscape;
        margin: 0;
    }

    .certificate-wrapper {
        position: relative;
        width: 297mm;
        height: 210mm;
        margin: 0;
        padding: 0;
        overflow: hidden;
        page-break-inside: avoid;
        background-color: #ffffff;
    }

    .background {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        z-index: -1;
    }

    .title {
        position: absolute;
        top: 300px;
        width: 100%;
        text-align: center;
        font-size: 65px;
        font-weight: 700;
        color: #0b2f5f;
        margin: 0;
    }

    .left-text {
        position: absolute;
        top: 510px;
        left: 70px;
        width: 38%;
        font-size: 16px;
        line-height: 1.8;
        color: #0b2f5f;
        text-align: left;
    }

    .left-text p {
        margin: 0 0 22px;
    }

    .recipient {
        position: absolute;
        top: 450px;
        left: 0;
        width: 100%;
        text-align: center;
    }

    .recipient h2 {
        font-size: 44px;
        font-weight: 700;
        font-style: italic;
        color: #1da392;
        margin: 0;
    }

    

    .description {
        position: absolute;
        top: 360px;
        width: 100%;
        text-align: center;
        font-size: 22px;
        color: #1da392;
        margin: 0;
        font-style: italic;
    }

    .training {
        position: absolute;
        top: 600px;
        width: 100%;
        text-align: center;
        font-size: 20px;
        font-weight: 700;
        color: #1da392;
        margin: 0;
    }

    .date {
        position: absolute;
        bottom: 10px;
        left: 70px;
        font-size: 16px;
        font-weight: 700;
        color: #0b2f5f;
        margin: 0;
    }

    .signature-label {
        position: absolute;
        top: 610px;
        right: 70px;
        font-size: 16px;
        text-align: right;
        color: #1da392;
        margin: 0;
    }
</style>

<div class="certificate-wrapper">
    <img src="{{ public_path('assets/images/pdf/windfallcert.png') }}" class="background" />
    <h1 class="title">{{ __('pdf.certificate_of_completion') }}</h1>

    <div class="left-text">
        <p>{{ __('pdf.we_certify_that') }} :</p>
        <p>{{ __('pdf.successfully_completed_training') }}</p>
        <p>Date: {{ $cert_date }}</p>
    </div>

    <div class="recipient">
        <h2>{{ $user->fname }} {{ $user->lname }}</h2>
    </div>

    <p class="training">{{ $training->prefix }} Rev.{{ $training->rev }} {{ $training->name }}</p>

    

</div>

@endsection