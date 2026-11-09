@extends('layouts.app-bo')
@section('title', __('app.exam') . ' : ' . $track_record->user_training->training->name)
@section('content')
<style>
    .exam {
        border: 1px solid;
        border-radius: 8px;
        padding: 10px 10px 10px 10px;
    }

    .exam-answer-sortable {
        cursor: move;
        border-radius: 20px;
        touch-action: none;
    }

    .scorm-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1040;
        background: rgba(0,0,0,0.3);
        display: none;
    }
    .scorm-overlay.active {
        display: block;
    }
    /* Quand le pop-up de soumission SCORM est ouvert, l'overlay ne doit pas
       intercepter les clics (le modal est au-dessus, z-index 20000). */
    body.scorm-popup-open .scorm-overlay { pointer-events: none; }
    #scorm-submit-reminder-modal { z-index: 20000 !important; }
    /* Pop-up SCORM : contenu scrollable pour que le bouton reste toujours visible */
    #scorm-submit-reminder-dialog .modal-content { max-height: 90vh; }
    #scorm-submit-reminder-dialog .modal-body { overflow-y: auto; }
    #scorm-submit-reminder-dialog .modal-footer { flex: 0 0 auto; }
    /* Responsive mobile : dialog en largeur quasi pleine, repositionné dans l'écran */
    @media (max-width: 575.98px) {
        #scorm-submit-reminder-dialog {
            width: calc(100vw - 20px) !important;
            max-width: calc(100vw - 20px) !important;
            left: 10px !important;
            top: 10px !important;
            max-height: calc(100vh - 20px);
        }
        #scorm-submit-reminder-dialog .modal-content { max-height: calc(100vh - 20px); }
        #scorm-submit-reminder-handle { cursor: default; }
    }
    .scorm-active-zone {
        position: relative;
        z-index: 1050;
    }

    /* Boutons flottants fullscreen SCORM */
    #fullscreen-floating-btns {
        background: rgba(0,0,0,0.85);
        padding: 12px 15px;
        border-radius: 12px;
        cursor: grab;
        user-select: none;
        position: fixed;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 99999;
        box-shadow: 0 8px 24px rgba(0,0,0,0.5);
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: center;
        max-width: calc(100vw - 40px);
        transition: all 0.3s ease;
    }
    #fullscreen-floating-btns:active {
        cursor: grabbing;
    }
    #fullscreen-floating-btns .btn {
        cursor: pointer;
        margin: 0;
        white-space: nowrap;
        font-size: 14px;
        padding: 10px 18px;
        border-radius: 50px;
        flex: 0 1 auto;
    }
    #fullscreen-floating-btns .btn i {
        margin-right: 5px;
    }
    @media (max-width: 768px) {
        #fullscreen-floating-btns {
            bottom: 10px;
            left: 10px;
            right: 10px;
            transform: none;
            padding: 8px 10px;
            max-width: calc(100vw - 20px);
        }
        #fullscreen-floating-btns .btn {
            font-size: 12px;
            padding: 8px 12px;
            flex: 1 1 0;
            min-width: 0;
        }
        #fullscreen-floating-btns .btn i {
            font-size: 14px;
            margin-right: 3px;
        }
    }
    @media (max-width: 480px) {
        #fullscreen-floating-btns .btn {
            font-size: 11px;
            padding: 7px 10px;
        }
        #fullscreen-floating-btns .btn i {
            font-size: 12px;
        }
    }

    .embed-responsive {
        position: relative;
        width: 100%;
        padding-bottom: 56.25%;
        height: 0;
        overflow: hidden;
    }
    .embed-responsive iframe,
    .embed-responsive video,
    .embed-responsive embed,
    .embed-responsive object {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }
    /* ===== Conteneur SCORM responsive ===== */
#scorm-iframe-container {
    width: 100%;
    height: calc(100vh - 300px);
    min-height: 400px;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    overflow: hidden;
    position: relative;
}
#scorm-iframe-container iframe {
    width: 100%;
    height: 100%;
    border: none;
    display: block;
}

/* ===== Mode plein écran SCORM ===== */
#contentTable:fullscreen,
#contentTable:-webkit-full-screen {
    background: #ffffff;
    padding: 20px;
    display: flex;
    flex-direction: column;
}
#contentTable:fullscreen #scorm-iframe-container,
#contentTable:-webkit-full-screen #scorm-iframe-container {
    flex: 1;
    height: auto;
    border: none;
    border-radius: 0;
    margin-bottom: 80px; /* espace pour les boutons flottants */
}
#contentTable:fullscreen::backdrop,
#contentTable:-webkit-full-screen::backdrop {
    background: #ffffff;
}

@media (max-width: 768px) {
    #scorm-iframe-container {
        height: calc(100vh - 250px);
        min-height: 300px;
    }
}

    /* Bouton soumettre mobile : sticky en haut */
    @media (max-width: 768px) {
        .mobile-sticky-submit {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: #fff;
            padding: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            border-bottom: 2px solid #e0e0e0;
        }
        /* Inverser l'ordre des boutons sur mobile : Soumettre à gauche, Arrêter à droite */
        .mobile-sticky-submit .btn-row-mobile {
            display: flex;
            flex-direction: row-reverse;
        }
        .mobile-sticky-submit .btn-row-mobile > div {
            flex: 1;
        }
    }
        /* Permettre les clics sur la vidéo même avec l'overlay */
    #data-path-col video,
    #data-path-col video * {
        position: relative;
        z-index: 1060; /* Plus élevé que l'overlay (1040) et scorm-active-zone (1050) */
        pointer-events: auto !important;
    }

    /* S'assurer que le conteneur de la vidéo accepte les clics */
    #data-path-row,
    #data-path-col {
        position: relative;
        z-index: 1060;
    }
</style>

@if($track_record->user_training->training->platform_id == 1)
<div class="scorm-overlay active" id="scorm-overlay"></div>
@endif
<div class="main-content container-fluid">
    <section class="section {{ $track_record->user_training->training->platform_id == 1 ? 'scorm-active-zone' : '' }}">
        <form action="" method="POST" enctype="multipart/form-data" class="needs-validation" id="form-track-record" novalidate>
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
                        <div class="col-md-3 text-end"></div>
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
                            @php
                                use App\Helper\FileHelper;
                                $realFileType = null;
                                if (!empty($data_path) && $task->data_type != 'url' && $task->data_type != 'scorm' && $task->data_type != 'media' && is_string($data_path)) {
                                    $realFileType = FileHelper::detectFileType($data_path);
                                }
                                $displayType = $realFileType ?: $task->data_type;
                            @endphp

                            @if ($displayType === 'image' && $data_path_name)
                            <img src="{{ $data_path }}" style="max-width:70%;height:auto;" title="{{ $data_path_name }}">
                            @endif

                            @if ($displayType === 'video' && $data_path_name)
                            @php
                                $is_video_restricted = false;
                                if (isset($company) && (int)$company->task_video_restrict_fstforward === 1) {
                                    $is_video_restricted = true;
                                } elseif (isset($track_record->user_training->training->task_video_restrict_fstforward) && (int)$track_record->user_training->training->task_video_restrict_fstforward === 1) {
                                    $is_video_restricted = true;
                                }
                            @endphp
                            <div class="text-center" style="position: relative; z-index: 1060;">
                                <video id="task-video"
                                    src="{{ $data_path }}"
                                    title="{{ $data_path_name }}"
                                    autoplay controls disablePictureInPicture
                                    oncontextmenu="return false;"
                                    controlslist="nodownload {{ $is_video_restricted ? 'noplaybackrate' : '' }}"
                                    style="width:75%;height:auto;margin:auto;display:block; position: relative; z-index: 1060; pointer-events: auto;">
                                    {{ __('message.your_browser_does_not_support_the_video_tag') }}
                                </video>
                                <script>
                                    document.addEventListener("DOMContentLoaded", function() {
                                        const task_video = document.getElementById("task-video");
                                        const submit_store = document.getElementById("submit_store");
                                        const submit_store_link = document.getElementById("submit_store_link");
                                        
                                        // Injection propre de la variable PHP en booléen JavaScript
                                        const isRestricted = {{ $is_video_restricted ? 'true' : 'false' }};
                                        
                                        // DEBUG : Ouvrez la console du navigateur (F12) pour vérifier cette valeur
                                        console.log("Restriction avance rapide vidéo active :", isRestricted);

                                        // Ce comportement reste TOUJOURS actif (désactiver le bouton jusqu'à la fin de la vidéo)
                                        if (submit_store) submit_store.disabled = true;
                                        if (submit_store_link) {
                                            submit_store_link.style.pointerEvents = 'none';
                                            submit_store_link.style.opacity = '0.5';
                                        }

                                        task_video.addEventListener("ended", () => {
                                            if (submit_store) submit_store.disabled = false;
                                            if (submit_store_link) {
                                                submit_store_link.style.pointerEvents = '';
                                                submit_store_link.style.opacity = '';
                                            }
                                        });

                                        task_video.addEventListener("play", () => {
                                            if (typeof bouton !== 'undefined') bouton.disabled = true;
                                        });

                                        // La restriction d'avance rapide (timeupdate) ne s'applique QUE si isRestricted est true
                                        if (isRestricted) {
                                            let lastTime = 0;
                                            task_video.addEventListener("timeupdate", () => {
                                                if (task_video.currentTime > lastTime + 1) {
                                                    task_video.currentTime = lastTime;
                                                } else {
                                                    lastTime = task_video.currentTime;
                                                }
                                            });
                                        }
                                    });
                                </script>
                            </div>
                            @endif

                            @if ($task->data_type == 'media' && $track_record->user_training->training->platform_id == 5)
                            <iframe width="100%" height="600px" frameborder="0" title="{{ $task->name }}"
                                src="https://view.officeapps.live.com/op/embed.aspx?src={{ $data_path }}"
                                allowfullscreen>
                            </iframe>
                            @endif

                            @if ($task->data_type == 'media' && $track_record->user_training->training->platform_id != 5)
                            @if (is_array($data_path) && !empty($data_path))
                                <div class="image-container-pdf">
                                    @foreach ($data_path as $data_path_key => $data_path_val)
                                    <div class="mb-3">
                                        <img src="{{ $data_path_val }}" style="width:100%;height:auto;" title="{{ $data_path_key }}">
                                    </div>
                                    @endforeach
                                </div>
                            @elseif (!empty($data_path))
                                <img src="{{ $data_path }}" style="max-width:70%;height:auto;" alt="{{ $task->title }}">
                            @endif
                            @endif

                            @if ($task->data_type == 'url' && $data_path)
                            <div class="url-content-wrapper">
                                @if (strpos($data_path, 'iframe') !== false)
                                {!! $data_path !!}
                                @else
                                <div class="mb-2 text-end">
                                    <button type="button" class="btn btn-success btn-sm" id="url-fullscreen-btn" title="{{ __('app.fullscreen') }}">
                                        <i class="ti ti-arrows-maximize fs-5"></i>
                                        {{ __('app.fullscreen') }}
                                    </button>
                                </div>
                                <div id="url-iframe-container" style="width:100%; height:calc(100vh - 250px); border:1px solid #dee2e6; border-radius:8px; overflow:hidden;">
                                    <iframe id="url-task-iframe"
                                        src="{{ $data_path }}" title="{{ $task->name }}"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen
                                        style="width:100%; height:100%; border:none;">
                                    </iframe>
                                </div>
                                <script>
                                    document.getElementById('url-fullscreen-btn').addEventListener('click', function() {
                                        var container = document.getElementById('url-iframe-container');
                                        var iframe = document.getElementById('url-task-iframe');
                                        if (iframe.requestFullscreen) {
                                            iframe.requestFullscreen();
                                        } else if (iframe.webkitRequestFullscreen) {
                                            iframe.webkitRequestFullscreen();
                                        } else if (iframe.msRequestFullscreen) {
                                            iframe.msRequestFullscreen();
                                        }
                                    });
                                </script>
                                @endif
                            </div>
                            @endif

                            @if ($task->data_type == 'scorm' && $data_path)
                            <script>
                                let version = parseInt("{{ $scorm_manifest['version'] }}");
                                let debug = parseInt('{{ $scorm_debug }}');
                                var data_scorm = JSON.parse('{!! $scorm_data !!}');
                                let _token = "{{ csrf_token() }}";
                                let _id = "{{ $track_record->id }}";
                                let _url = "{{ route('track-record.store.scorm', ['locale' => $locale], false) }}";
                                let _is_xapi = {{ ($scorm_manifest['schema'] ?? '') === 'xAPI' ? 'true' : 'false' }};
                                let _xapi_summary_url = "{{ route('track-record.xapi.summary', ['track_record_id' => $track_record->id], false) }}";
                            </script>
                            <script src="{{ url('assets/js/xapi-url-fixer.js') }}"></script>
                            <script src="{{ url('assets/js/scorm/function.js') }}"></script>
                            <script src="{{ url('assets/js/scorm/api.js') }}"></script>
                            @foreach($scorm_manifest['sco'] as $i => $line)
                            @php
                                $launch = $line['launch'];
                                $launchQuery = '';
                                if ($scorm_manifest['schema'] === 'xAPI') {
                                    $query = $xapi_launch_context ?? ['track_record_id' => $track_record->id];
                                    if ($scorm_debug) {
                                        $query['ShowDebug'] = 1;
                                    }
                                    $separator = str_contains($launch, '?') ? '&' : '?';
                                    $launchQuery = $separator . http_build_query($query);
                                } elseif ($scorm_debug) {
                                    $launchQuery = '?ShowDebug=1';
                                }
                            @endphp
                            <div class="p-3 text-center" id="contentTable" oncontextmenu="return false;" style="position: relative;">
                                {{-- Bouton fullscreen aligné à droite comme pour l'URL externe --}}
                                <div class="mb-2 text-end">
                                    <button type="button" class="btn btn-success btn-sm" onclick="openFullscreenContainer();" title="{{ __('app.fullscreen') }}">
                                        <i class="ti ti-arrows-maximize fs-5"></i>
                                        {{ __('app.fullscreen') }}
                                    </button>
                                </div>
                                {{-- Boutons flottants fullscreen : Soumettre à gauche, Arrêter à droite --}}
                                <div id="fullscreen-floating-btns" style="display:none;">
                                    <button type="button" class="btn btn-primary" id="fs-submit-btn" disabled>
                                        <i class="ti ti-checklist fs-4"></i> {{ __('app.submit') }}
                                    </button>
                                    <button type="button" class="btn btn-danger" id="fs-stop-btn">
                                        <i class="ti ti-player-stop fs-4"></i> {{ __('app.stop_training') }}
                                    </button>
                                </div>
                                {{-- Conteneur responsive de l'iframe SCORM --}}
                                <div id="scorm-iframe-container">
                                    <iframe id="extContent"
                                        src="{{ $data_path }}{{ $launch }}{{ $launchQuery }}"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen
                                        allow-same-origin>
                                    </iframe>
                                </div>
                            </div>
                            @endforeach
                            @if ($scorm_debug)
                            <div id="logDisplay" style="background-color: #000000; color: #FFFFFF; overflow-y: auto; height: 500px;" class="text-start m-3 p-3">
                                <u>SCROM VERSION</u> : <strong>{{ $scorm_manifest['schemaversion'] }}</strong>
                            </div>
                            @else
                            <div id="logDisplay" style="display: none;"></div>
                            @endif
                            <script>
                                document.addEventListener("DOMContentLoaded", function() {
                                    let cont = document.getElementById("extContent");
                                    let submitButton = document.getElementById("submit_store");
                                    let submitLink = document.getElementById("submit_store_link");

                                    if (submitButton) {
                                        submitButton.disabled = true;
                                    }
                                    if (submitLink) {
                                        submitLink.style.pointerEvents = 'none';
                                        submitLink.style.opacity = '0.5';
                                        submitLink.setAttribute('aria-disabled', 'true');
                                    }

                                    if (cont) {
                                        cont.addEventListener('load', function() {
                                            try {
                                                var iframeWindow = cont.contentWindow;
                                                if (iframeWindow) {
                                                    var origOpen = iframeWindow.XMLHttpRequest.prototype.open;
                                                    iframeWindow.XMLHttpRequest.prototype.open = function(method, url) {
                                                        if (typeof url === 'string' && /reports\.easygenerator\.com/i.test(url)) {
                                                            console.log('[Paelo] Blocked external LRS in iframe:', url);
                                                            arguments[1] = 'data:application/json,[]';
                                                        }
                                                        return origOpen.apply(this, arguments);
                                                    };
                                                    var origFetch = iframeWindow.fetch;
                                                    iframeWindow.fetch = function(resource, config) {
                                                        if (typeof resource === 'string' && /reports\.easygenerator\.com/i.test(resource)) {
                                                            console.log('[Paelo] Blocked external LRS fetch in iframe:', resource);
                                                            return Promise.resolve(new iframeWindow.Response('[]', {status: 200, headers: {'Content-Type': 'application/json'}}));
                                                        }
                                                        return origFetch.call(this, resource, config);
                                                    };
                                                    console.log('[Paelo] Iframe interceptor injected successfully');
                                                }
                                            } catch(e) {
                                                console.warn('[Paelo] Cannot inject into iframe (cross-origin):', e.message);
                                            }
                                        });
                                    }
                                    data = data_scorm;

                                    if (_is_xapi) {
                                        let xapiPoller = null;
                                        const refreshXapiSubmitState = function() {
                                            fetch(_xapi_summary_url, {
                                                method: "GET",
                                                headers: {
                                                    "X-Requested-With": "XMLHttpRequest",
                                                    "X-CSRF-TOKEN": _token
                                                },
                                                credentials: "same-origin"
                                            })
                                                .then(async response => {
                                                    if (!response.ok) return null;
                                                    const ct = response.headers.get("content-type") || "";
                                                    if (!ct.includes("application/json")) {
                                                        if (debug) console.error("xAPI summary non-JSON response", { url: _xapi_summary_url, contentType: ct, status: response.status });
                                                        return null;
                                                    }
                                                    return response.json();
                                                })
                                                .then(result => {
                                                    if (!result || !result.success || !result.summary) return;
                                                    const summary = result.summary;
                                                    
                                                    // ✅ NOUVELLE LOGIQUE : On utilise le flag 'can_submit' calculé par le backend.
                                                    // Ce flag gère automatiquement les 3 cas : sans question, avec score requis, sans score requis.
                                                    const canSubmit = Boolean(summary.can_submit);
                                                    
                                                    if (submitButton) submitButton.disabled = !canSubmit;
                                                    if (submitLink) {
                                                        if (canSubmit) {
                                                            submitLink.style.pointerEvents = '';
                                                            submitLink.style.opacity = '';
                                                            submitLink.removeAttribute('aria-disabled');
                                                        } else {
                                                            submitLink.style.pointerEvents = 'none';
                                                            submitLink.style.opacity = '0.5';
                                                            submitLink.setAttribute('aria-disabled', 'true');
                                                        }
                                                    }
                                                    
                                                    // Debug optionnel : affiche le score en temps réel dans la console (F12)
                                                    if (debug && summary.calculated_score_percentage !== undefined) {
                                                        console.log(`[xAPI Debug] Score: ${summary.calculated_score_percentage}%, Can Submit: ${canSubmit}`);
                                                    }

                                                    // Arrêter le polling une fois que le bouton est activé pour économiser les ressources
                                                    if (canSubmit && xapiPoller) {
                                                        clearInterval(xapiPoller);
                                                        xapiPoller = null;
                                                    }
                                                })
                                                .catch(error => debug ? console.error("xAPI summary error:", error) : false);
                                        };
                                        
                                        refreshXapiSubmitState();
                                        xapiPoller = setInterval(refreshXapiSubmitState, 3000);
                                    }
                                });
                            </script>

                            {{-- Pop-up SCORM : s'affiche quand la formation est validée (complétion reçue).
                                 Il contient le vrai bouton de soumission "Soumettre car j'ai fini". --}}
                            {{-- Pas de backdrop : l'apprenant voit son score derrière. Le pop-up est déplaçable. --}}
                            <div class="modal fade" id="scorm-submit-reminder-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-keyboard="false">
                                <div class="modal-dialog modal-dialog-centered" id="scorm-submit-reminder-dialog">
                                    <div class="modal-content shadow-lg">
                                        <div class="modal-header modal-colored-header bg-primary text-white" id="scorm-submit-reminder-handle" style="cursor:move;">
                                            <h4 class="modal-title text-white">
                                                <i class="ti ti-checklist fs-5"></i> {{ __('app.last_step_to_finish') }}
                                            </h4>
                                            <span class="text-white-50 small ms-2" title="{{ __('app.drag_to_move') }}"><i class="ti ti-arrows-move fs-5"></i></span>
                                            {{-- Bouton de fermeture : masque uniquement le pop-up, sans soumettre.
                                                 L'apprenant pourra soumettre plus tard via le bouton en bas de page. --}}
                                            <button type="button" class="btn-close btn-close-white ms-auto" id="scorm-popup-close-btn" aria-label="{{ __('app.close') }}" title="{{ __('app.close') }}"></button>
                                        </div>
                                        <div class="modal-body text-center fs-5">
                                            {{ __('app.scorm_submit_reminder') }}
                                        </div>
                                        <div class="modal-footer justify-content-center">
                                            {{-- Ce bouton déclenche la vraie soumission du formulaire de la tâche --}}
                                            <button type="button" class="btn btn-danger btn-lg w-100" id="scorm-popup-submit-btn">
                                                <i class="ti ti-checklist fs-4"></i>
                                                {{ __('app.submit_because_finished') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <script>
                                document.addEventListener("DOMContentLoaded", function () {
                                    var submitBtn = document.getElementById("submit_store");
                                    if (!submitBtn) return;

                                    var reminderShown = false;

                                    // Même critère que la validation SCORM : le bouton (caché) passe de
                                    // désactivé à activé lorsque la complétion est reçue par PAELO.
                                    function isValidated() {
                                        return !submitBtn.disabled;
                                    }

                                    // Fonction de soumission SCORM commune : réutilisée par le bouton
                                    // du pop-up ET le bouton en bas de page. Réactive puis clique le
                                    // bouton natif pour soumettre le formulaire de la tâche.
                                    function handleScormSubmit() {
                                        submitBtn.disabled = false;
                                        submitBtn.click();
                                    }

                                    // Quitte le mode plein écran si actif, puis exécute le callback une
                                    // fois la sortie effective (gestion de la promesse d'exitFullscreen).
                                    function exitFullscreenThen(callback) {
                                        var fsElement = document.fullscreenElement
                                            || document.webkitFullscreenElement
                                            || document.msFullscreenElement;
                                        if (!fsElement) {
                                            callback();
                                            return;
                                        }
                                        var exit = document.exitFullscreen
                                            || document.webkitExitFullscreen
                                            || document.msExitFullscreen;
                                        if (!exit) {
                                            callback();
                                            return;
                                        }
                                        try {
                                            var result = exit.call(document);
                                            if (result && typeof result.then === "function") {
                                                result.then(callback).catch(callback);
                                            } else {
                                                // Navigateurs sans promesse : attendre l'événement de sortie.
                                                var done = false;
                                                var finish = function () {
                                                    if (done) return;
                                                    done = true;
                                                    document.removeEventListener("fullscreenchange", finish);
                                                    callback();
                                                };
                                                document.addEventListener("fullscreenchange", finish);
                                                setTimeout(finish, 300);
                                            }
                                        } catch (e) {
                                            callback();
                                        }
                                    }

                                    function showPopupOnce() {
                                        if (reminderShown || !isValidated()) return;
                                        reminderShown = true;
                                        // Quitter le plein écran AVANT d'afficher le pop-up (non bloquant :
                                        // le pop-up reste optionnel, l'apprenant peut le fermer).
                                        exitFullscreenThen(openReminderModal);
                                    }

                                    function openReminderModal() {
                                        try {
                                            var modalEl = document.getElementById("scorm-submit-reminder-modal");
                                            if (modalEl && window.bootstrap && bootstrap.Modal) {
                                                // Déplacer le modal au niveau du <body> pour éviter que le
                                                // contexte d'empilement de la zone SCORM (.scorm-active-zone)
                                                // et l'overlay SCORM ne bloquent les clics.
                                                if (modalEl.parentElement !== document.body) {
                                                    document.body.appendChild(modalEl);
                                                }
                                                // Forcer un z-index au-dessus de l'overlay SCORM (1040/1050).
                                                modalEl.style.zIndex = '20000';
                                                var instance = bootstrap.Modal.getOrCreateInstance(modalEl);
                                                document.body.classList.add('scorm-popup-open');
                                                instance.show();
                                                // Remonter le backdrop au-dessus de l'overlay SCORM également.
                                                setTimeout(function () {
                                                    document.querySelectorAll('.modal-backdrop').forEach(function (bd) {
                                                        bd.style.zIndex = '19990';
                                                    });
                                                    enablePopupDrag();
                                                }, 10);
                                            }
                                        } catch (e) { /* no-op */ }
                                    }

                                    // Rend le pop-up déplaçable (souris + tactile) via son en-tête.
                                    function enablePopupDrag() {
                                        var dialog = document.getElementById("scorm-submit-reminder-dialog");
                                        var handle = document.getElementById("scorm-submit-reminder-handle");
                                        if (!dialog || !handle || dialog.dataset.dragReady === "1") return;
                                        dialog.dataset.dragReady = "1";

                                        // Permettre les clics "à travers" le modal quand on ne l'utilise pas :
                                        // le conteneur .modal laisse passer les événements, seul le dialog les capte.
                                        var modalContainer = document.getElementById("scorm-submit-reminder-modal");
                                        if (modalContainer) modalContainer.style.pointerEvents = "none";
                                        dialog.style.pointerEvents = "auto";
                                        dialog.style.margin = "0";
                                        dialog.style.position = "fixed";

                                        var isMobile = window.matchMedia("(max-width: 575.98px)").matches;

                                        // Position initiale : centrée, en veillant à rester entièrement visible
                                        var rect = dialog.getBoundingClientRect();
                                        if (isMobile) {
                                            // Sur mobile : collé en haut, largeur gérée par le CSS (pas de drag).
                                            dialog.style.left = "10px";
                                            dialog.style.top = "10px";
                                            return; // pas de drag sur mobile
                                        }
                                        var left = (window.innerWidth - rect.width) / 2;
                                        var top = (window.innerHeight - rect.height) / 2;
                                        // Clamp pour que le dialog (et son bouton) reste entièrement dans l'écran
                                        left = Math.min(Math.max(10, left), Math.max(10, window.innerWidth - rect.width - 10));
                                        top = Math.min(Math.max(10, top), Math.max(10, window.innerHeight - rect.height - 10));
                                        dialog.style.left = left + "px";
                                        dialog.style.top = top + "px";

                                        var dragging = false, offsetX = 0, offsetY = 0;
                                        function startDrag(clientX, clientY) {
                                            dragging = true;
                                            var r = dialog.getBoundingClientRect();
                                            offsetX = clientX - r.left;
                                            offsetY = clientY - r.top;
                                            document.body.style.userSelect = "none";
                                        }
                                        function moveDrag(clientX, clientY) {
                                            if (!dragging) return;
                                            var nx = clientX - offsetX;
                                            var ny = clientY - offsetY;
                                            var r = dialog.getBoundingClientRect();
                                            nx = Math.min(Math.max(0, nx), window.innerWidth - r.width);
                                            ny = Math.min(Math.max(0, ny), window.innerHeight - r.height);
                                            dialog.style.left = nx + "px";
                                            dialog.style.top = ny + "px";
                                        }
                                        function endDrag() { dragging = false; document.body.style.userSelect = ""; }

                                        handle.addEventListener("mousedown", function (e) { startDrag(e.clientX, e.clientY); e.preventDefault(); });
                                        document.addEventListener("mousemove", function (e) { moveDrag(e.clientX, e.clientY); });
                                        document.addEventListener("mouseup", endDrag);
                                        handle.addEventListener("touchstart", function (e) { var t = e.touches[0]; startDrag(t.clientX, t.clientY); }, { passive: true });
                                        document.addEventListener("touchmove", function (e) { if (dragging) { var t = e.touches[0]; moveDrag(t.clientX, t.clientY); e.preventDefault(); } }, { passive: false });
                                        document.addEventListener("touchend", endDrag);
                                    }

                                    // Le bouton du pop-up soumet réellement le formulaire (via le bouton caché).
                                    var popupBtn = document.getElementById("scorm-popup-submit-btn");
                                    if (popupBtn) {
                                        popupBtn.addEventListener("click", function () {
                                            popupBtn.disabled = true;
                                            popupBtn.style.pointerEvents = "none";
                                            handleScormSubmit();
                                        });
                                    }

                                    // Le "X" du pop-up : ferme uniquement la modale, sans soumettre.
                                    // L'apprenant pourra soumettre plus tard via le bouton en bas de page.
                                    var popupCloseBtn = document.getElementById("scorm-popup-close-btn");
                                    if (popupCloseBtn) {
                                        popupCloseBtn.addEventListener("click", function () {
                                            var modalEl = document.getElementById("scorm-submit-reminder-modal");
                                            if (modalEl && window.bootstrap && bootstrap.Modal) {
                                                var instance = bootstrap.Modal.getOrCreateInstance(modalEl);
                                                instance.hide();
                                            }
                                            document.body.classList.remove("scorm-popup-open");
                                        });
                                    }

                                    // Afficher le pop-up dès que la complétion est validée.
                                    var observer = new MutationObserver(function () {
                                        showPopupOnce();
                                    });
                                    observer.observe(submitBtn, {
                                        attributes: true,
                                        attributeFilter: ['disabled']
                                    });

                                    // Cas où la formation serait déjà validée au chargement.
                                    showPopupOnce();
                                });
                            </script>
                            @endif
                        </div>
                    </div>
                    @php $is_survey_task = ($track_record->user_training->training->category_id == 5); @endphp
                    @php
                        $previous_survey_answer = null;
                        if ($is_survey_task) {
                            if ($task->answer_type == 1) {
                                $raw = $track_record->answer;
                                if (is_numeric($raw) && $raw >= 1 && $raw <= 5) {
                                    $previous_survey_answer = (int) $raw;
                                } elseif (is_numeric($raw) && $raw > 5) {
                                    $previous_survey_answer = $raw;
                                } elseif ((int) $track_record->trainee >= 1 && $track_record->answer_points <= 1) {
                                    $previous_survey_answer = min(5, (int) $track_record->trainee);
                                } elseif ($track_record->answer_points > 1 && $track_record->answer_points <= 5) {
                                    $previous_survey_answer = (int) $track_record->answer_points;
                                }
                            } elseif ($task->answer_type == 2) {
                                $previous_survey_answer = $track_record->comments ?? '';
                            }
                        }
                    @endphp
                    @if ($task->answer_type && (count($task->answers_random) || $is_survey_task))
                    @if (in_array($task->answer_type, array(1, 2, 3, 6)))
                    <div class="mt-5 fs-5">
                        <b>{{ __('app.question') }} : </b>
                        <div class="exam">{{ $task->question ? : $track_record->task->title }}</div>
                    </div>
                    @endif
                    <div class="mt-5 fs-5">
                        @switch ($task->answer_type)
                        @case (1)
                        @if ($is_survey_task)
                        <b>{{ __('app.select') }} : </b>
                        <div class="exam">
                            @php $emojis = ['😟', '😕', '😐', '🙂', '😃']; @endphp
                            <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap py-3">
                            @if (count($task->answers_random))
                                @foreach ($task->answers_random as $i => $answer)
                                <label for="answer-{{ $answer->id }}" class="text-center" style="cursor:pointer;">
                                    <input class="form-check-input d-block mx-auto mb-1" type="radio" name="answer" id="answer-{{ $answer->id }}" value="{{ $answer->id }}" style="width:24px;height:24px;" {{ $previous_survey_answer == $answer->id ? 'checked' : '' }}>
                                    <span style="font-size:2rem;">{{ $emojis[$i] ?? '⭐' }}</span>
                                </label>
                                @endforeach
                            @else
                                @for ($star = 1; $star <= 5; $star++)
                                <label for="answer-star-{{ $star }}" class="text-center" style="cursor:pointer;">
                                    <input class="form-check-input d-block mx-auto mb-1" type="radio" name="answer" id="answer-star-{{ $star }}" value="{{ $star }}" style="width:24px;height:24px;" {{ $previous_survey_answer == $star ? 'checked' : '' }}>
                                    <span style="font-size:2rem;">{{ $emojis[$star - 1] }}</span>
                                </label>
                                @endfor
                            @endif
                            </div>
                        </div>
                        @elseif (count($task->answers_random))
                        <b>{{ __('app.select_the_correct_answer') }} : </b>
                        <div class="exam">
                            @foreach ($task->answers_random as $answer)
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="answer" id="answer-{{ $answer->id }}" value="{{ $answer->id }}">
                                <label class="form-check-label" for="answer-{{ $answer->id }}">
                                    {{ $answer->answer }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                        @endif
                        @break
                        @case (2)
                        @if ($is_survey_task)
                        <b>{{ __('app.free_text') }} : </b>
                        <div class="exam">
                            <textarea class="form-control" name="answer" id="answer-text" rows="5" placeholder="{{ __('app.comment') }}..." style="min-height:120px;">{{ $previous_survey_answer }}</textarea>
                        </div>
                        @elseif (count($task->answers_random))
                        <b>{{ __('app.select_the_correct_answers') }} : </b>
                        <div class="exam">
                            @foreach ($task->answers_random as $answer)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="answer[]" id="answer-{{ $answer->id }}" value="{{ $answer->id }}">
                                <label class="form-check-label" for="answer-{{ $answer->id }}">
                                    {{ $answer->answer }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                        @endif
                        @break
                        @case (3)
                        @if (count($task->answers_random))
                        <b>{{ __('app.reorder_the_following_list_to_reflect_the_correct_order') }} : </b>
                        <div class="exam">
                            <ul id="sortable-list">
                                @foreach ($task->answers_random as $answer)
                                <li class="ui-state-default exam-answer-sortable m-2 p-2">
                                    <input type="hidden" name="answer[]" value="{{ $answer->id }}" id="answer-{{ $answer->id }}" />
                                    <i class="ti ti-arrows-up-down fs-5"></i>
                                    {{ $answer->answer }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        @break
                        @case (4)
                        @php
                        $select_option = '';
                        foreach ($task->answers_random as $answer) {
                            $select_option .= '<option value="'.$answer->id.'">'.$answer->answer.'</option>';
                        }
                        $select = '<select id="answer" name="answer"><option value="0">'.__("app.select").'</option>'.$select_option.'</select>';
                        $question = str_replace('___', $select, $task->question);
                        @endphp
                        <b>{{ __('app.question') }} ({{ __('app.select_the_correct_answer_to_make_the_sentence_correct') }}) : </b>
                        <div class="exam">{!! $question !!}</div>
                        @break
                        @case (5)
                        @php
                        $input = '<input id="answer" name="answer" type="number" min="0" max="1000000">';
                        $question = str_replace('___', $input, $task->question);
                        @endphp
                        <b>{{ __('app.question') }} ({{ __('app.fill_the_correct_number_in_the_field') }}) : </b>
                        <div class="exam">{!! $question !!}</div>
                        @break
                        @case (6)
                        @php $seconds = (int) ($task->duration ?? 0) > 0 ? (int) $task->duration : 5; @endphp
                        <div class="text-center fs-7 down-timer">
                            <b>{{ __('app.time_left') }} <span id="seconds" class="text-danger" data-timer="{{ $seconds }}">{{ $seconds }}</span> {{ __('app.seconds') }}</b>
                        </div>
                        <div class="progress down-timer" style="height: 30px;">
                            <div class="progress-bar text-bg-danger" role="progressbar" style="width: 100%;" id="progress-bar"></div>
                        </div>
                        <div class="text-center mt-5" id="div-button-timer">
                            <a href="#" type="button" id="timed_btn" class="btn btn-lg btn-primary pull-left">
                                {{ __('app.show_image_answers_and_start_the_timer') }}
                            </a>
                        </div>
                        <div id="div-exam-timer" class="down-timer">
                            @if (count($task->answers_random))
                            <b>{{ __('app.select_the_correct_answer') }} : </b>
                            <div class="exam">
                                @foreach ($task->answers_random as $answer)
                                <div class="form-check" id="div-answer">
                                    <input class="form-check-input" type="radio" name="answer" id="answer-{{ $answer->id }}" value="{{ $answer->id }}">
                                    <label class="form-check-label" for="answer-{{ $answer->id }}">
                                        {{ $answer->answer }}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>
                        @break
                        @endswitch
                        @error('answer')<div class="alert alert-danger mt-3">{{ $message }}</div>@enderror
                    </div>
                    @endif
                    @if ($task->extra_link)
                    <div class="mt-5 fs-5">
                        <b>{{ __('app.additional_information') }} : </b>
                        <div class="">
                            <a href="{{ $task->extra_link }}" target="_blank">{{ $task->extra_link }}</a>
                        </div>
                    </div>
                    @endif
                    @if ($task->extra_link)
                    <div class="mt-5 fs-5">
                        <b>{{ __('app.documents') }} : </b>
                        <div class="{{ $setting->table_div_class }}">
                            <table class="{{ $setting->table_class }}">
                                <tbody class="{{ $setting->table_tbody_class }}">
                                    @foreach ($documents as $document_name => $document_path)
                                    @php $link_path = route('other.download', [$locale, $document_name]); @endphp
                                    <tr>
                                        <td>
                                            <a href="{{ $link_path }}"><h5>{{ $document_name }}</h5></a>
                                        </td>
                                        <td class="table-actions">
                                            <a href="{{ $link_path }}" class="text-primary edit"><i class="ti ti-download fs-5"></i></a>
                                            <a href="{{ str_replace('public/', '/storage/', $document_path) }}" target="_blank" class="text-primary edit"><i class="ti ti-eye fs-5"></i></a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            <div class="card mobile-sticky-submit">
                <div class="card-body">
                    <div class="row btn-row-mobile">
                        <div class="col-md-6 text-center">
                            @if ($track_record->id < 0)
                            <a href="{{ route('training.index', [$locale]) }}" class="btn btn-danger">
                                <i class="ti ti-player-stop fs-4"></i>
                                @if ($track_record->module->type == 'Exam')
                                {{ __('app.stop_exam') }}
                                @else
                                {{ __('app.stop_training') }}
                                @endif
                            </a>
                            @else
                            <button type="submit" class="btn btn-danger" id="stop_training">
                                <i class="ti ti-player-stop fs-4"></i>
                                @if ($track_record->module->type == 'Exam')
                                {{ __('app.stop_exam') }}
                                @else
                                {{ __('app.stop_training') }}
                                @endif
                            </button>
                            @endif
                        </div>
                        <div class="col-md-6 text-center">
                            @if (isset($next_track_record_id))
                                @if ($next_track_record_id)
                                <a href="{{ route('track-record.exam', ['locale' => $locale, 'track_record_id' => $next_track_record_id]) }}" class="btn btn-primary" id="submit_store_link">
                                    <i class="ti ti-checklist fs-4"></i>
                                    {{ __('app.submit') }}
                                </a>
                                @else
                                <a href="{{ route('training.index', [$locale]) }}" class="btn btn-primary" id="submit_store_link">
                                    <i class="ti ti-checklist fs-4"></i>
                                    {{ __('app.done') }}
                                </a>
                                @endif
                            @else
                            {{-- Pour SCORM : le bouton de soumission est affiché en bas de page
                                 (désactivé jusqu'à la validation de la formation). L'apprenant peut
                                 soumettre ici OU via le pop-up : les deux déclenchent la même action. --}}
                            <button type="submit" class="btn btn-primary" id="submit_store" {{ $task->data_type == 'scorm' ? 'disabled' : '' }}>
                                <i class="ti ti-checklist fs-4"></i>
                                {{ __('app.submit') }}
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
</div>

<!-- Modal dialog -->
<form action="" method="POST" enctype="multipart/form-data" class="needs-validation" id="form-modal-dialog-track-record" novalidate>
    <div id="modal-dialog-result-exam" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-result-exam-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                @csrf
                <input type="hidden" name="track_record_id" value="{{ $track_record->id }}" />
                <div class="modal-header modal-colored-header bg-info text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-result-exam-label">
                        {{ $track_record->user_training->training->name }}
                    </h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="id" value="0">
                    <div class="row m-3 fs-5">
                        <div class="col-md-10">
                            <b>{{ __('app.module') }} : </b> {{ $track_record->module->name }}
                        </div>
                    </div>
                    <div class="row m-3 fs-5">
                        <div class="col-md-12">
                            <b>{{ __('app.task') }} : </b> {{ $track_record->task->title }}
                        </div>
                    </div>
                    <br />
                    <div class="row m-9 fs-7">
                        <div class="col-md-12">
                            @if ($track_record->module->type != 'Exam')
                                @if (Session::get('answer') == 'OK')
                                    @if ($track_record->task->answer_type && count($track_record->task->answers_random))
                                    <div id="result-exam-ok" class="row">
                                        <div class="col-md-2">
                                            <i class="ti ti-circle-check text-success fs-10"></i>
                                        </div>
                                        <div class="col-md-10">
                                            <span class="mb-1 badge text-bg-success fs-7 p-2">
                                                @if (Session::get('answer_feedback'))
                                                {{ __(Session::get('answer_feedback')) }}
                                                @else
                                                {{ __('app.result_exam_ok') }}
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                    @endif
                                @endif
                                @if (Session::get('answer') == 'KO')
                                <div id="result-exam-ko" class="row">
                                    <div class="col-md-2">
                                        <i class="ti ti-exclamation-circle text-danger fs-10"></i>
                                    </div>
                                    <div class="col-md-10">
                                        <span class="mb-1 badge text-bg-danger fs-7 p-2">
                                            @if (Session::get('answer_feedback'))
                                            {{ __(Session::get('answer_feedback')) }}
                                            @else
                                            {{ __('app.result_exam_ko') }}
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    @if (Session::get('answer') == 'OK' || $track_record->module->type == 'Exam')
                    @if ($is_last)
                    <a href="{{ route('track-record.review', [$locale, $track_record->user_training->id, $track_record->module->id]) }}" class="btn btn-primary">
                        <i class="ti ti-circle-check fs-4"></i>
                        {{ __('app.done') }}
                    </a>
                    @else
                    <button type="submit" class="btn btn-primary" id="submit_next">
                        <i class="ti ti-player-track-next fs-4"></i>
                        {{ __('app.next') }}
                    </button>
                    @endif
                    @endif
                    @if (Session::get('answer') == 'KO' && $track_record->module->type != 'Exam')
                    <a href="{{ route('track-record.exam', [$locale, $track_record->id]) }}" class="btn btn-danger">
                        <i class="ti ti-refresh fs-4"></i>
                        {{ __('app.try_again') }}
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        $('#modal-dialog-result-exam').modal({
            backdrop: 'static',
            keyboard: false
        })

        var form_track_record = $("#form-track-record");
        var form_modal_dialog_track_record = $("#form-modal-dialog-track-record");
        $("button#stop_training").click(function() {
            form_track_record.attr("action", "{{ route('track-record.stop', [$locale]) }}");
        });
        $("button#submit_next").click(function() {
            form_modal_dialog_track_record.attr("action", "{{ route('track-record.next', [$locale]) }}");
        });
        $("button#submit_store").click(function() {
            form_track_record.attr("action", "{{ route('track-record.store', [$locale]) }}");
        });

        $("#sortable-list").sortable({
            items: "li",
            tolerance: "pointer",
            cursor: "move"
        });
        $("#sortable-list").disableSelection();

        (function() {
            var isTouchDevice = 'ontouchstart' in window || navigator.maxTouchPoints > 0;
            if (isTouchDevice) {
                var sortableEl = document.getElementById('sortable-list');
                if (!sortableEl) return;
                var dragEl = null;
                var startY = 0;

                sortableEl.addEventListener('touchstart', function(e) {
                    var li = e.target.closest('li');
                    if (!li || !sortableEl.contains(li)) return;
                    dragEl = li;
                    startY = e.touches[0].clientY;
                    dragEl.style.opacity = '0.7';
                    dragEl.style.background = '#e3f2fd';
                }, {passive: true});

                sortableEl.addEventListener('touchmove', function(e) {
                    if (!dragEl) return;
                    e.preventDefault();
                    var touchY = e.touches[0].clientY;
                    var items = Array.from(sortableEl.querySelectorAll('li'));
                    for (var i = 0; i < items.length; i++) {
                        var rect = items[i].getBoundingClientRect();
                        var midY = rect.top + rect.height / 2;
                        if (touchY < midY && items[i] !== dragEl) {
                            sortableEl.insertBefore(dragEl, items[i]);
                            break;
                        } else if (i === items.length - 1 && touchY > midY) {
                            sortableEl.appendChild(dragEl);
                        }
                    }
                }, {passive: false});

                sortableEl.addEventListener('touchend', function(e) {
                    if (!dragEl) return;
                    dragEl.style.opacity = '1';
                    dragEl.style.background = '';
                    dragEl = null;
                }, {passive: true});
            }
        })();
    });
</script>

@if ($task->answer_type == 6 && count($task->answers_random))
<script type="text/javascript">
    $("div#data-path-col").css("opacity", "0%");
    $("div#data-path-row").css("border", "solid 1px #aaa");

    $(function() {
        $(".down-timer").hide();
        $("a#timed_btn").click(function(e) {
            // Empêcher la navigation vers "#" qui ajoute une entrée d'historique
            // (ce qui déclenchait ensuite à tort la modale "Quitter le site").
            e.preventDefault();
            $(this).hide();
            $(".down-timer").show();
            $("div#data-path-col").css("opacity", "100%");
            $("div#data-path-row").css("border", "solid 0px");

            let progress;
            // Récupérer le délai configuré depuis l'attribut data-timer (durée de la tâche)
            let totalSeconds = parseInt($('#seconds').attr('data-timer')) || 5;
            let seconds = totalSeconds;
            setInterval(function() {
                seconds--;
                progress = Math.round(100 / totalSeconds * seconds);
                if (seconds < 0) {
                    // Rechargement AUTOMATIQUE (fin du compte à rebours) : on autorise
                    // la sortie pour NE PAS déclencher les avertissements de sortie
                    // (modale "Quitter le site" + pop-up natif "Recharger le site ?").
                    window.__paeloLeavingAllowed = true;
                    location.reload();
                } else {
                    $('#seconds').text(seconds);
                    $("div#progress-bar").width(progress + "%");
                }
            }, 1000);
        });
    });
</script>
@endif

@if (in_array(Session::get('answer'), array('OK', 'KO')))
<script type="text/javascript">
    $(function() {
        $("#modal-dialog-result-exam").modal("show");
    });
</script>
@endif

@if(in_array($task->data_type, ['scorm', 'xapi']))
<script>
    function openFullscreenContainer() {
        var container = document.getElementById("contentTable");
        if (container.requestFullscreen) {
            container.requestFullscreen();
        } else if (container.mozRequestFullScreen) {
            container.mozRequestFullScreen();
        } else if (container.webkitRequestFullscreen) {
            container.webkitRequestFullscreen();
        } else if (container.msRequestFullscreen) {
            container.msRequestFullscreen();
        }
    }

    $(function() {
        var fsSubmitBtn = document.getElementById('fs-submit-btn');
        var fsStopBtn = document.getElementById('fs-stop-btn');
        var floatingBtns = document.getElementById('fullscreen-floating-btns');
        var submitStore = document.getElementById('submit_store');
        var submitStoreLink = document.getElementById('submit_store_link');
        var stopTraining = document.getElementById('stop_training');
        var iframe = document.getElementById('extContent');
        var enlargeBtn = document.querySelector('[onclick="openFullscreenContainer();"]');

        document.addEventListener('fullscreenchange', function() {
            if (document.fullscreenElement === document.getElementById('contentTable')) {
                floatingBtns.style.display = 'flex';
                if (enlargeBtn) enlargeBtn.style.display = 'none';
                syncFloatingSubmit();
            } else {
                floatingBtns.style.display = 'none';
                if (enlargeBtn) enlargeBtn.style.display = '';
            }
        });

        function syncFloatingSubmit() {
            if (submitStore) {
                fsSubmitBtn.disabled = submitStore.disabled;
            } else if (submitStoreLink) {
                fsSubmitBtn.disabled = (submitStoreLink.style.pointerEvents === 'none');
            }
        }

        if (submitStore) {
            new MutationObserver(syncFloatingSubmit).observe(submitStore, { attributes: true, attributeFilter: ['disabled'] });
        }
        if (submitStoreLink) {
            new MutationObserver(syncFloatingSubmit).observe(submitStoreLink, { attributes: true, attributeFilter: ['style'] });
        }

        fsSubmitBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            if (submitStore && !submitStore.disabled) {
                submitStore.click();
            } else if (submitStoreLink && submitStoreLink.style.pointerEvents !== 'none') {
                submitStoreLink.click();
            }
        });

        fsStopBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            if (document.exitFullscreen) document.exitFullscreen();
            setTimeout(function() {
                if (stopTraining) {
                    stopTraining.click();
                } else {
                    // Sortie légitime (bouton Arrêter en plein écran) : pas d'avertissement.
                    window.__paeloLeavingAllowed = true;
                    window.location.href = "{{ route('training.index', [$locale]) }}";
                }
            }, 200);
        });

        var isDragging = false;
        var dragOffsetX = 0;
        var dragOffsetY = 0;

        floatingBtns.addEventListener('mousedown', function(e) {
            if (e.target.closest('.btn')) return;
            isDragging = true;
            dragOffsetX = e.clientX - floatingBtns.offsetLeft;
            dragOffsetY = e.clientY - floatingBtns.offsetTop;
            e.preventDefault();
        });

        document.addEventListener('mousemove', function(e) {
            if (!isDragging) return;
            floatingBtns.style.left = (e.clientX - dragOffsetX) + 'px';
            floatingBtns.style.top = (e.clientY - dragOffsetY) + 'px';
            floatingBtns.style.bottom = 'auto';
            floatingBtns.style.right = 'auto';
            floatingBtns.style.transform = 'none';
        });

        document.addEventListener('mouseup', function() {
            isDragging = false;
        });

        floatingBtns.addEventListener('touchstart', function(e) {
            if (e.target.closest('.btn')) return;
            isDragging = true;
            var touch = e.touches[0];
            dragOffsetX = touch.clientX - floatingBtns.offsetLeft;
            dragOffsetY = touch.clientY - floatingBtns.offsetTop;
        }, {passive: true});

        document.addEventListener('touchmove', function(e) {
            if (!isDragging) return;
            var touch = e.touches[0];
            floatingBtns.style.left = (touch.clientX - dragOffsetX) + 'px';
            floatingBtns.style.top = (touch.clientY - dragOffsetY) + 'px';
            floatingBtns.style.bottom = 'auto';
            floatingBtns.style.right = 'auto';
            floatingBtns.style.transform = 'none';
        }, {passive: true});

        document.addEventListener('touchend', function() {
            isDragging = false;
        });
    });
</script>
@endif

{{-- Avertissement de sortie : fermeture d'onglet / bouton Précédent du navigateur.
     Le compteur de temps s'arrête uniquement lors d'une soumission légitime
     (boutons du formulaire, dont le pop-up SCORM "Soumettre car j'ai fini"),
     qui désactive ce garde pour ne pas afficher l'avertissement. --}}
{{-- Modale personnalisée "Quitter le site Web ?" affichée sur le bouton Précédent du navigateur. --}}
<div class="modal fade" id="leave-exam-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">{{ __('app.leave_the_website') }}</h4>
            </div>
            <div class="modal-body fs-5 text-center">
                {{ __('app.training_progress_not_saved_warning') }}
            </div>
            <div class="modal-footer justify-content-end gap-2">
                <button type="button" class="btn btn-success" id="leave-exam-confirm">
                    <i class="ti ti-logout fs-4"></i> {{ __('app.leave') }}
                </button>
                <button type="button" class="btn btn-light" id="leave-exam-cancel" data-bs-dismiss="modal">
                    <i class="ti ti-circle-x fs-4"></i> {{ __('app.cancel') }}
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    #leave-exam-modal{z-index:20001 !important;}
    #leave-exam-confirm{min-width:120px;}
</style>

<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        var leavingAllowed = false;

        // Flag global partagé : certains scripts (ex. compte à rebours de tâche
        // chronométrée) déclenchent un rechargement AUTOMATIQUE via location.reload().
        // Ce n'est PAS l'utilisateur qui tente de quitter -> on ne doit afficher
        // ni la modale "Quitter le site", ni le pop-up natif "Recharger le site ?".
        // Le timer positionne window.__paeloLeavingAllowed = true juste avant le reload.
        if (typeof window.__paeloLeavingAllowed === 'undefined') {
            window.__paeloLeavingAllowed = false;
        }
        function isLeavingAllowed() {
            return leavingAllowed || window.__paeloLeavingAllowed === true;
        }

        // ------------------------------------------------------------------
        // ENREGISTREMENT DU TEMPS À LA SORTIE (bouton Précédent / fermeture
        // d'onglet). On envoie un beacon fiable au serveur pour sauvegarder la
        // durée passée, même pendant le déchargement de la page. Le serveur ne
        // touche qu'à la durée (pas à la réponse/avancement).
        // ------------------------------------------------------------------
        var __recordTimeUrl = "{{ route('track-record.record-time', [$locale]) }}";
        var __trackRecordId = "{{ $track_record->id }}";
        var __csrfToken = "{{ csrf_token() }}";
        var __timeRecorded = false;

        function recordTimeOnLeave() {
            // Une seule fois, et seulement pour une vraie tâche (id > 0).
            if (__timeRecorded) return;
            if (!__trackRecordId || parseInt(__trackRecordId, 10) < 0) return;
            __timeRecorded = true;
            try {
                var fd = new FormData();
                fd.append('track_record_id', __trackRecordId);
                fd.append('_token', __csrfToken);
                if (navigator.sendBeacon) {
                    navigator.sendBeacon(__recordTimeUrl, fd);
                } else {
                    // Repli synchrone si sendBeacon indisponible.
                    var xhr = new XMLHttpRequest();
                    xhr.open('POST', __recordTimeUrl, false);
                    xhr.setRequestHeader('X-CSRF-TOKEN', __csrfToken);
                    xhr.send(fd);
                }
            } catch (e) { /* no-op */ }
        }

        // Toute soumission du formulaire de la tâche = sortie légitime (le temps est
        // enregistré côté serveur). On ne bloque donc pas la navigation.
        var taskForm = document.getElementById('form-track-record');
        if (taskForm) taskForm.addEventListener('submit', function () { leavingAllowed = true; });
        var modalForm = document.getElementById('form-modal-dialog-track-record');
        if (modalForm) modalForm.addEventListener('submit', function () { leavingAllowed = true; });

        // Les boutons de soumission/arrêt connus (dont le pop-up SCORM et les boutons
        // flottants plein écran) autorisent la sortie.
        ['submit_store', 'submit_next', 'stop_training', 'scorm-popup-submit-btn', 'fs-submit-btn', 'fs-stop-btn'].forEach(function (id) {
            var btn = document.getElementById(id);
            if (btn) btn.addEventListener('click', function () { leavingAllowed = true; });
        });

        // Lien "Revenir / Retour" éventuel dans la page = sortie légitime aussi
        document.querySelectorAll('a[href]:not([href^="#"]):not([target="_blank"])').forEach(function (a) {
            a.addEventListener('click', function () { leavingAllowed = true; });
        });

        // -----------------------------------------------------------------
        // BOUTON PRÉCÉDENT du navigateur -> modale personnalisée Blade.
        // On empile 2 états factices : à chaque "popstate" (retour), on ré-empile
        // pour rester sur la page et on affiche la modale. "Quitter" sort réellement.
        // -----------------------------------------------------------------
        var modalEl = document.getElementById('leave-exam-modal');
        // Déplacer la modale au niveau du body pour éviter les conflits de z-index (SCORM).
        if (modalEl && modalEl.parentElement !== document.body) {
            document.body.appendChild(modalEl);
        }

        function openLeaveModal() {
            if (window.jQuery && jQuery.fn && jQuery.fn.modal) {
                jQuery('#leave-exam-modal').modal('show');
            } else if (window.bootstrap && bootstrap.Modal && modalEl) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        }
        function closeLeaveModal() {
            if (window.jQuery && jQuery.fn && jQuery.fn.modal) {
                jQuery('#leave-exam-modal').modal('hide');
            } else if (window.bootstrap && bootstrap.Modal && modalEl) {
                var inst = bootstrap.Modal.getInstance(modalEl);
                if (inst) inst.hide();
            }
        }

        // Empiler un état factice pour capturer le retour arrière.
        history.pushState({ paeloExam: true }, document.title, window.location.href);

        // Fenêtre de grâce après chargement : certains navigateurs émettent un
        // "popstate" parasite juste après le chargement/rechargement de la page
        // (restauration d'historique). On ignore donc les popstate trop précoces
        // pour ne pas afficher la modale "Quitter le site" sans action utilisateur.
        var pageReadyAt = Date.now();

        window.addEventListener('popstate', function () {
            if (isLeavingAllowed()) return; // sortie confirmée/légitime : on laisse partir
            if (Date.now() - pageReadyAt < 600) {
                // popstate parasite (rechargement auto du timer, restauration historique).
                // On ré-empile sans afficher la modale.
                history.pushState({ paeloExam: true }, document.title, window.location.href);
                return;
            }
            // Ré-empiler pour rester sur la page, puis afficher la modale.
            history.pushState({ paeloExam: true }, document.title, window.location.href);
            openLeaveModal();
        });

        // "Quitter" : autoriser la sortie et revenir réellement à la page précédente.
        var confirmBtn = document.getElementById('leave-exam-confirm');
        if (confirmBtn) {
            confirmBtn.addEventListener('click', function () {
                // Sortie volontaire via "Quitter" : on enregistre d'abord le temps passé.
                recordTimeOnLeave();
                leavingAllowed = true;
                closeLeaveModal();
                // -1 pour défaire l'état factice courant, puis le navigateur
                // poursuit naturellement vers la page précédente réelle.
                history.go(-1);
                setTimeout(function () {
                    if (!leavingAllowed) return;
                    // Filet de sécurité : si on est toujours là, forcer le retour.
                    history.go(-1);
                }, 50);
            });
        }

        // -----------------------------------------------------------------
        // FERMETURE RÉELLE DE L'ONGLET / RECHARGEMENT -> pop-up NATIF du navigateur.
        // C'est le seul mécanisme possible dans ce cas (le texte et l'apparence sont
        // imposés par le navigateur et ne sont pas personnalisables).
        // -----------------------------------------------------------------
        window.addEventListener('beforeunload', function (e) {
            // On n'enregistre le temps via beacon QUE si la sortie n'est PAS une
            // soumission légitime (sinon store/stop le fait déjà -> double comptage).
            if (!isLeavingAllowed()) {
                recordTimeOnLeave();
                e.preventDefault();
                e.returnValue = '{{ __('app.training_progress_not_saved_warning') }}';
                return e.returnValue;
            }
            return undefined; // sortie légitime : pas d'avertissement, pas de beacon
        });

        // pagehide : plus fiable que beforeunload pour sendBeacon (mobile/onglet fermé).
        // Même règle : pas de beacon si une soumission légitime est en cours.
        window.addEventListener('pagehide', function () {
            if (!isLeavingAllowed()) {
                recordTimeOnLeave();
            }
        });
    });
</script>

@endsection