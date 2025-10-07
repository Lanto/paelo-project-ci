@extends('layouts.app-bo')
@section('title', $content->name)
@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <!-- En-tête avec actions -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        @if($content->content_type === 'pdf')
                            <iconify-icon icon="majesticons:file-pdf" style="color: #ffc107; font-size: 2rem;" class="me-3"></iconify-icon>
                        @else
                            <iconify-icon icon="majesticons:video" style="color: #0d6efd; font-size: 2rem;" class="me-3"></iconify-icon>
                        @endif
                        <div>
                            <h4 class="card-title mb-1">{{ $content->name }}</h4>
                            <span class="badge {{ $content->content_type === 'pdf' ? 'bg-warning text-dark' : 'bg-primary' }}">
                                {{ $content_types[$content->content_type] ?? $content->content_type }}
                            </span>
                        </div>
                    </div>
                    <div class="btn-group">
                        <a href="{{ route('content.edit', [$locale, $content]) }}" class="btn btn-warning">
                            <i class="ti ti-edit"></i> {{ __('content.edit') }}
                        </a>
                        <a href="{{ route('content.index', $locale) }}" class="btn btn-secondary">
                            <i class="ti ti-arrow-left"></i> {{ __('content.back_to_list') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <!-- Informations principales -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="ti ti-info-circle text-primary me-2"></i>
                            {{ __('content.information') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="info-item">
                                    <label class="form-label fw-bold text-dark">{{ __('content.name') }}</label>
                                    <p class="mb-0">{{ $content->name }}</p>
                                </div>
                            </div>
                            @if($content->prefix)
                            <div class="col-md-6">
                                <div class="info-item">
                                    <label class="form-label fw-bold text-dark">{{ __('content.prefix') }}</label>
                                    <p class="mb-0">{{ $content->prefix }}</p>
                                </div>
                            </div>
                            @endif
                            
                            <div class="col-12">
                                <div class="info-item">
                                    <label class="form-label fw-bold text-dark">{{ __('content.details') }}</label>
                                    <p class="mb-0">
                                        @if($content->details)
                                            {{ $content->details }}
                                        @else
                                            <span class="text-muted">{{ __('content.no_details') }}</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            
                            @if($content->department)
                            <div class="col-md-6">
                                <div class="info-item">
                                    <label class="form-label fw-bold text-dark">{{ __('content.department') }}</label>
                                    <p class="mb-0">{{ $content->department->name }}</p>
                                </div>
                            </div>
                            @endif
                            
                            @if($content->subdepartment)
                            <div class="col-md-6">
                                <div class="info-item">
                                    <label class="form-label fw-bold text-dark">{{ __('content.subdepartment') }}</label>
                                    <p class="mb-0">{{ $content->subdepartment->name }}</p>
                                </div>
                            </div>
                            @endif
                            
                            @if($content->work)
                            <div class="col-md-6">
                                <div class="info-item">
                                    <label class="form-label fw-bold text-dark">{{ __('content.work') }}</label>
                                    <p class="mb-0">{{ $content->work->name }}</p>
                                </div>
                            </div>
                            @endif
                            
                            @if($content->equipement)
                            <div class="col-md-6">
                                <div class="info-item">
                                    <label class="form-label fw-bold text-dark">{{ __('content.equipement') }}</label>
                                    <p class="mb-0">{{ $content->equipement->name }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-lg-4">
                <!-- QR Code -->
                @if($content->qr_code_path)
                <div class="card mb-4" style="min-height: 366px;">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="ti ti-qrcode text-success me-2"></i>
                            {{ __('content.qr_code') }}
                        </h5>
                    </div>
                    <div class="card-body text-center d-flex flex-column justify-content-center" style="min-height: 366px;">
                        <img src="{{ Storage::url($content->qr_code_path) }}" 
                             alt="QR Code - {{ $content->name }}" 
                             class="img-fluid rounded mb-3 mx-auto"
                             style="max-width: 200px;">
                        <div class="d-grid gap-2">
                            <a href="{{ route('content.download-qr', [$locale, $content]) }}" class="btn btn-success">
                                <i class="ti ti-download"></i> {{ __('content.download_qr_code') }}
                            </a>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Contenu du fichier et Informations de création alignés -->
        <div class="row">
            <div class="col-lg-8">
                <!-- Contenu du fichier -->
                @if($content->file_path)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="ti ti-file text-info me-2"></i>
                            {{ __('content.file_content') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="d-flex align-items-center">
                                @if($content->content_type === 'pdf')
                                    <iconify-icon icon="majesticons:file-pdf" style="color: #ffc107; font-size: 2.5rem;" class="me-3"></iconify-icon>
                                @else
                                    <iconify-icon icon="majesticons:video" style="color: #0d6efd; font-size: 2.5rem;" class="me-3"></iconify-icon>
                                @endif
                                <div>
                                    <h6 class="mb-1">{{ $content->file_name }}</h6>
                                    <small class="text-muted">
                                        <i class="ti ti-file-text me-1"></i>
                                        {{ $content->formatted_file_size }} • {{ $content->mime_type }}
                                    </small>
                                </div>
                            </div>
                            <div class="btn-group">
                                <a href="{{ route('content.download', [$locale, $content]) }}" class="btn btn-primary">
                                    <i class="ti ti-download"></i> {{ __('content.download') }}
                                </a>
                                @if($content->qr_code_path)
                                    <a href="{{ route('content.download-qr', [$locale, $content]) }}" class="btn btn-outline-primary" title="{{ __('content.download_qr_code') }}">
                                        <i class="ti ti-qrcode"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                        
                        @if($content->content_type === 'video')
                            <div class="text-center">
                                <video controls class="w-100 rounded" style="max-height: 500px;">
                                    <source src="{{ $content->file_url }}" type="{{ $content->mime_type }}">
                                    {{ __('content.video_not_supported') }}
                                </video>
                            </div>
                        @else
                            <div class="text-center py-5 bg-light rounded">
                                <iconify-icon icon="majesticons:file-pdf" style="font-size: 5rem; color: #ffc107;"></iconify-icon>
                                 <p class="text-muted small">{{ __('content.download_file_to_view') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>

            <div class="col-lg-4">
                <!-- Informations de création -->
                <div class="card mb-4" style="height: 319px;">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="ti ti-clock text-warning me-2"></i>
                            {{ __('content.creation_info') }}
                        </h5>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-center">
                        <div class="info-item mb-3">
                            <label class="form-label fw-bold text-dark">{{ __('content.created_by') }}</label>
                            <p class="mb-0">
                                @if($content->creator)
                                    <i class="ti ti-user me-1"></i>
                                    {{ $content->creator->fname }} {{ $content->creator->lname }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </p>
                        </div>
                        
                        <div class="info-item mb-3">
                            <label class="form-label fw-bold text-dark">{{ __('content.created_at') }}</label>
                            <p class="mb-0">
                                <i class="ti ti-calendar me-1"></i>
                                {{ $content->created_at->format('d/m/Y H:i') }}
                            </p>
                        </div>

                        @if($content->updated_by)
                        <div class="info-item mb-3">
                            <label class="form-label fw-bold text-dark">{{ __('content.updated_by') }}</label>
                            <p class="mb-0">
                                @if($content->updater)
                                    <i class="ti ti-user me-1"></i>
                                    {{ $content->updater->fname }} {{ $content->updater->lname }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </p>
                        </div>
                        
                        <div class="info-item">
                            <label class="form-label fw-bold text-dark">{{ __('content.updated_at') }}</label>
                            <p class="mb-0">
                                <i class="ti ti-calendar me-1"></i>
                                {{ $content->updated_at->format('d/m/Y H:i') }}
                            </p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.info-item {
    padding: 0.75rem 0;
    border-bottom: 1px solid #f0f0f0;
}

.info-item:last-child {
    border-bottom: none;
}

.card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
}

.card-header h5 {
    color: #495057;
    font-weight: 600;
}

.bg-light {
    background-color: #f8f9fa !important;
}
</style>
@endsection
