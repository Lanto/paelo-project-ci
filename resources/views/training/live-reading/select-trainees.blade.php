@extends('layouts.app-bo')
@section('title', __('app.live_reading_select_participants') . ' ' . $training->name)
@section('content')
<script src="https://unpkg.com/html5-qrcode"></script>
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
                            {{ __("app.live_reading_select_participants") }}
                        </h4>
                        <div class="mb-3 card-subtitle"><b>{{ __('app.training') }} : </b> {{ $training->name }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('training.live-reading.index', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
                <br />
                <form action="{{ route('training.live-reading.select-trainees', [$locale, $training->id]) }}" method="GET">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-floating mb-3">
                                <input type="text"
                                    class="form-control"
                                    id="search_user"
                                    name="search_user"
                                    value="{{ $search_user ?? '' }}"
                                    placeholder="{{ __('app.search_by_name_or_family_name_or_matricule_id') }}"
                                    autocomplete="off">
                                <label for="search_user">
                                    <i class="ti ti-search me-1"></i>{{ __('app.search_by_name_or_family_name_or_matricule_id') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3 select2-auto-height">
                                <select class="form-select select2" id="department_id" name="department_id" aria-label="{{ __('app.department') }}" onchange="this.form.submit()">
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
                                <select class="form-select select2" id="subdepartment_id" name="subdepartment_id" aria-label="{{ __('app.sub_department') }}" onchange="this.form.submit()">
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
                                <select class="form-select select2" id="location_id" name="location_id" aria-label="{{ __('users.location_division') }}" onchange="this.form.submit()">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($locations as $location)
                                    <option value="{{ $location->id }}" {{ $location->id == $location_id ? 'selected' : '' }}>{{ $location->name }}</option>
                                    @endforeach
                                </select>
                                <label for="location_id">{{ __('users.location_division') }}</label>
                            </div>
                        </div>
                        <div class="col-md-12 text-end mb-2">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="ti ti-search fs-4"></i> {{ __('app.search') }}
                            </button>
                            <a href="{{ route('training.live-reading.select-trainees', [$locale, $training->id]) }}" class="btn btn-secondary btn-sm">
                                <i class="ti ti-filter-off fs-4"></i> {{ __('app.reset_filter') }}
                            </a>
                        </div>
                    </div>
                </form>
                <br />
                <form action="{{ route('training.live-reading.select-trainees.store-temporary', $locale) }}" method="POST" enctype="multipart/form-data" id="form-select-user">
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
                            <br /><br />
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
                            <div id="reader_qrcode"></div>
                            <br />
                            <input type="text" id="result_qrcode" name="result_qrcode" class="text-center form-control" placeholder="{{ __('app.qrcode_scanner_field') }}" autofocus="" autocomplete="off" style="width: 100%;">
                        </div>
                        <div class="col-md-5 border p-3">
                            <!-- Message d'alerte pour vérifier les doublons -->
                            <div class="alert mb-3" role="alert" style="background-color: #dc3545; color: white; border: 1px solid #dc3545;">
                                <div class="text-center">
                                    {{ __('app.check_duplicates_before_reading') }}
                                </div>
                            </div>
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
                    <div class="row m-3">
                        <div class="col-md-3">
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <select class="form-select" name="group_id" aria-label="{{ __('app.select_a_group_of_users_to_participate_in_the_live_reading') }}" onchange="this.form.submit()">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($groups as $group)
                                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                                    @endforeach
                                </select>
                                <label for="location_id">{{ __('app.select_a_group_of_users_to_participate_in_the_live_reading') }}</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="card-body text-center">
                            <button type="submit" name="start_live_reading" value="start_live_reading" class="btn btn-primary">
                                <i class="ti ti-player-play fs-4"></i>
                                {{ __('app.start_live_reading') }}
                            </button>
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
        $.noConflict();
        $('#available_users').DataTable(config);
        $('#users_in_group').DataTable(config);
        $('.dataTables_filter label').addClass('w-100');
        $('.dataTables_filter input[type="search"]').addClass('form-control w-100');
    }
</script>

<script>
    function onScanSuccess(decodedText, decodedResult) {
        // document.getElementById("result_qrcode").value = decodedText;
        // html5QrcodeScanner.clear();
        // document.getElementById("form-select-user").submit();
        document.getElementById("result_qrcode").value = "";

        $.ajax({
            url: '{{ route("training.live-reading.scan-qrcode", [$locale]) }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                training_id: '{{ $training->id }}',
                result_qrcode: decodedText
            },
            dataType: 'json',
            success: function(data) {
                var user_id = data.user_id;
                var user_name = data.user_name;
                if (user_id) {
                    const tr_available_users = document.querySelector('#tr_available_users_' + user_id);
                    if (tr_available_users) {
                        tr_available_users.remove();
                        var tr_users_in_group = `<tr id="tr_users_in_group_USERID" class="odd">
                                        <td class="sorting_1">
                                            <input type="checkbox" id="users_in_group_USERID" name="users_in_group[USERID]" value="USERID" class="form-check-input users-in-group">
                                            <label class="form-check-label" for="users_in_group_6">USERNAME</label>
                                        </td>
                                    </tr>`;
                        tr_users_in_group = tr_users_in_group.replaceAll('USERID', user_id);
                        tr_users_in_group = tr_users_in_group.replaceAll('USERNAME', user_name);
                        const tbody_users_in_group = document.getElementById("tbody_users_in_group");
                        tbody_users_in_group.insertAdjacentHTML("beforeend", tr_users_in_group);

                        set_change_remove();
                    }
                }
            }
        });
    }

    function onScanError(errorMessage) {
        console.warn(errorMessage);
    }

    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader_qrcode", { fps: 10, qrbox: 250 }
    );
    html5QrcodeScanner.render(onScanSuccess, onScanError);
</script>
@endsection