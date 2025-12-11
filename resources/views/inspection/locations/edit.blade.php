@extends('layouts.app-bo')
@section('title', __('inspection.edit_inspection_location'))
@section('content')

    <div class="main-content container-fluid">
        <div class="page-title text-center">
            <h3>{{ __('inspection.edit_inspection_location') }}</h3>
        </div>

        <div class="col-md-12 col-lg-12 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body">
                    <section class="section">
                        <div class="mb-3">
                            <p><strong>{{ __('inspection.table.inspection_name') }}:</strong> {{ $inspection->inspection_name }}</p>
                            <p><strong>{{ __('inspection.table.level_name') }}:</strong> {{ $inspectionLevel->level_name }}</p>
                        </div>
                        <form action="{{ route('inspection-locations.update', [$locale, $inspection, $inspectionLevel, $inspectionLocation]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="location_name">{{ __('inspection.form.label.location_name') }}</label>
                                        <input type="text" class="form-control" id="location_name" name="location_name" value="{{ $inspectionLocation->location_name }}" required>
                                        @error("location_name")
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary">{{ __('app.button.validate') }}</button>
                                    <a href="{{ route('inspection-levels.show', [$locale, $inspection, $inspectionLevel]) }}" class="btn btn-secondary">{{ __('app.button.cancel') }}</a>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection

