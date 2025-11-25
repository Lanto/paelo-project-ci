@extends('layouts.app-bo')
@section('title', __('meeting_reports.select_participants'))
@section('content')
@php
    use Illuminate\Support\Facades\Storage;
@endphp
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
        <div class="card" id="meeting-report">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ __("meeting_reports.select_participants") }}
                        </h4>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('meeting-reports.create', [$locale, 'category_id' => $category_id]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
                <br />

                <form action="{{ route('meeting-reports.select-participants', [$locale, 'category_id' => $category_id]) }}" method="GET" id="filter-form">
                    <div class="row">
                        <div class="col-md-4">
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
                        <div class="col-md-4">
                            <div class="form-floating mb-3 select2-auto-height">
                                <select class="form-select select2" id="subdepartment_id" name="subdepartment_id" aria-label="{{ __('app.sub_department') }}" onchange="this.form.submit()">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($subdepartments as $subdepartment)
                                    <option value="{{ $subdepartment->id }}" {{ $subdepartment->id == $subdepartment_id ? 'selected' : '' }}>{{ $subdepartment->name }}</option>
                                    @endforeach
                                </select>
                                <label for="subdepartment_id">{{ __('app.subdepartment') }}</label>
                            </div>
                        </div>
                        <div class="col-md-4">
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
                        <input type="hidden" name="category_id" value="{{ $category_id }}" />
                    </div>
                </form>
                <br />
                <form action="{{ route('meeting-reports.store-temporary', $locale) }}" method="POST" enctype="multipart/form-data" id="form-select-user">
                    @csrf
                    <input type="hidden" name="category_id" value="{{ $category_id }}" />
                    <input type="hidden" name="department_id" value="{{ $department_id }}" />
                    <input type="hidden" name="subdepartment_id" value="{{ $subdepartment_id }}" />
                    <input type="hidden" name="location_id" value="{{ $location_id }}" />
                    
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
                </form>
                <br />
                <div class="card mb-3">
                    <div class="card-body">
                        <h6 class="card-title">{{ __('meeting_reports.meeting_information') }}</h6>
                        <p class="mb-1"><strong>{{ __('meeting_reports.meeting_name') }}:</strong> {{ $meeting->meeting_name ?? '' }}</p>
                        <p class="mb-1"><strong>{{ __('meeting_reports.meeting_date') }}:</strong> {{ date('d/m/Y', strtotime($meeting_report_data['meeting_date'])) }}</p>
                        <p class="mb-1"><strong>{{ __('meeting_reports.meeting_activity') }}:</strong> {{ $activity->meeting_activity_name ?? '' }}</p>
                        <p class="mb-0"><strong>{{ __('meeting_reports.duration_minutes') }}:</strong> {{ $meeting_report_data['duration_minutes'] }} {{ __('app.minutes') }}</p>
                    </div>
                </div>
                <div class="form-actions">
                    <div class="card-body text-center">
                        <form action="{{ route('meeting-reports.store-final', [$locale, $category_id]) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy fs-4"></i>
                                {{ __('app.save') }}
                            </button>
                        </form>
                        <a href="{{ route('meeting-reports.create', [$locale, 'category_id' => $category_id]) }}" class="btn btn-secondary ms-2">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __('app.back') }}
                        </a>
                    </div>
                </div>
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
        document.getElementById("result_qrcode").value = "";

        $.ajax({
            url: '{{ route("meeting-reports.scan-qrcode", [$locale]) }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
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
                                            <label class="form-check-label" for="users_in_group_USERID">USERNAME</label>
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

