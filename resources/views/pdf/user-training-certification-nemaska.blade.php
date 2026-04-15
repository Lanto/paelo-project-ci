@extends('layouts.app-pdf')
@section('title', $title)
@section('content')
<div class="certificate-wrapper">
    <h1 class="title" style="font-size: 50px;">{{ __('pdf.Certificate') }}</h1>
    <p class="subtitle" >{{ __('pdf.We_hereby_certify_that') }}</p>
    <div class="recipient">
        <h2>{{ $user->fname }} {{ $user->lname }}</h2>
    </div>
   
    <p class="description" style="text-transform: lowercase;">{{ __('pdf.has_successfully') }}</p>
    <p class="training" style="font-size: 15px;font-weight: bold;">{{ $training->prefix }} Rev.{{ $training->rev }} {{ $training->name }}</p>
    @if (!empty($logo_path) && file_exists($logo_path))
    <img class="uppercase-image_cert" src="{{ $logo_path }}" alt="Logo entreprise" style="width: 200px;" />
    @endif


    <p class="date">Date:  {{ $cert_date }}</p>
    <p class="signature-label">
    {{ __('pdf.signed') }}{{ !empty($signer_name) ? ' : ' . $signer_name : '' }}
    </p>
    

 
</div>

@endsection