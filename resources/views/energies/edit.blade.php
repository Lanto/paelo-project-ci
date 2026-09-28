@extends('layouts.app-bo')
@section('title', __('energies.edit_energy'))
@section('content')

    <div class="main-content container-fluid">
        <div class="page-title text-center">
            <h3>{{ __('energies.edit_energy') }}</h3>
        </div>

        <div class="col-md-12 col-lg-12 d-flex align-items-stretch">
            <!-- start Input Text Bold -->
            <div class="card w-100">
                <div class="card-body">
                    @if ($energy->devices->count() > 0)
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h3>{{ __('energies.alert_energy') }}</h3>
                        <p>
                            {!! __('energies.alert_energy_description') !!}
                        </p>
                        <ul>
                            @foreach ($energy->devices as $device)
                                <li>
                                    <i class="fa fa-arrow-right ms-2"></i><a class="ms-2" href="{{ route('devices.show', [$locale, 'device' => $device]) }}" target="_blank">{{ $device->device_id }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <section class="section">
                        <form action="{{ route('energies.update', [$locale, 'energy' => $energy]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <p class="text-muted small mb-3">{{ __('energies.form.label_one_required') }}</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="label_fr">{{ __('energies.form.label.label_fr') }}</label>
                                        <input type="text" class="form-control" id="label_fr" name="label_fr" value="{{ old('label_fr', $energy->label_fr) }}">
                                        @error("label_fr")
                                        <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="label_en">{{ __('energies.form.label.label_en') }}</label>
                                        <input type="text" class="form-control" id="label_en" name="label_en" value="{{ old('label_en', $energy->label_en) }}">
                                        @error("label_en")
                                        <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary">{{ __('app.button.validate') }}</button>
                                    <a href="{{ route('energies.index', $locale) }}" class="btn btn-secondary">{{ __('app.button.cancel') }}</a>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection
