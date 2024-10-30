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
                        <div class="mb-3 card-subtitle">{{ __("menus.libraryvideos->code") }}</div>
                    </div>
                    <div class="d-flex align-items-center gap-6">
                        <a href="#" class="btn bg-primary-subtle text-primary d-flex align-items-center gap-1 fs-3 py-2 px-9" data-bs-toggle="modal" data-bs-target="#modal-dialog-category-tutorial-video">
                            {{ __("app.watch_the_training_tutorial") }}
                        </a>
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
                        <div class="col-md-3">
                            <a href="{{ route('training-library_video.create', [$locale, $category->id]) }}" class="btn btn-primary w-100">
                                {{ __("other.create") }}
                            </a>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-warning w-100">{{ __("other.historique") }}</button>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-custom-lightblue w-100">{{ __("other.historiqueOthercompanies") }}</button>
                        </div>
                    </div>

                    <div class="row g-4">
                        @foreach($libraryvideo as $libraryvideos)
                        <div class="col-sm-6 col-xxl-4">
                            <div class="card overflow-hidden rounded-2 border shadow-sm">
                                <img src="{{ asset('storage/' . $libraryvideos->image) }}" alt="{{ __('menus.libraryvideos') }}" class="img-fluid card-img-top">
                                <div class="position-relative">
                                    <a href="javascript:void(0)" class="text-bg-primary rounded-circle p-2 text-white d-inline-flex position-absolute bottom-0 end-0 mb-n3 me-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modal-dialog-category-tutorial-video"
                                        data-video="{{ asset('storage/' . $libraryvideos->filename) }}">
                                        <i class="ti ti-basket fs-4"></i>
                                    </a>
                                </div>
                                <div class="card-body pt-3">
                                    <h6 class="fw-semibold fs-5 mb-2 text-primary">Department: {{ $libraryvideos->department->name }}</h6>
                                    <h6 class="fw-semibold fs-5 mb-2 text-secondary">Post: {{ $libraryvideos->work->name }}</h6>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modal-dialog-category-tutorial-video" class="btn btn-outline-primary" data-video="{{ asset('storage/' . $libraryvideos->filename) }}">{{ __('other.view') }}</a>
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
    <div class="modal-dialog modal-lg modal-dialog-centered"> <!-- Classe modal-lg pour agrandir le modal -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title">{{ __('app.video_tutorial') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <button type="button" class="btn btn-outline-primary" id="fullscreen-btn">{{ __('app.fullscreen') }}</button> <!-- Bouton plein écran -->
            </div>
            <div class="modal-body">
                <div class="embed-responsive embed-responsive-16by9">
                    <video width="100%" height="100%" controls id="tutorial-video"> <!-- Largeur et hauteur 100% -->
                        <source src="" type="video/mp4">
                        {{ __('message.your_browser_does_not_support_the_video_tag') }}
                    </video>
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
                const videoUrl = this.getAttribute('data-video');
                const videoElement = document.getElementById('tutorial-video');
                videoElement.querySelector('source').src = videoUrl;
                videoElement.load();
            });
        });

        // Fonctionnalité plein écran
        const fullscreenBtn = document.getElementById('fullscreen-btn');
        const videoElement = document.getElementById('tutorial-video');

        fullscreenBtn.addEventListener('click', function() {
            if (videoElement.requestFullscreen) {
                videoElement.requestFullscreen();
            } else if (videoElement.mozRequestFullScreen) { // Firefox
                videoElement.mozRequestFullScreen();
            } else if (videoElement.webkitRequestFullscreen) { // Chrome, Safari, and Opera
                videoElement.webkitRequestFullscreen();
            } else if (videoElement.msRequestFullscreen) { // IE/Edge
                videoElement.msRequestFullscreen();
            }
        });
    });
</script>

@endsection