@extends('layouts.app-bo')
@section('title', __("app.assign_training_by_users"))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ $user->fname }} {{ $user->lname }}
                        </h4>
                        <div class="mb-3 card-subtitle"><b> {{ __('users.id_matricule_num') }} : </b> {{ $user->uid }}</div>
                        @if($user->isInactive())
                        <span class="badge bg-danger-subtle text-danger fs-2 py-2 px-3 d-inline-flex flex-column align-items-center text-center" style="font-weight: 500; border-radius: 6px; border: 1px solid rgba(231, 76, 60, 0.2); line-height: 1.3; margin-left: -25px; margin-right: 15px;">
                            <span><i class="ti ti-alert-circle me-1"></i>{{ __('app.user_inactive_cannot_receive_notification_line1') }}</span>
                            <span>{{ __('app.user_inactive_cannot_receive_notification_line2') }}</span>
                        </span>
                        @endif
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('users.view', [$locale, $user->id]) }}" class="btn btn-primary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __('app.go_to_user_folder') }}
                        </a>
                        @php
                            $is_contractor_responsible = $is_contractor_responsible ?? (optional(auth()->user()->role_user)->role_id == 6);
                            $visible_contractor_category_ids = $visible_contractor_category_ids ?? [];
                        @endphp
                        <div class="btn-group">
                            <button class="btn btn-success dropdown-toggle" type="button" id="dropdown_select_solo_training" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ __('app.select_solo_training') }}
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="dropdown_select_solo_training">
                                @foreach ($categories as $category)
                                    @if ($category->id == 8)
                                        @continue
                                    @endif
                                    @if ($is_contractor_responsible && !in_array($category->id, $visible_contractor_category_ids))
                                        @continue
                                    @endif
                                <li>
                                    @if (in_array($category->id, array(7, 9)))
                                    <a href="{{ route('user-form.create', [$locale, $user->id, $category->id]) }}" class="dropdown-item">
                                        {{ __('menus.' . $category->code)}}
                                    </a>
                                    @else
                                    <a href="{{ route('user-training.create', [$locale, $user->id, $category->id]) }}" class="dropdown-item">
                                        {{ __('menus.' . $category->code)}}
                                    </a>
                                    @endif
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        <a href="{{ route('user-training.create-group', [$locale, $user->id, 1]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __('app.select_group_training') }}
                        </a>
                        <a href="{{ route('user-training.create-job-itinerary', [$locale, $user->id, 1]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __('app.select_job_itinerary') }}
                        </a>
                        @if(!$is_contractor_responsible)
                        <a href="{{ route('user-training.create-department', [$locale, $user->id, 1]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __('app.select_department') }}
                        </a>
                        @endif
                        <a href="{{ route('assign-users.list', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <h4 class="mb-4 card-title">{{ __('app.legend') }}</h4>
                    </div>
                    <div class="col-md-8">
                        <div class="row gap-2">
                            <div class="col-md-12">
                                <button type="button" class="btn d-flex bg-primary-subtle w-100 d-block text-primary ">
                                    {{ __('app.training_assigned_at_a_future_date') }}
                                    <span class="badge ms-auto text-bg-primary">{{ 0 }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <ul class="nav nav-pills user-profile-tab" id="assign-user-pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link position-relative rounded-0 active d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="assign-pills-trainings-tab" data-bs-toggle="pill" data-bs-target="#assign-pills-trainings" type="button" role="tab" aria-controls="assign-pills-trainings" aria-selected="true">
                        <i class="ti ti-school me-2 fs-6"></i>
                        <span class="d-none d-md-block">{{ __('app.training') }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="assign-pills-itinerary-tab" data-bs-toggle="pill" data-bs-target="#assign-pills-itinerary" type="button" role="tab" aria-controls="assign-pills-itinerary" aria-selected="false">
                        <i class="ti ti-map me-2 fs-6"></i>
                        <span class="d-none d-md-block">{{ __('app.job_itineraries') }}</span>
                    </button>
                </li>
            </ul>
            <div class="card-body">
                <div class="tab-content" id="assign-user-pills-tabContent">
                    <div class="tab-pane fade show active" id="assign-pills-trainings" role="tabpanel" aria-labelledby="assign-pills-trainings-tab" tabindex="0">
        <!-- online_training_and_evaluation -->
        @if (empty($is_contractor_responsible) || in_array(1, $visible_contractor_category_ids ?? []))
        @php
        $category_id = 1;
        $training_name = "online_training_and_evaluation";
        $training_iconify_icon = "healthicons:i-training-class-outline";
        $user_trainings = $user_trainings_1;
        @endphp
        @include("training.user-assign.training-list")
        @endif

        <!-- online_reading_procedures -->
        @if (empty($is_contractor_responsible) || in_array(2, $visible_contractor_category_ids ?? []))
        @php
        $category_id = 2;
        $training_name = "online_reading_procedures";
        $training_iconify_icon = "ant-design:delivered-procedure-outlined";
        $user_trainings = $user_trainings_2;
        @endphp
        @include("training.user-assign.training-list")
        @endif

        <!-- interactive_apprentice_booklet -->
        @if (empty($is_contractor_responsible) || in_array(3, $visible_contractor_category_ids ?? []))
        @php
        $category_id = 3;
        $training_name = "interactive_apprentice_booklet";
        $training_iconify_icon = "lucide:notebook";
        $user_trainings = $user_trainings_3;
        @endphp
        @include("training.user-assign.training-list")
        @endif

        <!-- interactive_survey -->
        @if (empty($is_contractor_responsible) || in_array(4, $visible_contractor_category_ids ?? []))
        @php
        $category_id = 4;
        $training_name = "interactive_survey";
        $training_iconify_icon = "fluent-mdl2:survey-questions";
        $user_trainings = $user_trainings_4;
        @endphp
        @include("training.user-assign.training-list")
        @endif

        <!-- personal_survey -->
        @if (empty($is_contractor_responsible) || in_array(5, $visible_contractor_category_ids ?? []))
        @php
        $category_id = 5;
        $training_name = "personal_survey";
        $training_iconify_icon = "wpf:survey";
        $user_trainings = $user_trainings_5;
        @endphp
        @include("training.user-assign.training-list")
        @endif

        <!-- inspection_of_equipment_in_3d -->
        @if (empty($is_contractor_responsible) || in_array(6, $visible_contractor_category_ids ?? []))
        @php
        $category_id = 6;
        $training_name = "inspection_of_equipment_in_3d";
        $training_iconify_icon = "tdesign:map-3d";
        $user_trainings = $user_trainings_6;
        @endphp
        @include("training.user-assign.training-list")
        @endif

        <!-- form -->
        @if (empty($is_contractor_responsible) || in_array(7, $visible_contractor_category_ids ?? []))
        @php
        $category_id = 7;
        $training_name = "form";
        $training_iconify_icon = "fluent:notepad-edit-16-regular";
        $user_forms = $user_forms_7;
        @endphp
        @include("training.user-assign.form-list")
        @endif

        <!-- reports - Masqué car category_id = 8 -->
        {{-- @php
        $category_id = 8;
        $training_name = "reports";
        $training_iconify_icon = "mdi:report-multiple";
        $user_reports = $user_reports;
        @endphp
        @include("training.user-assign.report-list") --}}

        <!-- work_card -->
        @if (empty($is_contractor_responsible) || in_array(9, $visible_contractor_category_ids ?? []))
        @php
        $category_id = 9;
        $training_name = "work_card";
        $training_iconify_icon = "entypo:v-card";
        $user_forms = $user_forms_9;
        @endphp
        @include("training.user-assign.form-list")
        @endif
                    </div>
                    <div class="tab-pane fade" id="assign-pills-itinerary" role="tabpanel" aria-labelledby="assign-pills-itinerary-tab" tabindex="0">
                        @include('management.users.jobitinerary', ['standalone' => true])
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>


<!-- Modal dialog assign/reassign -->
<form action="" method="POST" id="modal-dialog-assignenment-date-form">
    @csrf
    <input type="hidden" name="id" id="user_training_id" value="" />
    <div id="modal-dialog-assignenment-date" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-assignenment-date-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-module-label">
                        {{ __('message.assignenment_date') }} : <span id="training-name"></span> <span id="training-result"></span>
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="user_training_assigned_date" name="assigned_date" value="{{ date('Y-m-d') }}" placeholder="{{ __('app.assigned_date') }}" />
                                <label for="user_training_assigned_date">{{ __('app.assigned_date') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="user_training_due_date" name="due_date" value="" placeholder="{{ __('app.due_date') }}" />
                                <label for="user_training_due_date">{{ __('app.due_date') }}</label>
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

<!-- Modal add result -->
<form action="{{ route('user-training.add-result', [$locale]) }}" method="POST" id="modal-dialog-add-result-form">
    @csrf
    <input type="hidden" name="id" id="add_result_user_training_id" value="" />
    <div id="modal-dialog-add-result" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-add-result-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-module-label">
                        <span id="add-result"></span> : <span id="add-result-training-name"></span>
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="user_training_date" name="date" value="{{ date('Y-m-d') }}" placeholder="{{ __('app.date') }}" />
                                <label for="user_training_date">{{ __('app.date') }}</label>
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

<!-- Modal remove result -->
<form action="{{ route('user-training.remove-result', [$locale]) }}" method="POST" id="modal-dialog-remove-result-form">
    @csrf
    <input type="hidden" name="id" id="remove_result_user_training_id" value="" />
    <div id="modal-dialog-remove-result" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-remove-result-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-warning text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-module-label">
                        {{ __('message.confirmation') }} <span id="remove-result"></span> : <span id="remove-result-training-name"></span>
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 id="remove-result-message"></h5>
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

<!-- Modal bulk-action-delete -->
<div id="modal-dialog-bulk-action-delete" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-bulk-action-delete-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-danger text-white">
                <h4 class="modal-title text-white">
                    {{ __('message.confirmation') }}
                </h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <h5>{{ __('message.confirmation_user_training_delete') }}</h5>
                    </div>
                </div>
            </div>
            <hr />
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="ti ti-circle-x fs-4"></i>
                    {{ __('app.cancel') }}
                </button>
                <button type="button" class="btn bg-primary-subtle text-primary" id="btn-bulk-action-delete">
                    <i class="ti ti-ckeck fs-4"></i>
                    {{ __('app.submit') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal bulk-action-reassign -->
<div id="modal-dialog-bulk-action-reassign" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-bulk-action-reassign-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-info text-white">
                <h4 class="modal-title text-white">
                    {{ __('message.confirmation') }}
                </h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <h5>{{ __('message.confirmation_user_training_reassign') }}</h5>
                    </div>
                </div>
            </div>
            <hr />
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="ti ti-circle-x fs-4"></i>
                    {{ __('app.cancel') }}
                </button>
                <button type="button" class="btn bg-primary-subtle text-primary" id="btn-bulk-action-reassign">
                    <i class="ti ti-ckeck fs-4"></i>
                    {{ __('app.submit') }}
                </button>
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="bulk_category_id" value="" />

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        // Recherche par colonne dans les tableaux de formations
        $('.table-column-search').on('keyup', function() {
            var $input = $(this);
            var $table = $input.closest('table');
            var $tbody = $table.find('tbody');
            var $searchRow = $input.closest('tr');
            var colIndex = $input.closest('th').index();

            // Collecter tous les filtres de cette table
            var filters = {};
            $searchRow.find('.table-column-search').each(function() {
                var idx = $(this).closest('th').index();
                var val = $(this).val().toLowerCase().trim();
                if (val) filters[idx] = val;
            });

            // Filtrer les lignes
            $tbody.find('tr').each(function() {
                var $row = $(this);
                var show = true;
                for (var idx in filters) {
                    var cellText = $row.find('td').eq(idx).text().toLowerCase().trim();
                    if (cellText.indexOf(filters[idx]) === -1) {
                        show = false;
                        break;
                    }
                }
                $row.toggle(show);
            });
        });

        // Tri par colonne au clic sur les en-têtes
        $('th.sortable-col').css('cursor', 'pointer').on('click', function() {
            var $th = $(this);
            var $table = $th.closest('table');
            var $tbody = $table.find('tbody');
            var colIndex = $th.index();
            var isAsc = $th.hasClass('sort-asc');

            // Reset sort indicators
            $th.closest('tr').find('th').removeClass('sort-asc sort-desc');
            $th.addClass(isAsc ? 'sort-desc' : 'sort-asc');

            var rows = $tbody.find('tr').toArray();
            rows.sort(function(a, b) {
                var aText = $(a).find('td').eq(colIndex).text().trim().toLowerCase();
                var bText = $(b).find('td').eq(colIndex).text().trim().toLowerCase();
                if (isAsc) return bText.localeCompare(aText);
                return aText.localeCompare(bText);
            });
            $tbody.append(rows);
        });
    
        $("a.assign-training, a.reassign-training").click(function() {
            $("#training-name").html("");
            $("#training-result").html("");
            $("#user_training_id").val("");
            $("#user_training_assigned_date").val("");
            $("#user_training_due_date").val("");
            var id = $(this).data("id");
            var type = $(this).data("type");
            var name = $(this).data("name");
            var assigned_date = $(this).data("assigneddate");
            var due_date = $(this).data("duedate");
            var result = $(this).data("result");
            if (type == "assign") {
                $("#modal-dialog-assignenment-date-form").attr("action", '{{ route("user-training.assign", [$locale]) }}');
                $("#user_training_assigned_date").val(assigned_date);
                $("#user_training_due_date").val(due_date);
            } else {
                $("#modal-dialog-assignenment-date-form").attr("action", '{{ route("user-training.reassign", [$locale]) }}');
                $("#user_training_assigned_date").val('{{ date("Y-m-d") }}');
                $("#user_training_due_date").val('');
            }
            $("#user_training_id").val(id);
            $("#training-name").html(name);
            if (result == "1") {
                $("#training-result").html("({{ __('app.attestation') }})");
            } else if (result == "2") {
                $("#training-result").html("({{ __('app.certification') }})");
            }
            /*
            $.ajax({
                url: '{{ route("user-training.get-full", [$locale]) }}',
                type: 'GET',
                data: {
                    id: id,
                    model: 'UserTraining'
                },
                dataType: 'json',
                success: function(user_training) {
                    if (user_training) {
                        $("#user_training_id").val(user_training.id);
                        $("#user_training_assigned_date").val("{{ date('Y-m-d') }}");
                        if (user_training.due_date) {
                            $("#user_training_due_date").val(user_training.due_date);
                        }
                        $("#training-name").html(user_training.training.name);
                        if (user_training.training.result == "1") {
                            $("#training-result").html("({{ __('app.attestation') }})");
                        } else if (user_training.training.result == "2") {
                            $("#training-result").html("({{ __('app.certification') }})");
                        }
                    }
                }
            });
            */
        });

        $("a.add-result").click(function() {
            $("#add-result-training-name").html("");
            $("#add-result").html("");
            $("#add_result_user_training_id").val("");
            var id = $(this).data("id");
            var type = $(this).data("type");
            var name = $(this).data("name");
            if (type == "attestation") {
                $("#add-result").html("{{ __('message.attestation_date') }}");
            } else if (type == "certification") {
                $("#add-result").html("{{ __('message.certification_date') }}");
            }
            $("#add_result_user_training_id").val(id);
            $("#add-result-training-name").html(name);
            /*
            $.ajax({
                url: '{{ route("user-training.get-full", [$locale]) }}',
                type: 'GET',
                data: {
                    id: id,
                    model: 'UserTraining'
                },
                dataType: 'json',
                success: function(user_training) {
                    if (user_training) {
                        $("#add_result_user_training_id").val(user_training.id);
                        $("#add-result-training-name").html(user_training.training.name);
                    }
                }
            });
            */
        });

        $("a.remove-result").click(function() {
            $("#remove-result-training-name").html("");
            $("#remove-result").html("");
            $("#remove_result_user_training_id").val("");
            var id = $(this).data("id");
            var type = $(this).data("type");
            var name = $(this).data("name");
            if (type == "attestation") {
                $("#remove-result").html("{{ __('app.attestation') }}");
                $("#remove-result-message").html("{{ __('message.confirmation_remove_attestation') }}");
            } else if (type == "certification") {
                $("#remove-result").html("{{ __('app.certification') }}");
                $("#remove-result-message").html("{{ __('message.confirmation_remove_certification') }}");
            }
            $("#remove_result_user_training_id").val(id);
            $("#remove-result-training-name").html(name);
            /*
            $.ajax({
                url: '{{ route("user-training.get-full", [$locale]) }}',
                type: 'GET',
                data: {
                    id: id,
                    model: 'UserTraining'
                },
                dataType: 'json',
                success: function(user_training) {
                    if (user_training) {
                        $("#remove_result_user_training_id").val(user_training.id);
                        $("#remove-result-training-name").html(user_training.training.name);
                    }
                }
            });
            */
        });

        $("button.bulk-action-delete, button.bulk-action-reassign").click(function() {
            var category_id = $(this).data("category-id");
            var type = $(this).data("type");
            var input = $("#bulk_action_type_"  + category_id);
            $("#bulk_category_id").val(category_id);
            input.val(type);
        });

        $("#btn-bulk-action-delete, #btn-bulk-action-reassign").click(function() {
            var category_id = $("#bulk_category_id").val();
            var form = $("form#form-user-training-" + category_id);
            form.submit();
        });

        // Anti double-soumission : empêcher les clics multiples sur "Soumettre"
        // (attestation / certification / assignation / réassignation).
        // Une seule requête est envoyée même si l'utilisateur clique plusieurs fois.
        var modalForms = "#modal-dialog-add-result-form, #modal-dialog-assignenment-date-form, #modal-dialog-remove-result-form";
        $(document).on("submit", modalForms, function() {
            var $form = $(this);
            if ($form.data("submitting")) {
                return false; // déjà en cours de soumission -> on bloque
            }
            $form.data("submitting", true);
            // Désactiver tous les boutons submit du formulaire
            $form.find("button[type='submit']").prop("disabled", true)
                 .css("pointer-events", "none")
                 .html('<span class="spinner-border spinner-border-sm me-1"></span>{{ __("app.saving") }}');
        });

        // Si un modal est rouvert (ex: erreur serveur sans rechargement), on réarme le bouton.
        $("#modal-dialog-add-result, #modal-dialog-assignenment-date, #modal-dialog-remove-result").on("show.bs.modal", function() {
            var $form = $(this).closest("form");
            $form.removeData("submitting");
            $form.find("button[type='submit']").prop("disabled", false).css("pointer-events", "");
        });
    });
</script>
@endsection