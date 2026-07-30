@extends('layouts.app-bo')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0">{{ __('users.competency_details') }}</h4>
                <div class="page-title-right">
                    <a href="{{ url()->previous() }}" class="btn btn-secondary mb-4">
                        <i class="fas fa-arrow-left me-1"></i> {{ __('app.back') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-check me-2"></i>{{ __('users.user_information') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted">{{ __('users.users') }}</label>
                                <p class="form-control-plaintext">{{ optional($competencyUser->user)->fname }} {{ optional($competencyUser->user)->lname }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted">{{ __('users.competency') }}</label>
                                <p class="form-control-plaintext">{{ optional($competencyUser->competency)->name }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted">{{ __('users.service') }}</label>
                                <p class="form-control-plaintext">{{ optional($competencyUser->service)->name }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted">{{ __('users.Date_of_issue') }}</label>
                                <p class="form-control-plaintext">{{ $competencyUser->date }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted">{{ __('users.Validity_in_years') }}</label>
                                <p class="form-control-plaintext">
                                    {{ $competencyUser->validity ?? 0 }} {{ __('users.years') }}
                                    @if((int) ($competencyUser->validity ?? 0) === 0)
                                        <br><small class="text-muted">{{ __('users.validity_lifetime') }}</small>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-certificate me-2"></i>{{ __('users.certification') }}
                    </h5>
                </div>
                <div class="card-body">
                    
                    @if($competencyUser->certification && Storage::disk('public')->exists($competencyUser->certification))
                        @php
                            $files = null;
                            $fileUrl = "";
                            $isDir = is_dir('storage/' . $competencyUser->certification);
                            if($isDir){
                                $files = Storage::disk('public')->files($competencyUser->certification);
                                $isPdf = false;
                            } else {
                                $fileExtension = pathinfo($competencyUser->certification, PATHINFO_EXTENSION);
                                $isPdf = strtolower($fileExtension) === 'pdf';
                                $fileUrl = asset('storage/' . $competencyUser->certification);
                            }
                        @endphp

                        @if(!$isDir && $isPdf)
                            <div class="ratio ratio-16x9 mb-3">
                                <iframe src="{{ $fileUrl }}" class="rounded" allowfullscreen></iframe>
                            </div>
                        @elseif(!$isDir && !$isPdf)
                            <div class="text-center">
                                <img src="{{ $fileUrl }}" 
                                     class="img-fluid rounded shadow-sm" 
                                     alt="{{ __('users.certification') }}"
                                     style="max-height: 300px;"
                                     onerror="this.onerror=null; this.src='{{ asset('images/no-image.png') }}';">
                            </div>
                        @elseif($isDir)
                            @foreach($files as $file)
                                <div class="text-center">
                                    <img src="{{ asset('storage/' . $file) }}" 
                                         class="img-fluid rounded shadow-sm" 
                                         alt="{{ __('users.certification') }}"
                                         style="max-height: 300px;"
                                         onerror="this.onerror=null; this.src='{{ asset('images/no-image.png') }}';">
                                </div>
                            @endforeach
                        @endif
                        <div class="text-center mt-3">
                            @if($isDir)
                                @foreach($files as $file)
                                    <a href="{{ asset('storage/' . $file) }}" 
                                       class="btn btn-primary me-2 mb-2" 
                                       download="{{ basename($file) }}">
                                        <i class="fas fa-download me-1"></i> {{ __('users.download_certificate') }} ({{ basename($file) }})
                                    </a>
                                @endforeach
                            @else
                                <a href="{{ $fileUrl }}" 
                                   class="btn btn-primary" 
                                   target="_blank"
                                   download="{{ basename($competencyUser->certification) }}">
                                    <i class="fas fa-download me-1"></i> {{ __('users.download_certificate') }}
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="alert alert-warning mb-0">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            {{ __('users.certification_not_found') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .form-control-plaintext {
        font-size: 1.1rem;
        color: #2c3e50;
    }
    .card {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        border: none;
        margin-bottom: 1.5rem;
    }
    .card-header {
        border-bottom: none;
        padding: 1rem 1.25rem;
    }
    .card-body {
        padding: 1.5rem;
    }
    .form-label {
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
    }
    .btn {
        padding: 0.5rem 1rem;
        font-weight: 500;
    }
    .alert {
        border: none;
        border-radius: 0.5rem;
    }
    .alert-warning {
        background-color: #fff3cd;
        color: #856404;
        border-left: 4px solid #ffeeba;
    }
    
    .alert i {
        font-size: 1.1rem;
    }
    
    .card-body img {
        transition: transform 0.2s;
    }
    
    .card-body img:hover {
        transform: scale(1.02);
    }
</style>
@endpush
@endsection 