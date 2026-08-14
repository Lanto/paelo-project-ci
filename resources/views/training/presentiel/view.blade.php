@extends('layouts.app-bo')
@section('title', __("app.schedule_a_presentiel_training"))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0 me-3">
                        <!--
                        <h4 class="card-title">
                            {{ __("app.schedule_a_presentiel_training") }}
                        </h4>
                        -->
                        <div class="card-subtitle">
                            <b> {{ __('app.training') }} : </b> <br>
                            [{{ $presentiel->training->prefix }}] {{ $presentiel->training->name }}
                        </div>
                    </div>
                    @php
                    $action = route('presentiel.destroy-trainee', [$locale, $presentiel->id, 'cancel' => 1]);
                    $id = "";
                    $name = "";
                    $message_question_cancel = __('message.confirm_cancel_session_presentiel');
                    $message_warning_cancel = __('message.confirm_cancel_session_presentiel_message');
                    @endphp
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="#" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9" data-bs-toggle="modal" data-bs-target="#modal-dialog-attestation-participants" class="text-secondary complete">
                            <i class="ti ti-certificate fs-4"></i>
                            {{ __('app.certify_the_training_for_all_participants') }}
                        </a>
                        <a href="#" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9" data-bs-toggle="modal" data-bs-target="#modal-dialog-trainee">
                            <i class="ti ti-user fs-4"></i>
                            {{ __('app.add_remove_trainee') }}
                        </a>
                        <a href="#" class="btn btn-warning d-flex align-items-center gap-1 fs-3 py-2 px-9" data-bs-toggle="modal" data-bs-target="#modal-dialog-document">
                            <i class="ti ti-files fs-4"></i>
                            {{ __('app.add_documents') }}
                        </a>
                        <a href="#" class="btn btn-primary d-flex align-items-center gap-1 fs-3 py-2 px-9 form-activity-presentiel-edit" data-bs-toggle="modal" data-bs-target="#modal-dialog-activity-presentiel" id="modal-dialog-activity-presentiel-create">
                            <i class="ti ti-activity fs-4"></i>
                            {{ __('app.add_activity') }}
                        </a>
                        <a href="#" class="btn btn-danger d-flex align-items-center gap-1 fs-3 py-2 px-9" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ addslashes($message_warning_cancel) }}', '{{addslashes($message_question_cancel) }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete">
                            <i class="ti ti-circle-rectangle fs-4"></i>
                            {{ __('app.cancel_and_delete_session') }}
                        </a>
                        <a href="{{ route('presentiel.list', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @include('training.presentiel.view-tpl')
    </section>
</div>

<!-- Modal dialog activity -->
<form action="{{ route('activity.store', $locale) }}" method="POST" id="modal-dialog-activity-form">
    @csrf
    <input type="hidden" name="id" id="activity_id" value="" />
    <input type="hidden" name="presentiel_id" value="{{ $presentiel->id }}" />
    <div id="modal-dialog-activity" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-activity-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-activity-label">
                        {{ __('message.trainee_activity') }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3 select2-auto-height">
                                <select class="form-select select2" name="trainer_id" id="activity_trainer_id" aria-label="{{ __('app.trainer') }}">
                                    <option>{{ __('app.select') }} ...</option>
                                    @foreach ($trainers as $trainer)
                                    <option value="{{ $trainer->id }}">{{ $trainer->fname}} {{ $trainer->lname}} ({{ $trainer->training_institution}}) @if (!$trainer->user_id) [Ext]@endif</option>
                                    @endforeach
                                </select>
                                <label for="trainer_id">{{ __('app.trainer') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="activity_date" name="date" value="" placeholder="{{ __('app.date') }}" disabled />
                                <label for="date">{{ __('app.date') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="activity_type" name="type" aria-label="{{ __('app.type') }}" disabled>
                                    <option value="Theory">{{ __('app.Theory') }}</option>
                                    <option value="Practice">{{ __('app.Practice') }}</option>
                                </select>
                                <label for="type">{{ __('app.type') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="activity_duration" name="duration" value="" placeholder="{{ __('app.duration') }}" />
                                <label for="duration">{{ __('app.duration') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="activity_status" name="status" aria-label="{{ __('app.status') }}">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    <option value="Completed">{{ __('app.Completed') }}</option>
                                    <option value="Not Completed">{{ __('app.Not Completed') }}</option>
                                </select>
                                <label for="status">{{ __('app.status') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="activity_notes" name="notes" placeholder="{{ __('app.notes') }}" style="height: 115px;"></textarea>
                                <label for="notes">{{ __('app.notes') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.close') }}
                    </button>
                    <button type="submit" class="btn bg-primary-subtle text-primary">
                        <i class="ti ti-device-floppy fs-4"></i>
                        {{ __('app.save_and_close') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Modal dialog activity presentiel -->
<form action="{{ route('activity-presentiel.store', $locale) }}" method="POST" id="modal-dialog-activity-presentiel-form">
    @csrf
    <input type="hidden" name="id" id="activity_presentiel_id" value="" />
    <input type="hidden" name="presentiel_id" value="{{ $presentiel->id }}" />
    <div id="modal-dialog-activity-presentiel" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-activity-presentiel-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-activity-presential-label">
                        {{ __('message.trainee_activity') }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3 select2-auto-height">
                                <select class="form-select select2" name="trainer_id" id="activity_presentiel_trainer_id" aria-label="{{ __('app.trainer') }}">
                                    <option>{{ __('app.select') }} ...</option>
                                    @foreach ($trainers as $trainer)
                                    <option value="{{ $trainer->id }}">{{ $trainer->fname}} {{ $trainer->lname}} ({{ $trainer->training_institution}}) @if (!$trainer->user_id) [Ext]@endif</option>
                                    @endforeach
                                </select>
                                <label for="trainer_id">{{ __('app.trainer') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="activity_presentiel_date" name="date" value="" placeholder="{{ __('app.date') }}" disabled />
                                <label for="date">{{ __('app.date') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="activity_presentiel_type" name="type" aria-label="{{ __('app.type') }}" disabled>
                                    <option value="Theory">{{ __('app.Theory') }}</option>
                                    <option value="Practice">{{ __('app.Practice') }}</option>
                                </select>
                                <label for="type">{{ __('app.type') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="activity_presentiel_duration" name="duration" value="" placeholder="{{ __('app.duration') }}" />
                                <label for="duration">{{ __('app.duration') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="activity_presentiel_status" name="status" aria-label="{{ __('app.status') }}">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    <option value="Completed">{{ __('app.Completed') }}</option>
                                    <option value="Not Completed">{{ __('app.Not Completed') }}</option>
                                </select>
                                <label for="status">{{ __('app.status') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="activity_presentiel_notes" name="notes" placeholder="{{ __('app.notes') }}" style="height: 115px;"></textarea>
                                <label for="notes">{{ __('app.notes') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.close') }}
                    </button>
                    <button type="submit" class="btn bg-primary-subtle text-primary">
                        <i class="ti ti-device-floppy fs-4"></i>
                        {{ __('app.save_and_close') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Modal dialog Attestation -->
<form action="{{ route('assigned-training.attestation-update', $locale) }}" method="POST" id="modal-dialog-assigned-training-form">
    @csrf
    <input type="hidden" name="id" id="assigned_training_id" value="" />
    <input type="hidden" name="presentiel_id" value="{{ $presentiel->id }}" />
    <div id="modal-dialog-assigned-training" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-assigned-training-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-module-label">
                        {{ __('message.attestation_date') }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="assigned_training_attest_date" name="attest_date" value="{{ date('Y-m-d') }}" placeholder="{{ __('app.select_the_attestation_date') }}" />
                                <label for="attest_date">{{ __('app.select_the_attestation_date') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <select class="form-select" name="trainer_id" id="assigned_training_trainer_id" aria-label="{{ __('app.trainer') }}">
                                    <option>{{ __('app.select') }} ...</option>
                                    @foreach ($trainers as $trainer)
                                    <option value="{{ $trainer->id }}">{{ $trainer->fname}} {{ $trainer->lname}} ({{ $trainer->training_institution}}) @if (!$trainer->user_id) [Ext]@endif</option>
                                    @endforeach
                                </select>
                                <label for="trainer_id">{{ __('app.trainer') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn bg-primary-subtle text-primary">
                        <i class="ti ti-device-floppy fs-4"></i>
                        {{ __('app.submit') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Modal dialog trainee -->
<form action="{{ route('presentiel.store-trainee', $locale) }}" method="POST" id="modal-dialog-trainee-form">
    @csrf
    <input type="hidden" name="presentiel_id" value="{{ $presentiel->id }}" />
    <div id="modal-dialog-trainee" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-trainee-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-module-label">
                        {{ __('message.add_trainees_to_the_training_presentiel') }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <h5>{{ __('app.max_attendancy') }} : <span id="number_attendancy">{{ count($assigned_training) }}</span>/{{ $presentiel->training->max_attendancy }}</h5>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-label">
                                <label for="trainee_id">{{ __('app.trainees')}} : </label>
                            </div>
                            <div class="form-floating mb-3">
                                <select class="form-select select2 ajax-users-select2-multiple" data-dropdown-parent="#modal-dialog-trainee" name="trainee_id[]" id="trainee_id" aria-label="{{ __('app.trainer') }}" max="3" multiple>
                                    @foreach ($selected_trainees as $trainee)
                                    <option value="{{ $trainee->id }}" selected>{{ $trainee->fullnames }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-check mt-2 mb-3">
                                <input type="checkbox" class="form-check-input" id="skip_notification" name="skip_notification" value="1" placeholder="{{ __('app.do_not_send_notification_to_trainees') }}">
                                <label class="form-check-label" for="skip_notification">{!! __('app.do_not_send_notification_to_trainees') !!}</label>
                            </div>
                        </div>
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn bg-primary-subtle text-primary">
                        <i class="ti ti-device-floppy fs-4"></i>
                        {{ __('app.save') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Modal dialog document -->
<form action="{{ route('presentiel.store-document', $locale) }}" method="POST" enctype="multipart/form-data" id="modal-dialog-document-form">
    @csrf
    <input type="hidden" name="presentiel_id" value="{{ $presentiel->id }}" />
    <div id="modal-dialog-document" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-document-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-module-label">
                        {{ __('app.upload_documents') }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12">
                        <div class="form mb-3">
                            <label class="form-label" for="dropzone-documents">{{ __('app.upload_documents') }}</label>
                            <!--
                            <div class="dropzone" id="dropzone-documents">
                                <div class="dz-button" type="button">{{ __('app.drag_drop_files_here') }}</div>
                            </div>
                            <br />
                            -->
                            <input class="form-control" id="documents" name="documents[]" type="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt" placeholder="{{ __('app.select_files') }}" multiple />
                            <small class="form-text text-muted d-block mt-2">
                                <i class="ti ti-info-circle"></i> {{ __('app.training_accepted_files_documents') }}
                            </small>
                        </div>
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn bg-primary-subtle text-primary">
                        <i class="ti ti-device-floppy fs-4"></i>
                        {{ __('app.save') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Modal dialog document assigned training -->
<form action="{{ route('assigned-training.upload.store', $locale) }}" method="POST" enctype="multipart/form-data" id="modal-dialog-document-assigned-training-form">
    @csrf
    <input type="hidden" name="assigned_training_id" value="" id="document_assigned_training_id" />
    <input type="hidden" name="is_modal_dialog" value="1" />
    <div id="modal-dialog-document-assigned-training" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-document-assigned-training-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-module-assigned-training-label">
                        {{ __('app.upload_documents') }} : <span id="modal-dialog-document-assigned-training-user"></span>
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12">
                        <div class="form mb-3">
                            <label class="form-label" for="dropzone-documents">{{ __('app.upload_documents') }}</label>
                            <!--
                            <div class="dropzone" id="dropzone-documents">
                                <div class="dz-button" type="button">{{ __('app.drag_drop_files_here') }}</div>
                            </div>
                            <br />
                            -->
                            <input class="form-control" id="documents" name="documents[]" type="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt" placeholder="{{ __('app.select_files') }}" multiple />
                            <small class="form-text text-muted d-block mt-2">
                                <i class="ti ti-info-circle"></i> {{ __('app.training_accepted_files_documents') }}
                            </small>
                        </div>
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn bg-primary-subtle text-primary">
                        <i class="ti ti-device-floppy fs-4"></i>
                        {{ __('app.save') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Modal dialog document assigned training view -->
<div id="modal-dialog-document-assigned-training-view" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-document-assigned-training-view-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary text-white">
                <h4 class="modal-title text-white">
                    {{ __('app.attached_documents') }} : <span id="modal-dialog-document-assigned-training-view-user"></span>
                </h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-body-content-assigned-training-view">
                {{ __('message.loading_please_wait') }}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="ti ti-circle-x fs-4"></i>
                    {{ __('app.close') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal dialog attestation participants -->
<form action="{{ route('presentiel.complete', [$locale, $presentiel->id]) }}" method="POST" id="modal-dialog-attestation-participants-form">
    @csrf
    <div id="modal-dialog-attestation-participants" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-attestation-participants-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-secondary text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-attestation-participants-label">
                        {{ __('message.confirmation') }} : {{ $presentiel->training->name }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div style="font-size:20px;" class="mt-0">
                        {{ __('app.certify_the_training_for_all_participants') }} : <br>
                        @foreach ($assigned_training as $i => $assign_training)
                        @php
                            $badgeClass = match($i%5) {
                                0 => 'bg-success',
                                1 => 'bg-primary',
                                2 => 'bg-danger',
                                3 => 'bg-info',
                                4 => 'bg-secondary',
                                default => 'bg-success'
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }} fs-4 m-2" style="cursor: pointer;">[{{ $assign_training->user->uid }} ] {{ $assign_training->user->lname }} {{ $assign_training->user->fname }}</span>
                        @endforeach
                    </div>
                    <hr>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" name="attestation_date" value="{{ date('Y-m-d') }}" />
                                <label>{{ __('app.attestation_date') }}</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" name="trainer_id">
                                    @foreach ($trainers as $trainer)
                                    <option value="{{ $trainer->id }}" {{ $presentiel->trainer_id == $trainer->id ? 'selected' : '' }}>{{ $trainer->fname }} {{ $trainer->lname }}</option>
                                    @endforeach
                                </select>
                                <label>{{ __('app.trainer') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn bg-danger-subtle text-danger">
                        <i class="ti ti-check fs-4"></i>
                        {{ __('app.ok') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        $("#activity_trainer_id").select2({
            dropdownParent: $('#modal-dialog-activity .modal-content')
        });
        $("#activity_presentiel_trainer_id").select2({
            dropdownParent: $('#modal-dialog-activity-presentiel .modal-content')
        });
        $("#trainee_id").select2({
            dropdownParent: $('#modal-dialog-trainee .modal-content')
        });

        const max_attendancy = parseInt('{{ $presentiel->training->max_attendancy }}');
        $("#trainee_id").change(function() {
            var selected = $(this).find('option:selected').length;
            var options = $(this).find('option');

            if (selected >= max_attendancy) {
                options.not(':selected').prop('disabled', true);
            } else {
                options.prop('disabled', false);
            }
            $("#number_attendancy").html(selected);
        }).change();
        /*
        $("#assigned_training_trainer_id").select2({
            dropdownParent: $('#modal-dialog-assigned-training .modal-content')
        });
        */

        $("a.form-activity-edit").click(function() {
            $("#activity_id").val("");
            $("#activity_trainer_id").val("");
            $("#activity_date").val("");
            $("#activity_type").val("");
            $("#activity_duration").val("");
            $("#activity_status").val("");
            $("#activity_notes").html("");
            var id = $(this).data("id");
            $.ajax({
                url: '{{ route("activity.get", [$locale]) }}',
                type: 'GET',
                data: {
                    id: id,
                    model: 'Activity',
                    duration: 'second', // #conversion-time-v2
                },
                dataType: 'json',
                success: function(activity) {
                    if (activity) {
                        $("#activity_id").val(activity.id);
                        $("#activity_trainer_id").val(activity.trainer_id).trigger("change");
                        $("#activity_date").val(activity.date);
                        $("#activity_type").val(activity.type);
                        $("#activity_duration").val(activity.duration);
                        $("#activity_status").val(activity.status);
                        $("#activity_notes").html(activity.notes);
                    }
                }
            });
        });

        $("a.form-activity-presentiel-edit").click(function() {
            $("#activity_presentiel_id").val("");
            $("#activity_presentiel_trainer_id").val("").trigger("change");
            $("#activity_presentiel_date").val("");
            $("#activity_presentiel_type").val("");
            $("#activity_presentiel_duration").val("");
            $("#activity_presentiel_status").val("");
            $("#activity_presentiel_notes").html("");
            var id = $(this).data("id");
            $.ajax({
                url: '{{ route("activity-presentiel.get", [$locale]) }}',
                type: 'GET',
                data: {
                    id: id,
                    model: 'ActivityPresentiel',
                    duration: 'minute',
                },
                dataType: 'json',
                success: function(activity_presentiel) {
                    if (activity_presentiel) {
                        $("#activity_presentiel_id").val(activity_presentiel.id);
                        $("#activity_presentiel_trainer_id").val(activity_presentiel.trainer_id).trigger("change");
                        $("#activity_presentiel_date").val(activity_presentiel.date);
                        $("#activity_presentiel_type").val(activity_presentiel.type);
                        $("#activity_presentiel_duration").val(activity_presentiel.duration);
                        $("#activity_presentiel_status").val(activity_presentiel.status);
                        $("#activity_presentiel_notes").html(activity_presentiel.notes);
                    }
                }
            });
        });

        $("a.form-assigned-training-edit").click(function() {
            $("#assigned_training_id").val("");
            $("#assigned_training_trainer_id").val("");
            var id = $(this).data("id");
            $.ajax({
                url: '{{ route("assigned-training.get", [$locale]) }}',
                type: 'GET',
                data: {
                    id: id,
                    model: 'AssignedTraining'
                },
                dataType: 'json',
                success: function(assigned_training) {
                    if (assigned_training) {
                        $("#assigned_training_id").val(assigned_training.id);
                        $("#assigned_training_trainer_id").val(assigned_training.trainer_id).trigger("change");
                    }
                }
            });
        });

        $("a.form-assigned-training-add-document").click(function() {
            var id = $(this).data("id");
            var user_name = $(this).data("user-name");
            $("#document_assigned_training_id").val(id);
            $("#modal-dialog-document-assigned-training-user").html(user_name);
        });

        $("a.form-assigned-training-view-document").click(function() {
            var id = $(this).data("id");
            var user_name = $(this).data("user-name");
            $("#document_assigned_training_id").val(id);
            $("#modal-dialog-document-assigned-training-view-user").html(user_name);
            $.ajax({
                url: '{{ route("assigned-training.documents", [$locale]) }}',
                type: 'GET',
                data: {
                    id: id,
                },
                dataType: 'html',
                success: function(documents) {
                    $("#modal-body-content-assigned-training-view").html(documents);
                }
            });
        });

        $("a#modal-dialog-activity-presentiel-create").click(function() {
            $("#activity_presentiel_date").removeAttr("disabled");
            $("#activity_presentiel_type").removeAttr("disabled");
        });

        $("a#modal-dialog-activity-presentiel-edit").click(function() {
            $("#activity_presentiel_date").attr("disabled", true);
            $("#activity_presentiel_type").attr("disabled", true);
        });
    });

    // delete_document
    function delete_document(document_name, assigned_training_id) {
        if (confirm("{{ __('message.training_confirm_delete_file') }}")) {
            $.ajax({
                url: '{{ route("assigned-training.document.delete", [$locale]) }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: assigned_training_id,
                    filename: document_name
                },
                dataType: 'html',
                success: function(documents) {
                    $("#modal-body-content-assigned-training-view").html(documents);
                }
            });
        }
    }
</script>

<!-- Modal confirmation suppression attestation -->
<div id="modal-confirm-remove-attestation" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;">
            <div class="modal-header" style="background:linear-gradient(90deg,#36a3f7,#1d8cf8);border:none;">
                <h5 class="modal-title text-white fw-bold">{{ __('message.confirm_remove_attestation_title') }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <p class="fs-5 text-center text-muted" id="remove-attestation-message">
                    {{ __('message.confirm_remove_attestation') }}
                </p>
                <p class="text-center fw-bold" id="remove-attestation-user-name"></p>
            </div>
            <div class="modal-footer border-0 justify-content-center pb-4">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                    <i class="ti ti-circle-x fs-5 me-1"></i>
                    {{ __('app.cancel') }}
                </button>
                <a href="#" class="btn btn-primary px-4" id="btn-confirm-remove-attestation">
                    <i class="ti ti-device-floppy fs-5 me-1"></i>
                    {{ __('app.submit') }}
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Modal suppression attestation
        $('.btn-remove-attestation').on('click', function() {
            var href = $(this).data('href');
            var userName = $(this).data('user-name');
            $('#btn-confirm-remove-attestation').attr('href', href).removeClass('disabled');
            $('#remove-attestation-user-name').text(userName);
        });

        // Protection double-clic sur le bouton confirmer suppression attestation
        $('#btn-confirm-remove-attestation').on('click', function(e) {
            if ($(this).hasClass('disabled')) {
                e.preventDefault();
                return false;
            }
            $(this).addClass('disabled').html('<i class="ti ti-loader fs-5 me-1"></i> ...');
        });

        // Protection double-clic sur le formulaire d'attestation (bouton Soumettre)
        $('#modal-dialog-assigned-training-form').on('submit', function() {
            var $btn = $(this).find('button[type="submit"]');
            if ($btn.prop('disabled')) return false;
            $btn.prop('disabled', true).html('<i class="ti ti-loader fs-5 me-1"></i> ...');
        });

        // Protection double-clic sur "Attester la formation pour tous les participants"
        $('#modal-dialog-attestation-participants-form').on('submit', function() {
            var $btn = $(this).find('button[type="submit"]');
            if ($btn.prop('disabled')) return false;
            $btn.prop('disabled', true).html('<i class="ti ti-loader fs-5 me-1"></i> ...');
        });

        // Protection double-clic sur "Enregistrer et fermer" (ajout activité)
        $('#modal-dialog-activity-presentiel-form').on('submit', function() {
            var $btn = $(this).find('button[type="submit"]');
            if ($btn.prop('disabled')) return false;
            $btn.prop('disabled', true).html('<i class="ti ti-loader fs-5 me-1"></i> ...');
        });

        // Protection double-clic sur "Ajouter/supprimer apprentis"
        $('#modal-dialog-trainee-form').on('submit', function() {
            var $btn = $(this).find('button[type="submit"]');
            if ($btn.prop('disabled')) return false;
            $btn.prop('disabled', true).html('<i class="ti ti-loader fs-5 me-1"></i> ...');
        });
    });
</script>

@endsection