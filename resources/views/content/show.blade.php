@extends('layouts.app-bo')
@section('title', $content->name)
@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="card-title">
                        @if($content->content_type === 'pdf')
                            <iconify-icon icon="majesticons:file-pdf" style="color: #ffc107;"></iconify-icon>
                        @else
                            <iconify-icon icon="majesticons:video" style="color: #0d6efd;"></iconify-icon>
                        @endif
                        {{ $content->name }}
                    </h4>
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
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <!-- Informations principales -->
                        <div class="mb-4">
                            <h5>{{ __('content.information') }}</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>{{ __('content.name') }}:</strong>
                                    <span class="ms-2">{{ $content->name }}</span>
                                </div>
                                @if($content->prefix)
                                <div class="col-md-6">
                                    <strong>{{ __('content.prefix') }}:</strong>
                                    <span class="ms-2">{{ $content->prefix }}</span>
                                </div>
                                @endif
                            </div>
                            
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <strong>{{ __('content.type') }}:</strong>
                                    <span class="badge {{ $content->content_type === 'pdf' ? 'bg-warning text-dark' : 'bg-primary' }} ms-2">
                                        {{ $content_types[$content->content_type] ?? $content->content_type }}
                                    </span>
                                </div>
                                <div class="col-md-6">
                                    <strong>{{ __('content.qr_code') }}:</strong>
                                    @if($content->qr_code_path)
                                        <a href="{{ route('content.download-qr', [$locale, $content]) }}" class="btn btn-sm btn-outline-primary ms-2" title="{{ __('content.download_qr_code') }}">
                                            <i class="ti ti-qrcode"></i> {{ __('content.download') }}
                                        </a>
                                    @else
                                        <span class="text-muted ms-2">{{ __('content.not_available') }}</span>
                                    @endif
                                </div>
                            </div>

                            @if($content->details)
                            <div class="mt-3">
                                <strong>{{ __('content.details') }}:</strong>
                                <p class="mt-2">{{ $content->details }}</p>
                            </div>
                            @endif

                            @if($content->department)
                            <div class="mt-3">
                                <strong>{{ __('content.department') }}:</strong>
                                <span class="ms-2">{{ $content->department->name }}</span>
                            </div>
                            @endif

                            @if($content->subdepartment)
                            <div class="mt-3">
                                <strong>{{ __('content.subdepartment') }}:</strong>
                                <span class="ms-2">{{ $content->subdepartment->name }}</span>
                            </div>
                            @endif

                            @if($content->work)
                            <div class="mt-3">
                                <strong>{{ __('content.work') }}:</strong>
                                <span class="ms-2">{{ $content->work->name }}</span>
                            </div>
                            @endif

                            @if($content->equipement)
                            <div class="mt-3">
                                <strong>{{ __('content.equipement') }}:</strong>
                                <span class="ms-2">{{ $content->equipement->name }}</span>
                            </div>
                            @endif
                        </div>

                        <!-- Contenu du fichier -->
                        @if($content->file_path)
                        <div class="mb-4">
                            <h5>{{ __('content.file_content') }}</h5>
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div>
                                            @if($content->content_type === 'pdf')
                                                <iconify-icon icon="majesticons:file-pdf" style="color: #ffc107; font-size: 2rem;"></iconify-icon>
                                            @else
                                                <iconify-icon icon="majesticons:video" style="color: #0d6efd; font-size: 2rem;"></iconify-icon>
                                            @endif
                                            <h6 class="mb-1 ms-2 d-inline">{{ $content->file_name }}</h6>
                                            <br>
                                            <small class="text-muted">{{ $content->formatted_file_size }} • {{ $content->mime_type }}</small>
                                        </div>
                                        <a href="{{ route('content.download', [$locale, $content]) }}" class="btn btn-primary">
                                            <i class="ti ti-download"></i> {{ __('content.download') }}
                                        </a>
                                    </div>
                                    
                                    @if($content->content_type === 'video')
                                        <video controls class="w-100" style="max-height: 400px;">
                                            <source src="{{ $content->file_url }}" type="{{ $content->mime_type }}">
                                            {{ __('content.video_not_supported') }}
                                        </video>
                                    @else
                                        <div class="text-center py-4">
                                            <iconify-icon icon="majesticons:file-pdf" style="font-size: 4rem; color: #ffc107;"></iconify-icon>
                                            <p class="text-muted mt-2">{{ __('content.pdf_preview_not_available') }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="col-md-4">
                        <!-- Informations de création -->
                        <div class="card">
                            <div class="card-header">
                                <h6>{{ __('content.creation_info') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-2">
                                    <strong>{{ __('content.created_by') }}:</strong><br>
                                    @if($content->creator)
                                        {{ $content->creator->fname }} {{ $content->creator->lname }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </div>
                                
                                <div class="mb-2">
                                    <strong>{{ __('content.created_at') }}:</strong><br>
                                    {{ $content->created_at->format('d/m/Y H:i') }}
                                </div>

                                @if($content->updated_by)
                                <div class="mb-2">
                                    <strong>{{ __('content.updated_by') }}:</strong><br>
                                    @if($content->updater)
                                        {{ $content->updater->fname }} {{ $content->updater->lname }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </div>
                                
                                <div class="mb-2">
                                    <strong>{{ __('content.updated_at') }}:</strong><br>
                                    {{ $content->updated_at->format('d/m/Y H:i') }}
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
