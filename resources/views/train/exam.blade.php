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
                            <div class="text-center">
                                <video id="task-video"
                                    src="{{ $data_path }}"
                                    title="{{ $data_path_name }}"
                                    autoplay controls disablePictureInPicture
                                    oncontextmenu="return false;"
                                    controlslist="nodownload {{ (isset($company) && $company->task_video_restrict_fstforward) || ($track_record->user_training->training->task_video_restrict_fstforward ?? false) ? 'noplaybackrate' : '' }}"
                                    style="width:75%;height:auto;margin:auto;display:block;">
                                    {{ __('message.your_browser_does_not_support_the_video_tag') }}
                                </video>
                                <script>
                                    document.addEventListener("DOMContentLoaded", function() {
                                        const task_video = document.getElementById("task-video");
                                        const submit_store = document.getElementById("submit_store");
                                        const submit_store_link = document.getElementById("submit_store_link");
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
                                        <?php if ((isset($company) && $company->task_video_restrict_fstforward) || ($track_record->user_training->training->task_video_restrict_fstforward ?? false)) { ?>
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
                            <div class="url-iframe-container">
                                @if (strpos($data_path, 'iframe') !== false)
                                {!! $data_path !!}
                                @else
                                <div class="text-start mb-3">
                                    <label>{{ __('app.provided_url') }}</label>
                                </div>
                                {{-- Barre de contrôle responsive --}}
                                <div class="iframe-toolbar d-flex align-items-center gap-2 mb-2 flex-wrap">
                                    <div class="btn-group btn-group-sm" role="group" aria-label="Responsive sizes">
                                        <button type="button" class="btn btn-outline-secondary iframe-size-btn active" data-width="100%" data-height="700px" title="Desktop">
                                            <i class="ti ti-device-desktop fs-5"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary iframe-size-btn" data-width="768px" data-height="600px" title="Tablet">
                                            <i class="ti ti-device-tablet fs-5"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary iframe-size-btn" data-width="375px" data-height="667px" title="Mobile">
                                            <i class="ti ti-device-mobile fs-5"></i>
                                        </button>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 ms-auto">
                                        <label class="mb-0 small text-muted">{{ __('app.width') }}:</label>
                                        <input type="number" class="form-control form-control-sm" id="iframe-custom-width" value="100" min="300" max="2000" style="width: 75px;">
                                        <select class="form-select form-select-sm" id="iframe-width-unit" style="width: 60px;">
                                            <option value="%">%</option>
                                            <option value="px">px</option>
                                        </select>
                                        <label class="mb-0 small text-muted ms-2">{{ __('app.height') }}:</label>
                                        <input type="number" class="form-control form-control-sm" id="iframe-custom-height" value="700" min="200" max="2000" style="width: 75px;">
                                        <span class="small text-muted">px</span>
                                        <button type="button" class="btn btn-sm btn-primary" id="iframe-apply-size">
                                            <i class="ti ti-check"></i>
                                        </button>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-success" id="iframe-fullscreen-btn" title="{{ __('app.fullscreen') }}">
                                        <i class="ti ti-arrows-maximize fs-5"></i>
                                    </button>
                                </div>
                                {{-- Conteneur iframe redimensionnable --}}
                                <div class="iframe-resizable-wrapper" id="iframe-resizable-wrapper" style="width: 100%; height: 700px; margin: 0 auto; border: 1px solid #dee2e6; border-radius: 8px; overflow: hidden; resize: both; position: relative; transition: width 0.3s ease, height 0.3s ease;">
                                    <iframe id="url-task-iframe"
                                        src="{{ $data_path }}" title="{{ $task->name }}"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen
                                        style="width: 100%; height: 100%; border: none;">
                                    </iframe>
                                </div>
                                <div class="text-center mt-1">
                                    <small class="text-muted" id="iframe-size-indicator">100% × 700px</small>
                                </div>
                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        const wrapper = document.getElementById('iframe-resizable-wrapper');
                                        const indicator = document.getElementById('iframe-size-indicator');
                                        const widthInput = document.getElementById('iframe-custom-width');
                                        const widthUnit = document.getElementById('iframe-width-unit');
                                        const heightInput = document.getElementById('iframe-custom-height');

                                        // Boutons preset
                                        document.querySelectorAll('.iframe-size-btn').forEach(btn => {
                                            btn.addEventListener('click', function() {
                                                document.querySelectorAll('.iframe-size-btn').forEach(b => b.classList.remove('active'));
                                                this.classList.add('active');
                                                wrapper.style.width = this.dataset.width;
                                                wrapper.style.height = this.dataset.height;
                                                updateIndicator();
                                                updateInputs();
                                            });
                                        });

                                        // Bouton appliquer taille custom
                                        document.getElementById('iframe-apply-size').addEventListener('click', function() {
                                            const w = widthInput.value + widthUnit.value;
                                            const h = heightInput.value + 'px';
                                            wrapper.style.width = w;
                                            wrapper.style.height = h;
                                            document.querySelectorAll('.iframe-size-btn').forEach(b => b.classList.remove('active'));
                                            updateIndicator();
                                        });

                                        // Plein écran
                                        document.getElementById('iframe-fullscreen-btn').addEventListener('click', function() {
                                            const iframe = document.getElementById('url-task-iframe');
                                            if (iframe.requestFullscreen) {
                                                iframe.requestFullscreen();
                                            } else if (iframe.webkitRequestFullscreen) {
                                                iframe.webkitRequestFullscreen();
                                            }
                                        });

                                        // Observer le redimensionnement manuel (resize: both)
                                        const resizeObserver = new ResizeObserver(() => {
                                            updateIndicator();
                                        });
                                        resizeObserver.observe(wrapper);

                                        function updateIndicator() {
                                            const rect = wrapper.getBoundingClientRect();
                                            indicator.textContent = Math.round(rect.width) + 'px × ' + Math.round(rect.height) + 'px';
                                        }

                                        function updateInputs() {
                                            const w = wrapper.style.width;
                                            if (w.includes('%')) {
                                                widthInput.value = parseInt(w);
                                                widthUnit.value = '%';
                                            } else {
                                                widthInput.value = parseInt(w);
                                                widthUnit.value = 'px';
                                            }
                                            heightInput.value = parseInt(wrapper.style.height);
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
                                <div class="mb-1">
                                    <button type="button" class="btn btn-success btn-lg mb-4" onclick="openFullscreenContainer();">
                                        {{ __('app.click_here_to_enlarge') }}
                                        &nbsp;
                                        <i class="ti ti-arrows-maximize"></i>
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
                                <iframe id="extContent"
                                    width="1024"
                                    height="576"
                                    src="{{ $data_path }}{{ $launch }}{{ $launchQuery }}"
                                    frameborder="0"
                                    allowfullscreen=""
                                    allow-same-origin="">
                                </iframe>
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
                                        var w = document.getElementById("contentTable").offsetWidth;
                                        cont.style.width = 853 * w / 853;
                                        cont.style.height = 480 * w / 853;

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
                                                    const isCompleted = Boolean(summary.completed || (summary.passed && (summary.score_scaled >= 1.0 || summary.score_raw >= 100)));
                                                    if (submitButton) submitButton.disabled = !isCompleted;
                                                    if (submitLink) {
                                                        if (isCompleted) {
                                                            submitLink.style.pointerEvents = '';
                                                            submitLink.style.opacity = '';
                                                            submitLink.removeAttribute('aria-disabled');
                                                        } else {
                                                            submitLink.style.pointerEvents = 'none';
                                                            submitLink.style.opacity = '0.5';
                                                            submitLink.setAttribute('aria-disabled', 'true');
                                                        }
                                                    }
                                                    if (isCompleted && xapiPoller) {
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
                            @endif
                        </div>
                    </div>
                    @php $is_survey_task = ($track_record->user_training->training->category_id == 5); @endphp
                    @php
                        // Récupérer la réponse précédente du sondage pour pré-sélection
                        $previous_survey_answer = null;
                        if ($is_survey_task) {
                            if ($task->answer_type == 1) {
                                // Grade : vérifier answer, puis trainee (données migrées)
                                $raw = $track_record->answer;
                                if (is_numeric($raw) && $raw >= 1 && $raw <= 5) {
                                    $previous_survey_answer = (int) $raw;
                                } elseif (is_numeric($raw) && $raw > 5) {
                                    // answer est un ID de réponse
                                    $previous_survey_answer = $raw;
                                } elseif ((int) $track_record->trainee >= 1 && $track_record->answer_points <= 1) {
                                    // Données migrées : le rating est dans trainee
                                    $previous_survey_answer = min(5, (int) $track_record->trainee);
                                } elseif ($track_record->answer_points > 1 && $track_record->answer_points <= 5) {
                                    $previous_survey_answer = (int) $track_record->answer_points;
                                }
                            } elseif ($task->answer_type == 2) {
                                // Texte : récupérer le commentaire existant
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
                        {{-- Sondage personnel : affichage étoiles/émojis horizontal --}}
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
                        {{-- Formations normales : QCM classique --}}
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
                        {{-- Sondage : champ texte libre --}}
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
                        @php $seconds = 5; @endphp
                        <div class="text-center fs-7 down-timer">
                            <b>{{ __('app.time_left') }} <span id="seconds" class="text-danger">{{ $seconds }}</span> {{ __('app.seconds') }}</b>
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
                    {{-- Ajout de la classe btn-row-mobile pour inverser l'ordre sur mobile --}}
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
            handle: ".exam-answer-sortable",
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
        $("a#timed_btn").click(function() {
            $(this).hide();
            $(".down-timer").show();
            $("div#data-path-col").css("opacity", "100%");
            $("div#data-path-row").css("border", "solid 0px");

            let pregress;
            let seconds = 5;
            setInterval(function() {
                seconds--;
                progress = Math.round(100 / 5 * seconds);
                if (seconds < 0) {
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
                if (iframe) {
                    iframe.style.width = '100%';
                    iframe.style.height = 'calc(100vh - 80px)';
                }
                syncFloatingSubmit();
            } else {
                floatingBtns.style.display = 'none';
                if (enlargeBtn) enlargeBtn.style.display = '';
                if (iframe) {
                    iframe.style.width = '1024px';
                    iframe.style.height = '576px';
                }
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
                    window.location.href = "{{ route('training.index', [$locale]) }}";
                }
            }, 200);
        });

        // Drag & Drop pour les boutons flottants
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

        // Support tactile pour le drag sur mobile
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

@endsection