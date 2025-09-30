@extends('layouts.app-bo')
@section('title', __('content.create_content'))
@section('content')
<div class="main-content container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="ti ti-plus"></i>
                        {{ __('content.create_content') }} - {{ $content_types[$content_type] }}
                    </h4>
                </div>
            <div class="card-body">
                <form method="POST" action="{{ route('content.store', [$locale, $content_type]) }}" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <!-- Nom -->
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">{{ __('content.name') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Préfixe -->
                        <div class="col-md-6 mb-3">
                            <label for="prefix" class="form-label">{{ __('content.prefix') }}</label>
                            <input type="text" class="form-control @error('prefix') is-invalid @enderror" id="prefix" name="prefix" value="{{ old('prefix') }}" maxlength="50">
                            @error('prefix')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Département -->
                        <div class="col-md-6 mb-3">
                            <label for="department_id" class="form-label">{{ __('content.department') }}</label>
                            <select class="form-select @error('department_id') is-invalid @enderror" id="department_id" name="department_id">
                                <option value="">{{ __('content.select_department') }}</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                                @endforeach
                            </select>
                            @error('department_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Sous-département -->
                        <div class="col-md-6 mb-3">
                            <label for="subdepartment_id" class="form-label">{{ __('content.subdepartment') }}</label>
                            <select class="form-select @error('subdepartment_id') is-invalid @enderror" id="subdepartment_id" name="subdepartment_id">
                                <option value="">{{ __('content.select_subdepartment') }}</option>
                                @foreach($subdepartments as $subdepartment)
                                    <option value="{{ $subdepartment->id }}" {{ old('subdepartment_id') == $subdepartment->id ? 'selected' : '' }}>{{ $subdepartment->name }}</option>
                                @endforeach
                            </select>
                            @error('subdepartment_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Poste -->
                        <div class="col-md-6 mb-3">
                            <label for="work_id" class="form-label">{{ __('content.work') }}</label>
                            <select class="form-select @error('work_id') is-invalid @enderror" id="work_id" name="work_id">
                                <option value="">{{ __('content.select_work') }}</option>
                                @foreach($works as $work)
                                    <option value="{{ $work->id }}" {{ old('work_id') == $work->id ? 'selected' : '' }}>{{ $work->name }}</option>
                                @endforeach
                            </select>
                            @error('work_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Équipement -->
                        <div class="col-md-6 mb-3">
                            <label for="equipement_id" class="form-label">{{ __('content.equipement') }}</label>
                            <select class="form-select @error('equipement_id') is-invalid @enderror" id="equipement_id" name="equipement_id">
                                <option value="">{{ __('content.select_equipement') }}</option>
                                @foreach($equipements as $equipement)
                                    <option value="{{ $equipement->id }}" {{ old('equipement_id') == $equipement->id ? 'selected' : '' }}>{{ $equipement->name }}</option>
                                @endforeach
                            </select>
                            @error('equipement_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Détails -->
                        <div class="col-md-12 mb-3">
                            <label for="details" class="form-label">{{ __('content.details') }}</label>
                            <textarea class="form-control @error('details') is-invalid @enderror" id="details" name="details" rows="3">{{ old('details') }}</textarea>
                            @error('details')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Fichier -->
                        <div class="col-md-12 mb-3">
                            <label for="file" class="form-label">{{ __('content.file') }} <span class="text-danger">*</span></label>
                            <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" 
                                   accept="{{ $content_type === 'pdf' ? '.pdf' : 'video/*' }}" required>
                            <div class="form-text">
                                @if($content_type === 'pdf')
                                    {{ __('content.pdf_file_help') }}
                                @else
                                    {{ __('content.video_file_help') }}
                                @endif
                            </div>
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Image de fond -->
                        <div class="col-md-12 mb-3">
                            <label for="background_image" class="form-label">{{ __('content.background_image') }}</label>
                            <input type="file" class="form-control @error('background_image') is-invalid @enderror" 
                                   id="background_image" name="background_image" accept="image/*">
                            <div class="form-text">
                                {{ __('content.background_image_help') }}
                            </div>
                            @error('background_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('content.index', $locale) }}" class="btn btn-secondary">
                            <i class="ti ti-arrow-left"></i> {{ __('content.cancel') }}
                        </a>
                        <button type="submit" class="btn {{ $content_type === 'pdf' ? 'btn-warning' : 'btn-primary' }}">
                            <i class="ti ti-plus"></i> {{ __('content.create') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
