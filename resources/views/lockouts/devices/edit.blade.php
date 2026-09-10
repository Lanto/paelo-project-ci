@extends('layouts.app-bo')
@section('title', __('devices.edit_device'))
@section('content')

    <div class="main-content container-fluid">
        <div class="page-title text-center">
            <h3>{{ __('devices.edit_device') }}</h3>
        </div>

        <div class="col-md-12 col-lg-12 d-flex align-items-stretch">
            <!-- start Input Text Bold -->
            <div class="card w-100">
                <div class="card-body">
                    @if ($device->lockouts->count() > 0)
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h3>{{ __('devices.alert_device') }}</h3>
                        <p>
                            {!! __('devices.alert_device_instruction') !!}
                        </p>
                        <ul>
                            @foreach ($device->lockouts as $lockout)
                                <li>
                                    <i class="fa fa-arrow-right ms-2"></i><a class="ms-2" href="{{ route('lockouts.show', [$locale, 'lockout' => $lockout]) }}" target="_blank">{{ $lockout->equipment_id }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <section class="section">
                        @include('lockouts.devices._form_edit')
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection
