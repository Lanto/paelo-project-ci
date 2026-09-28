@extends('layouts.app-bo')
@section('title', __('notes.edit_note'))
@section('content')

    <div class="main-content container-fluid">
        <div class="page-title text-center">
            <h3>{{ __('notes.edit_note') }}</h3>
        </div>

        <div class="col-md-12 col-lg-12 d-flex align-items-stretch">
            <!-- start Input Text Bold -->
            <div class="card w-100">
                <div class="card-body">
                    @php($associatedLockouts = $note->lockouts->unique('id'))
                    @if ($associatedLockouts->count() > 0)
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h3>{{ __('notes.alert_note') }}</h3>
                        <p>
                            {!! __('notes.alert_note_description') !!}
                        </p>
                        <ul>
                            @foreach ($associatedLockouts as $lockout)
                                <li>
                                    <i class="fa fa-arrow-right ms-2"></i><a class="ms-2" href="{{ route('lockouts.show', [$locale, 'lockout' => $lockout]) }}" target="_blank">{{ $lockout->equipment_id }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <section class="section">
                        <form action="{{ route('notes.update', [$locale, 'note' => $note]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            @if($note->image)
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <img src="{{ $note->image }}" alt="Image actuelle" class="img-thumbnail" style="max-width: 100px;">
                                    </div>
                                </div>
                            @endif

                            <p class="text-muted small mb-3">{{ __('notes.form.label_one_required') }}</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="label_fr">{{ __('notes.form.label.label_fr') }}</label>
                                        <textarea class="form-control tinymce-label" id="label_fr" name="label_fr" rows="4">{{ old('label_fr', $note->label_fr) }}</textarea>
                                        @error("label_fr")
                                        <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="label_en">{{ __('notes.form.label.label_en') }}</label>
                                        <textarea class="form-control tinymce-label" id="label_en" name="label_en" rows="4">{{ old('label_en', $note->label_en) }}</textarea>
                                        @error("label_en")
                                        <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="image">{{ __('notes.form.label.image') }}</label>
                                        <input type="file" class="form-control" id="image" name="image" value="{{ $note->image }}">
                                        @error("image")
                                        <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary">{{ __('app.button.validate') }}</button>
                                    <a href="{{ route('notes.index', $locale) }}" class="btn btn-secondary">{{ __('app.button.cancel') }}</a>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @include('notes.partials.tinymce-labels')
@endpush
