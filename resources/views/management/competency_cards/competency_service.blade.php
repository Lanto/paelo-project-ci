@extends('layouts.app-bo')

@section('title', __('users.create_competency_service'))
@section('content')

<div class="container-fluid main-content">
    <div class="page-title mb-4">
        <div class="row align-items-center">
            <div class="col-12 col-md-6">
                <h3>{{ isset($trainingService) ? __('users.update_service') : __('users.create_competency_service') }}</h3>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-body">
                <form method="post" action="{{ isset($trainingService) ? route('competencyservice.update', ['locale' => app()->getLocale(), 'id' => $trainingService->id]) : route('competencyservice.store',['locale' => app()->getLocale()]) }}" enctype="multipart/form-data">
                    @csrf
                    @if(isset($trainingService))
                        @method('PUT')
                    @endif
                    <div class="mb-3">
                        <label for="competence" class="form-label required">{{ __('users.competency') }} <span class="text-danger">*</span></label>
                        <select class="form-select @error('competence') is-invalid @enderror" name="competence" aria-describedby="competenceHelp">
                            <option value="">{{ __('other.select') }}</option>
                            @foreach($competencies as $competency)
                            <option value="{{ $competency->id }}" {{ old('competence', isset($trainingService) ? $trainingService->competency_id : '') == $competency->id ? 'selected' : '' }}>
                                {{ $competency->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('competence')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('users.service') }} <span class="text-danger">*</span></label>
                        <div class="alert alert-info">
                            {{ __('users.service_help') }}
                        </div>
                        
                        <div class="mb-3">
                            <label for="existingService" class="form-label">{{ __('users.select_formation_exist') }}</label>
                            <select class="form-select @error('existingService') is-invalid @enderror" name="existingService" id="existingService" formnovalidate>
                                <option value="">{{ __('other.select') }}</option>
                                @foreach($services as $service)
                                <option value="{{ $service->id }}" {{ old('existingService', isset($trainingService) && $trainingService->name == $service->name ? $service->id : '') == $service->id ? 'selected' : '' }}>
                                    {{ $service->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('existingService')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="newService" class="form-label">{{ __('users.service_name') }}</label>
                            <input type="text" class="form-control @error('newService') is-invalid @enderror" name="newService" id="newService" value="{{ old('newService', isset($trainingService) ? $trainingService->name : '') }}" placeholder="{{ __('users.service_name') }}" formnovalidate>
                            @error('newService')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="coursePlan" class="form-label">{{ __('users.coursePlan') }}</label>
                        @if(isset($trainingService) && $trainingService->curriculum)
                            <div class="mb-2">
                                <small class="text-muted">{{ __('content.current_file') }}: 
                                    <a href="{{ route('competencyservice.download', ['locale' => app()->getLocale(), 'id' => $trainingService->id]) }}" target="_blank">
                                        {{ basename($trainingService->curriculum) }}
                                    </a>
                                </small>
                            </div>
                        @endif
                        <input type="file" class="form-control @error('coursePlan') is-invalid @enderror" name="coursePlan" id="coursePlan" accept=".pdf,.docx,.jpg,.jpeg,.png">
                        <small class="form-text text-muted d-block mt-2">
                            <i class="ti ti-info-circle"></i> {{ __('users.accepted_file_types_competency_card') }}
                        </small>
                        @error('coursePlan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-group d-flex justify-content-between">
                        <a href="{{ route('competencyservice.list',['locale' => app()->getLocale()]) }}" class="btn btn-info">
                            <i class="bi bi-arrow-left-circle"></i> {{ __('users.back') }}
                        </a>
                        <button type="submit" class="btn btn-success">{{ __('other.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const existingServiceSelect = document.getElementById('existingService');
        const newServiceInput = document.getElementById('newService');
        const form = document.querySelector('form');

        function updateFields() {
            const hasExistingService = existingServiceSelect.value.trim() !== '';
            const hasNewService = newServiceInput.value.trim() !== '';

            // Enable/disable fields based on values
            if (hasExistingService) {
                newServiceInput.value = '';
                newServiceInput.disabled = true;
            } else {
                newServiceInput.disabled = false;
            }

            if (hasNewService) {
                existingServiceSelect.value = '';
                existingServiceSelect.disabled = true;
            } else {
                existingServiceSelect.disabled = false;
            }
        }

        // Prevent form submission if validation fails
        form.addEventListener('submit', function(e) {
            const hasExistingService = existingServiceSelect.value.trim() !== '';
            const hasNewService = newServiceInput.value.trim() !== '';

            if (!hasExistingService && !hasNewService) {
                e.preventDefault();
                alert('{{ __("users.select_or_enter_service") }}');
                return false;
            }

            if (hasExistingService && hasNewService) {
                e.preventDefault();
                alert('{{ __("users.cannot_use_both_services") }}');
                return false;
            }
        });

        // Update fields on change
        existingServiceSelect.addEventListener('change', updateFields);
        newServiceInput.addEventListener('input', updateFields);

        // Initial state
        updateFields();
    });
</script>

@endsection