@foreach($libraryVideo as $libraryVideos)
<div class="col-sm-6 col-xxl-4">
    <div class="card overflow-hidden rounded-2 border shadow-sm">
        {{-- Chargement différé : l'image n'est chargée que lorsque le cadre approche de l'écran --}}
        <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"
            data-src="{{ $libraryVideos->image_url }}"
            alt="{{ __('menus.libraryVideos') }}"
            loading="lazy"
            decoding="async"
            class="img-fluid card-img-top video-thumbnail lazy-thumbnail">
        <div class="card-body pt-3">
            <h6 class="fw-semibold fs-5 mb-2">{{ $libraryVideos->name }}</h6>
            <h6 class="fw-semibold fs-5 mb-2 text-primary">{{ __('users.department') }}: {{ $libraryVideos->department->name }}</h6>
            <h6 class="fw-semibold fs-5 mb-2 text-secondary">{{ __('users.job') }}: {{ $libraryVideos->work->name }}</h6>
            <a href="javascript:void(0)"
                class="btn btn-outline-primary"
                data-bs-toggle="modal"
                data-bs-target="#modal-dialog-category-tutorial-video"
                data-video="{{ $libraryVideos->filename ? asset($libraryVideos->filename) : $libraryVideos->url }}"
                data-library-video-id="{{ $libraryVideos->id }}">
                {{ __('videolibrary.view') }}
            </a>
        </div>
    </div>
</div>
@endforeach
