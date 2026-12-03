@extends('layouts.app-bo')
@section('title', __('app.read') . ' : ' . $track_record->user_training->training->name)
@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <form action="{{ route('track-record.store-read', [$locale]) }}" method="POST" enctype="multipart/form-data" class="needs-validation" id="form-track-record" novalidate>
            @csrf
            <input type="hidden" name="track_record_id" value="{{ $track_record->id }}" />
            <div class="card">
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                {{ $track_record->user_training->training->name }}
                            </h4>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-6">
                            @if ($task->data_type == 'media' && !empty($pdf_url))
                            <button type="button" class="btn btn-primary d-flex align-items-center gap-1 fs-3 py-2 px-9" data-bs-toggle="modal" data-bs-target="#modal-print-pdf">
                                <i class="ti ti-printer"></i> {{ __("app.print") }}
                            </button>
                            @endif
                             @if (session()->get('live_reading_id', false))
                            <a href="{{ route('training.live-reading.index', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                {{ __("app.back") }}
                            </a>
                            @elseif ($track_record->id < 0)
                            <a href="{{ route('training.index', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                {{ __("app.back") }}
                            </a>
                            @else
                            <a href="{{ route('track-record.view', [$locale, $track_record->user_training->id]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                {{ __("app.back") }}
                            </a>
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 text-end">
                            {{ __('app.trainee_progress') }}
                        </div>
                        <div class="col-md-6">
                            @php $style_progress_bar = 'style="width: ' . $progress_bar . '%"'; @endphp
                            <div class="progress position-relative" style="height: 25px;">
                                <div class="progress-bar bg-success bg-opacity-50" {!! $style_progress_bar !!}></div>
                                <span class="position-absolute w-100 text-center fw-bold mt-1">
                                    {{ $progress_bar_count }} ({{ $progress_bar }}%)
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3 text-end">

                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">
                        <b>{{ __("app.title") }} : </b> {{ $track_record->task->title }}
                    </h4>
                    <div class="row" id="data-path-row">
                        <div class="col-md-12 text-center" id="data-path-col">
                            @if ($task->data_type == 'image' && $data_path_name)
                            <img src="{{ $data_path }}" style="max-width:70%;height:auto;" title="{{ $data_path_name }}">
                            @endif
                            @if ($task->data_type == 'video' && $data_path_name)
                            <div class="text-center">
                                <video id="task-video"
                                    src="{{ $data_path }}"
                                    title="{{ $data_path_name }}"
                                    autoplay controls disablePictureInPicture
                                    oncontextmenu="return false;"
                                    controlslist="nodownload {{ ((int)$company->task_video_restrict_fstforward === 1 || (int)$track_record->user_training->training->task_video_restrict_fstforward === 1) && $track_record->user_training->training->category_id == 1 ? 'noplaybackrate' : '' }}"
                                    style="width:75%;height:auto;margin:auto;display:block;">
                                    {{ __('message.your_browser_does_not_support_the_video_tag') }}
                                </video>
                                <script>
                                    document.addEventListener("DOMContentLoaded", function() {
                                        const task_video = document.getElementById("task-video");
                                        <?php if (((int)$company->task_video_restrict_fstforward === 1 || (int)$track_record->user_training->training->task_video_restrict_fstforward === 1) && $track_record->user_training->training->category_id == 1) { ?>
                                        // Désactiver la checkbox "J'ai lu la procédure" jusqu'à la fin de la vidéo
                                        const trainee_checkbox = document.getElementById("trainee");
                                        const trainee_next_link = document.getElementById("trainee-next-link");
                                        if (trainee_checkbox) {
                                            trainee_checkbox.disabled = true;
                                        }
                                        if (trainee_next_link) {
                                            trainee_next_link.style.pointerEvents = 'none';
                                            trainee_next_link.style.opacity = '0.5';
                                        }
                                        task_video.addEventListener("ended", () => {
                                            if (trainee_checkbox) {
                                                trainee_checkbox.disabled = false;
                                            }
                                            if (trainee_next_link) {
                                                trainee_next_link.style.pointerEvents = '';
                                                trainee_next_link.style.opacity = '';
                                            }
                                        });
                                        let lastTime = 0;
                                        task_video.addEventListener("timeupdate", () => {
                                            if (task_video.currentTime > lastTime + 1) {
                                                task_video.currentTime = lastTime;
                                            } else {
                                                lastTime = task_video.currentTime;
                                            }
                                        });
                                        <?php } ?>
                                    });
                                </script>
                            </div>
                            @endif
                            @if ($task->data_type == 'url' && $data_path)
                            <div class="embed-responsive embed-responsive-16by9">
                                @if (strpos($data_path, 'iframe') !== false)
                                {!! $data_path !!}
                                @else
                                <div class="text-start mb-5">
                                    <label>{{ __('app.provided_url') }}</label>
                                    <div class="text-center">
                                        <iframe width="600" height="400" class="embed-responsive-item"
                                            src="{{ $data_path }}" title="{{ $task->name }}"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                            allowfullscreen>
                                        </iframe>
                                    </div>
                                </div>
                                @endif
                            </div>
                            @endif
                            @if ($task->data_type == 'media')
                            <div class="image-container-pdf">
                                @foreach ($data_path as $data_path_key => $data_path_val)
                                <div>
                                    <img src="{{ $data_path_val }}" style="width:100%;height:auto;" title="{{ $data_path_key }}">
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">

                        </div>
                        <div class="col-md-4">
                            <div class="form-check fs-7">
                                @if (isset($next_track_record_id))
                                    @php
                                    if ($next_track_record_id)
                                    {
                                        $read = route('track-record.read', ['locale' => $locale, 'track_record_id' => $next_track_record_id]);
                                    }
                                    else
                                    {
                                        $read = route('training.index', [$locale]);
                                    } 
                                    @endphp
                                    <input class="form-check-input" type="checkbox" id="trainee-next-link" onclick="window.location.href = '{{ $read }}';">
                                    <label class="form-check-label" for="trainee-next-link">
                                        {{ __('app.i_read_the_procedure') }}
                                    </label>
                                @else
                                <input class="form-check-input" type="checkbox" name="trainee" id="trainee" value="1" onchange="this.form.submit()" {{ $track_record->trainee ? "checked" : "" }}>
                                <label class="form-check-label" for="trainee">
                                    {{ __('app.i_read_the_procedure') }}
                                </label>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">

                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
