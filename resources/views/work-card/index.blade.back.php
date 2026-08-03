@extends('layouts.app-bo')

@section('title', __('work_card.title'))

@section('content')
<div class="container-fluid w-100">
    <div class="d-md-flex align-items-center justify-content-between">
        <div class="mb-4 mb-md-0">
            <div class="card">
                <div class="card-body">
                    <h4 class="mb-4 card-title">{{ __('work_card.title') }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
