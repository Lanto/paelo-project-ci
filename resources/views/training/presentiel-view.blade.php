@extends('layouts.app-bo')
@section('title', __("app.schedule_a_presentiel_training"))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ __("app.schedule_a_presentiel_training") }}
                        </h4>
                        <div class="mb-3 card-subtitle"><b> {{ __('app.training') }} : </b> [{{ $presentiel->training->prefix }}] {{ $presentiel->training->name }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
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
                        <a href="{{ route('presentiel.list', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header text-bg-primary">
                <div class="row mb-0">
                    <div class="col-md-6">
                        <h5 class="text-white">{{ __('app.training_details') }}</h5>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="{{ route('presentiel.view', [$locale, $presentiel->id]) }}" class="text-white view">
                            <i class="ti ti-eye fs-5"></i>
                        </a>
                        <a href="" class="text-white edit">
                            <i class="ti ti-pencil fs-5"></i>
                        </a>
                        <a href="" class="text-white cancel">
                            <i class="ti ti-circle-letter-x fs-5"></i>
                        </a>
                        <a href="" class="text-white save">
                            <i class="ti ti-device-floppy fs-5"></i>
                        </a>
                    </div>
                </div>
            </div>
            <form class="form-horizontal">
                <div class="form-body">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="form-label text-end col-md-5">{{ __('app.training') }} :</label>
                                    <div class="col-md-7">
                                        <p class="form-control-static">[{{ $presentiel->training->prefix }}] {{ $presentiel->training->name }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="form-label text-end col-md-5">{{ __('app.trainer') }} :</label>
                                    <div class="col-md-7">
                                        <p class="form-control-static">{{ $presentiel->trainer->fname }} {{ $presentiel->trainer->lname }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="form-label text-end col-md-5">{{ __('app.training_location') }} :</label>
                                    <div class="col-md-7">
                                        <p class="form-control-static">{{ $presentiel->training_location->name }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="form-label text-end col-md-5">{{ __('app.cost') }} :</label>
                                    <div class="col-md-7">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <p class="form-control-static">$ {{ $presentiel->cost }}</p>
                                            </div>
                                            <div class="col-md-7 text-end">
                                                <a href="#" class="btn btn-xs btn-info" data-id="{{ $presentiel->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-view-training-cost">
                                                    <i class="ti ti-eye fs-4"></i>
                                                    {{ __('app.view') }}
                                                </a>
                                                <a href="#" class="btn btn-xs btn-primary" data-id="{{ $presentiel->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-add-training-cost">
                                                    <i class="ti ti-circle-plus fs-4"></i>
                                                    {{ __('app.add') }}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="form-label text-end col-md-5">{{ __('app.duration') }} (H:m) :</label>
                                    <div class="col-md-7">
                                        <p class="form-control-static">{{ $presentiel->duration }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="form-label text-end col-md-5">{{ __('app.assignment_date') }} :</label>
                                    <div class="col-md-7">
                                        <p class="form-control-static">{{ $presentiel->start_date }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="form-label text-end col-md-5">{{ __('app.due_date') }} :</label>
                                    <div class="col-md-7">
                                        <p class="form-control-static">{{ $presentiel->end_date }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="form-label text-end col-md-5">{{ __('app.start_time') }} :</label>
                                    <div class="col-md-7">
                                        <p class="form-control-static">{{ $presentiel->time_start }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="form-label text-end col-md-5">{{ __('app.stop_time') }} :</label>
                                    <div class="col-md-7">
                                        <p class="form-control-static">{{ $presentiel->time_stop }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="form-label text-end col-md-5">{{ __('app.documents') }} :</label>
                                    <div class="col-md-7">
                                        @foreach ($documents as $document_name => $document_path)
                                        @php
                                        $link_path = route('other.download', [$locale, $document_name]);
                                        $action = route('presentiel.file.delete', [$locale, $document_name]);
                                        $id = $presentiel->id;
                                        $name = $document_name;
                                        $message_question = __('message.training_confirm_delete_file');
                                        $message_warning = '';
                                        @endphp
                                        <p class="form-control-static">
                                            <a href="{{ $link_path }}">{{ $document_name }}</a>
                                            <a href="{{ $link_path }}" class="text-primary edit">
                                                <i class="ti ti-download fs-5"></i>
                                            </a>
                                            <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ $name }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete">
                                                <i class="ti ti-trash fs-5"></i>
                                            </a>
                                        </p>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="form-label text-end col-md-5">{{ __('app.completed_follow_up_actions') }} :</label>
                                    <div class="col-md-7">
                                        <p class="form-control-static">
                                            @if ($presentiel->followup)
                                            <i class="ti ti-square-check fs-5 text-success"></i>
                                            @else
                                            <i class="ti ti-square-x fs-5 text-danger"></i>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="form-label text-end col-md-5">{{ __('app.comments_notes') }} :</label>
                                    <div class="col-md-7">
                                        <p class="form-control-static">{{ $presentiel->comments }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="form-label text-end col-md-5">{{ __('app.max_attendancy') }} :</label>
                                    <div class="col-md-7">
                                        <p class="form-control-static">{{ $presentiel->training->max_attendancy }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="card">
            <div class="card-header text-bg-primary">
                <div class="row mb-0">
                    <div class="col-md-6">
                        <h5 class="text-white">{{ __('app.activities') }}</h5>
                    </div>
                    <div class="col-md-6 text-end">
                        {{ __('app.showing') }} <b>1-{{ count($activities_presentiel) }}</b> {{ __('app.of') }} <b>{{ count($activities_presentiel) }}</b> {{ __('app.items') }}
                    </div>
                </div>
            </div>
            <br />
            <div class="{{ $setting->table_div_class }}">
                <table class="{{ $setting->table_class }}" id="training-module-list">
                    <thead class="{{ $setting->table_thead_class }}">
                        <tr>
                            <th class="table-reference">#</th>
                            <th>{{ __("app.trainer") }}</th>
                            <th>{{ __("app.type") }}</th>
                            <th>{{ __("app.date") }}</th>
                            <th>{{ __("app.status") }}</th>
                            <th>{{ __("app.duration") }}</th>
                            <th>{{ __("app.notes") }}</th>
                            <th>{{ __("app.assigned_to") }}</th>
                            <th class="table-actions">{{ __("app.actions") }}</th>
                        </tr>
                    </thead>
                    <tbody class="{{ $setting->table_tbody_class }}">
                        @foreach ($activities_presentiel as $activity_presentiel)
                        <tr data-id="{{ $activity_presentiel->id }}">
                            <td class="table-reference">{{ $activity_presentiel->id }}</td>
                            <td>{{ $activity_presentiel->trainer->lname }} {{ $activity_presentiel->trainer->fname }}</td>
                            <td>{{ __('app.' . ($activity_presentiel->type ? : 'none')) }}</td>
                            <td>{{ $activity_presentiel->date }}</td>
                            <td>{{ __('app.' . ($activity_presentiel->status ? : 'none')) }}</td>
                            <td>{{ $activity_presentiel->duration }}</td>
                            <td>{{ $activity_presentiel->notes }}</td>
                            <td>
                                @foreach ($activity_presentiel->activities as $activity)
                                @php
                                $action = route('activity.destroy', [$locale, $presentiel->id]);
                                $id = $activity->id;
                                $name = $activity->name;
                                $message_question = __('message.confirmation_delete_item');
                                $message_warning = "";
                                @endphp
                                <div class="row">
                                    <div class="col-md-12">
                                        <a href="#" class="text-primary edit form-activity-edit" data-id="{{ $activity->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-activity" id="modal-dialog-activity">
                                            <i class="ti ti-edit fs-5"></i>
                                        </a>
                                        <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ $name }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-primary delete">
                                            <i class="ti ti-trash fs-5 text-danger"></i>
                                        </a>
                                        {{ $activity->assigned_training->user->fname }}
                                        {{ $activity->assigned_training->user->lname }}
                                        [{{ $activity->assigned_training->user->ref }}]
                                    </div>
                                </div>
                                @endforeach
                            </td>
                            @php
                            $action = route('activity-presentiel.destroy', [$locale, $presentiel->id]);
                            $id = $activity_presentiel->id;
                            $name = $activity_presentiel->name;
                            $message_question = __('message.confirmation_delete_item');
                            $message_warning = "";
                            @endphp
                            <td class="table-actions sticky-search-button">
                                <a href="{{ route('activity-presentiel.done', [$locale, $activity_presentiel->id]) }}" class="text-success edit form-activity-presentiel-edit">
                                    <i class="ti ti-check fs-5"></i>
                                </a>
                                <a href="#" class="text-primary edit form-activity-presentiel-edit" data-id="{{ $activity_presentiel->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-activity-presentiel" id="modal-dialog-activity-presentiel-edit">
                                    <i class="ti ti-edit fs-5"></i>
                                </a>
                                <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ $name }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-primary delete">
                                    <i class="ti ti-trash fs-5 text-danger"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <br />
        </div>
        <div class="card">
            <div class="card-header text-bg-primary">
                <div class="row mb-0">
                    <div class="col-md-6">
                        <h5 class="text-white">{{ __('users.users') }}</h5>
                    </div>
                    <div class="col-md-6 text-end">
                        {{ __('app.showing') }} <b>1-{{ count($presentiel->trainees) }}</b> {{ __('app.of') }} <b>{{ count($presentiel->trainees) }}</b> {{ __('app.items') }}
                    </div>
                </div>
            </div>
            <br />
            <div class="{{ $setting->table_div_class }}">
                <table class="{{ $setting->table_class }}" id="training-module-list">
                    <thead class="{{ $setting->table_thead_class }}">
                        <tr>
                            <th>{{ __("app.last_name") }}</th>
                            <th>{{ __("app.first_name") }}</th>
                            <th>{{ __("app.matricule_id") }}</th>
                            <th>{{ __("app.department") }}</th>
                            <th>{{ __("app.employer") }}</th>
                            <th>{{ __("app.status") }}</th>
                            <th>{{ __("app.employer_category") }}</th>
                            <th>{{ __("app.score") }}</th>
                            <th class="table-actions">{{ __("app.actions") }}</th>
                            @if ($presentiel->training->form_id)
                            <th class="table-actions">{{ __("app.form") }}</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="{{ $setting->table_tbody_class }}">
                        @foreach ($assigned_training as $assign_training)
                        <tr data-id="{{ $assign_training->user->id }}">
                            <td>{{ $assign_training->user->lname }}</td>
                            <td>{{ $assign_training->user->fname }}</td>
                            <td>{{ $assign_training->user->ref }}</td>
                            <td>{{ $assign_training->user->Department->name }}</td>
                            <td>{{ $assign_training->user->employer->name }}</td>
                            <td>
                                @if ($assign_training->user->status)
                                <i class="ti ti-circle-check fs-5 text-success"></i>
                                @else
                                <i class="ti ti-circle-x fs-5 text-danger"></i>
                                @endif
                            </td>
                            <td>{{ $assign_training->user->employe_category->name }}</td>
                            <td>0</td>
                            @php
                            $action = route('presentiel.destroy-trainee', [$locale, $presentiel->id]);
                            $id = $assign_training->id;
                            $name = $assign_training->user->lname . ' ' . $assign_training->user->fname;
                            $message_question = __('message.confirmation_delete_item');
                            $message_warning = "";
                            @endphp
                            <td class="table-actions sticky-search-button">
                                @if ($assign_training->attest_date)
                                <a href="{{ route('assigned-training.attestation-remove', [$locale, $presentiel->id, $assign_training->id]) }}" class="text-primary edit form-tra-edit">
                                    <i class="ti ti-star fs-5 text-success"></i>
                                </a>
                                @else
                                <a href="#" class="text-primary edit form-assigned-training-edit" data-id="{{ $assign_training->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-assigned-training">
                                    <i class="ti ti-star fs-5 text-danger"></i>
                                </a>
                                @endif
                                @if (!$assign_training->user_form_id)
                                <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ $name }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-primary delete">
                                    <i class="ti ti-trash fs-5 text-danger"></i>
                                </a>
                                @endif
                            </td>
                            @if ($presentiel->training->form_id)
                            <td class="table-actions sticky-search-button">
                                @if ($assign_training->user_form_id)
                                @php
                                $action = route('presentiel.destroy-user-form', [$locale, $presentiel->id]);
                                $id = $assign_training->user_form_id;
                                $name = $assign_training->user_form->form->name;
                                $message_question = __('message.confirmation_delete_item');
                                $message_warning = "";
                                @endphp
                                <a href="{{ route('user-form.view-form', [$locale, $assign_training->id]) }}" class="text-primary view">
                                    <i class="ti ti-eye fs-5"></i>
                                </a>
                                <a href="{{ route('user-form.edit-form', [$locale, $assign_training->id]) }}" class="text-primary edit">
                                    <i class="ti ti-edit fs-5"></i>
                                </a>
                                <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ $name }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-primary delete">
                                    <i class="ti ti-trash fs-5"></i>
                                </a>
                                @else
                                <a href="{{ route('user-form.create-presentiel', [$locale, $assign_training->id]) }}" class="text-success">
                                    <i class="ti ti-plus fs-5"></i>
                                </a>
                                @endif
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <br />
        </div>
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
                                <h5>{{ __('app.max_attendancy') }} : <span id="number_attendancy">0</span>/{{ $presentiel->training->max_attendancy }}</h5>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-label">
                                <label for="trainee_id">{{ __('app.trainees')}} : </label>
                            </div>
                            <div class="form-floating mb-3">
                                <select class="form-select select2" name="trainee_id[]" id="trainee_id" aria-label="{{ __('app.trainer') }}" multiple>
                                    <!-- <option>{{ __('app.select') }} {{ __('app.trainees') }} ...</option> -->
                                    @foreach ($trainees as $trainee)
                                    @php $selected = in_array($trainee->id, $selected_trainees) ? 'selected' : ''; @endphp
                                    <option value="{{ $trainee->id }}" {{ $selected }}>[{{ $trainee->ref}}] {{ $trainee->fname}} {{ $trainee->lname}}</option>
                                    @endforeach
                                </select>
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
                            <div class="dropzone" id="dropzone-documents">
                                <div class="dz-button" type="button">{{ __('app.drag_drop_files_here') }}</div>
                            </div>
                            <br />
                            <input class="form-control" id="documents" name="documents[]" type="file" placeholder="{{ __('app.select_files') }}" multiple />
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
                    _token: '{{ csrf_token() }}',
                    id: id,
                    model: 'Activity',
                    duration: 'second',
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
                    _token: '{{ csrf_token() }}',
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
                    _token: '{{ csrf_token() }}',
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

        $("a#modal-dialog-activity-presentiel-create").click(function() {
            $("#activity_presentiel_date").removeAttr("disabled");
            $("#activity_presentiel_type").removeAttr("disabled");
        });

        $("a#modal-dialog-activity-presentiel-edit").click(function() {
            $("#activity_presentiel_date").attr("disabled", true);
            $("#activity_presentiel_type").attr("disabled", true);
        });
    });
</script>

@endsection