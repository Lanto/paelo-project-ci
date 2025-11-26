@extends('layouts.app-bo')
@section('title', __('meeting_reports.select_participants'))
@section('content')
@php
    use Illuminate\Support\Facades\Storage;
@endphp
<script src="https://unpkg.com/html5-qrcode"></script>
<style>
    table.select-user tbody {
        max-height: 450px;
        height: 450px;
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
        width: calc(100% - 1em);
    }

    .meeting-info-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px;
        padding: 25px;
        color: white;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }

    .meeting-info-card h5 {
        color: white;
        font-weight: 700;
        margin-bottom: 20px;
        font-size: 1.3rem;
    }

    .meeting-info-item {
        background: rgba(255, 255, 255, 0.15);
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 10px;
        backdrop-filter: blur(10px);
    }

    .meeting-info-item strong {
        display: block;
        font-size: 0.85rem;
        opacity: 0.9;
        margin-bottom: 5px;
    }

    .meeting-info-item span {
        font-size: 1.1rem;
        font-weight: 600;
    }

    .filters-container {
        background: #ffffff;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
        border: 1px solid #e9ecef;
    }

    .filters-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #e9ecef;
    }

    .filters-header h5 {
        margin: 0;
        color: #2d3748;
        font-weight: 700;
        font-size: 1.2rem;
    }

    .participants-wrapper {
        background: #ffffff;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
        border: 1px solid #e9ecef;
    }

    .participants-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid #e9ecef;
    }

    .participants-header h5 {
        margin: 0;
        color: #2d3748;
        font-weight: 700;
        font-size: 1.2rem;
    }

    .user-box {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        background: #f8f9fa;
        transition: all 0.3s ease;
        height: 100%;
    }

    .user-box:hover {
        border-color: #4299e1;
        box-shadow: 0 4px 12px rgba(66, 153, 225, 0.15);
        transform: translateY(-2px);
    }

    .user-box.selected {
        border-color: #48bb78;
        background: #f0fff4;
    }

    .user-box h6 {
        color: #2d3748;
        font-weight: 600;
        margin-bottom: 15px;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .control-center {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 15px;
        padding: 20px 10px;
    }

    .selection-counter {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 15px 25px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 1rem;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        min-width: 150px;
        text-align: center;
    }

    .btn-transfer {
        width: 130px;
        padding: 12px 20px;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-transfer:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
    }

    .btn-transfer:active {
        transform: translateY(-1px);
    }

    .qr-box {
        background: #f7fafc;
        border: 2px dashed #cbd5e0;
        border-radius: 12px;
        padding: 15px;
        margin-top: 15px;
        text-align: center;
    }

    .qr-box #reader_qrcode {
        margin-bottom: 10px;
    }

    .form-check-input {
        width: 1.25rem;
        height: 1.25rem;
        margin-top: 0.25rem;
    }

    .form-check-label {
        padding-left: 0.5rem;
        cursor: pointer;
        font-size: 0.95rem;
    }

    .form-check-label strong {
        color: #2d3748;
        font-weight: 600;
    }

    .form-check-label small {
        color: #718096;
        font-size: 0.85rem;
    }

    .badge-count {
        background: #667eea;
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .badge-count.success {
        background: #48bb78;
    }

    .action-buttons {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 30px;
        padding-top: 25px;
        border-top: 2px solid #e9ecef;
    }

    .btn-action-primary {
        padding: 12px 40px;
        font-weight: 600;
        border-radius: 10px;
        font-size: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
    }

    .btn-action-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
    }
</style>

