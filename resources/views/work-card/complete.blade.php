@extends('layouts.app-bo')

@section('title', __('work_card.complete.title'))

@section('content')
    <div class="card mx-2 mx-md-4 my-4 overflow-hidden">
        <div class="card-header d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <h1 class="h4 mb-0">{{ __('work_card.complete.title') }}</h1>
            <a href="{{ route('work-card.index', ['locale' => app()->getLocale()]) }}"
               class="btn btn-secondary align-self-start align-self-md-center">
                <iconify-icon icon="tabler:arrow-left"></iconify-icon>
                <span class="d-none d-md-inline ms-2">{{ __('app.back') }}</span>
            </a>
        </div>
        @include('work-card.partials.bs-steps', [
            'workCard' => $workCard ?? null,
            'departments' => $departments ?? null,
        ])
    </div>
@endsection
