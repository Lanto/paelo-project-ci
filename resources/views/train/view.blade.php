@extends('layouts.app-bo')
@section('title', $user_training->training->name)
@section('content')

@include('train.partials.paelo-style')
<style>
    .blink { animation: blinker 1s linear infinite; }
    @keyframes blinker { 50% { opacity: 0; } }
</style>

@php
    // Détermination de l'état global de la formation pour le bouton principal
    $tv_has_records = count($user_training->track_records) > 0;

    // La formation est "commencée" dès qu'AU MOINS une tâche a une progression
    // réelle : réponse enregistrée (answer_points != -1), durée passée (duration),
    // ou action de lecture (trainee) pour les procédures. $track_record_id_here
    // existe toujours (= 1re tâche non répondue), il ne suffit donc PAS à dire
    // que la formation a commencé.
    $tv_started = false;
    foreach ($user_training->track_records as $tv_tr) {
        if ($tv_tr->answer_points != -1 || $tv_tr->duration || $tv_tr->trainee) {
            $tv_started = true;
            break;
        }
    }

    if ($completed_training) {
        $tv_state = 'complete';
        $tv_primary_label = __('app.completed');
    } elseif ($tv_has_records && $track_record_id_here && $tv_started) {
        $tv_state = 'in-progress';
        $tv_primary_label = __('app.continue_the_training');
    } else {
        $tv_state = 'not-started';
        $tv_primary_label = __('app.start_the_training');
    }

    // ------------------------------------------------------------------
    // VERROUILLAGE DU BOUTON PRINCIPAL (cohérent avec view-list-one) :
    // le grand bouton ne doit pas contourner les restrictions des options.
    //   - "Désactiver la formation après son achèvement" (disable) :
    //     si TOUTE la formation est achevée -> bouton verrouillé.
    //   - "Bloquer l'examen après 1er essai" (exam_locked) :
    //     si l'examen a été entièrement tenté -> plus rien à reprendre côté
    //     examen -> bouton verrouillé.
    // ------------------------------------------------------------------
    $tv_training = $user_training->training;
    $tv_all_completed = count($status_modules ?? []) > 0;
    foreach (($status_modules ?? []) as $tv_stm) {
        if (empty($tv_stm['completed'])) { $tv_all_completed = false; break; }
    }
    $tv_disable_lock = $tv_training && $tv_training->disable && $tv_all_completed;
    $tv_exam_lock = $tv_training && $tv_training->exam_locked
        && isset($exam_attempt) && $exam_attempt
        && isset($theory_completed) && $theory_completed;
    $tv_locked = $tv_disable_lock || $tv_exam_lock;

    // Libellé adapté quand le bouton est verrouillé par une option (sauf si la
    // formation est déjà marquée "terminée", qui garde son propre libellé).
    if ($tv_locked && !$completed_training) {
        $tv_primary_label = $tv_disable_lock
            ? __('app.disable_training_after_completion')
            : __('app.exam_locked_after_the_first_attempt');
    }

    // Lien de l'action principale : reprendre à la tâche courante (si disponible
    // ET si aucune option ne verrouille l'accès). Sinon, pas de lien cliquable.
    $tv_primary_url = ($track_record_id_here && !$tv_locked)
        ? route('track-record.exam', [$locale, $track_record_id_here])
        : null;
    $tv_docs_count = count($documents_training) + count($documents_user_training);
@endphp

