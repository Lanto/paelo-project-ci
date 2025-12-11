@extends('layouts.app-bo')
@section('title', __('inspection.edit_inspection'))
@section('content')

    <div class="main-content container-fluid">
        <div class="page-title text-center">
            <h3>{{ __('inspection.edit_inspection') }}</h3>
        </div>

        <div class="col-md-12 col-lg-12 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body">
                    <section class="section">
                        <form action="{{ route('inspections.update', [$locale, 'inspection' => $inspection]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="inspection_name">{{ __('inspection.form.label.inspection_name') }}</label>
                                        <input type="text" class="form-control" id="inspection_name" name="inspection_name" value="{{ $inspection->inspection_name }}" required>
                                        @error("inspection_name")
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary">{{ __('app.button.validate') }}</button>
                                    <a href="{{ route('inspections.index', $locale) }}" class="btn btn-secondary">{{ __('app.button.cancel') }}</a>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection

