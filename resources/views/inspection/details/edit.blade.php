@extends('layouts.app-bo')
@section('title', __('inspection.edit_inspection_detail'))
@section('content')

    <div class="main-content container-fluid">
        <div class="page-title text-center">
            <h3>{{ __('inspection.edit_inspection_detail') }}</h3>
        </div>

        <div class="col-md-12 col-lg-12 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body">
                    <section class="section">
                        <div class="mb-3">
                            <p><strong>{{ __('inspection.table.inspection_name') }}:</strong> {{ $inspection->inspection_name }}</p>
                            <p><strong>{{ __('inspection.table.level_name') }}:</strong> {{ $inspectionLevel->level_name }}</p>
                            <p><strong>{{ __('inspection.table.location_name') }}:</strong> {{ $inspectionLocation->location_name }}</p>
                            <p><strong>{{ __('inspection.table.component_name') }}:</strong> {{ $inspectionComponent->component_name }}</p>
                        </div>
                        <form action="{{ route('inspection-details.update', [$locale, $inspection, $inspectionLevel, $inspectionLocation, $inspectionComponent, $inspectionDetail]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="details_name">{{ __('inspection.form.label.details_name') }}</label>
                                        <input type="text" class="form-control" id="details_name" name="details_name" value="{{ $inspectionDetail->details_name }}" required>
                                        @error("details_name")
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary">{{ __('app.button.validate') }}</button>
                                    <a href="{{ route('inspection-components.show', [$locale, $inspection, $inspectionLevel, $inspectionLocation, $inspectionComponent]) }}" class="btn btn-secondary">{{ __('app.button.cancel') }}</a>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection

