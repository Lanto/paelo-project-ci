@extends('layouts.app-bo')
@section('title', __('instructions.edit_instruction'))
@section('content')

    <div class="main-content container-fluid">
        <div class="page-title text-center">
            <h3>{{ __('instructions.edit_instruction') }}</h3>
        </div>

        <div class="col-md-12 col-lg-12 d-flex align-items-stretch">
            <!-- start Input Text Bold -->
            <div class="card w-100">
                <div class="card-body">
                    @if ($instruction->devices->count() > 0)
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h3>{{ __('instructions.alert_instruction_device') }}</h3>
                        <p>
                            {!! __('instructions.alert_instruction_device_description') !!}
                        </p>
                        <ul>
                            @foreach ($instruction->devices as $device)
                                <li>
                                    <i class="fa fa-arrow-right ms-2"></i><a class="ms-2" href="{{ route('devices.show', [$locale, 'device' => $device]) }}" target="_blank">{{ $device->device_id }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <section class="section">
                        <form action="{{ route('instructions.update', [$locale, 'instruction' => $instruction]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <p class="text-muted small mb-3">{{ __('instructions.form.label_one_required') }}</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="label_fr">{{ __('instructions.form.label.label_fr') }}</label>
                                        <input type="text" class="form-control" id="label_fr" name="label_fr" value="{{ old('label_fr', $instruction->label_fr) }}">
                                        @error("label_fr")
                                        <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="label_en">{{ __('instructions.form.label.label_en') }}</label>
                                        <input type="text" class="form-control" id="label_en" name="label_en" value="{{ old('label_en', $instruction->label_en) }}">
                                        @error("label_en")
                                        <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary">{{ __('app.button.validate') }}</button>
                                    <a href="{{ route('instructions.index', $locale) }}" class="btn btn-secondary">{{ __('app.button.cancel') }}</a>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection
