@extends('layouts.app-bo')

@section('title', __('work_card.complete.title'))

@section('content')
    <div class="row p-3">
        <div class="col-12">
            <h1>{{ __('work_card.complete.title') }}</h1>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-12 px-5">
            @include('work-card.partials.bs-steps', [
                'workCard' => $workCard ?? null,
                'departments' => $departments ?? null
            ])
        </div>
    </div>
@endsection