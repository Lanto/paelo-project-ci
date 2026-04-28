@extends('layouts.app-bo')
@section('title', __('app.training_purchase_select_participants') . ' ' . $training->name)
@section('content')
<style>
    table.select-user tbody {
        max-height: 400px;
        height: 400px;
        overflow-y: auto;
        display: block;
    }

    table.select-user {
        width: 100%;
        border-collapse: collapse;
    }

    table.select-user thead, table.select-user tbody tr {
        display: table;
        width: 100%;
        table-layout: fixed;
    }

    table.select-user thead {
        width: calc(100% - 1em); /* Adjust for scrollbar */
    }
</style>
<div class="main-content container-fluid">
    <section class="section">
        <div class="card" id="training-demand">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ __("app.training_purchase_select_participants") }}
                        </h4>
                        <div class="mb-3 card-subtitle"><b>{{ __('app.training') }} : </b> {{ $training->name }} ({{ $training->cost }} {{ __('app.credits') }})</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('training-purchase.index', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
                <br />
                <form action="{{ route('training-purchase.select-trainees', [$locale]) }}" method="GET">
                    <input type="hidden" name="training_id" value="{{ $training->id }}"/>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-floating mb-3 select2-auto-height">
                                <select class="form-select select2" id="department_id" name="department_id" aria-label="{{ __('app.department') }}">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($departments as $department)
                                    <option value="{{ $department->id }}" {{ $department->id == $department_id ? 'selected' : '' }}>{{ $department->name }}</option>
                                    @endforeach
                                </select>
                                <label for="department_id">{{ __('app.department') }}</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3 select2-auto-height">
                                <select class="form-select select2" id="subdepartment_id" name="subdepartment_id" aria-label="{{ __('app.sub_department') }}">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($subdepartments as $subdepartment)
                                    <option value="{{ $subdepartment->id }}" {{ $subdepartment->id == $subdepartment_id ? 'selected' : '' }}>{{ $subdepartment->name }}</option>
                                    @endforeach
                                </select>
                                <label for="subdepartment_id">{{ __ ('app.subdepartment') }}</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3 select2-auto-height">
                                <select class="form-select select2" id="location_id" name="location_id" aria-label="{{ __('users.location_division') }}">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($locations as $location)
                                    <option value="{{ $location->id }}" {{ $location->id == $location_id ? 'selected' : '' }}>{{ $location->name }}</option>
                                    @endforeach
                                </select>
                                <label for="location_id">{{ __('users.location_division') }}</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3 select2-auto-height">
                                <select class="form-select select2" id="role_id" name="role_id" aria-label="{{ __('users.role') }}">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                                <label for="role_id">{{ __('users.role') }}</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3 select2-auto-height">
                                <select class="form-select select2" id="employer_id" name="employer_id" aria-label="{{ __('app.employer') }}" {{ auth()->user()->role_user->role_id == 6 ? 'disabled' : '' }}>
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($employers as $employer)
                                    <option value="{{ $employer->id }}" {{ (auth()->user()->role_user->role_id == 6 && auth()->user()->employer_id == $employer->id) ? 'selected' : '' }}>{{ $employer->name }}</option>
                                    @endforeach
                                </select>
                                <label for="employer_id">{{ __('app.employer') }}</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3 select2-auto-height">
                                <select class="form-select select2" id="team_id" name="team_id" aria-label="{{ __('users.team') }}">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($teams as $team)
                                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                                    @endforeach
                                </select>
                                <label for="team_id">{{ __('users.team') }}</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3 select2-auto-height">
                                <select class="form-select select2" id="employe_category_id" name="employe_category_id" aria-label="{{ __('app.employe_category') }}">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($employe_categories as $employe_category)
                                    <option value="{{ $employe_category->id }}">{{ $employe_category->name }}</option>
                                    @endforeach
                                </select>
                                <label for="employe_category_id">{{ __('app.employe_category') }}</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="job_status" name="job_status" aria-label="{{ __('users.job_status') }}">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($jobs_status as $status)
                                    <option value="{{ $status->id }}">
                                        {{ $status->company_id == 1 ? '' : '' }}{{ $status->company_id == 1 ? $status->name : $status->name }}
                                    </option>
                                    @endforeach
                                </select>
                                <label for="job_status">{{ __('users.job_status') }}</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3 select2-auto-height">
                                <select class="form-select select2" id="section_id" name="section_id" aria-label="{{ __('users.section') }}">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($sections as $section)
                                    <option value="{{ $section->id }}">{{ $section->name }}</option>
                                    @endforeach
                                </select>
                                <label for="section_id">{{ __('users.section') }}</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3 select2-auto-height">
                                <select class="form-select select2" id="work_id" name="work_id" aria-label="{{ __('menus.jobs') }}">
                                    <option value="">{{ __('app.select') }} ...</option>
                                        @foreach ($works as $work)
                                            <option value="{{ $work->id }}">{{ $work->name }}</option>
                                        @endforeach
                                </select>
                                <label for="work_id">{{ __('menus.jobs') }}</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3 select2-auto-height">
                                <select class="form-select select2" id="subjob_id" name="subjob_id" aria-label="{{ __('menus.sub_postes') }}">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($subjobs as $subjob)
                                    <option value="{{ $subjob->id }}">{{ $subjob->name }}</option>
                                    @endforeach
                                </select>
                                <label for="subjob_id">{{ __('menus.sub_postes') }}</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="user_status" name="user_status" aria-label="{{ __('app.user_status') }}">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($user_status as $key => $val)
                                    <option value="{{ $key }}">{{ $val }}</option>
                                    @endforeach
                                </select>
                                <label for="user_status">{{ __('app.user_status') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="text-center mb-4">
                            <button type="submit" class="btn btn-primary" title="{{ __('app.submit') }}" data-bs-toggle="tooltip">
                                <i class="ti ti-filter fs-4"></i>
                                {{ __('app.submit') }}
                            </button>
                            <a class="btn btn-danger ms-3" href="{{ route('training-purchase.select-trainees', ['locale' => $locale, 'training_id' => $training_id]) }}" title="{{ __('app.reset_filter') }}" data-bs-toggle="tooltip">
                                <i class="ti ti-filter-off fs-4"></i>
                                {{ __('app.reset_filter') }}
                            </a>
                        </div>
                    </div>
                </form>
                <div class="row">
                    <div class="col-md-6 card-subtitle @if ($purchase_is_valid) text-success @else text-danger @endif text-center mb-3">
                        <span class="fs-4 p-2">
                            <b>{{ __('app.number_of_credits_available') }} : </b> 
                            <b class="@if (!$purchase_is_valid) text-blink-2s @endif">{{ $available_credit }}</b>
                        </span>
                    </div>
                    <div class="col-md-6 card-subtitle text-warning text-center mb-3">
                        <span class="fs-4 p-2">
                            <b>{{ __('app.number_of_credits') }} ({{ count($users_in_group) }} {{ strtolower(__('app.users')) }}) : </b> 
                            <b class="@if (!$purchase_is_valid) text-blink-2s @endif">{{ $used_credit }}</b>
                        </span>
                    </div>
                </div>
                <form action="{{ route('training-purchase.select-trainees.store', $locale) }}" method="POST" enctype="multipart/form-data" id="form-select-user">
                    @csrf
                    <input type="hidden" name="training_id" value="{{ $training->id }}" />
                    <div class="row">
                        <div class="col-md-5 border p-3">
                            <table id="available_users" class="text-nowrap select-user" width="100%">
                                <thead>
                                    <tr>
                                        <th>
                                            <h5 class="mb-3">{{ __('app.available_users') }} : {{ count($available_users) }}</h5>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_available_users">
                                    @foreach ($available_users as $user)
                                    <tr id="tr_available_users_{{ $user->id }}">
                                        <td>
                                            <input type="checkbox" id="available_users_{{ $user->id }}" name="available_users[{{ $user->id }}]" value="{{ $user->id }}" class="form-check-input available-users">
                                            <label class="form-check-label" for="available_users_{{ $user->id }}">{{ $user->fname }} {{ $user->lname }} [{{ $user->uid }}]</label>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-2 text-center">
                            <br /><br /><br />
                            <div class="text-center fw-bold">
                                {{ __('app.selected_users') }} : <span id="selected_users"></span>
                            </div>
                            <br /><br />
                            <button type="submit" name="action" class="btn btn-success" value="add" id="btn-add-user" style="width: 100px;">
                                {{ __('app.add') }}
                                <i class="ti ti-square-arrow-right fs-4"></i>
                            </button>
                            <br /><br />
                            <button type="submit" name="action" class="btn btn-danger" value="remove" id="btn-remove-user" style="width: 100px;">
                                <i class="ti ti-square-arrow-left fs-4"></i>
                                {{ __('app.remove') }}
                            </button>
                            <br /><br />
                        </div>
                        <div class="col-md-5 border p-3">
                            <table id="users_in_group" class="text-nowrap select-user" width="100%">
                                <thead>
                                    <tr>
                                        <th>
                                            <h5 class="mb-3">{{ __('app.users_in_group') }} : {{ count($users_in_group) }}</h5>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_users_in_group">
                                    @foreach ($users_in_group as $user)
                                    <tr id="tr_users_in_group_{{ $user->id }}">
                                        <td>
                                            <input type="checkbox" id="users_in_group_{{ $user->id }}" name="users_in_group[{{ $user->id }}]" value="{{ $user->id }}" class="form-check-input users-in-group">
                                            <label class="form-check-label" for="users_in_group_{{ $user->id }}">{{ $user->fname }} {{ $user->lname }} [{{ $user->uid }}]</label>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <br />
                    <div class="form-actions">
                        <div class="card-body text-center">
                            @if ($purchase_is_valid)
                            <button type="submit" id="start_training_purchase" name="start_training_purchase" value="start_training_purchase" class="btn btn-primary" onclick="return verif_form();">
                                <i class="ti ti-shopping-cart-plus fs-4"></i>
                                {{ __('app.assign_training_') }}
                            </button>
                            @else
                            <span data-bs-toggle-tooltip="{{ __('app.no_enough_credit') }}" style="cursor: not-allowed;">
                                <button type="button" class="btn btn-primary disabled">
                                    <i class="ti ti-shopping-cart-plus fs-4"></i>
                                    {{ __('app.assign_training_') }}
                                </button>
                            </span>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        const config = {
            responsive: true,
            scrollX: true,
            lengthChange: false,
            searching: true,
            paging: false,
            ordering: true,
            info: false,
            order: [
                [0, 'asc']
            ],
            language: {
                search: "",
                searchPlaceholder: "{{ __('app.search_by_name_or_family_name_or_matricule_id') }}"
            },
            scrollY: '400px',
            scrollCollapse: true,
            paging: false
        };
        set_data_table(config);

        $("input[type='checkbox'].available-users").change(function()
        {
            var selected_users = $("input[type='checkbox'].available-users:checked").length;
            $("#selected_users").html(selected_users);
        }).change();

        set_change_add();

        set_change_remove();

        <?php foreach ($parameters as $key => $val) { ?>
            $("#<?= $key ?>").val("<?= $val ?>").trigger("change");
        <?php } ?>

        verif_form();

        $('#start_training_purchase').click(function() {
            $(this).hide();
        });
    });

    function set_change_add() {
        $('#btn-add-user').prop('disabled', true);
        $('.available-users').on('change', function() {
            $('#btn-add-user').prop('disabled', true);
            if ($('.available-users:checked').length > 0) {
                $('#btn-add-user').prop('disabled', false);
            }
        }).change();
    }

    function set_change_remove() {
        $('#btn-remove-user').prop('disabled', true);
        $('.users-in-group').on('change', function() {
            $('#btn-remove-user').prop('disabled', true);
            if ($('.users-in-group:checked').length > 0) {
                $('#btn-remove-user').prop('disabled', false);
            }
        }).change();
    }

    function set_data_table(config) {
        // $.noConflict();
        $('#available_users').DataTable(config);
        $('#users_in_group').DataTable(config);
        $('.dataTables_filter label').addClass('w-100');
        $('.dataTables_filter input[type="search"]').addClass('form-control w-100');
    }

    function verif_form() {
        var count = document.querySelectorAll('input.users-in-group').length;
        if (count) {
            $('#start_training_purchase').removeAttr('disabled');
            return true;
        } else {
            $('#start_training_purchase').prop('disabled', true);
            return false;
        }
    }
</script>
@endsection