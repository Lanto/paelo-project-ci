@extends('layouts.app-bo')
@section('title', $user_training->training->name)
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ $user->fname }} {{ $user->lname }}
                        </h4>
                        <div class="mb-3 card-subtitle"><b> {{ __('app.training') }} : </b> {{ $user_training->training->name }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('assign-users.view', [$locale, $user_training->user_id]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
                <hr>
                {!! __('app.under_construction') !!}
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <h4 class="mb-4 card-title">{{ __('app.modules') }}</h4>
                    </div>
                    <div class="col-md-8">
                        
                    </div>
                </div>
                {!! __('app.under_construction') !!}
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <h4 class="mb-4 card-title">{{ __('app.training_documents') }}</h4>
                    </div>
                    <div class="col-md-8">
                        
                    </div>
                </div>
                {!! __('app.under_construction') !!}
            </div>
        </div>
    </section>
</div>
@endsection