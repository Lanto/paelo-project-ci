@extends('layouts.app-bo')
@section('title', __('content.select_content_type'))
@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <!-- En-tête centré -->
        <div class="text-center mb-5">
            <h2 class="page-title">{{ __('content.select_content_type') }}</h2>
        </div>

        <!-- Cartes de sélection -->
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-6 mb-4">
                <div class="content-type-card pdf-card">
                    <div class="card-body text-center">
                        <div class="pdf-icon mb-3">
                            <i class="ti ti-file-text" style="font-size: 3rem; color: #dc3545;"></i>
                        </div>
                        <h4 class="card-title">{{ __('content.pdf_document') }}</h4>
                        <p class="card-description">{{ __('content.pdf_description') }}</p>
                        <a href="{{ route('content.create', [$locale, 'pdf']) }}" class="btn btn-pdf">
                            <i class="ti ti-plus"></i>
                            {{ __('content.create_pdf') }}
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-5 col-md-6 mb-4">
                <div class="content-type-card video-card">
                    <div class="card-body text-center">
                        <div class="video-icon mb-3">
                            <iconify-icon icon="majesticons:video" style="font-size: 3rem; color: #0d6efd;"></iconify-icon>
                        </div>
                        <h4 class="card-title">{{ __('content.video_content') }}</h4>
                        <p class="card-description">{{ __('content.video_description') }}</p>
                        <a href="{{ route('content.create', [$locale, 'video']) }}" class="btn btn-video">
                            <i class="ti ti-plus"></i>
                            {{ __('content.create_video') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Bouton retour -->
        <div class="text-center mt-4">
            <a href="{{ route('content.index', $locale) }}" class="btn btn-back">
                <i class="ti ti-arrow-left"></i>
                {{ __('content.back_to_list') }}
            </a>
        </div>
    </section>
</div>

<style>
/* En-tête */
.page-title {
    color: #495057;
    font-weight: 700;
    margin-bottom: 0;
}

/* Cartes de type de contenu */
.content-type-card {
    background: white;
    border-radius: 1rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    border: none;
    height: 100%;
    padding: 2rem;
}

.content-type-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.pdf-card {
    border-left: 4px solid #dc3545;
}

.video-card {
    border-left: 4px solid #0d6efd;
}

.card-title {
    color: #495057;
    font-weight: 600;
    margin-bottom: 1rem;
}

.card-description {
    color: #6c757d;
    margin-bottom: 1.5rem;
    line-height: 1.5;
}

/* Boutons */
.btn-pdf {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 0.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-pdf:hover {
    background-color: #c82333;
    border-color: #bd2130;
    color: white;
    transform: translateY(-2px);
}

.btn-video {
    background-color: #0d6efd;
    border-color: #0d6efd;
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 0.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-video:hover {
    background-color: #0b5ed7;
    border-color: #0a58ca;
    color: white;
    transform: translateY(-2px);
}

.btn-back {
    background-color: #6f42c1;
    border-color: #6f42c1;
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 0.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-back:hover {
    background-color: #5a32a3;
    border-color: #542e96;
    color: white;
    transform: translateY(-2px);
}

/* Icônes */
.pdf-icon, .video-icon {
    margin-bottom: 1rem;
    margin-top: 0.5rem;
}

/* Responsive */
@media (max-width: 768px) {
    .page-title {
        font-size: 1.75rem;
    }
    
    .content-type-card {
        margin-bottom: 2rem;
    }
    
    .card-description {
        margin-bottom: 1.5rem;
    }
}

@media (max-width: 576px) {
    .page-title {
        font-size: 1.5rem;
    }
    
    .btn-pdf, .btn-video, .btn-back {
        padding: 0.6rem 1.5rem;
        font-size: 0.9rem;
    }
}
</style>
@endsection
