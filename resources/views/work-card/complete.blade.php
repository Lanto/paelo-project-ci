@extends('layouts.app-bo')

@section('title', __('work_card.complete.title'))

@section('content')
    <div class="card mx-2 mx-md-4 my-4 overflow-hidden">
        <div class="card-header">
            <h1 class="h4 mb-0">{{ __('work_card.complete.title') }}</h1>
        </div>
        @include('work-card.partials.bs-steps', [
            'workCard' => $workCard ?? null,
            'departments' => $departments ?? null,
        ])
    </div>
@endsection
