@extends('layouts.app-bo')
@section('title', __('positions.edit_position'))
@section('content')

    <div class="main-content container-fluid">
        <div class="page-title text-center">
            <h3>{{ __('positions.edit_position') }}</h3>
        </div>

        <div class="col-md-12 col-lg-12 d-flex align-items-stretch">
            <!-- start Input Text Bold -->
            <div class="card w-100">
                <div class="card-body">
                    @php($associatedDevices = $position->associatedDevices())
                    @if ($associatedDevices->count() > 0)
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h3>{{ __('positions.alert_position') }}</h3>
                        <p>
                            {!! __('positions.alert_position_description') !!}
                        </p>
                        <ul>
                            @foreach ($associatedDevices as $device)
                                <li>
                                    <i class="fa fa-arrow-right ms-2"></i><a class="ms-2" href="{{ route('devices.show', [$locale, 'device' => $device]) }}" target="_blank">{{ $device->device_id }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <section class="section">
                        <form action="{{ route('positions.update', [$locale, 'position' => $position]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <p class="text-muted small mb-3">{{ __('positions.form.label_one_required') }}</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="label_fr">{{ __('positions.form.label.label_fr') }}</label>
                                        <input type="text" class="form-control" id="label_fr" name="label_fr" value="{{ old('label_fr', $position->label_fr) }}">
                                        @error("label_fr")
                                        <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="label_en">{{ __('positions.form.label.label_en') }}</label>
                                        <input type="text" class="form-control" id="label_en" name="label_en" value="{{ old('label_en', $position->label_en) }}">
                                        @error("label_en")
                                        <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary">{{ __('app.button.validate') }}</button>
                                    <a href="{{ route('positions.index', $locale) }}" class="btn btn-secondary">{{ __('app.button.cancel') }}</a>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection
