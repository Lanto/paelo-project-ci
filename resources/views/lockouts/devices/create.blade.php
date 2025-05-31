@extends('layouts.app-bo')
@section('title', __('devices.create_device'))
@section('content')

    <div class="main-content container-fluid">
        <div class="page-title text-center">
            <h3>{{ __('devices.create_device') }}</h3>
        </div>

        <div class="col-md-12 col-lg-12 d-flex align-items-stretch">
            <!-- start Input Text Bold -->
            <div class="card w-100">
                <div class="card-body">
                    <section class="section">
                        @include('lockouts.devices._form_create')
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection
