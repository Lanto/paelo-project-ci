@extends('layouts.app-bo')
@section('title', __('menus.code_qr_equipment'))
@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            @if(auth()->user()->role_user->role_id == 1)
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                <iconify-icon icon="majesticons:qr-code"></iconify-icon>
                                {{ __('menus.code_qr_equipment') }}
                            </h4>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-6">
                            <a href="{{ route('content.index', $locale) }}" class="btn btn-primary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <i class="ti ti-list fs-4"></i>
                                {{ __('content.list_of_items') }}
                            </a>
                           
                        </div>
                    </div>

                    <!-- Filtres -->
                    <form method="GET" class="row g-3 mb-4">
                        <div class="col-md-3">
                            <input type="text" name="search" class="form-control" placeholder="{{ __('content.search_placeholder') }}" value="{{ $filters['search'] ?? '' }}">
                        </div>
                        <div class="col-md-2">
                            <select name="content_type" class="form-select">
                                <option value="">{{ __('content.all_types') }}</option>
                                @foreach($content_types as $key => $label)
                                    <option value="{{ $key }}" {{ ($filters['content_type'] ?? '') == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="department_id" class="form-select">
                                <option value="">{{ __('content.all_departments') }}</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" {{ ($filters['department_id'] ?? '') == $department->id ? 'selected' : '' }}>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-1">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="ti ti-search"></i>
                            </button>
                        </div>
                        <div class="col-md-1">
                            <a href="{{ route('content.qr-codes', $locale) }}" class="btn btn-secondary w-100" title="{{ __('content.reset_filters') }}">
                                <i class="ti ti-refresh"></i>
                            </a>
                        </div>
                    </form>

                    <!-- Grille des codes QR -->
                    <div class="row">
                        @forelse($contents as $content)
                        <div class="col-md-4 col-lg-3 mb-4">
                            <div class="card h-100 content-card">
                                <!-- Image de fond selon le type -->
                                <div class="card-img-top content-image {{ $content->content_type === 'pdf' ? 'pdf-bg' : 'video-bg' }}"
                                    @if($content->background_image_path) 
                                        style="background-image: url('{{ Storage::url($content->background_image_path) }}'); background-size: cover; background-position: center; background-repeat: no-repeat;"
                                    @endif>
                                    @if($content->content_type === 'pdf')
                                        @if($content->background_image_path)
                                            <!-- Avec image de fond : afficher seulement l'image de fond -->
                                        @else
                                            <!-- Sans image de fond : afficher l'icône PDF -->
                                            <div class="default-pdf-image">
                                                <iconify-icon icon="lucide:file-text" style="font-size: 4rem; color: #dc3545;"></iconify-icon>
                                                
                                            </div>
                                        @endif
                                    @else
                                        @if($content->background_image_path)
                                            <!-- Avec image de fond : afficher seulement l'image de fond -->
                                        @else
                                            <!-- Sans image de fond : afficher l'icône vidéo -->
                                            <div class="default-video-image">
                                                <iconify-icon icon="lucide:video" style="font-size: 4rem; color: #0d6efd;"></iconify-icon>
                                                
                                            </div>
                                        @endif
                                    @endif
                                </div>
                                
                                <div class="card-body">
                                    <!-- Titre -->
                                    <h6 class="card-title fw-bold mb-2">{{ $content->name }}</h6>
                                    
                                    <!-- Informations -->
                                    <div class="content-info">
                                        @if($content->department)
                                            <p class="mb-1">
                                                <span class="text-primary fw-semibold">{{ __('content.department') }}:</span> 
                                                {{ $content->department->name }}
                                            </p>
                                        @endif
                                        
                                        @if($content->work)
                                            <p class="mb-2">
                                                <span class="text-muted fw-semibold">{{ __('content.position') }}:</span> 
                                                {{ $content->work->name }}
                                            </p>
                                        @endif
                                    </div>
                                    
                                    <!-- Boutons et QR Code -->
                                    <div class="d-flex justify-content-between align-items-end">
                                        <div class="btn-group">
                                            <a href="{{ route('content.show', [$locale, $content]) }}" 
                                            class="btn btn-sm btn-outline-primary">
                                                {{ __('content.view') }}
                                            </a>
                                            @if($content->qr_code_path)
                                                <a href="{{ route('content.download-qr', [$locale, $content]) }}" 
                                                class="btn btn-sm {{ $content->content_type === 'pdf' ? 'btn-warning' : 'btn-primary' }}"
                                                title="{{ __('content.download_qr_code') }}">
                                                    <i class="ti ti-download"></i>
                                                </a>
                                            @endif
                                        </div>
                                        
                                        @if($content->qr_code_path)
                                            <div class="qr-code-wrapper {{ $content->content_type === 'pdf' ? 'qr-border-warning' : 'qr-border-primary' }}">
                                                <img src="{{ Storage::url($content->qr_code_path) }}" 
                                                    alt="QR Code - {{ $content->name }}" 
                                                    class="qr-code-image"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#qrModal"
                                                    data-qr-src="{{ Storage::url($content->qr_code_path) }}"
                                                    data-content-name="{{ $content->name }}"
                                                    style="cursor: pointer;">
                                            </div>
                                        @else
                                            <div class="qr-placeholder">
                                                <iconify-icon icon="majesticons:qr-code-off" style="font-size: 1.5rem; color: #6c757d;"></iconify-icon>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <div class="text-center py-5">
                                <iconify-icon icon="majesticons:qr-code-off" style="font-size: 4rem; color: #6c757d;"></iconify-icon>
                                <h5 class="mt-3 text-muted">{{ __('content.no_contents_found') }}</h5>
                                <p class="text-muted">{{ __('content.no_qr_codes_available') }}</p>
                            </div>
                        </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if($contents->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $contents->links() }}
                        </div>
                    @endif
                </div>
            @else
            @php
                $category = \App\Models\Category::where('id', 10)->first();
            @endphp
            <style>
                .overlay-text {
                    position: absolute;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    color: white;
                    background-color: rgba(0, 0, 0, 0.5);
                    padding: 10px 20px;
                    border-radius: 5px;
                }
            </style>
            <img src="{{ Storage::url($category->image) }}" class="card-img-top rounded-0" alt="{{ __('menus.' . $category->code) }}">
            <div class="overlay-text">
                <h1 style="color: white;">{{ __("app.no_results_found") }}</h1>
            </div>
            @endif
        </div>
    </section>
</div>

<style>
/* Images de fond simples */
.content-image {
    height: 150px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

.pdf-bg {
    background-color: #fff3cd;
}

.video-bg {
    background-color: #e3f2fd;
}

/* Overlay pour améliorer la lisibilité du texte sur les images de fond */
.content-image::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.1);
    z-index: 1;
}

