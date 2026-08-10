@php $is_modal = $is_modal ?? false; @endphp
<style>
    .presentiel-edit-field
    {
        display: none;
    }
</style>
<div class="card">
    <form class="form-horizontal" method="POST" action="{{ route('presentiel.store', [$locale]) }}">
        @csrf
        <input type="hidden" name="presentiel_id" value="{{ $presentiel->id }}" />
        <div class="card-header text-bg-primary">
            <div class="row mb-0">
                <div class="col-md-6">
                    <h5 class="text-white">{{ __('app.training_details') }}</h5>
                </div>
                <div class="col-md-6 text-end">
                    @if (!$is_modal)
                    <a href="javascript:void(0)" class="text-white presentiel-view ms-2" title="{{ __('app.view') }}" data-bs-toggle="tooltip">
                        <i class="ti ti-eye fs-5"></i>
                    </a>
                    <a href="javascript:void(0)" class="text-white presentiel-edit ms-2" title="{{ __('app.edit') }}" data-bs-toggle="tooltip">
                        <i class="ti ti-pencil fs-5"></i>
                    </a>
                    <a href="javascript:void(0)" class="text-white presentiel-cancel ms-2" title="{{ __('app.cancel') }}" data-bs-toggle="tooltip">
                        <i class="ti ti-circle-letter-x fs-5"></i>
                    </a>
                    <button type="submit" class="text-white presentiel-save ms-2" title="{{ __('app.save') }}" data-bs-toggle="tooltip" style="all: unset; cursor: pointer;">
                        <i class="ti ti-device-floppy fs-5"></i>
                    </button>
                    @endif
                </div>
            </div>
        </div>
    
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
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="form-label text-end col-md-5">{{ __('app.trainer') }} :</label>
                            <div class="col-md-7">
                                <p class="presentiel-view-field form-control-static">{{ $presentiel->trainer->fname }} {{ $presentiel->trainer->lname }}</p>
                                <p class="presentiel-edit-field">
                                    <select class="form-select select2" id="trainer_id" name="trainer_id" aria-label="{{ __('app.trainer') }}" required>
                                        <option value="">{{ __('app.select') }} ...</option>
                                        @foreach ($trainers as $trainer)
                                        <option value="{{ $trainer->id }}" {{ $trainer->id == $presentiel->trainer_id ? 'selected' : '' }}>{{ $trainer->fname}} {{ $trainer->lname}} ({{ $trainer->training_institution}}) @if (!$trainer->user_id) [Ext]@endif</option>
                                        @endforeach
                                    </select>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="form-label text-end col-md-5">{{ __('app.training_location') }} :</label>
                            <div class="col-md-7">
                                <p class="presentiel-view-field form-control-static">{{ $presentiel->training_location->name }}</p>
                                <p class="presentiel-edit-field">
                                    <select class="form-select select2" id="training_location_id" name="training_location_id" aria-label="{{ __('app.training_location') }}">
                                        <option value="">{{ __('app.select') }} ...</option>
                                        @foreach ($training_locations as $training_location)
                                        <option value="{{ $training_location->id }}" {{ $training_location->id == $presentiel->training_location_id ? 'selected' : '' }}>{{ $training_location->name}}</option>
                                        @endforeach
                                    </select>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="form-label text-end col-md-5">{{ __('app.cost') }} :</label>
                            <div class="col-md-7">
                                <div class="row">
                                    <div class="col-md-5">
                                        <p class="form-control-static">$ {{ $presentiel->cost }}</p>
                                    </div>
                                    <div class="col-md-7 text-end">
                                        @if (!$is_modal)
                                        <a href="javascript:void(0)" id="training-cost-view" class="btn btn-xs btn-info" data-id="{{ $presentiel->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-training-cost-view">
                                            <i class="ti ti-eye fs-4"></i>
                                            {{ __('app.view') }}
                                        </a>
                                        <a href="javascript:void(0)" id="training-cost-add" class="btn btn-xs btn-primary" data-id="{{ $presentiel->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-training-cost-add">
                                            <i class="ti ti-circle-plus fs-4"></i>
                                            {{ __('app.add') }}
                                        </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="form-label text-end col-md-5">{{ __('app.duration') }} (H:m) :</label>
                            <div class="col-md-7">
                                <p class="presentiel-view-field form-control-static">{{ $presentiel->duration }}</p>
                                <p class="presentiel-edit-field">
                                    <input type="time" class="form-control" id="duration" name="duration" value="{{ $presentiel->duration }}" placeholder="{{ __('app.duration') }}" />
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="form-label text-end col-md-5">{{ __('app.assignment_date') }} :</label>
                            <div class="col-md-7">
                                <p class="presentiel-view-field form-control-static">{{ $presentiel->start_date }}</p>
                                <p class="presentiel-edit-field">
                                    <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date') ? : (isset($presentiel) ? $presentiel->start_date : '') }}" placeholder="{{ __('app.assignment_date') }}" required />
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="form-label text-end col-md-5">{{ __('app.due_date') }} :</label>
                            <div class="col-md-7">
                                <p class="presentiel-view-field form-control-static">{{ $presentiel->end_date }}</p>
                                <p class="presentiel-edit-field">
                                    <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" value="{{ old('end_date') ? : (isset($presentiel) ? $presentiel->end_date : '') }}" placeholder="{{ __('app.due_date') }}" required />
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="form-label text-end col-md-5">{{ __('app.start_time') }} :</label>
                            <div class="col-md-7">
                                <p class="presentiel-view-field form-control-static">{{ $presentiel->time_start }}</p>
                                <p class="presentiel-edit-field">
                                    <input type="time" class="form-control @error('time_start') is-invalid @enderror" id="time_start" name="time_start" value="{{ old('time_start') ? : (isset($presentiel) ? $presentiel->time_start : '') }}" placeholder="{{ __('app.start_time') }}" />
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="form-label text-end col-md-5">{{ __('app.stop_time') }} :</label>
                            <div class="col-md-7">
                                <p class="presentiel-view-field form-control-static">{{ $presentiel->time_stop }}</p>
                                <p class="presentiel-edit-field">
                                    <input type="time" class="form-control @error('time_stop') is-invalid @enderror" id="time_stop" name="time_stop" value="{{ old('time_stop') ? : (isset($presentiel) ? $presentiel->time_stop : '') }}" placeholder="{{ __('app.stop_time') }}" />
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="form-label text-end col-md-5">{{ __('app.documents') }} :</label>
                            <div class="col-md-7">
                                @foreach ($documents as $document_name => $document_path)
                                @php
                                $id = $presentiel->id;
                                $link_path = route('other.download', [$locale, $document_name, $id]);
                                $action = route('presentiel.file.delete', [$locale, $document_name]);
                                $name = $document_name;
                                $message_question = __('message.training_confirm_delete_file');
                                $message_warning = '';
                                @endphp
                                <p class="form-control-static">
                                    <a href="{{ $link_path }}">{{ $document_name }}</a>
                                    <a href="{{ $link_path }}" class="text-primary edit" data-bs-toggle-tooltip="{{ __('app.download') }}">
                                        <i class="ti ti-download fs-5"></i>
                                    </a>
                                    <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                                        <i class="ti ti-trash fs-5"></i>
                                    </a>
                                </p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @if (!$is_modal)
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="form-label text-end col-md-5">{{ __('app.completed_follow_up_actions') }} :</label>
                            <div class="col-md-7">
                                <p class="presentiel-view-field form-control-static">
                                    @if ($presentiel->followup)
                                    <i class="ti ti-square-check fs-5 text-success"></i>
                                    @else
                                    <i class="ti ti-square-x fs-5 text-danger"></i>
                                    @endif
                                </p>
                                <p class="presentiel-edit-field">
                                    <input type="checkbox" class="form-check-input" id="followup" name="followup" value="1" placeholder="{{ __('app.completed_follow_up_actions') }}" {{ $presentiel->followup ? 'checked' : '' }}/>
                                </p>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if (!$is_modal)
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="form-label text-end col-md-5">{{ __('app.comments_notes') }} :</label>
                            <div class="col-md-7">
                                <p class="presentiel-view-field form-control-static">{{ $presentiel->comments }}</p>
                                <p class="presentiel-edit-field">
                                    <textarea class="form-control" id="comments" name="comments" placeholder="{{ __('app.comments_notes') }}">{{ old('comments') ? : (isset($presentiel) ? $presentiel->comments : '') }}</textarea>
                                </p>
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="col-md-6">
                        <div class="form-group row">
                            @php
                            $now_attendancy = count($assigned_training);
                            $max_attendancy = $presentiel->training->max_attendancy;
                            @endphp
                            <label class="form-label text-end col-md-5">{{ __('app.max_attendancy') }} :</label>
                            <div class="col-md-7">
                                <p class="presentiel-view-field form-control-static {{ $now_attendancy <= $max_attendancy ? 'text-success' : 'text-danger' }}">
                                    {{ $now_attendancy }} / {{ $max_attendancy }}
                                </p>
                                <p class="presentiel-edit-field">
                                    <input type="number" class="form-control" id="max_attendancy" name="max_attendancy" value="{{ old('max_attendancy') ? : (isset($presentiel) ? $presentiel->training->max_attendancy : '') }}" placeholder="{{ __('app.max_attendancy') }}" disabled/>
                                </p>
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
                {{ __('app.Total') }} <b>{{ count($activities_presentiel) }}</b> {{ __('app.items') }}
            </div>
        </div>
    </div>
    <br />
    <div class="{{ $setting->table_div_class }}">
        <table class="{{ $setting->table_class }}" id="training-module-list">
            <thead class="{{ $setting->table_thead_class }}">
                <tr>
                    <th class="table-reference" style="display: none;">#</th>
                    <th>{{ __("app.trainer") }}</th>
                    <th>{{ __("app.type") }}</th>
                    <th>{{ __("app.date") }}</th>
                    <th>{{ __("app.status") }}</th>
                    <th>{{ __("app.duration") }}</th>
                    <th>{{ __("app.notes") }}</th>
                    <th>{{ __("app.assigned_to") }}</th>
                    @if (!$is_modal)
                    <th class="table-actions">{{ __("app.actions") }}</th>
                    @endif
                </tr>
            </thead>
            <tbody class="{{ $setting->table_tbody_class }}">
                @foreach ($activities_presentiel as $activity_presentiel)
                <tr data-id="{{ $activity_presentiel->id }}">
                    <td class="table-reference" style="display: none;">{{ $activity_presentiel->id }}</td>
                    <td>{{ $activity_presentiel->trainer->lname }} {{ $activity_presentiel->trainer->fname }}</td>
                    <td class="bg-{{ $activity_presentiel->type == 'Theory' ? 'primary' : 'info' }}">{{ __('app.' . ($activity_presentiel->type ? : 'none')) }}</td>
                    <td>{{ $activity_presentiel->date }}</td>
                    <td class="bg-{{ $activity_presentiel->status == 'Completed' ? 'success' : 'warning' }}">{{ __('app.' . ($activity_presentiel->status ? : 'none')) }}</td>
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
                                @if (!$is_modal)
                                <a href="#" class="text-primary edit form-activity-edit" data-id="{{ $activity->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-activity" data-bs-toggle-tooltip="{{ __('title.edit') }}">
                                    <i class="ti ti-edit fs-5"></i>
                                </a>
                                <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                                    <i class="ti ti-trash fs-5 text-danger"></i>
                                </a>
                                @endif
                                {{ $activity->assigned_training->user->fname }}
                                {{ $activity->assigned_training->user->lname }}
                                [{{ $activity->assigned_training->user->uid }}]
                            </div>
                        </div>
                        @endforeach
                    </td>
                    @if (!$is_modal)
                    @php
                    $action = route('activity-presentiel.destroy', [$locale, $presentiel->id]);
                    $id = $activity_presentiel->id;
                    $name = $activity_presentiel->name;
                    $message_question = __('message.confirmation_delete_item');
                    $message_warning = "";
                    @endphp
                    <td class="table-actions sticky-search-button">
                        @if ($activity_presentiel->status != 'Completed')
                        <a href="{{ route('activity-presentiel.done', [$locale, $activity_presentiel->id]) }}" class="text-success edit form-activity-presentiel-edit" data-bs-toggle-tooltip="{{ __('title.complete') }}">
                            <i class="ti ti-check fs-5"></i>
                        </a>
                        @endif
                        <a href="#" class="text-primary edit form-activity-presentiel-edit" data-id="{{ $activity_presentiel->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-activity-presentiel" id="modal-dialog-activity-presentiel-edit" data-bs-toggle-tooltip="{{ __('title.edit') }}">
                            <i class="ti ti-edit fs-5"></i>
                        </a>
                        <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                            <i class="ti ti-trash fs-5 text-danger"></i>
                        </a>
                    </td>
                    @endif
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
                {{ __('app.Total') }} <b>{{ count($assigned_training) }}</b> {{ __('app.items') }}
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
                    @if (!$is_modal)
                    <th>{{ __("app.department") }}</th>
                    <th>{{ __("app.employer") }}</th>
                    <th>{{ __("app.status") }}</th>
                    <th>{{ __("app.employer_category") }}</th>
                    @endif
                    <th>{{ __("app.score") }}</th>
                    @if (!$is_modal)
                    <th class="table-actions">{{ __("app.actions") }}</th>
                    @if ($presentiel->training->form_id || $form)
                    <th class="table-actions">{{ __("app.form") }}</th>
                    @endif
                    @endif
                </tr>
            </thead>
            <tbody class="{{ $setting->table_tbody_class }}">
                @foreach ($assigned_training as $assign_training)
                <tr data-id="{{ $assign_training->user->id }}">
                    <td>{{ $assign_training->user->lname }}</td>
                    <td>{{ $assign_training->user->fname }}</td>
                    <td>{{ $assign_training->user->uid }}</td>
                    @if (!$is_modal)
                    <td>{{ $assign_training->user->Department->name }}</td>
                    <td>{{ $assign_training->user->employer->name }}</td>
                    <td>
                        @if ($assign_training->user->status)
                        <i class="ti ti-circle-check fs-5 text-success"></i>
                        @else
                        <i class="ti ti-circle-x fs-5 text-danger"></i>
                        @endif
                    </td>
                    <td>{{ $assign_training->user->employee_category->name ?? '' }}</td>
                    @endif
                    <td>0</td>
                    @if (!$is_modal)
                    @php
                    $action = route('presentiel.destroy-trainee', [$locale, $presentiel->id]);
                    $action_cancel = route('presentiel.destroy-trainee', [$locale, $presentiel->id, 'cancel' => 1]);
                    $id = $assign_training->id;
                    $name = $assign_training->user->lname . ' ' . $assign_training->user->fname;
                    $message_question = __('message.confirmation_delete_item');
                    $message_warning = "";
                    $message_question_cancel = __('message.confirm_cancel_session_presentiel');
                    $message_warning_cancel = __('message.confirm_cancel_session_presentiel_message');
                    @endphp
                    <td class="table-actions sticky-search-button">
                        @if ($assign_training->user_training->training_id)
                            @if ($assign_training->attest_date || $assign_training->cert_date)
                            <a href="javascript:void(0)" class="text-primary edit form-tra-edit btn-remove-attestation"
                                data-href="{{ route('assigned-training.attestation-remove', [$locale, $presentiel->id, $assign_training->id]) }}"
                                data-user-name="{{ $assign_training->user->fname ?? '' }} {{ $assign_training->user->lname ?? '' }}"
                                data-bs-toggle="modal" data-bs-target="#modal-confirm-remove-attestation"
                                data-bs-toggle-tooltip="{{ __('title.attestation') }}">
                                <i class="ti ti-star fs-5 text-success"></i>
                            </a>
                            @else
                            <a href="#" class="text-primary edit form-assigned-training-edit" data-id="{{ $assign_training->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-assigned-training" data-bs-toggle-tooltip="{{ __('title.attestation') }}">
                                <i class="ti ti-star fs-5 text-danger"></i>
                            </a>
                            @endif
                            @if (!$assign_training->user_form_id)
                            <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ addslashes($message_warning) }}', '{{ addslashes($message_question) }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                                <i class="ti ti-trash fs-5 text-danger"></i>
                            </a>
                            @endif
                            <a href="#" onclick="set_data_delete('{{ $action_cancel }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ addslashes($message_warning_cancel) }}', '{{ addslashes($message_question_cancel) }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" data-bs-toggle-tooltip="{{ __('title.cancel_and_delete') }}">
                                <i class="ti ti-circle-rectangle fs-5 text-secondary"></i>
                            </a>
                            <a href="#" class="text-warning add form-assigned-training-add-document" data-id="{{ $assign_training->id }}" data-user-name="{{ $assign_training->user->lname }} {{ $assign_training->user->fname }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-document-assigned-training" data-bs-toggle-tooltip="{{ __('app.add_documents') }}">
                                <i class="ti ti-file-plus fs-4"></i>
                            </a>
                            <a href="#" class="text-warning view form-assigned-training-view-document" data-id="{{ $assign_training->id }}" data-user-name="{{ $assign_training->user->lname }} {{ $assign_training->user->fname }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-document-assigned-training-view" data-bs-toggle-tooltip="{{ __('app.attached_documents') }}">
                                <i class="ti ti-files fs-4"></i>
                            </a>
                        @endif
                    </td>
                    @if ($assign_training->user_training->training_id)
                        @if ($presentiel->training->form_id || $form)
                        <td class="table-actions sticky-search-button">
                            @if ($assign_training->user_form_id)
                            @php
                            $action = route('presentiel.destroy-user-form', [$locale, $presentiel->id]);
                            $id = $assign_training->user_form_id;
                            $name = $assign_training->user_form->form->name;
                            $message_question = __('message.confirmation_delete_item');
                            $message_warning = "";
                            @endphp
                            <a href="{{ route('user-form.view-form', [$locale, $assign_training->id]) }}" class="text-primary view" data-bs-toggle-tooltip="{{ __('title.view') }}">
                                <i class="ti ti-eye fs-5"></i>
                            </a>
                            <a href="{{ route('user-form.edit-form', [$locale, $assign_training->id]) }}" class="text-primary edit" data-bs-toggle-tooltip="{{ __('title.edit') }}">
                                <i class="ti ti-edit fs-5"></i>
                            </a>
                            <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ addslashes($message_warning) }}', '{{ addslashes($message_question) }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                                <i class="ti ti-trash fs-5"></i>
                            </a>
                            @else
                            <a href="{{ route('user-form.create-presentiel', [$locale, $assign_training->id]) }}" class="text-success">
                                <i class="ti ti-plus fs-5"></i>
                            </a>
                            @endif
                        </td>
                        @endif
                    @endif
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <br />
</div>

<!-- Modal dialog training cost view -->
<div id="modal-dialog-training-cost-view" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-training-cost-view-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary text-white">
                <h4 class="modal-title text-white">
                    {{ __('message.view_training_cost_analysis') }} : {{ $presentiel->training->name }}
                </h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-body-content-training-cost-view">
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

<!-- Modal dialog training cost add -->
<form action="{{ route('training-cost.store', $locale) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
    @csrf
    <input type="hidden" name="presentiel_id" value="{{ $presentiel->id }}" />
    <div id="modal-dialog-training-cost-add" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-training-cost-add-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-wdata-bs-toggle="tooltip"hite">
                    <h4 class="modal-title text-white">
                        {{ __('message.add_training_cost') }} : {{ $presentiel->training->name }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modal-body-content-training-cost-add">
                    {{ __('message.loading_please_wait') }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-primary">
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
        $("a#training-cost-view").click(function() {
            var id = $(this).data("id");
            $.ajax({
                url: '{{ route("training-cost.list", [$locale]) }}',
                type: 'GET',
                data: {
                    presentiel_id: id
                },
                dataType: 'html',
                success: function(response) {
                    $("#modal-body-content-training-cost-view").html(response);
                }
            });
        });
        $("a#training-cost-add").click(function() {
            var id = $(this).data("id");
            $.ajax({
                url: '{{ route("training-cost.add", [$locale]) }}',
                type: 'GET',
                data: {
                    presentiel_id: id
                },
                dataType: 'html',
                success: function(response) {
                    $("#modal-body-content-training-cost-add").html(response);
                }
            });
        });

        $(".presentiel-edit").show();
        $(".presentiel-view").hide();
        $(".presentiel-cancel").hide();
        $(".presentiel-save").hide();

        $(".presentiel-edit").click(function() {
            $(".presentiel-edit").hide();
            $(".presentiel-view").show();
            $(".presentiel-cancel").show();
            $(".presentiel-save").show();

            $(".presentiel-edit-field").show();
            $(".presentiel-view-field").hide();
        });

        $(".presentiel-view").click(function() {
            $(".presentiel-edit").show();
            $(".presentiel-view").hide();
            $(".presentiel-cancel").hide();
            $(".presentiel-save").hide();

            $(".presentiel-edit-field").hide();
            $(".presentiel-view-field").show();
        });

        $(".presentiel-cancel").click(function() {
            $("#trainer_id").val("{{ $presentiel->trainer_id }}").trigger('change');
            $("#training_location_id").val("{{ $presentiel->training_location_id }}").trigger('change');
            $("#duration").val("{{ $presentiel->duration }}");
            $("#start_date").val("{{ $presentiel->start_date }}");
            $("#end_date").val("{{ $presentiel->end_date }}");
            $("#time_start").val("{{ $presentiel->time_start }}");
            $("#time_stop").val("{{ $presentiel->time_stop }}");
            if ("{{ $presentiel->followup }}" == "1") {
                $("#followup").prop("checked", true);
            } else {
                $("#followup").prop("checked", false);
            }
            $("#comments").html("{{ $presentiel->comments }}");
            $("#max_attendancy").val("{{ $presentiel->training->max_attendancy }}");
        });
    });
</script>

@if ($is_modal)
@php
$now_attendancy = count($assigned_training) ?? 0;
$max_attendancy = $presentiel->training->max_attendancy ?? 0;
@endphp
<script type="text/javascript">
    $(function() {
        setTimeout(function(){
            const start_date = '{{ $presentiel->start_date }}';
            const cur_date = '{{ date("Y-m-d") }}';
            if (cur_date < start_date) {
                const now_attendancy = parseInt('{{ $now_attendancy }}');
                const max_attendancy = parseInt('{{ $max_attendancy }}');
                if (max_attendancy > 0 && now_attendancy >= max_attendancy) {
                    $('#register_participant').hide();
                    $('#message_register_participant').hide();
                    $('#course_has_reached_maximum_capacity').show();
                } else {
                    $('#register_participant').show();
                    $('#message_register_participant').hide();
                    $('#course_has_reached_maximum_capacity').hide();

                    var route = "{{ route('training-demand.create-calendar', [$locale, '__training_id__', '__presentiel_id__']) }}";
                    var training_id = "{{ $presentiel->training->id }}";
                    var presentiel_id = "{{ $presentiel->id }}";
                    var href = route;
                    var href = href.replace('__training_id__', training_id);
                    var href = href.replace('__presentiel_id__', presentiel_id);
                    $("#register_participant").attr("href", href);
                }
            } else {
                $('#register_participant').hide();
                $('#message_register_participant').show();
                $('#course_has_reached_maximum_capacity').hide();
            }
        }, 0);
    });
</script>
@endif