</div>

@if ($task->data_type == 'media' && !empty($pdf_url))
{{-- Fenêtre d'impression du PDF original (et non des images converties par Imagick) --}}
<div class="modal fade" id="modal-print-pdf" tabindex="-1" aria-labelledby="modal-print-pdf-label" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-print-pdf-label">{{ $task->title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('app.close') }}"></button>
            </div>
            <div class="modal-body p-0">
                <div id="pdf-print-unsupported" class="alert alert-warning m-3 d-none">
                    {{ __('app.pdf_viewer_not_supported') }}
                </div>
                <iframe id="pdf-print-frame" title="{{ $task->title }}" style="width:100%;height:75vh;border:0;"></iframe>
            </div>
            <div class="modal-footer">
                <a href="{{ $pdf_url }}" target="_blank" rel="noopener" class="btn btn-outline-primary" id="pdf-print-open">
                    <i class="ti ti-external-link"></i> {{ __('app.open_in_new_tab') }}
                </a>
                <a href="{{ $pdf_url }}" download class="btn btn-outline-secondary">
                    <i class="ti ti-download"></i> {{ __('app.download') }}
                </a>
                <button type="button" class="btn btn-primary" id="pdf-print-button">
                    <i class="ti ti-printer"></i> {{ __('app.print') }}
                </button>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var pdfUrl = @json($pdf_url);
    var modal = document.getElementById('modal-print-pdf');
    var frame = document.getElementById('pdf-print-frame');
    var printButton = document.getElementById('pdf-print-button');
    var openLink = document.getElementById('pdf-print-open');
    var unsupported = document.getElementById('pdf-print-unsupported');

    // navigator.pdfViewerEnabled = false : le navigateur ne sait pas afficher les PDF
    // (lecteur désactivé ou absent, ex. certains mobiles). On demande alors de télécharger.
    var viewerSupported = navigator.pdfViewerEnabled !== false;

    if (!viewerSupported) {
        unsupported.classList.remove('d-none');
        frame.classList.add('d-none');
        printButton.classList.add('d-none');
        openLink.classList.add('d-none');
    }

    // Chargement du PDF seulement à l'ouverture de la fenêtre
    modal.addEventListener('show.bs.modal', function () {
        if (viewerSupported && !frame.getAttribute('src')) {
            frame.setAttribute('src', pdfUrl);
        }
    });

    // Impression du vrai fichier PDF via le lecteur PDF du navigateur (équivalent Ctrl+P sur le PDF)
    printButton.addEventListener('click', function () {
        try {
            frame.contentWindow.focus();
            frame.contentWindow.print();
        } catch (e) {
            // Si l'impression depuis la fenêtre est bloquée, ouvrir le PDF dans un nouvel onglet
            window.open(pdfUrl, '_blank', 'noopener');
        }
    });
});
</script>
@endif

@endsection
