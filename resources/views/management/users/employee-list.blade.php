@extends('layouts.app-bo')
@section('title', __('app.employee_list'))

@section('styles')
<style>
    html, body {
        width: 100%;
        font-size: 15px !important;
        font-weight: normal;
        font-family: 'Montserrat', sans-serif;
    }

    .container-fluid {
        padding: 70px !important;
    }

    .users-list {
        background-color: rgb(255,255,255);
        padding: 20px;
        border-radius: 20px;
    }

    .table th, .table td {
        vertical-align: middle;
        font-size: 0.9rem;
        padding: 0.75rem;
    }

    .btn-group .btn {
        padding: 0.25rem 0.5rem;
        margin: 0 2px;
        border-radius: 4px;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .badge {
        font-size: 0.8rem;
        padding: 0.35em 0.65em;
    }

    .card {
        box-shadow: 0 0 0.875rem 0 rgba(33,37,41,.05);
        margin-bottom: 24px;
        border-radius: 20px;
    }

    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(0,0,0,.02);
    }

    .table-bordered {
        border: 1px solid rgba(33,37,41,.125);
    }

    .table-bordered th,
    .table-bordered td {
        border: 1px solid rgba(33,37,41,.125);
    }

    .btn-group .btn svg {
        width: 16px;
        height: 16px;
        vertical-align: middle;
    }

    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
        color: white;
    }

    .btn-success:hover {
        background-color: #218838;
        border-color: #1e7e34;
    }

    .btn-danger {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
    }

    .btn-danger:hover {
        background-color: #c82333;
        border-color: #bd2130;
    }

    .page-title {
        color: rgb(82,200,250);
        font-weight: bold;
        margin-bottom: 1.5rem;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="users-list">
        <h4 class="page-title">{{ __('app.employee_list') }}</h4>
        <div class="mb-4">
            <form action="{{ route('users.bulk-deactivate', app()->getLocale()) }}" method="POST">
                @csrf
                <div class="d-flex gap-2">
                    <a href="{{ route('users.contractorcreate', app()->getLocale()) }}" class="btn btn-success">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" class="me-1">
                            <path fill="currentColor" d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                        </svg>
                        {{ __('app.create_contractor') }}
                    </a>
                    <button id="deactivateUsersBtn" type="submit" class="btn btn-danger" onclick="return confirm('{{ __('app.confirm_disable_multiple_users') }}')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" class="me-1">
                            <path fill="currentColor" d="M12 4a4 4 0 0 1 4 4a4 4 0 0 1-4 4a4 4 0 0 1-4-4a4 4 0 0 1 4-4m0 10c4.42 0 8 1.79 8 4v2H4v-2c0-2.21 3.58-4 8-4m0-2c-2.21 0-4-1.79-4-4s1.79-4 4-4s4 1.79 4 4s-1.79 4-4 4m0 10c-4.42 0-8-1.79-8-4v-2h16v2c0 2.21-3.58 4-8 4m0-2c2.21 0 4-1.79 4-4s-1.79-4-4-4s-4 1.79-4 4s1.79 4 4 4"/>
                            <path fill="currentColor" d="M2 2l20 20l-1.41 1.41L.59 3.41z"/>
                        </svg>
                        {{ __('app.disable_selected_users') }}
                    </button>
                </div>

                <div class="table-responsive mt-3">
                    <table id="default_order" class="table table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>
                                    <input type="checkbox" id="select_all_checkbox" class="form-check-input">
                                </th>
                                <th>{{ __('app.actions') }}</th>
                                <th>{{ __('users.id_matricule_num') }}</th>
                                <th>{{ __('users.first_name') }}</th>
                                <th>{{ __('users.last_name') }}</th>
                                <th>{{ __('users.username') }}</th>
                                <th>{{ __('users.date_of_birth') }}</th>
                                <th>{{ __('users.person_id') }}</th>
                                <th>{{ __('users.role') }}</th>
                                <th>{{ __('users.job') }}</th>
                                <th>{{ __('users.corporate_e_mail') }}</th>
                                <th>{{ __('users.personal_e_mail') }}</th>
                                <th>{{ __('users.language') }}</th>
                                <th>{{ __('users.start_date') }}</th>
                                <th>{{ __('users.stop_date') }}</th>
                                <th>{{ __('users.department') }}</th>
                                <th>{{ __('users.sub_department') }}</th>
                                <th>{{ __('users.location_division') }}</th>
                                <th>{{ __('users.visible_minority') }}</th>
                                <th>{{ __('users.job_status') }}</th>
                                <th>{{ __('users.status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($employees as $employee)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="user_ids[]" class="form-check-input user-checkbox" value="{{ $employee->id }}">
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            @if($employee->status == -10)
                                                <a href="{{ route('users.unlockAccount', [$locale, $employee->id]) }}" class="btn icon btn-success" title="{{ __('app.unlock_account') }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                                        <path fill="currentColor" d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6h2c0-1.66 1.34-3 3-3s3 1.34 3 3v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2z"/>
                                                    </svg>
                                                </a>
                                            @endif

                                            <a href="{{ route('users.deactivate-employee', [app()->getLocale(), $employee->id]) }}" 
                                               class="btn icon btn-danger" 
                                               title="{{ __('app.disable_user') }}"
                                               onclick="return confirm('{{ __('app.confirm_disable_user') }}')">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                                    <path fill="currentColor" d="M12 4a4 4 0 0 1 4 4a4 4 0 0 1-4 4a4 4 0 0 1-4-4a4 4 0 0 1 4-4m0 10c4.42 0 8 1.79 8 4v2H4v-2c0-2.21 3.58-4 8-4m0-2c-2.21 0-4-1.79-4-4s1.79-4 4-4s4 1.79 4 4s-1.79 4-4 4m0 10c-4.42 0-8-1.79-8-4v-2h16v2c0 2.21-3.58 4-8 4m0-2c2.21 0 4-1.79 4-4s-1.79-4-4-4s-4 1.79-4 4s1.79 4 4 4"/>
                                                    <path fill="currentColor" d="M2 2l20 20l-1.41 1.41L.59 3.41z"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                    <td><a href="{{ route('users.view', [app()->getLocale(), $employee->id]) }}">{{ $employee->uid }}</a></td>
                                    <td>{{ $employee->fname }}</td>
                                    <td>{{ $employee->lname }}</td>
                                    <td><a href="{{ route('users.view', [app()->getLocale(), $employee->id]) }}">{{ $employee->username }}</a></td>
                                    <td>{{ $employee->dateofbirth }}</td>
                                    <td>{{ $employee->person_id }}</td>
                                    <td>{{ optional(optional($employee->role_user)->role)->name }}</td>
                                    <td>{{ optional($employee->work)->name }}</td>
                                    <td>{{ $employee->email }}</td>
                                    <td>{{ $employee->email2 }}</td>
                                    <td>{{ $employee->lang == 1 || $employee->lang == "en" ? __('app.language_english') : ($employee->lang == 2 || $employee->lang == "es" ? __('app.language_spanish') : ($employee->lang == 3 || $employee->lang == "fr" ? __('app.language_french') : ($employee->lang == 4 || $employee->lang == "pt" ? __('app.language_portuguese') : $employee->lang))) }}</td>
                                    <td>{{ $employee->datestart }}</td>
                                    <td>{{ $employee->datestop }}</td>
                                    <td>{{ optional($employee->department)->name }}</td>
                                    <td>{{ optional($employee->subdepartment)->name }}</td>
                                    <td>{{ optional($employee->location)->location_name }}</td>
                                    <td>
                                        <span class="badge {{ $employee->minority == 1 ? 'bg-success' : 'bg-danger' }}">
                                            {{ $employee->minority == 1 ? __('app.yes') : __('app.no') }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($employee->job_status == 1)
                                            {{ __('app.permanent') }}
                                        @elseif($employee->job_status == 2) 
                                            {{ __('app.permanent_part_time') }}
                                        @elseif($employee->job_status == 3)
                                            {{ __('app.full_time') }}
                                        @elseif($employee->job_status == 4)
                                            {{ __('app.temporary_part_time') }}
                                        @else
                                            {{ $employee->job_status }}
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $employee->status == 1 || $employee->status == 2 ? 'bg-success' : 'bg-danger' }}">
                                            {{ $employee->status == 1 || $employee->status == 2 ? __('app.active') : __('app.inactive') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="20" class="text-center">{{ __('app.no_employees_found') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {

        // Utiliser la délégation d'événements
        $('#select_all_checkbox').on('change', function() {
            var isChecked = $(this).prop('checked');
            $('.user-checkbox').prop('checked', isChecked);
        });

        $('.user-checkbox').on('change', function() {
            var totalCheckboxes = $('.user-checkbox').length;
            var checkedCheckboxes = $('.user-checkbox:checked').length;
            $('#select_all_checkbox').prop('checked', totalCheckboxes === checkedCheckboxes);
        });

        // Continue button
        $('#deactivateUsersBtn').on('click', function(e) {
            var selectedUsers = $('.user-checkbox:checked').length;
            if (selectedUsers === 0) {
                e.preventDefault();
                alert('{{ __("app.please_select_users") }}');
            }
        });

        $('#deactivateUsersBtn').prop('disabled', true);
        $('.user-checkbox, #select_all_checkbox').on('change', function() {
            var checkedCheckboxes = $('.user-checkbox:checked').length;
            $('#deactivateUsersBtn').prop('disabled', checkedCheckboxes === 0);
        });
        
        // Initialize DataTable
        // Destroy existing DataTable if it exists to avoid reinitialization error
        if ($.fn.DataTable.isDataTable('#default_order')) {
            $('#default_order').DataTable().destroy();
        }
        
        var table = $('#default_order').DataTable({
            "order": [[2, "asc"]],
            "pageLength": 25,
            "language": {
                "search": "{{ __('app.search') }}",
                "lengthMenu": "{{ __('app.show') }} _MENU_ {{ __('app.entries') }}",
                "info": "{{ __('app.showing') }} _START_ {{ __('app.to') }} _END_ {{ __('app.of') }} _TOTAL_ {{ __('app.entries') }}",
                "infoEmpty": "{{ __('app.showing') }} 0 {{ __('app.to') }} 0 {{ __('app.of') }} 0 {{ __('app.entries') }}",
                "infoFiltered": "({{ __('app.filtered_from') }} _MAX_ {{ __('app.total_entries') }})",
                "zeroRecords": "{{ __('app.no_matching_records_found') }}",
                "paginate": {
                    "first": "{{ __('app.first') }}",
                    "last": "{{ __('app.last') }}",
                    "next": "{{ __('app.next') }}",
                    "previous": "{{ __('app.previous') }}"
                }
            }
        });

        
    });
</script>
@endpush 