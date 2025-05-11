@extends('layouts.app-pdf')
@section('title', $title)
@section('content')
<h1 class="uppercase-text">{{ __('pdf.proof_of_success') }} "Certification"</h1>
<p class="uppercase-text">{{ __('pdf.awarded_to') }}</p>
<hr />
<h1 class="uppercase-text">{{ $user->fname . " " . $user->lname }}</h1>
<hr />
<p class="uppercase-text">{{ __('pdf.has_satisfied_the_theoretical_course_requirements') }}</p>
<p>{{ $training->prefix . ' Rev.' . $training->rev . ' ' . $training->name }}</p>
@endsection