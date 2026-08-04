@extends('layouts.app-bo')
@section('title', __('users.duplicate') . ' : ' . $user1->uid . '|' . $user2->uid)
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-start">
                        <h4>{{ __('users.duplicate') }}</h4>
                    </div>
                    <div class="col-md-4 text-center">
                        <h4>{{ $user1->uid }} &nbsp; <span class="text-info"> | </span> &nbsp; {{ $user2->uid }}</h4>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="{{ route('users.duplicate-find', [$locale, $user1->id]) }}" class="btn btn-info">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
                <hr/>
                <div class="row">
                    <div class="col-md-6 text-start">
                        @php 
                        $action = route('users.destroy.delete', [$locale, $user1->id]);
                        $id = $user1->id;
                        $name = $user1->uid;
                        $message_question = __('message.confirmation_delete_item');
                        $message_warning = __('users.this_action_is_not_reversible');
                        @endphp 
                        <button class="btn btn-success m-1 dialog-confirmation" type="button" data-action="copy_personnal" data-type="1to2" data-bs-toggle="modal" data-bs-target="#modal-dialog-confirmation">
                            {{ __('users.copy_personal_informations') }} &nbsp; 
                            <i class="fa fa-arrow-right fs-4"></i>
                        </button>
                        <button class="btn btn-info m-1 dialog-confirmation" type="button" data-action="move_competency" data-type="1to2" data-bs-toggle="modal" data-bs-target="#modal-dialog-confirmation">
                            {{ __('users.move_user_competency') }} &nbsp; 
                            <i class="fa fa-arrow-right fs-4"></i>
                        </button>
                        <br/>
                        <button class="btn btn-warning m-1 dialog-confirmation" type="button" data-action="move_training" data-type="1to2" data-bs-toggle="modal" data-bs-target="#modal-dialog-confirmation">
                            {{ __('users.move_training_informations') }} &nbsp; 
                            <i class="fa fa-arrow-right fs-4"></i>
                        </button>
                        <button class="btn btn-danger m-1" type="button" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ addslashes($message_warning) }}', '{{ addslashes($message_question) }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                            {{ __('users.delete_user') }} &nbsp; 
                            <i class="ti ti-x fs-3"></i>
                        </button>
                    </div>
                    <div class="col-md-6 text-end">
                        @php 
                        $action = route('users.destroy.delete', [$locale, $user2->id]);
                        $id = $user2->id;
                        $name = $user2->uid;
                        $message_question = __('message.confirmation_delete_item');
                        $message_warning = __('users.this_action_is_not_reversible');
                        @endphp 
                        <button class="btn btn-info m-1 dialog-confirmation" type="button" data-action="move_competency" data-type="2to1" data-bs-toggle="modal" data-bs-target="#modal-dialog-confirmation">
                            <i class="fa fa-arrow-left fs-4"></i> &nbsp; 
                            {{ __('users.move_user_competency') }}
                        </button>
                        <button class="btn btn-success m-1 dialog-confirmation" type="button" data-action="copy_personnal" data-type="2to1" data-bs-toggle="modal" data-bs-target="#modal-dialog-confirmation">
                            <i class="fa fa-arrow-left fs-4"></i> &nbsp; 
                            {{ __('users.copy_personal_informations') }}
                        </button>
                        <br/>
                        <button class="btn btn-danger m-1" type="button" type="button" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ addslashes($message_warning) }}', '{{ addslashes($message_question) }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                            <i class="ti ti-x fs-3"></i> &nbsp; 
                            {{ __('users.delete_user') }}
                        </button>
                        <button class="btn btn-warning m-1 dialog-confirmation" type="button" data-action="move_training" data-type="2to1" data-bs-toggle="modal" data-bs-target="#modal-dialog-confirmation">
                            <i class="fa fa-arrow-left fs-4"></i> &nbsp; 
                            {{ __('users.move_training_informations') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach ($users as $i => $user)
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <div class="row">
                            <div class="col-md-6 text-start fw-bold">
                                {{ __('users.personal_informations') }}
                            </div>
                            <div class="col-md-6 text-end">
                                [{{ $user->uid }}]
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover table-sm table-bordered text-nowrap">
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-muted" width="40%">{{ __('users.id_matricule_num') }}</td>
                                    <td class="border-end" width="60%">{{ $user->uid }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('users.last_name') }}</td>
                                    <td class="border-end">{{ $user->lname }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('users.first_name') }}</td>
                                    <td class="border-end">{{ $user->fname }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('users.username') }}</td>
                                    <td class="border-end">{{ $user->username }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('users.role') }}</td>
                                    <td class="border-end">{{ __('users.'.optional(optional($user->role_user)->role)->name )}}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('users.status') }}</td>
                                    <td class="border-end">{{ in_array($user->status, \App\Models\User::STATUSES_ACTIVE) ? __('users.active') : ($user->status == -10 ? __('app.blocked') : __('users.inactive')) }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('users.corporate_e_mail') }}</td>
                                    <td class="border-end">{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('users.personal_e_mail') }}</td>
                                    <td class="border-end">{{ $user->email2 }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('users.date_of_birth') }}</td>
                                    <td class="border-end">{{ $user->dateofbirth }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('users.nas') }}</td>
                                    <td class="border-end">{{ $user->nas }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('users.datestart') }}</td>
                                    <td class="border-end">{{ $user->datestart }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('users.datestop') }}</td>
                                    <td class="border-end">{{ $user->datestop }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('users.employer') }}</td>
                                    <td class="border-end">{{ $user->employer->name ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('users.department') }}</td>
                                    <td class="border-end">{{ $user->department->name ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('users.sub_department') }}</td>
                                    <td class="border-end">{{ $user->subdepartment->name ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('users.location_division') }}</td>
                                    <td class="border-end">{{ $user->location->name ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('users.job') }}</td>
                                    <td class="border-end">{{ $user->work->name ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('users.team') }}</td>
                                    <td class="border-end">{{ $user->team->name ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('users.section') }}</td>
                                    <td class="border-end">{{ $user->section->name ?? '' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card" id="user-training-{{ $i }}">
                    <div class="card-header bg-warning text-white">
                        <div class="row">
                            <div class="col-md-6 text-start fw-bold">
                                {{ __('users.training_informations') }}
                            </div>
                            <div class="col-md-6 text-end">
                                [{{ $user->uid }}]
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover table-sm table-bordered">
                            <tbody>
                                <tr>
                                    <th>{{ __('app.category') }}</th>
                                    <th>{{ __('app.prefix') }}</th>
                                    <th>{{ __('app.training') }}</th>
                                </tr>
                                @php $count = 0; @endphp
                                @foreach ($i == 1 ? $trainings_user1 : $trainings_user2 as $training)
                                <tr>
                                    <td nowrap>{{ __('menus.' . $training->category->code) }}</td>
                                    <td>{{ $training->prefix }}</td>
                                    <td>{{ $training->name }}</td>
                                </tr>
                                @php $count++; @endphp
                                @endforeach
                                <tr>
                                    <th colspan="3">
                                        @if ($count) 
                                            {{ $count }} {{ __('app.trainings') }}
                                        @else 
                                            {{ __('pagination.No results found') }}
                                        @endif
                                    </th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card" id="user-competency-{{ $i }}">
                    <div class="card-header bg-info text-white">
                        <div class="row">
                            <div class="col-md-6 text-start fw-bold">
                                {{ __('users.user_competency') }}
                            </div>
                            <div class="col-md-6 text-end">
                                [{{ $user->uid }}]
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover table-sm table-bordered">
                            <tbody>
                                <tr>
                                    <th>{{ __('users.competency') }}</th>
                                    <th>{{ __('users.prefix') }}</th>
                                    <th>{{ __('users.service') }}</th>
                                    <th>{{ __('users.issue_date') }}</th>
                                    <th class="text-center">{{ __('users.Validity_in_years') }}</th>
                                </tr>
                                @php $count = 0; @endphp
                                @foreach ($i == 1 ? $competencies_user1 : $competencies_user2 as $competency_user)
                                <tr>
                                    <td>{{ $competency_user->competency->name }}</td>
                                    <td>{{ $competency_user->competency->prefix }}</td>
                                    <td>{{ $competency_user->service->name ?? '' }}</td>
                                    <td>{{ $competency_user->date }}</td>
                                    <td class="text-center">{{ $competency_user->validity }}</td>
                                </tr>
                                @php $count++; @endphp
                                @endforeach
                                <tr>
                                    <th colspan="5">
                                        @if ($count) 
                                            {{ $count }} {{ __('users.competencies') }}
                                        @else 
                                            {{ __('pagination.No results found') }}
                                        @endif
                                    </th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
</div>

<!-- Modal dialog confirmation -->
<form action="{{ route('users.duplicate-handle.store', [$locale]) }}" method="POST" id="modal-dialog-confirmation-form">
    @csrf
    <input type="hidden" id="form-id1" name="id1" value="{{ $user1->id }}">
    <input type="hidden" id="form-id2" name="id2" value="{{ $user2->id }}">
    <input type="hidden" id="form-type" name="type" value="">
    <input type="hidden" id="form-action" name="action" value="">
    <div id="modal-dialog-confirmation" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-confirmation-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header text-white" id="confirmation-header">
                    <h4 class="modal-title text-white">
                        {{ __('message.confirmation') }} : <span id="confirmation-title"></span>
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="confirmation-message" style="font-size:20px;">
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn bg-primary-subtle text-primary">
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
        let training_height1 = $("#user-training-1").height();
        let training_height2 = $("#user-training-2").height();
        let training_height = training_height1 > training_height2 ? training_height1 : training_height2;
        $("#user-training-1").height(training_height)
        $("#user-training-2").height(training_height);

        let competency_height1 = $("#user-competency-1").height();
        let competency_height2 = $("#user-competency-2").height();
        let competency_height = competency_height1 > competency_height2 ? competency_height1 : competency_height2;
        $("#user-competency-1").height(competency_height)
        $("#user-competency-2").height(competency_height);

        $("button.dialog-confirmation").click(function() {
            let type = $(this).data('type');
            let action = $(this).data('action');
            let uid_src = type == "1to2" ? "{{ $user1->uid }}" : "{{ $user2->uid }}";
            let uid_dst = type == "2to1" ? "{{ $user1->uid }}" : "{{ $user2->uid }}";
            $("#form-type").val(type);
            $("#form-action").val(action);
            let confirmation_message = $("#confirmation-message");
            let confirmation_title = $("#confirmation-title");
            let confirmation_header = $("#confirmation-header");
            let message = "";
            let title = "";
            let header = "modal-header modal-colored-header text-white";
            if (action == 'copy_personnal') {
                message = "{{ __('users.message_copy_personnal_informations') }}";
                title = "{{ __('users.copy_personal_informations') }}";
                header = header + ' bg-success';
            } else if (action == 'move_training') {
                message = "{{ __('users.message_move_training_informations') }}";
                title = "{{ __('users.move_training_informations') }}";
                header = header + ' bg-warning';
            } else if (action == 'move_competency') {
                message = "{{ __('users.message_move_user_competency') }}";
                title = "{{ __('users.move_user_competency') }}";
                header = header + ' bg-info';
            }
            message = message.replace('[UID_SCR]', '<b>' + uid_src + '</b>');
            message = message.replace('[UID_DST]', '<b>' + uid_dst + '</b>');
            confirmation_message.html(message);
            confirmation_title.html(title);
            confirmation_header.attr('class', header);
        });
    });
</script>
@endsection