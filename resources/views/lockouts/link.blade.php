@extends('layouts.app-bo')
@section('title', __('app.lockout_management'))
<style>
    .bg-draft {
        background-color: #ff9f89;
    }
    .bg-writed {
        background-color: #ff9f89;
    }
</style>
@section('content')

<div class="main-content container-fluid">
    <div class="page-title text-center">
        <h3>{{ __('app.lockout_management_link') }}</h3>
    </div>

    <div class="col-md-12 col-lg-12 d-flex align-items-stretch">
        <!-- start Input Text Bold -->
        <div class="card w-100">
            <div class="card-body">
                <section class="section">
                    {{--note form --}}
                    @include('lockouts.form_link')
                </section>
            </div>
        </div>
    </div>
</div>
@endsection
