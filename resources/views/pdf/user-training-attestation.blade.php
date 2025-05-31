@extends('layouts.app-pdf')
@section('title', $title)
@section('content')
<div class="certificate-wrapper">
    <h1 class="title">{{ __('pdf.proof_of_success') }}</h1>
    <p class="subtitle">{{ __('pdf.awarded_to') }}</p>

    <div class="recipient">
        <h2>{{ $user->fname }} {{ $user->lname }}</h2>
    </div>
    <img src="{{ public_path('assets/images/pdf/background_clean.png') }}" class="background" />
    <p class="description">{{ __('pdf.has_satisfied_the_theoretical_course_requirements') }}</p>
    <p class="training">{{ $training->prefix }} Rev.{{ $training->rev }} {{ $training->name }}</p>
    <p class="uppercase-text">{{ $department->name }}</p>
    @if (!empty($logo_path) && file_exists($logo_path))
    <img class="uppercase-image" src="{{ $logo_path }}" alt="Logo entreprise" style="width: 200px;" />
    @endif


    <p class="date">{{ now()->format('d M Y') }}</p>
    <p class="valid">{{ __('pdf.valable') }}<br>{{ now()->addYears(2)->format('d M Y') }}</p>

    <p class="signature-label">{{ __('pdf.signed') }}<</p>
</div>
@endsection