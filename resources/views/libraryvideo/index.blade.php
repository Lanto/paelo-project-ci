@extends('layouts.app-bo')
@section('title', __('app.libraryvideo'))
@section('content')
<div class="main-content container-fluid">


    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">

                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">{{ $user->fname }} {{ $user->lname }}</h4>
                        <div class="mb-3 card-subtitle">{{ __("menus.video_library") }}</div>
                    </div>
                    <div class="d-flex align-items-center gap-6">
                        <a href="{{ route('admin.dashboard', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="container">
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <a href="{{ route('training-library_video.create', [$locale, $category->id]) }}" class="btn btn-primary w-100">
                                {{ __("other.addelement") }}
                            </a>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label" for="videoName">{{ __("menus.name_video") }}</label>
                            <input class="form-control" id="videoName" type="text" />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="department">{{ __("users.department") }}</label>
                            <select class="form-select" id="department">
                                <option selected>{{ __("other.select") }}</option>
                                @foreach ($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="position">{{ __("users.job") }}</label>
                            <select class="form-select" id="position" name="work_id">
                                <option selected>{{ __("other.select") }}</option>
                                @foreach ($jobs as $job)
                                <option value="{{ $job->id }}">{{ $job->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="creationDate">{{ __("users.Date_of_issue") }}</label>
                            <input type="date" class="form-control" id="creationDate" />
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-2">
                            <button class="btn btn-success w-100">{{ __("other.recherche") }}</button>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-secondary w-100">{{ __("other.initialise") }}</button>
                        </div>

                        <div class="col-md-2">
                            <button class="btn btn-warning w-100">{{ __("other.historique") }}</button>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-warning w-100">{{ __("other.historiqueOthercompanies") }}</button>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <div class="container">
                                <div class="row g-4">
                                    @foreach($libraryVideo as $libraryVideos)
                                    <div class="col-sm-6 col-xxl-4">
                                        <div class="card overflow-hidden rounded-2 border shadow-sm">
                                            <img src="{{ asset('storage/' . $libraryVideos->image) }}" alt="{{ __('menus.libraryVideos') }}" class="img-fluid card-img-top video-thumbnail">
                                            <div class="position-relative">
                                                <a href="javascript:void(0)" class="text-bg-primary rounded-circle p-2 text-white d-inline-flex position-absolute bottom-0 end-0 mb-n3 me-3"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modal-dialog-category-tutorial-video"
                                                    data-video="{{ $libraryVideos->filename ? asset($libraryVideos->filename) : $libraryVideos->url }}">
                                                    <i class="ti ti-basket fs-4"></i>
                                                </a>
                                            </div>
                                            <div class="card-body pt-3">
                                                <h6 class="fw-semibold fs-5 mb-2 text-primary">{{ __('users.department') }}: {{ $libraryVideos->department->name }}</h6>
                                                <h6 class="fw-semibold fs-5 mb-2 text-secondary">{{ __('users.job') }}: {{ $libraryVideos->work->name }}</h6>
                                                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modal-dialog-category-tutorial-video" class="btn btn-outline-primary" data-video="{{ $libraryVideos->filename ? asset($libraryVideos->filename) : $libraryVideos->url }}">{{ __('other.view') }}</a>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
    </section>
</div>
<!-- Modal pour afficher la vidéo -->
<div class="modal fade" id="modal-dialog-category-tutorial-video" tabindex="-1" aria-labelledby="modal-title" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <button type="button" class="btn btn-outline-primary" id="fullscreen-btn">{{ __('app.fullscreen') }}</button>
            </div>
            <div class="modal-body p-0">
                <div class="ratio ratio-16x9" id="video-container">
                    <!-- Vidéo MP4 -->
                    <video class="w-100 h-100" controls id="tutorial-video" style="display: none;">
                        <source src="" type="video/mp4">
                        {{ __('message.your_browser_does_not_support_the_video_tag') }}
                    </video>
                    <!-- Vidéo YouTube en iframe -->
                    <iframe class="w-100 h-100" id="youtube-video" src="" title="YouTube video player" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.close') }}</button>
            </div>
        </div>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const watchButtons = document.querySelectorAll('a[data-bs-toggle="modal"]');

        watchButtons.forEach((button) => {
            button.addEventListener('click', function() {
                let videoUrl = this.getAttribute('data-video');
                const videoElement = document.getElementById('tutorial-video');
                const youtubeFrame = document.getElementById('youtube-video');

                // Vérifier si c'est un lien YouTube et convertir en URL d'intégration
                if (videoUrl.includes('youtube.com') || videoUrl.includes('youtu.be')) {
                    // Transformer en URL d'intégration si besoin
                    const youtubeIdMatch = videoUrl.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/);
                    if (youtubeIdMatch && youtubeIdMatch[1]) {
                        videoUrl = `https://www.youtube.com/embed/${youtubeIdMatch[1]}`;
                    }

                    // Charger la vidéo dans le frame YouTube
                    youtubeFrame.src = videoUrl;
                    videoElement.style.display = 'none';
                    youtubeFrame.style.display = 'block';
                } else {
                    // Charger la vidéo locale
                    videoElement.querySelector('source').src = videoUrl;
                    videoElement.load();
                    youtubeFrame.style.display = 'none';
                    videoElement.style.display = 'block';
                }
            });
        });


        const fullscreenBtn = document.getElementById('fullscreen-btn');
        const videoElement = document.getElementById('tutorial-video');

        fullscreenBtn.addEventListener('click', function() {
            if (videoElement.requestFullscreen) {
                videoElement.requestFullscreen();
            } else if (videoElement.mozRequestFullScreen) {
                videoElement.mozRequestFullScreen();
            } else if (videoElement.webkitRequestFullscreen) {
                videoElement.webkitRequestFullscreen();
            } else if (videoElement.msRequestFullscreen) {
                videoElement.msRequestFullscreen();
            }
        });
    });
</script>

<style>
    .video-thumbnail {
        height: 200px;
        object-fit: cover;
        width: 100%;
    }
</style>

@endsection