.content-image > div {
    position: relative;
    z-index: 2;
}

/* QR Code avec bordure */
.qr-code-wrapper {
    padding: 4px;
    border-radius: 4px;
    border: 2px solid;
}

.qr-border-primary {
    border-color: #0d6efd;
}

.qr-border-warning {
    border-color: #ffc107;
}

.qr-code-image {
    width: 60px;
    height: 60px;
}

.qr-code-image:hover {
    opacity: 0.8;
    transform: scale(1.05);
    transition: all 0.2s ease;
}
</style>

<!-- Modal pour afficher le QR code en gros plan -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-labelledby="qrModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="qrModalLabel">{{ __('content.qr_code') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="qr-modal-container">
                    <img id="qrModalImage" src="" alt="QR Code" class="img-fluid">
                </div>
                <p class="mt-3 text-muted" id="qrModalContentName"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.close') }}</button>
                <button type="button" class="btn btn-primary" id="downloadQrBtn">
                    <i class="ti ti-download"></i> {{ __('app.download') }}
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const qrModal = document.getElementById('qrModal');
    const qrModalImage = document.getElementById('qrModalImage');
    const qrModalContentName = document.getElementById('qrModalContentName');
    const downloadQrBtn = document.getElementById('downloadQrBtn');
    
    qrModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const qrSrc = button.getAttribute('data-qr-src');
        const contentName = button.getAttribute('data-content-name');
        
        qrModalImage.src = qrSrc;
        qrModalContentName.textContent = contentName;
        
        // Trouver le bouton de téléchargement correspondant
        const card = button.closest('.card');
        const downloadBtn = card.querySelector('a[href*="download-qr"]');
        if (downloadBtn) {
            downloadQrBtn.onclick = function() {
                window.location.href = downloadBtn.href;
            };
        }
    });
});
</script>
@endsection
