@extends('layouts.app-bo')
@section('title', __('inspection.create_inspection_level'))
@section('content')

    <div class="main-content container-fluid">
        <div class="page-title text-center">
            <h3>{{ __('inspection.create_inspection_level') }}</h3>
        </div>

        <div class="col-md-12 col-lg-12 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body">
                    <section class="section">
                        <div class="mb-3">
                            <p><strong>{{ __('inspection.table.inspection_name') }}:</strong> {{ $inspection->inspection_name }}</p>
                        </div>
                        <form action="{{ route('inspection-levels.store', [$locale, $inspection]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="level_name">{{ __('inspection.form.label.level_name') }}</label>
                                        <input type="text" class="form-control" id="level_name" name="level_name" value="" required>
                                        @error("level_name")
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary">{{ __('app.button.validate') }}</button>
                                    <a href="{{ route('inspections.show', [$locale, $inspection]) }}" class="btn btn-secondary">{{ __('app.button.cancel') }}</a>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection

