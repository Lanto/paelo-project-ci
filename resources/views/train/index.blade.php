@extends('layouts.app-bo')
@section('title', __('app.my_training'))
@section('content')
<style>
    .text-overlay {
        position: absolute;
        top: 75%;
        left: 25%;
        font-weight: bold;
        text-shadow: 2px 2px 5px rgba(0, 255, 0, 0.7);
    }

    .training-card-info-bottom-left {
        position: absolute;
        bottom: 150px;
        left: 0px;
        padding: 12px 16px;
        margin: 0px;
        min-height: 3.5rem;
        border-top-right-radius: 8px;
        border-top: 2px solid;
        border-right: 2px solid;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        z-index: 2;
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
        width: auto;
        min-width: 200px;
    }

    .certificate-badge {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(240, 248, 255, 0.95) 100%);
        border-color: #198754;
        color: #198754;
    }

    .score-badge {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 240, 240, 0.95) 100%);
        border-color: #dc3545;
        color: #dc3545;
    }

    .training-card-info-bottom-left:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
    }

    .star-symbol,
    .info-symbol {
        font-size: 1.2rem;
        font-weight: bold;
    }

    .badge-text {
        font-weight: 600;
        font-size: 0.9rem;
        letter-spacing: 0.5px;
    }

    .score-text {
        font-weight: 700;
        font-size: 0.95rem;
    }

    .date-text {
        display: block;
        font-size: 0.8rem;
        font-weight: 500;
        margin-top: 2px;
        opacity: 0.8;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.2);
        }

        100% {
            transform: scale(1);
        }
    }

    .star-symbol {
        animation: pulse 2s infinite;
        text-shadow: 0 0 8px rgba(255, 193, 7, 0.5);
    }
</style>
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ $user->fname }} {{ $user->lname }}
                        </h4>
                        <div class="mb-3 card-subtitle">{{ __("menus.$category->code") }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        @if ($tutorial_video)
                        <a href="#" class="btn bg-primary-subtle text-primary d-flex align-items-center gap-1 fs-3 py-2 px-9" data-bs-toggle="modal" data-bs-target="#modal-dialog-category-tutorial-video" id="watch-training-tutorial">
                            {{ __("app.watch_the_training_tutorial") }}
                        </a>
                        @endif
                        <a href="{{ route('admin.dashboard', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    @foreach ($user_trainings as $user_training)
                    @php
                    if (!$user_training->training->name) continue;
                    $images = $user_training->training->image;
                    $image_name = '';
                    $image_path = 'assets/images/backgrounds/active-bg.png';
                    foreach ($images as $key => $val)
                    {
                    $image_name = $key;
                    $image_path = $val;
                    }
                    @endphp
                    @php
                    $traineeCompletedCount = \App\Models\TrackRecord::where('trainee', 3)
                    ->where('user_training_id', $user_training->id)
                    ->count();

                    $instructorCompletedCount = \App\Models\TrackRecord::where('instructor', 1)
                    ->where('user_training_id', $user_training->id)
                    ->count();

                    $supervisorCompletedCount = \App\Models\TrackRecord::where('supervisor', 1)
                    ->where('user_training_id', $user_training->id)
                    ->count();

                    $totalTrackRecords = \App\Models\TrackRecord::where('user_training_id', $user_training->id)
                    ->count();

                    $isTraineeCompleted = ($traineeCompletedCount > 0 && $traineeCompletedCount == $totalTrackRecords);
                    $isInstructorCompleted = ($instructorCompletedCount > 0 && $instructorCompletedCount == $totalTrackRecords);
                    $isSupervisorCompleted = ($supervisorCompletedCount > 0 && $supervisorCompletedCount == $totalTrackRecords);
                    @endphp


                    <div class="col-lg-4 col-md-6 card-hover">
                        <div class="card" style="cursor: pointer;">
                            @if($isTraineeCompleted)
                            <div class="text-overlay text-dark" style="background-color: turquoise; position: absolute; top: 60px; left: 0; padding: 5px 10px; border-radius: 0 0 0 5px;">
                                {{ __('app.completed_by_trainee') }}
                            </div>
                            @endif
                            @if($isInstructorCompleted)
                            <div class="text-overlay text-dark" style="background-color: turquoise; position: absolute; top: 100px; left: 0; padding: 5px 10px; border-radius: 0 0 0 5px;">
                                {{ __('app.completed_by_instructor') }}
                            </div>
                            @endif
                            @if($isSupervisorCompleted)
                            <div class="text-overlay text-dark" style="background-color: turquoise; position: absolute; top: 140px; left: 0; padding: 5px 10px; border-radius: 0 0 0 5px;">
                                {{ __('app.completed_by_supervisor') }}
                            </div>
                            @endif
                            <div class="card-header text-bg-{{ $user_training->is_completed ? 'success' : (($user_training->track_record_duration_second || !empty($user_training->exam_failed)) ? 'warning' : 'danger') }}">
                                <h4 class="mb-0 text-white card-title">{{ $user_training->training->name }}</h4>
                            </div>
                            @if (!in_array($user_training->training->category->id, array(0/*2*/)))
                            <div class="h-200px">
                                @if ($image_name)
                                <img class="card-img-top img-responsive w-100 h-200px" src="{{ Storage::url($image_path) }}" alt="{{ $image_name }}">
                                @else
                                <img class="card-img-top img-responsive w-100 h-200px" src="{{ url($image_path) }}">
                                @endif
                            </div>
                            @endif
                            @if (($user_training->is_completed || !empty($user_training->exam_failed)) && $user_training->date)
                            @if ($user_training->is_completed && $user_training->score >= ($user_training->passing_threshold ?? 80))
                            <div class="training-card-info-bottom-left certificate-badge">
                                <div class="d-flex align-items-center">
                                    <span class="star-symbol text-warning me-2">★</span>
                                    <div>
                                        <span class="badge-text">{{ __('app.attestation') }}</span>
                                        <span class="date-text">{{ $user_training->date }}</span>
                                    </div>
                                </div>
                            </div>
                            @else
                            <div class="training-card-info-bottom-left score-badge">
                                <div class="d-flex align-items-center">
                                    <span class="info-symbol text-info me-2">ⓘ</span>
                                    <div>
                                        <span class="score-text">({{ $user_training->score }}%)</span>
                                        <span class="date-text">{{ $user_training->date }}</span>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @endif
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-7">
                                        <div>
                                            <b>{{ __('app.department') }} : </b>
                                            <span>{{ $user_training->training->department->name ? : '-' }}</span>
                                        </div>
                                        <div>
                                            <b>{{ __('app.prefix') }} : </b>
                                            <span>{{ $user_training->training->prefix ? : '-' }}</span>
                                        </div>
                                        <div>
                                            <b>{{ __('app.revision') }} : </b>
                                            <span>{{ $user_training->training->rev ? : '-' }}</span>
                                        </div>
                                        <div>
                                            <b>{{ __('app.renewal_date') }} : </b>
                                            <span>{{ $user_training->refresh_date ? : '-' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        @if ($category->id != 3 )
                                             <div>
                                            <b>{{ __('app.time_taken') }} : </b>
                                            <span>{{ $user_training->track_record_duration }}</span>
                                        </div>
                                        @endif
                                       
                                        <div>
                                            @if (!$user_training->track_record_duration_second && empty($user_training->exam_failed))
                                                @if ($user_training->is_completed)
                                                <a href="{{ $category->id == 3 ? route('user-training.trainee', [$locale, 'id' => $user_training->id]) : route('track-record.view', [$locale, $user_training->id]) }}" class="btn btn-xs btn-success align-items-center gap-1 fs-3 mt-1 w-100">
                                                    <i class="ti ti-check fs-4"></i>
                                                    {{ __('app.completed') }}
                                                </a>
                                                @else
                                                <a href="{{ $category->id == 3 ? route('user-training.trainee', [$locale, 'id' => $user_training->id]) : route('track-record.view', [$locale, $user_training->id]) }}" class="btn btn-xs btn-danger align-items-center gap-1 fs-3 mt-1 w-100">
                                                    <i class="ti ti-player-play fs-4"></i>
                                                    {{ __('app.start') }}
                                                </a>
                                                @endif
                                            @else
                                                @if ($user_training->is_completed)
                                                <a href="{{ $category->id == 3 ? route('user-training.trainee', [$locale, 'id' => $user_training->id]) : route('track-record.view', [$locale, $user_training->id]) }}" class="btn btn-xs btn-success align-items-center gap-1 fs-3 mt-1 w-100">
                                                    <i class="ti ti-check fs-4"></i>
                                                    {{ __('app.completed') }}
                                                </a>
                                                @else
                                                <a href="{{ $category->id == 3 ? route('user-training.trainee', [$locale, 'id' => $user_training->id]) : route('track-record.view', [$locale, $user_training->id]) }}" class="btn btn-xs btn-warning align-items-center gap-1 fs-3 mt-1 w-100">
                                                    <i class="ti ti-player-play fs-4"></i>
                                                    {{ __('app.continue') }}
                                                </a>
                                                @endif
                                            @endif
                                            <a class="btn btn-xs btn-info align-items-center gap-1 fs-3 mt-1 w-100" data-id="{{ $user_training->training->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-details-training" id="details-training">
                                                <i class="ti ti-info-circle fs-4"></i>
                                                {{ __('app.details') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @if (isset($user_forms))
                <ul class="nav nav-pills user-profile-tab" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button id="pills-my-own-forms-tab" data-bs-toggle="pill" data-bs-target="#pills-my-own-forms" type="button" role="tab" aria-controls="pills-my-own-forms" class="active nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" aria-selected="true">
                            <i class="ti ti-checklist me-2 fs-6"></i>
                            <span class="d-none d-md-block">{{ __('app.my_own_forms') }} </span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button id="pills-meeting-forms-tab" data-bs-toggle="pill" data-bs-target="#pills-meeting-forms" type="button" role="tab" aria-controls="pills-meeting-forms" class="nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" aria-selected="false">
                            <i class="ti ti-calendar-event me-2 fs-6"></i>
                            <span class="d-none d-md-block">{{ __('app.meeting_forms') }} </span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button id="pills-supervisor-s-form-tab" data-bs-toggle="pill" data-bs-target="#pills-supervisor-s-form" type="button" role="tab" aria-controls="pills-supervisor-s-form" class="nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" aria-selected="false">
                            <i class="ti ti-checkup-list me-2 fs-6"></i>
                            <span class="d-none d-md-block">{{ __('app.supervisor_s_form') }} </span>
                        </button>
                    </li>
                </ul>
                <div class="card-body">
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane active" id="pills-my-own-forms" role="tabpanel" aria-labelledby="pills-my-own-forms-tab" tabindex="0">
                            <div class="{{ $setting->table_div_class }}">
                                <table class="table mb-0 text-nowrap">
                                    <thead class="{{ $setting->table_thead_class }}">
                                        <tr>
                                            <th class="text-center">{{ __("app.completed") }}</th>
                                            <th>{{ __("app.name") }}</th>
                                            <th class="table-actions">{{ __("app.actions") }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="{{ $setting->table_tbody_class }}">
                                        @foreach ($user_forms as $user_form)
                                        <tr>
                                            <td class="text-center" width="25%">
                                                @if ($user_form->completed)
                                                <i class="ti ti-circle-check fs-5 text-success"></i>
                                                <span>&nbsp;{{ $user_form->completed_date }}</span>
                                                @else
                                                <i class="ti ti-circle-x fs-7 text-danger"></i>
                                                @endif
                                            </td>
                                            <td class="text-wrap" style="word-break: break-word;">{{ $user_form->form->name }}</td>
                                            <td class="table-actions">
                                                @if ($user_form->form->is_supervisor && $user_form->trainee_can_view)
                                                <a href="{{ route('user-form.view-form-id', [$locale, $user_form->id]) }}" data-bs-toggle-tooltip="{{ __('app.view') }}">
                                                    <i class="ti ti-eye fs-6 text-primary"></i>
                                                </a>
                                                @else
                                                <a href="{{ route('user-form.edit-form-id', [$locale, $user_form->id]) }}" data-bs-toggle-tooltip="{{ __('app.start') }}">
                                                    <i class="ti ti-player-play fs-6 text-primary"></i>
                                                </a>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                        @if (!count($user_forms))
                                        <tr>
                                            <td colspan="3">
                                                {{ __('app.no_results_found') }}
                                            </td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane" id="pills-meeting-forms" role="tabpanel" aria-labelledby="pills-meeting-forms-tab" tabindex="0">
                            <!-- Tableau 1: Formulaire original (vierge) -->
                            <h5 class="mb-3">{{ __('app.original_form') ?? 'Formulaire original' }}</h5>
                            <div class="{{ $setting->table_div_class }} mb-4">
                                <table class="table mb-0 text-nowrap">
                                    <thead class="{{ $setting->table_thead_class }}">
                                        <tr>
                                            <th class="text-center">{{ __("app.completed") }}</th>
                                            <th>{{ __("app.name") }}</th>
                                            <th class="table-actions">{{ __("app.actions") }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="{{ $setting->table_tbody_class }}">
                                        @if (isset($meeting_user_forms_original) && count($meeting_user_forms_original))
                                            @foreach ($meeting_user_forms_original as $user_form)
                                            <tr>
                                                <td class="text-center" width="25%">
                                                    <i class="ti ti-circle-x fs-7 text-danger"></i>
                                                </td>
                                                <td class="text-wrap" style="word-break: break-word;">{{ $user_form->form->name }}</td>
                                                <td class="table-actions">
                                                    <a href="{{ route('user-form.edit-form-id', [$locale, $user_form->id]) }}">
                                                        <i class="ti ti-player-play fs-6 text-primary"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="3">
                                                    {{ __('app.no_results_found') }}
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                            <!-- Tableau 2: Formulaire rempli -->
                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                                <h5 class="mb-2 mb-md-0">{{ __('app.completed_form') ?? 'Formulaire rempli' }}</h5>
                                <a href="{{ route('train-user.archived-forms', [$locale, $category_id]) }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="ti ti-archive me-1"></i> {{ __('app.view_archived_forms') ?? 'Voir les formulaires archivés' }}
                                </a>
                            </div>
                            <div class="{{ $setting->table_div_class }}">
                                <table class="table mb-0 text-nowrap">
                                    <thead class="{{ $setting->table_thead_class }}">
                                        <tr>
                                            <th class="text-center">{{ __("app.completed") }}</th>
                                            <th>{{ __("app.name") }}</th>
                                            <th class="table-actions">{{ __("app.actions") }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="{{ $setting->table_tbody_class }}">
                                        @if (isset($meeting_user_forms_completed) && count($meeting_user_forms_completed))
                                            @foreach ($meeting_user_forms_completed as $user_form)
                                            <tr>
                                                <td class="text-center" width="25%">
                                                    <i class="ti ti-circle-check fs-5 text-success"></i>
                                                    <span>&nbsp;{{ $user_form->completed_date }}</span>
                                                </td>
                                                <td class="text-wrap" style="word-break: break-word;">{{ $user_form->form->name }}</td>
                                                <td class="table-actions">
                                                    {{-- Télécharger --}}
                                                    <a href="{{ route('user-form.print', [$locale, $user_form->id]) }}" class="text-primary" title="{{ __('app.download') ?? 'Télécharger' }}" target="_blank">
                                                        <i class="ti ti-download fs-5"></i>
                                                    </a>
                                                    {{-- Modifier --}}
                                                    <a href="{{ route('user-form.edit-form-id', [$locale, $user_form->id]) }}" class="text-primary" title="{{ __('app.edit') ?? 'Modifier' }}">
                                                        <i class="ti ti-edit fs-5"></i>
                                                    </a>
                                                    {{-- Supprimer --}}
                                                    @php
                                                        $action = route('user-form.destroy-id', [$locale, $user_form->id]);
                                                        $id = $user_form->id;
                                                        $name = $user_form->form->name;
                                                        $message_question = __('message.confirmation_delete_item') ?? 'Êtes-vous sûr de vouloir supprimer ce formulaire ?';
                                                        $message_warning = "";
                                                    @endphp
                                                    <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ $name }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger" title="{{ __('app.delete') ?? 'Supprimer' }}">
                                                        <i class="ti ti-trash fs-5"></i>
                                                    </a>
                                                    {{-- Archiver --}}
                                                    <a href="{{ route('user-form.archive', [$locale, $user_form->id]) }}" class="text-dark" title="{{ __('app.archive') ?? 'Archiver' }}" onclick="return confirm('{{ __('message.confirmation_archive_item') ?? 'Êtes-vous sûr de vouloir archiver ce formulaire ?' }}');">
                                                        <i class="ti ti-file-zip fs-5"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="3">
                                                    {{ __('app.no_results_found') }}
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane" id="pills-supervisor-s-form" role="tabpanel" aria-labelledby="pills-supervisor-s-form-tab" tabindex="0">
                            <fieldset>
                                <legend class="fs-4">{{ __('app.original_form') }}</legend>
                                <div class="{{ $setting->table_div_class }}">
                                    <table class="table mb-0 text-nowrap">
                                        <thead class="{{ $setting->table_thead_class }}">
                                            <tr>
                                                <th class="text-center" width="25%">{{ __("app.completed") }}</th>
                                                <th>{{ __("app.name") }}</th>
                                                <th class="table-actions">{{ __("app.actions") }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="{{ $setting->table_tbody_class }}">
                                            @foreach ($supervisor_user_forms as $user_form)
                                            <tr>
                                                <td class="text-center" width="25%">
                                                    @if ($user_form->completed)
                                                    <i class="ti ti-circle-check fs-5 text-success"></i>
                                                    <span>&nbsp;{{ $user_form->completed_date }}</span>
                                                    @else
                                                    <i class="ti ti-circle-x fs-7 text-danger"></i>
                                                    @endif
                                                </td>
                                                <td class="text-wrap" style="word-break: break-word;">{{ $user_form->form->name }}</td>
                                                <td class="table-actions">
                                                    @if ($user_form->completed)
                                                    <a href="{{ route('user-form.view-form-id', [$locale, $user_form->id]) }}" data-bs-toggle-tooltip="{{ __('title.view') }}">
                                                        <i class="ti ti-eye fs-6 text-primary"></i>
                                                    </a>
                                                    @else
                                                    <a href="{{ route('user-form.edit-form-id', [$locale, $user_form->id]) }}" data-bs-toggle-tooltip="{{ __('app.start') }}">
                                                        <i class="ti ti-player-play fs-6 text-primary"></i>
                                                    </a>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                            @if (!count($supervisor_user_forms))
                                            <tr>
                                                <td colspan="3">
                                                    {{ __('app.no_results_found') }}
                                                </td>
                                            </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </fieldset>
                            <br /><br />
                            <fieldset>
                                <legend class="fs-4">{{ __('app.user_s_form_not_submitted_yet') }}</legend>
                                <div class="{{ $setting->table_div_class }}">
                                    <table class="table mb-0 text-nowrap">
                                        <thead class="{{ $setting->table_thead_class }}">
                                            <tr>
                                                <th class="text-center" width="25%">{{ __("app.completed") }}</th>
                                                <th>{{ __("app.name") }}</th>
                                                <th>{{ __("app.Assign to User") }}</th>
                                                <th class="table-actions">{{ __("app.actions") }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="{{ $setting->table_tbody_class }}">
                                            @foreach ($users_supervisor_user_forms as $user_form)
                                            @php
                                                // Récupérer l'utilisateur sélectionné dans le formulaire (assigned_to_user) = la personne à qui le formulaire est attribué
                                                $selected_user = null;
                                                if ($user_form->answers) {
                                                    $answers = is_array($user_form->answers) ? $user_form->answers : @unserialize($user_form->answers);
                                                    $assigned_to_user_field = $user_form->form->assigned_to_user->first();
                                                    if ($assigned_to_user_field && is_array($answers)) {
                                                        $selected_user_id = null;
                                                        $assigned_field_key = 'field[' . $assigned_to_user_field->id . ']';
                                                        $field_with_underscores = str_replace(' ', '_', $assigned_to_user_field->field);
                                                        foreach ($answers as $answer_key => $answer_val) {
                                                            if ($answer_key === $assigned_field_key) {
                                                                $selected_user_id = $answer_val;
                                                                break;
                                                            }
                                                            if (strpos($answer_key, '[') !== false) {
                                                                $field_base = substr($answer_key, 0, strpos($answer_key, '['));
                                                                if ($field_base === $field_with_underscores || $field_base === $assigned_to_user_field->field) {
                                                                    $selected_user_id = $answer_val;
                                                                    break;
                                                                }
                                                            } elseif ($answer_key === $assigned_to_user_field->field) {
                                                                $selected_user_id = $answer_val;
                                                                break;
                                                            }
                                                        }
                                                        if ($selected_user_id) {
                                                            $selected_user = \App\Models\User::find($selected_user_id);
                                                        }
                                                    }
                                                }
                                                // Afficher uniquement la personne choisie (assignée), pas celui qui remplit le formulaire
                                            @endphp
                                            <tr>
                                                <td class="text-center">
                                                    @if ($user_form->completed)
                                                    <i class="ti ti-circle-check fs-5 text-success"></i>
                                                    <span>&nbsp;{{ $user_form->completed_date }}</span>
                                                    @else
                                                    <i class="ti ti-circle-x fs-7 text-danger"></i>
                                                    @endif
                                                </td>
                                                <td class="text-wrap" style="word-break: break-word;">{{ $user_form->form->name }}</td>
                                                <td>{{ $selected_user ? $selected_user->fname . ' ' . $selected_user->lname : __('app.not_assigned') }}</td>
                                                <td class="table-actions">
                                                    <a href="{{ route('user-form.edit-form-id', [$locale, $user_form->id]) }}" data-bs-toggle-tooltip="{{ __('app.start') }}">
                                                        <i class="ti ti-player-play fs-6 text-primary"></i>
                                                    </a>
                                                    <a href="{{ route('user-form.print', [$locale, $user_form->id]) }}" class="text-info" data-bs-toggle-tooltip="{{ __('app.print') }}" target="_blank">
                                                        <i class="ti ti-printer fs-6"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            @endforeach
                                            @if (!count($users_supervisor_user_forms))
                                            <tr>
                                                <td colspan="4">
                                                    {{ __('app.no_results_found') }}
                                                </td>
                                            </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </fieldset>
                        </div>
                    </div>
                </div>
                @elseif (!count($user_trainings))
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
                @elseif (in_array($category_id, [10, 11, 12]))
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
                    <h1 style="color: white;">{{ __("app.soon_available") }}</h1>
                </div>
                @endif
            </div>
        </div>
    </section>
</div>


<!-- Modal dialog detail -->
<div id="modal-dialog-details-training" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-details-training-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-info text-white">
                <h4 class="modal-title text-white" id="modal-dialog-details-training-label">
                    {{ __('app.details') }}
                </h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="id" value="0">
                <div id="details">
                    {{ __('app.no_details') }}
                </div>
            </div>
            <hr />
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="ti ti-circle-x fs-4"></i>
                    {{ __('app.close') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal dialog video -->
<div id="modal-dialog-category-tutorial-video" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-category-tutorial-video-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary text-white">
                <h4 class="modal-title text-white" id="modal-dialog-category-tutorial-video-label">
                    {{ __('message.category_tutorial_video') }} : {{ __('menus.' . $category->code) }}
                </h4>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    @if ($tutorial_video)
                    <video id="category-tutorial-video"
                        src="{{ $tutorial_video }}"
                        title="{{ __('menus.' . $category->code) }}"
                        controls disablePictureInPicture
                        oncontextmenu="return false;"
                        controlslist="nodownload"
                        style="width:100%;height:auto;margin:auto;display:block;">
                        {{ __('message.your_browser_does_not_support_the_video_tag') }}
                    </video>
                    @else
                    <h1>{{ __('message.no_tutorial_video') }}</h1>
                    @endif
                </div>
            </div>
            <div class="modal-footer">
                <div class="row w-100">
                    <div class="col-md-6 text-start">
                        <input type="checkbox" class="form-check-inline" id="do_not_show_again" value="1" {{ session()->get("do_not_show_again", 0) ? 'checked' : '' }}>
                        <label for="do_not_show_again">{{ __('app.do_not_show_again') }}</label>
                    </div>
                    <div class="col-md-6 text-end">
                        <button type="button" class="btn btn-secondary" id="button-category-tutorial-video" data-bs-dismiss="modal">
                            <i class="ti ti-player-skip-forward fs-4"></i>
                            {{ __('message.skip') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        // Clic manuel sur le bouton tutoriel
        $("#watch-training-tutorial").click(function(e) {
            e.preventDefault();
            $("#modal-dialog-category-tutorial-video").modal("show");
        });

        // Mettre en pause dès que la modal commence à se fermer (croix, skip, clic extérieur, Escape)
        $("#modal-dialog-category-tutorial-video").on('hide.bs.modal', function() {
            var video = $("#category-tutorial-video").get(0);
            if (video) {
                video.pause();
            }
        });

        // Lancer la vidéo quand la modal est complètement ouverte
        $("#modal-dialog-category-tutorial-video").on('shown.bs.modal', function() {
            var video = $("#category-tutorial-video").get(0);
            if (video) {
                video.play().catch(function() {});
            }
        });

        $("a#details-training").click(function() {
            var id = $(this).data("id");
            $.ajax({
                url: '{{ route("train-user.training.get", [$locale]) }}',
                type: 'GET',
                data: {
                    id: id,
                    model: 'Training'
                },
                dataType: 'json',
                success: function(training) {
                    if (training) {
                        var details = training.details;
                        details = details.replace(/(?:\r\n|\r|\n)/g, '<br/>');
                        $("#modal-dialog-details-training #modal-dialog-details-training-label").html(training.name);
                        $("#modal-dialog-details-training #id").val(training.id);
                        $("#modal-dialog-details-training #details").html(details);
                    }
                }
            });
        });
    });

    $("#do_not_show_again").click(function() {
        var do_not_show_again = $(this).is(":checked") ? 1 : 0;
        $.ajax({
            url: '{{ route("train-user.do_not_show_again", [$locale]) }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                do_not_show_again: do_not_show_again
            },
            dataType: 'json'
        });
    });
</script>

@php
    $visitedCategories = session()->get('visited_categories', []);
    $currentCategoryId = $category->id;
    $showTutorial = $tutorial_video && !in_array($currentCategoryId, $visitedCategories);
    if ($showTutorial) {
        session()->push('visited_categories', $currentCategoryId);
    }
@endphp

@if ($showTutorial)
<script type="text/javascript">
    $(function() {
        // Affichage automatique à la première visite de la catégorie
        $("#modal-dialog-category-tutorial-video").modal("show");

        // Mise à jour de la session quand la modal se ferme
        $("#modal-dialog-category-tutorial-video").on("hidden.bs.modal", function() {
            $.ajax({
                url: '{{ route("train-user.do_not_show_again", [$locale]) }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    do_not_show_again: 1
                },
                success: function() {
                    console.log("Session updated: do_not_show_again set to true");
                }
            });
        });
    });
</script>
@endif

@endsection