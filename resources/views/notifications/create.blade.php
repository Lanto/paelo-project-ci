@extends('layouts.app-bo')
@section('title', __('app.create_notification'))

@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="material-symbols:notifications-active-outline"></iconify-icon>
                            {{ __("app.create_notification") }}
                        </h4>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('notifications.index', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('notifications.store', [$locale]) }}" method="POST" id="notification-form">
                    @csrf
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('app.user') }} <span class="text-danger">*</span></label>
                            <select class="form-select" name="user_id" required>
                                <option value="">{{ __('app.select') }}...</option>
                                @foreach($users as $id => $name)
                                <option value="{{ $id }}" {{ old('user_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('app.category') }} <span class="text-danger">*</span></label>
                            <select class="form-select" name="category_id" id="category_id" required>
                                <option value="">{{ __('app.select') }}...</option>
                                @foreach($categories as $id => $name)
                                <option value="{{ $id }}" {{ old('category_id') == $id ? 'selected' : '' }}>{{ __('app.' . $name) }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('app.employer') }}</label>
                            <select class="form-select" name="employer_id">
                                <option value="0">{{ __('app.all') }}</option>
                                @foreach($employers as $id => $name)
                                <option value="{{ $id }}" {{ old('employer_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                            @error('employer_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('app.department') }}</label>
                            <select class="form-select" name="department_id">
                                <option value="0">{{ __('app.all') }}</option>
                                @foreach($departments as $id => $name)
                                <option value="{{ $id }}" {{ old('department_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                            @error('department_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('app.notify_on') }} <span class="text-danger">*</span></label>
                            <select class="form-select" name="notify_on" required>
                                <option value="1" {{ old('notify_on', '1') == '1' ? 'selected' : '' }}>{{ __('app.notify_on_completed') }}</option>
                                <option value="2" {{ old('notify_on') == '2' ? 'selected' : '' }}>{{ __('app.notify_on_document_attached') }}</option>
                            </select>
                            @error('notify_on')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('app.attachments') }}</label>
                            <select class="form-select" name="attachments">
                                <option value="0" {{ old('attachments', '0') == '0' ? 'selected' : '' }}>{{ __('app.none') }}</option>
                                <option value="1" {{ old('attachments') == '1' ? 'selected' : '' }}>{{ __('app.attestation') }}</option>
                                <option value="2" {{ old('attachments') == '2' ? 'selected' : '' }}>{{ __('app.attestation_answers') }}</option>
                                <option value="4" {{ old('attachments') == '4' ? 'selected' : '' }}>{{ __('app.documents') }}</option>
                            </select>
                            @error('attachments')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Selection des formations selon la catégorie -->
                    <div class="mb-3">
                        <label class="form-label">{{ __('app.training') }} <span class="text-danger">*</span></label>
                        <div id="training-selection">
                            @foreach($categories as $id => $name)
                            <div class="training-category" data-category="{{ $id }}" style="display: none;">
                                <select class="form-select" name="training{{ $id }}[]" multiple size="10">
                                    @if(isset($trainings[$id]))
                                        @foreach($trainings[$id] as $trainingId => $trainingName)
                                        <option value="{{ $trainingId }}">{{ $trainingName }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            @endforeach
                        </div>
                        <small class="text-muted">{{ __('app.select_at_least_one_training') }}</small>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('notifications.index', [$locale]) }}" class="btn btn-secondary">
                            <i class="ti ti-x fs-4"></i>
                            {{ __('app.cancel') }}
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="ti ti-device-floppy fs-4"></i>
                            {{ __('app.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Afficher/cacher les formations selon la catégorie sélectionnée
    $('#category_id').change(function() {
        var categoryId = $(this).val();
        
        // Cacher toutes les catégories
        $('.training-category').hide();
        
        // Afficher la catégorie sélectionnée
        if (categoryId) {
            $('.training-category[data-category="' + categoryId + '"]').show();
        }
    });
    
    // Déclencher le changement si une catégorie est déjà sélectionnée
    if ($('#category_id').val()) {
        $('#category_id').trigger('change');
    }
});
</script>
@endsection

