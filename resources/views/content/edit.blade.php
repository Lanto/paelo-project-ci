@extends('layouts.app-bo')
@section('title', __('content.edit_content'))
@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">
                    @if($content->content_type === 'pdf')
                        <iconify-icon icon="majesticons:file-pdf" style="color: #dc3545;"></iconify-icon>
                    @else
                        <iconify-icon icon="majesticons:video" style="color: #0d6efd;"></iconify-icon>
                    @endif
                    {{ __('content.edit_content') }} - {{ $content_types[$content->content_type] }}
                </h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('content.update', [$locale, $content]) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <!-- Nom -->
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">{{ __('content.name') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $content->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Préfixe -->
                        <div class="col-md-6 mb-3">
                            <label for="prefix" class="form-label">{{ __('content.prefix') }}</label>
                            <input type="text" class="form-control @error('prefix') is-invalid @enderror" id="prefix" name="prefix" value="{{ old('prefix', $content->prefix) }}" maxlength="50">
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
                                    <option value="{{ $department->id }}" {{ old('department_id', $content->department_id) == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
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
                                    <option value="{{ $subdepartment->id }}" {{ old('subdepartment_id', $content->subdepartment_id) == $subdepartment->id ? 'selected' : '' }}>{{ $subdepartment->name }}</option>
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
                                    <option value="{{ $work->id }}" {{ old('work_id', $content->work_id) == $work->id ? 'selected' : '' }}>{{ $work->name }}</option>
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
                                    <option value="{{ $equipement->id }}" {{ old('equipement_id', $content->equipement_id) == $equipement->id ? 'selected' : '' }}>{{ $equipement->name }}</option>
                                @endforeach
                            </select>
                            @error('equipement_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Détails -->
                        <div class="col-md-12 mb-3">
                            <label for="details" class="form-label">{{ __('content.details') }}</label>
                            <textarea class="form-control @error('details') is-invalid @enderror" id="details" name="details" rows="3">{{ old('details', $content->details) }}</textarea>
                            @error('details')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Fichier existant -->
                        @if($content->file_path)
                        <div class="col-md-12 mb-3">
                            <label class="form-label">{{ __('content.current_file') }}</label>
                            <div class="d-flex align-items-center gap-2">
                                @if($content->content_type === 'pdf')
                                    <iconify-icon icon="majesticons:file-pdf" style="color: #dc3545;"></iconify-icon>
                                @else
                                    <iconify-icon icon="majesticons:video" style="color: #0d6efd;"></iconify-icon>
                                @endif
                                <span>{{ $content->file_name }}</span>
                                <span class="text-muted">({{ $content->formatted_file_size }})</span>
                                <a href="{{ route('content.download', [$locale, $content]) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="ti ti-download"></i> {{ __('content.download') }}
                                </a>
                            </div>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="remove_file" name="remove_file" value="1">
                                <label class="form-check-label" for="remove_file">
                                    {{ __('content.remove_file') }}
                                </label>
                            </div>
                        </div>
                        @endif

                        <!-- Nouveau fichier -->
                        <div class="col-md-12 mb-3">
                            <label for="file" class="form-label">{{ $content->file_path ? __('content.new_file') : __('content.file') }}</label>
                            <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" 
                                   accept="{{ $content->content_type === 'pdf' ? '.pdf' : 'video/*' }}">
                            <div class="form-text">
                                @if($content->content_type === 'pdf')
                                    {{ __('content.pdf_file_help') }}
                                @else
                                    {{ __('content.video_file_help') }}
                                @endif
                            </div>
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <!-- Boutons -->
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('content.index', $locale) }}" class="btn btn-secondary">
                            {{ __('content.cancel') }}
                        </a>
                        <button type="submit" class="btn btn-primary">
                            {{ __('content.update') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