<div class="main-content container-fluid paelo-tv">
    <section class="section">

    @if ($user_training->training->category->id == 2)
        {{-- ===================== MISE EN PAGE PROCÉDURE (maquette PAELO-procedure-*) ===================== --}}
        <div class="tv-intro">
            <div>
                <p class="tv-eyebrow">{{ __('app.reading_a_procedure') }}</p>
                <h1>{{ $user_training->training->name }}</h1>
                <div class="tv-subtitle"><b>{{ __('app.trainee') }} :</b> {{ $user->fname }} {{ $user->lname }}</div>
            </div>
            <a href="{{ route('train-user.index', [$locale, $user_training->training->category->id]) }}" class="tv-back btn-allow-leave">
                <i class="ti ti-arrow-back-up"></i> {{ __('app.back_to_my_trainings') }}
            </a>
        </div>

        {{-- Carte procédure (version actuelle + historique) --}}
        @include('train.view-list-two')

        {{-- Strip ressources : Documents | Ajouter | Temps pris --}}
        <div class="tv-resource-strip">
            <a href="#tv-documents" class="tv-resource-btn" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="tv-documents">
                <span class="tv-tool-icon"><i class="ti ti-download"></i>@if ($tv_docs_count)<span class="tv-badge">{{ $tv_docs_count }}</span>@endif</span>
                <span class="tv-tool-copy"><strong>{{ __('app.training_documents') }}</strong><small>{{ __('app.download') }}</small></span>
            </a>
            <a href="#tv-upload" class="tv-resource-btn upload" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="tv-upload">
                <span class="tv-tool-icon"><i class="ti ti-plus"></i></span>
                <span class="tv-tool-copy"><strong>{{ __('app.uploaded_documents') }}</strong><small>{{ __('app.select_files') }}</small></span>
            </a>
            <div class="tv-quick-times" aria-label="{{ __('app.time_taken') }}">
                <div class="tv-quick-time taken">
                    <span>{{ __('app.time_taken') }}</span>
                    <strong>{{ $user_training->track_record_duration }}</strong>
                </div>
            </div>
        </div>

        {{-- Documents (repliables) --}}
        <div class="collapse mb-3" id="tv-documents">
            <div class="card"><div class="card-body">
                <h4 class="card-title mb-3">{{ __('app.training_documents') }} ({{ count($documents_training) }})</h4>
                <div class="table-responsive {{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }} paelo-doc-table">
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @foreach ($documents_training as $document_name => $document_path)
                            @php $link_path = route('other.download', [$locale, $document_name]); @endphp
                            <tr>
                                <td class="text-break"><a href="{{ $link_path }}" class="text-break text-decoration-none"><h5 class="text-break">{{ $document_name }}</h5></a></td>
                                <td class="table-actions text-end"><a href="{{ $link_path }}" class="paelo-doc-dl" data-bs-toggle-tooltip="{{ __('app.download') }}"><i class="ti ti-download fs-5"></i></a></td>
                            </tr>
                            @endforeach
                            @if (!count($documents_training))<tr><td class="text-center text-muted py-4">{{ __('app.no_results_found') }}</td></tr>@endif
                        </tbody>
                    </table>
                </div>
            </div></div>
        </div>
        <div class="collapse mb-3" id="tv-upload">
            <div class="card"><div class="card-body">
                <h4 class="card-title mb-3">{{ __('app.uploaded_documents') }} ({{ count($documents_user_training) }})</h4>
                <div class="table-responsive {{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }} paelo-doc-table">
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @foreach ($documents_user_training as $document_name => $document_path)
                            @php $link_path = route('other.download', [$locale, $document_name]); @endphp
                            <tr>
                                <td class="text-break"><a href="{{ $link_path }}" class="text-break text-decoration-none"><h5 class="text-break">{{ $document_name }}</h5></a></td>
                                <td class="table-actions text-end"><a href="{{ $link_path }}" class="paelo-doc-dl" data-bs-toggle-tooltip="{{ __('app.download') }}"><i class="ti ti-download fs-5"></i></a></td>
                            </tr>
                            @endforeach
                            @if (!count($documents_user_training))<tr><td class="text-center text-muted py-4">{{ __('app.no_results_found') }}</td></tr>@endif
                        </tbody>
                    </table>
                </div>
                <form action="{{ route('track-record.store.documents', $locale) }}" method="POST" enctype="multipart/form-data" class="needs-validation paelo-upload" novalidate>
                    @csrf
                    <input type="hidden" name="user_training_id" value="{{ $user_training->id }}" />
                    <span class="paelo-upload-hint"><i class="ti ti-cloud-upload"></i> {{ __('app.select_files') }}</span>
                    <input class="form-control w-100" id="documents" name="documents[]" type="file" placeholder="{{ __('app.select_files') }}" multiple onchange="this.form.submit()" />
                </form>
            </div></div>
        </div>

    @else
        {{-- ===================== MISE EN PAGE STANDARD (LMS / autres) ===================== --}}
        {{-- Intro : titre + bouton Retour --}}
        <div class="tv-intro">
            <div>
                <h1>{{ $user_training->training->name }}</h1>
                <div class="tv-subtitle"><b>{{ __('app.trainee') }} :</b> {{ $user->fname }} {{ $user->lname }}</div>
            </div>
            <a href="{{ route('train-user.index', [$locale, $user_training->training->category->id]) }}" class="tv-back btn-allow-leave">
                <i class="ti ti-arrow-back-up"></i> {{ __('app.back_to_my_trainings') }}
            </a>
        </div>

        {{-- Carte d'action : bouton principal + actions de complétion --}}
        <div class="tv-action-card">
            @if ($tv_state === 'complete')
                <span class="tv-primary-action complete"><i class="ti ti-checks"></i> {{ $tv_primary_label }}</span>
            @elseif ($tv_primary_url)
                <a href="{{ $tv_primary_url }}" class="tv-primary-action {{ $tv_state }}">{{ $tv_primary_label }} <span>→</span></a>
            @else
                {{-- Bouton verrouillé (option disable / exam_locked) : non cliquable. --}}
                <span class="tv-primary-action {{ $tv_state }} {{ $tv_locked ? 'locked' : '' }}"
                    @if ($tv_locked) style="opacity:.55;cursor:not-allowed;" title="{{ $tv_disable_lock ? __('app.disable_training_after_completion') : __('app.exam_locked_after_the_first_attempt') }}" @endif>
                    {{ $tv_primary_label }}
                </span>
            @endif

            @if ($completed_training)
            {{-- Bandeau d'achèvement : statut terminé (vert), 100% et date d'attestation. --}}
            @php
                $tv_completion_date = '';
                if ($user_training->attestation && $user_training->attest_date) {
                    $tv_completion_date = date('Y-m-d', strtotime((string) $user_training->attest_date));
                } elseif ($user_training->certification && $user_training->cert_date) {
                    $tv_completion_date = date('Y-m-d', strtotime((string) $user_training->cert_date));
                }
            @endphp
            <div class="tv-completion">
                <div class="tv-completion-summary" style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-bottom:12px;">
                    <span class="tv-status done" style="background:#16a34a;color:#fff;padding:4px 12px;border-radius:999px;font-weight:700;">
                        <i class="ti ti-checks"></i> {{ __('app.completed') }}
                    </span>
                    <span style="font-weight:700;color:#16a34a;">100%</span>
                    @if ($tv_completion_date)
                    <span style="color:var(--tv-text,#333);"><i class="ti ti-calendar-check"></i> {{ __('app.attestation_date') }} : {{ $tv_completion_date }}</span>
                    @endif
                </div>
                <div class="tv-completion-grid">
                    @if ($user_training->training->signature_required)
                    <a href="javascript:void(0)" class="tv-completion-btn signature" onclick="open_signature();"><i class="ti ti-writing-sign"></i> {{ __('app.signature') }}</a>
                    @endif
                    @if ($user_training->training->prefix == 'APSM-FI-25')
                    <a href="{{ route('user-training.view-attestation-apsm', [$locale, $user_training->id]) }}" target="_blank" class="tv-completion-btn certificate"><i class="ti ti-certificate"></i> {{ __('app.attestation') }}</a>
                    @else
                    <a href="{{ route('user-training.view-attestation', [$locale, $user_training->id]) }}" target="_blank" class="tv-completion-btn certificate"><i class="ti ti-certificate"></i> {{ __('app.attestation') }}</a>
                    @endif
                </div>
            </div>
            @endif
        </div>

        {{-- Strip de ressources : Documents | Ajouter | Temps --}}
        <div class="tv-resource-strip">
            <a href="#tv-documents" class="tv-resource-btn" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="tv-documents">
                <span class="tv-tool-icon"><i class="ti ti-download"></i>@if ($tv_docs_count)<span class="tv-badge">{{ $tv_docs_count }}</span>@endif</span>
                <span class="tv-tool-copy"><strong>{{ __('app.training_documents') }}</strong><small>{{ __('app.download') }}</small></span>
            </a>
            <a href="#tv-upload" class="tv-resource-btn upload" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="tv-upload">
                <span class="tv-tool-icon"><i class="ti ti-plus"></i></span>
                <span class="tv-tool-copy"><strong>{{ __('app.uploaded_documents') }}</strong><small>{{ __('app.select_files') }}</small></span>
            </a>
            <div class="tv-quick-times" aria-label="{{ __('app.time_taken') }}">
                <div class="tv-quick-time">
                    <span>{{ __('app.estimated_time') }}</span>
                    <strong>{{ $user_training->estimated_time }}</strong>
                </div>
                <div class="tv-quick-time taken">
                    <span>{{ __('app.time_taken') }}</span>
                    <strong>{{ $user_training->track_record_duration }}</strong>
                </div>
            </div>
        </div>

        {{-- Documents (repliables) --}}
        <div class="collapse mb-3" id="tv-documents">
            <div class="card"><div class="card-body">
                <h4 class="card-title mb-3">{{ __('app.training_documents') }} ({{ count($documents_training) }})</h4>
                <div class="table-responsive {{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }} paelo-doc-table">
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @foreach ($documents_training as $document_name => $document_path)
                            @php $link_path = route('other.download', [$locale, $document_name]); @endphp
                            <tr>
                                <td class="text-break"><a href="{{ $link_path }}" class="text-break text-decoration-none"><h5 class="text-break">{{ $document_name }}</h5></a></td>
                                <td class="table-actions text-end"><a href="{{ $link_path }}" class="paelo-doc-dl" data-bs-toggle-tooltip="{{ __('app.download') }}"><i class="ti ti-download fs-5"></i></a></td>
                            </tr>
                            @endforeach
                            @if (!count($documents_training))<tr><td class="text-center text-muted py-4">{{ __('app.no_results_found') }}</td></tr>@endif
                        </tbody>
                    </table>
                </div>
            </div></div>
        </div>

        {{-- Ajout de documents (repliable) --}}
        <div class="collapse mb-3" id="tv-upload">
            <div class="card"><div class="card-body">
                <h4 class="card-title mb-3">{{ __('app.uploaded_documents') }} ({{ count($documents_user_training) }})</h4>
                <div class="table-responsive {{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }} paelo-doc-table">
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @foreach ($documents_user_training as $document_name => $document_path)
                            @php $link_path = route('other.download', [$locale, $document_name]); @endphp
                            <tr>
                                <td class="text-break"><a href="{{ $link_path }}" class="text-break text-decoration-none"><h5 class="text-break">{{ $document_name }}</h5></a></td>
                                <td class="table-actions text-end"><a href="{{ $link_path }}" class="paelo-doc-dl" data-bs-toggle-tooltip="{{ __('app.download') }}"><i class="ti ti-download fs-5"></i></a></td>
                            </tr>
                            @endforeach
                            @if (!count($documents_user_training))<tr><td class="text-center text-muted py-4">{{ __('app.no_results_found') }}</td></tr>@endif
                        </tbody>
                    </table>
                </div>
                <form action="{{ route('track-record.store.documents', $locale) }}" method="POST" enctype="multipart/form-data" class="needs-validation paelo-upload" novalidate>
                    @csrf
                    <input type="hidden" name="user_training_id" value="{{ $user_training->id }}" />
                    <span class="paelo-upload-hint"><i class="ti ti-cloud-upload"></i> {{ __('app.select_files') }}</span>
                    <input class="form-control w-100" id="documents" name="documents[]" type="file" placeholder="{{ __('app.select_files') }}" multiple onchange="this.form.submit()" />
                </form>
            </div></div>
        </div>

        {{-- Modules : rendu accordéon façon maquette (LMS / autres catégories) --}}
        @include('train.view-list-one')

    @endif
    </section>
</div>

@if ($user_training->training->signature_required)
<!-- Modal dialog signature -->
<div id="modal-dialog-signature" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-signature-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary text-white">
                <h4 class="modal-title text-white text-break" id="modal-dialog-signature-label">
                    {{ __('app.signature') }}  : {{ $user_training->training->name }}
                </h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <h4 class="mb-3 text-success">
                        <i class="ti ti-checks fs-6"></i>
                        <b>{{ __('app.successfully_completed_training') }}</b>
                    </h4>
                    <canvas id="signature" width="600" height="250" class="paelo-signature-pad"></canvas>
                </div>
            </div>
            <hr />
            <div class="modal-footer d-flex flex-wrap justify-content-center gap-2 mb-3">
                <button type="button" class="btn btn-success flex-fill flex-sm-grow-0" onclick="download_signature();">
                    <i class="ti ti-download fs-4"></i>
                    {{ __('app.download_signature') }}
                </button>
                <button type="button" class="btn btn-secondary flex-fill flex-sm-grow-0" onclick="save_signature();">
                    <i class="ti ti-device-floppy fs-4"></i>
                    {{ __('app.save_signature') }}
                </button>
                <button type="button" class="btn btn-danger flex-fill flex-sm-grow-0" onclick="clear_signature();">
                    <i class="ti ti-wash-dryclean-off fs-4"></i>
                    {{ __('app.clear_signature') }}
                </button>
                <button type="button" class="btn btn-light flex-fill flex-sm-grow-0" data-bs-dismiss="modal">
                    <i class="ti ti-circle-x fs-4"></i>
                    {{ __('app.close') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Javascript -->
<script>
    var penColor = "rgb(66, 133, 244)";
    var backgroundcolor = "rgb(255,255,255,0)";
    const canvas_signature = document.querySelector("canvas#signature");
    const signaturePadSignature = new SignaturePad(canvas_signature);
    signaturePadSignature.penColor = penColor;
    signaturePadSignature.backgroundcolor = backgroundcolor;
    const signature = '{{ $user_training->signature }}';
    if (signature) {
        signaturePadSignature.fromDataURL(signature);
    }
    function clear_signature()
    {
        signaturePadSignature.clear();
    }
    function save_signature()
    {
        var dataURL = signaturePadSignature.toDataURL();
        $.ajax({
            type: 'POST',
            url: "{{ route('user-training.save-signature', $locale) }}",
            data: { 
                _token: '{{ csrf_token() }}',
                user_training_id: '{{ $user_training->id }}',
                signature: dataURL 
            },
            success: function(data) {
                var infoModal = new bootstrap.Modal(document.getElementById('infoModal'));
                infoModal.show();
                setTimeout(function(){infoModal.hide()}, 2000);open_signature
                $("#modal-dialog-signature").modal("hide");
            }
        });
    }
    function download_signature()
    {
        const dataURL = canvas_signature.toDataURL("image/png");
        const link = document.createElement("a");
        link.href = dataURL;
        link.download = "{{ __('app.signature') }}-{{ auth()->user()->uid }}.png";
        link.click();
    }
    function open_signature()
    {
        $('#modal-dialog-signature').modal('show');
    }
</script>
@if ($ct)
<script type="text/javascript">
    $(function() {
        $("#modal-dialog-signature").modal("show");
    });
</script>
@endif
@endif

{{-- Accordéon des modules : ouvrir/fermer au clic sur l'en-tête --}}
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.paelo-tv .tv-module-toggle').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var module = btn.closest('[data-tv-module]');
                var opening = !module.classList.contains('open');
                module.classList.toggle('open', opening);
                btn.setAttribute('aria-expanded', String(opening));
            });
        });
    });
</script>

@if ($completed_training && request()->get('ct') && ($user_training->attest_date || $user_training->cert_date))
    @include('components.confetti-celebration')
@endif

{{-- Restriction de navigation (F5 / recharger / bouton Précédent) spécifique à track-record --}}
@include('train.partials.lock-navigation', ['redirectUrl' => route('train-user.index', [$locale, $user_training->training->category->id])])

@endsection
