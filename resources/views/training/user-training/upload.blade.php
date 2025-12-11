@extends('layouts.app-bo')
@section('title', __("app.upload"))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between mb-4">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ __('app.upload_training_documents') }}
                        </h4>
                        <div class="mb-3 card-subtitle">
                            <b>{{ __('app.training') }}:</b> {{ $user_training->training->name }}
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('assign-users.view', [$locale, $user_training->user_id]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
                <form action="{{ route('user-training.upload.store', $locale) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    @csrf
                    <input type="hidden" name="user_training_id" value="{{ $user_training->id }}" />
                    <div class="dropzone" id="dropzone-documents">
                        <div class="dz-button" type="button">{{ __('app.drag_drop_files_here') }}</div>
                    </div>
                    <br/>
                    <div class="mb-3">
                        <label for="documents" class="form-label">
                            {{ __('app.select_files') }}
                            <span class="badge bg-info ms-2">{{ __('app.multiple') }}</span>
                        </label>
                        <input class="form-control" id="documents" name="documents[]" type="file" placeholder="{{ __('app.select_files') }}" multiple accept="*/*" />
                        <small class="form-text text-muted d-block mt-2">
                            <i class="ti ti-info-circle"></i> Vous pouvez sélectionner plusieurs fichiers en même temps (maintenez Ctrl ou Cmd pour sélectionner plusieurs fichiers)
                        </small>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('assign-users.view', [$locale, $user_training->user_id]) }}" class="btn btn-light">
                            <i class="ti ti-circle-x fs-4"></i>
                            {{ __('app.cancel') }}
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-upload fs-4"></i>
                            {{ __('app.upload') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

@endsection