<div class="main-content container-fluid">
    <section class="section">
        <div class="card shadow-lg border-0" id="meeting-report">
            <div class="card-body p-4">
                <!-- En-tête -->
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h3 class="mb-2 fw-bold text-dark">
                            <i class="ti ti-users text-primary me-2"></i>
                            {{ __("meeting_reports.select_participants") }}
                        </h3>
                        @if($meeting)
                        <p class="text-muted mb-0">
                            <i class="ti ti-calendar-event me-1"></i>
                            <strong>{{ $meeting->meeting_name ?? '' }}</strong>
                        </p>
                        @endif
                    </div>
                    <a href="{{ route('meeting-reports.create', [$locale, 'category_id' => $category_id]) }}" class="btn btn-outline-primary">
                        <i class="ti ti-arrow-back-up me-1"></i>
                        {{ __("app.back") }}
                    </a>
                </div>

                <!-- Informations de la réunion -->
                <div class="meeting-info-card">
                    <h5><i class="ti ti-info-circle me-2"></i>{{ __('meeting_reports.meeting_information') }}</h5>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="meeting-info-item">
                                <strong><i class="ti ti-calendar me-1"></i>{{ __('meeting_reports.meeting_date') }}</strong>
                                <span>{{ date('d/m/Y', strtotime($meeting_report_data['meeting_date'])) }}</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="meeting-info-item">
                                <strong><i class="ti ti-clock me-1"></i>{{ __('meeting_reports.duration_minutes') }}</strong>
                                <span>{{ $meeting_report_data['duration_minutes'] }} {{ __('app.minutes') }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="meeting-info-item">
                                <strong><i class="ti ti-briefcase me-1"></i>{{ __('meeting_reports.meeting_activity') }}</strong>
                                <span>{{ $activity->meeting_activity_name ?? '' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtres -->
                <div class="filters-container">
                    <div class="filters-header">
                        <h5><i class="ti ti-filter text-primary me-2"></i>{{ __('app.filters') }}</h5>
                    </div>
                    <form action="{{ route('meeting-reports.select-participants', [$locale, 'category_id' => $category_id]) }}" method="GET" id="filter-form">
                        <!-- Première ligne : 3 filtres -->
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <select class="form-select" id="department_id" name="department_id" onchange="this.form.submit()">
                                        <option value="">{{ __('app.select') }} ...</option>
                                        @foreach ($departments as $department)
                                        <option value="{{ $department->id }}" {{ $department->id == $department_id ? 'selected' : '' }}>{{ $department->name }}</option>
                                        @endforeach
                                    </select>
                                    <label for="department_id">{{ __('app.department') }}</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <select class="form-select" id="subdepartment_id" name="subdepartment_id" onchange="this.form.submit()">
                                        <option value="">{{ __('app.select') }} ...</option>
                                        @foreach ($subdepartments as $subdepartment)
                                        <option value="{{ $subdepartment->id }}" {{ $subdepartment->id == $subdepartment_id ? 'selected' : '' }}>{{ $subdepartment->name }}</option>
                                        @endforeach
                                    </select>
                                    <label for="subdepartment_id">{{ __('app.subdepartment') }}</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <select class="form-select" id="location_id" name="location_id" onchange="this.form.submit()">
                                        <option value="">{{ __('app.select') }} ...</option>
                                        @foreach ($locations as $location)
                                        <option value="{{ $location->id }}" {{ $location->id == $location_id ? 'selected' : '' }}>{{ $location->name }}</option>
                                        @endforeach
                                    </select>
                                    <label for="location_id">{{ __('users.location_division') }}</label>
                                </div>
                            </div>
                        </div>
                        <!-- Deuxième ligne : 3 filtres -->
                        <div class="row g-3 mt-2">
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <select class="form-select" id="employer_id" name="employer_id" onchange="this.form.submit()">
                                        <option value="">{{ __('app.select') }} ...</option>
                                        @foreach ($employers as $employer)
                                        <option value="{{ $employer->id }}" {{ $employer->id == $employer_id ? 'selected' : '' }}>{{ $employer->name }}</option>
                                        @endforeach
                                    </select>
                                    <label for="employer_id">{{ __('app.employer') }}</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <select class="form-select" id="work_id" name="work_id" onchange="this.form.submit()">
                                        <option value="">{{ __('app.select') }} ...</option>
                                        @foreach ($works as $work)
                                        <option value="{{ $work->id }}" {{ $work->id == $work_id ? 'selected' : '' }}>{{ $work->name }}</option>
                                        @endforeach
                                    </select>
                                    <label for="work_id">{{ __('app.job') }}</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <select class="form-select" id="section_id" name="section_id" onchange="this.form.submit()">
                                        <option value="">{{ __('app.select') }} ...</option>
                                        @foreach ($sections as $section)
                                        <option value="{{ $section->id }}" {{ $section->id == $section_id ? 'selected' : '' }}>{{ $section->name }}</option>
                                        @endforeach
                                    </select>
                                    <label for="section_id">{{ __('app.section') }}</label>
                                </div>
                            </div>
                        </div>
                        <!-- Troisième ligne : Bouton reset -->
                        <div class="row mt-3">
                            <div class="col-12 text-center">
                                <a href="{{ route('meeting-reports.select-participants', [$locale, 'category_id' => $category_id]) }}" class="btn btn-outline-secondary">
                                    <i class="ti ti-refresh me-1"></i>{{ __('app.reset') }}
                                </a>
                            </div>
                        </div>
                        <input type="hidden" name="category_id" value="{{ $category_id }}" />
                    </form>
                </div>

                <!-- Sélection des participants -->
                <div class="participants-wrapper">
                    <div class="participants-header">
                        <h5><i class="ti ti-user-check text-primary me-2"></i>{{ __('meeting_reports.select_participants') }}</h5>
                    </div>
                    
                    <form action="{{ route('meeting-reports.store-temporary', $locale) }}" method="POST" enctype="multipart/form-data" id="form-select-user">
                        @csrf
                        <input type="hidden" name="category_id" value="{{ $category_id }}" />
                        <input type="hidden" name="department_id" value="{{ $department_id }}" />
                        <input type="hidden" name="subdepartment_id" value="{{ $subdepartment_id }}" />
                        <input type="hidden" name="location_id" value="{{ $location_id }}" />
                        <input type="hidden" name="employer_id" value="{{ $employer_id }}" />
                        <input type="hidden" name="work_id" value="{{ $work_id }}" />
                        <input type="hidden" name="section_id" value="{{ $section_id }}" />
                        
                        <div class="row g-4">
                            <!-- Utilisateurs disponibles -->
                            <div class="col-md-5">
                                <div class="user-box">
                                    <h6>
                                        <i class="ti ti-user-search text-success"></i>
                                        {{ __('app.available_users') }}
                                        <span class="badge-count">{{ count($available_users) }}</span>
                                    </h6>
                                    <table id="available_users" class="text-nowrap select-user" width="100%">
                                        <thead>
                                            <tr>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbody_available_users">
                                            @foreach ($available_users as $user)
                                            <tr id="tr_available_users_{{ $user->id }}">
                                                <td>
                                                    <div class="form-check">
                                                        <input type="checkbox" id="available_users_{{ $user->id }}" name="available_users[{{ $user->id }}]" value="{{ $user->id }}" class="form-check-input available-users">
                                                        <label class="form-check-label" for="available_users_{{ $user->id }}">
                                                            <strong>{{ $user->fname }} {{ $user->lname }}</strong>
                                                            <small class="d-block">[{{ $user->uid }}]</small>
                                                        </label>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Panneau de contrôle -->
                            <div class="col-md-2">
                                <div class="control-center">
                                    <div class="selection-counter">
                                        <i class="ti ti-users"></i>
                                        {{ __('app.selected_users') }}: <span id="selected_users">0</span>
                                    </div>
                                    
                                    <button type="submit" name="action" class="btn btn-success btn-transfer" value="add" id="btn-add-user">
                                        <i class="ti ti-arrow-right"></i>
                                        {{ __('app.add') }}
                                    </button>
                                    
                                    <button type="submit" name="action" class="btn btn-danger btn-transfer" value="remove" id="btn-remove-user">
                                        <i class="ti ti-arrow-left"></i>
                                        {{ __('app.remove') }}
                                    </button>

                                    <div class="qr-box">
                                        <div id="reader_qrcode"></div>
                                        <input type="text" id="result_qrcode" name="result_qrcode" class="form-control form-control-sm text-center" placeholder="{{ __('app.qrcode_scanner_field') }}" autofocus="" autocomplete="off">
                                    </div>
                                </div>
                            </div>

                            <!-- Participants sélectionnés -->
                            <div class="col-md-5">
                                <div class="user-box selected">
                                    <h6>
                                        <i class="ti ti-user-check text-success"></i>
                                        {{ __('app.users_in_group') }}
                                        <span class="badge-count success">{{ count($users_in_group) }}</span>
                                    </h6>
                                    <table id="users_in_group" class="text-nowrap select-user" width="100%">
                                        <thead>
                                            <tr>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbody_users_in_group">
                                            @foreach ($users_in_group as $user)
                                            <tr id="tr_users_in_group_{{ $user->id }}">
                                                <td>
                                                    <div class="form-check">
                                                        <input type="checkbox" id="users_in_group_{{ $user->id }}" name="users_in_group[{{ $user->id }}]" value="{{ $user->id }}" class="form-check-input users-in-group">
                                                        <label class="form-check-label" for="users_in_group_{{ $user->id }}">
                                                            <strong>{{ $user->fname }} {{ $user->lname }}</strong>
                                                            <small class="d-block">[{{ $user->uid }}]</small>
                                                        </label>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Boutons d'action -->
                <div class="action-buttons">
                    <form action="{{ route('meeting-reports.store-final', [$locale, $category_id]) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-action-primary">
                            <i class="ti ti-device-floppy me-2"></i>
                            {{ __('app.save') }}
                        </button>
                    </form>
                    <a href="{{ route('meeting-reports.create', [$locale, 'category_id' => $category_id]) }}" class="btn btn-outline-secondary btn-action-primary">
                        <i class="ti ti-arrow-back-up me-2"></i>
                        {{ __('app.back') }}
                    </a>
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
            order: [[0, 'asc']],
            language: {
                search: "",
                searchPlaceholder: "{{ __('app.search_by_name_or_family_name_or_matricule_id') }}"
            },
            scrollY: '450px',
            scrollCollapse: true,
            paging: false
        };
        set_data_table(config);

        $("input[type='checkbox'].available-users").change(function() {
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
                        var parts = user_name.split(' [');
                        var name = parts[0];
                        var uid = parts[1] ? parts[1].replace(']', '') : '';
                        var tr_users_in_group = `<tr id="tr_users_in_group_USERID" class="odd">
                                        <td class="sorting_1">
                                            <div class="form-check">
                                                <input type="checkbox" id="users_in_group_USERID" name="users_in_group[USERID]" value="USERID" class="form-check-input users-in-group">
                                                <label class="form-check-label" for="users_in_group_USERID">
                                                    <strong>NAME</strong>
                                                    <small class="d-block">[UID]</small>
                                                </label>
                                            </div>
                                        </td>
                                    </tr>`;
                        tr_users_in_group = tr_users_in_group.replaceAll('USERID', user_id);
                        tr_users_in_group = tr_users_in_group.replaceAll('NAME', name);
                        tr_users_in_group = tr_users_in_group.replaceAll('UID', uid);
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
        "reader_qrcode", { fps: 10, qrbox: 200 }
    );
    html5QrcodeScanner.render(onScanSuccess, onScanError);
</script>
@endsection
