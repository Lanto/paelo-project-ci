@extends('layouts.app-bo')
@section('title', __('users.users'))
@section('content')
<style>
    /* General page styles */
    .main-content {
        padding: 2rem;
        /* background-color: #f8f9fa;*/
    }

    /* Header styles */
    .fs-6 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #2c3e50;
    }

    /* Button styles */
    .btn {
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .btn-primary {
        background-color: #4361ee;
        border-color: #4361ee;
    }

    .btn-success {
        background-color: #2ea44f;
        border-color: #2ea44f;
    }

    /* Table styles */
    .table-container {
        overflow-x: auto;
        margin: 1rem 0;
        border-radius: 8px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 0 25px rgba(0, 0, 0, 0.05);
        /*background: #fff;*/
    }

    table {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
    }

    th,
    td {
        padding: 12px 0px;
        border: 1px solid #e9ecef;
        text-align: left;
        font-size: 0.9rem;
    }

    th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #2c3e50;
    }

    tbody tr:hover {
        background-color: #f8f9fa;
        transition: background-color 0.3s ease;
    }

    /* Sticky search button styles */
    /*
    .sticky-search-button {
        position: sticky;
        top: 0;
        left: 0;
        z-index: 1000;
        background-color: #fff;
        padding: 12px;
        border: 1px solid #e9ecef;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }
    */

    /* Form control styles */
    .form-control {
        border: 1px solid #e9ecef;
        border-radius: 6px;
        padding: 8px 12px;
        font-size: 0.9rem;
        transition: border-color 0.3s ease;
    }

    .form-control:focus {
        border-color: #4361ee;
        box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
    }

    /* Action button styles */
    .icon {
        padding: 6px;
        margin: 0 2px;
    }



    /* Status indicators */
    .active {
        color: #2ea44f;
        font-weight: 600;
    }

    .inactive {
        color: #e74c3c;
        font-weight: 600;
    }
    #default_order_length {
        padding: 10px;
        /*position: fixed;*/
    }
    #default_order_filter {
        padding: 10px;
        /*
        position: fixed;
        right: 40px;
        */
    }
    /*
    #default_order_info {
        position: fixed;
        bottom: 110px;
        left: 40px;
    }
    #default_order_paginate {
        position: fixed;
        bottom: 110px;
        right: 40px;
    }
    #default_order {
        padding-top: 50px;
        padding-bottom: 50px;
    }
    */
    th:nth-child(2), td:nth-child(2) { position: sticky; left: 0; z-index: 8; }
    th:nth-child(3), td:nth-child(3) { position: sticky; left: 184px; z-index: 8; }
    th:nth-child(4), td:nth-child(4) { position: sticky; left: 368px; z-index: 8; }
    th:nth-child(5), td:nth-child(5) { position: sticky; left: 552px; z-index: 8; }
    /*
    th:nth-child(2), td:nth-child(2) { width: 184px; }
    th:nth-child(3), td:nth-child(3) { width: 184px; }
    th:nth-child(4), td:nth-child(4) { width: 184px; }
    th:nth-child(5), td:nth-child(5) { width: 184px; }
    */
</style>
<div class="main-content container-fluid">
    <div class="d-md-flex align-items-center justify-content-between mb-7">
        <div class="mb-4 mb-md-0">
            <h4 class="fs-6 mb-0">{{ __('users.users') }}</h4>
        </div>
        @if(auth()->user()->role_user->role_id != 2)
            <div class="d-flex align-items-center justify-content-between gap-6">
                @if(optional(auth()->user()->role_user)->role_id != 6)
                <!-- Bulk Actions Dropdown -->
                <div class="dropdown">
                    <select id="action" class="form-select" onchange="handleBulkAction()">
                        <option value="">{{ __('users.bulk_actions') }}</option>
                        <option value="reset">{{ __('users.reset_filters') }}</option>
                        <option value="bulkstatus">{{ __('users.bulk_status_change') }}</option>
                        @if(optional(auth()->user()->role_user)->role_id === \App\Models\Role::SUPER_TRAINER_ROLE_ID)
                        <option value="bulkeditselect">{{ __('users.bulk_edit') }}</option>
                        @endif
                        <option value="enable">{{ __('users.enable_all_users') }}</option>
                        <option value="disable">{{ __('users.disable_all_users') }}</option>
                        <option value="exportqr">{{ __('users.export_qr_codes') }}</option>
                        <option value="blocked">{{ __('users.blocked_users_list') }}</option>
                    </select>
                </div>
                @else
                <input type="hidden" id="action" value="" aria-hidden="true">
                @endif
                
                @if(optional(auth()->user()->role_user)->role_id != 6)
                <a href="{{ route('users.export', $locale) }}" class="btn btn-primary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                    <i class="ti ti-file-export fs-4"></i>
                    {{ __('app.export') }}
                </a>
                @endif
                @if(optional(auth()->user()->role_user)->role_id != 6)
                <a href="{{ route('users.create', $locale) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                    <i class="ti ti-plus fs-4"></i>
                    {{ __('users.create_users') }}
                </a>
                @endif
            </div>
        @endif
    </div>
    <section class="section">
        <div class="card">
            <div class="{{ $setting->table_div_class }}">
                <table id="default_order_with_search" class="{{ $setting->table_class }} display text-nowrap">
                    <thead class="{{ $setting->table_thead_class }}">
                        <tr>
                            <th style="display: none;">#</th>
                            <th class="table-actions sticky-search-button">{{ __('users.actions') }}</th>
                            <th class="sticky-search-button">{{ __('users.id_matricule_num') }}</th>
                            <th class="sticky-search-button">{{ __('users.first_name') }}</th>
                            <th class="sticky-search-button">{{ __('users.last_name') }}</th>
                            <th>{{ __('users.username') }}</th>
                            @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                <th>{{ __('users.date_of_birth') }}</th>
                                <th>{{ __('users.place_of_birth') }}</th>
                            @endif
                            <th>{{ __('users.person_id') }}</th>
                            <th>{{ __('users.role') }}</th>
                            <th>{{ __('users.job') }}</th>
                            @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                <th>{{ __('users.corporate_e_mail') }}</th>
                                <th>{{ __('users.personal_e_mail') }}</th>
                            @endif
                            <th>{{ __('users.language') }}</th>
                            @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                <th>{{ __('users.sex') }}</th>
                            @endif
                            <th>{{ __('users.start_date') }}</th>
                            <th>{{ __('users.stop_date') }}</th>
                            <th>{{ __('users.department') }}</th>
                            <th>{{ __('users.sub_department') }}</th>
                            <th>{{ __('users.location_division') }}</th>
                            <th>{{ __('users.employee_categories') }}</th>
                            <th>{{ __('users.employer') }}</th>
                            <th>{{ __('users.is_responsible_lockout') }}</th>
                            <th>{{ __('users.is_responsible_procedure') }}</th>
                            <th>{{ __('users.requisition_s_adminnistrator') }}</th>
                            <th>{{ __('users.visible_minority') }}</th>
                            <th>{{ __('users.job_status') }}</th>
                            <th>{{ __('users.status') }}</th>
                            <th>{{ __('users.last_login') }}</th>
                            <th style="display: none;">#</th>
                        </tr>
                        <tr class="no-sort">
                            <th style="display: none;"><input type="text" class="form-control" placeholder="{{ __('app.search') }}"></th>
                            <th class="table-actions sticky-search-button"></th> <!-- Vide pour la colonne actions -->
                            <th class="sticky-search-button"><input type="text" class="form-control" placeholder="{{ __('users.id_matricule_num') }}"></th>
                            <th class="sticky-search-button"><input type="text" class="form-control" placeholder="{{ __('users.first_name') }}"></th>
                            <th class="sticky-search-button"><input type="text" class="form-control" placeholder="{{ __('users.last_name') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.username') }}"></th>
                            @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                <th><input type="text" class="form-control" placeholder="{{ __('users.date_of_birth') }}"></th>
                                <th><input type="text" class="form-control" placeholder="{{ __('users.place_of_birth') }}"></th>
                            @endif
                            <th><input type="text" class="form-control" placeholder="{{ __('users.person_id') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.role') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.job') }}"></th>
                            @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                <th><input type="text" class="form-control" placeholder="{{ __('users.corporate_e_mail') }}"></th>
                                <th><input type="text" class="form-control" placeholder="{{ __('users.personal_e_mail') }}"></th>
                            @endif
                            <th><input type="text" class="form-control" placeholder="{{ __('users.language') }}"></th>
                            @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                <th><input type="text" class="form-control" placeholder="{{ __('users.sex') }}"></th>
                            @endif
                            <th><input type="text" class="form-control" placeholder="{{ __('users.start_date') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.stop_date') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.department') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.sub_department') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.location_division') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.employee_categories') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.employer') }}"></th>
                            <th>
                                <select class="form-control">
                                    <option value="">{{ __('users.is_responsible_lockout') }}</option>
                                    <option value="yes">Yes</option>
                                    <option value="no">No</option>
                                </select>
                            </th>
                            <th>
                                <select class="form-control">
                                    <option value="">{{ __('users.is_responsible_procedure') }}</option>
                                    <option value="yes">Yes</option>
                                    <option value="no">No</option>
                                </select>
                            </th>
                            <th>
                                <select class="form-control">
                                    <option value="">{{ __('users.requisition_s_adminnistrator') }}</option>
                                    <option value="yes">Yes</option>
                                    <option value="no">No</option>
                                </select>
                            </th>
                            <th>
                                <select class="form-control">
                                    <option value="">{{ __('users.visible_minority') }}</option>
                                    <option value="yes">Yes</option>
                                    <option value="no">No</option>
                                </select>
                            </th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.job_status') }}"></th>
                            <th>
                                <select class="form-control" >
                                    <option value="">{{ __('users.status') }}</option>
                                    <option value="yes">Yes</option>
                                    <option value="no">No</option>
                                </select>
                            </th>
                           
                            <th><input type="text" class="form-control" placeholder="{{ __('users.last_login') }}"></th>
                            <th style="display: none;"><input type="text" class="form-control" placeholder="#"></th>
                        </tr>
                    </thead>
                    <tbody class="{{ $setting->table_tbody_class }}">
                        @foreach ($users as $user)
                        <tr>
                            <td style="display: none;"><a href="{{ route('users.view', [$locale, $user->id]) }}">{{ $user->id }}</a></td>
                            <td class="sticky-search-button">
                                <a href="{{ route('users.view', [$locale, $user->id]) }}" class="btn icon btn-info" title="{{ __('app.view') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                        <path d="M12 4c-4.9 0-8.8 5.1-8.8 6s3.9 6 8.8 6 8.8-5.1 8.8-6-3.9-6-8.8-6zm0 10c-2.2 0-4-1.8-4-4s1.8-4 4-4 4 1.8 4 4-1.8 4-4 4z" />
                                    </svg>
                                </a>
                                @if (in_array(Auth::user()->role_user->role->id, array(1, 4)))
                                    <a href="{{ route('users.edit', [$locale, $user->id]) }}" class="btn icon btn-warning" title="{{ __('app.edit') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                            <path d="M20.71 7.04l-3.75-3.75c-.78-.78-2.05-.78-2.83 0L2.29 16.29c-.39.39-.6.91-.6 1.46v4.25c0 .41.34.75.75.75h4.25c.55 0 1.07-.21 1.46-.6L20.71 9.87c.39-.39.6-.91.6-1.46v-4.25c0-.41-.34-.75-.75-.75zm-13.16 12.52l-1.85.62.62-1.85 9.33-9.33 1.23 1.23-9.33 9.33z" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('users.loginAs', [$locale, $user->id]) }}" class="btn icon btn-success" title="{{ __('users.login_as') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                                            <path fill="currentColor" d="M10 11V8l5 4l-5 4v-3H1v-2zm-7.542 4h2.124A8.003 8.003 0 0 0 20 12A8 8 0 0 0 4.582 9H2.458C3.732 4.943 7.522 2 12 2c5.523 0 10 4.477 10 10s-4.477 10-10 10c-4.478 0-8.268-2.943-9.542-7" />
                                        </svg>
                                    </a>
                                    @if($user->status == -10)
                                        <a href="{{ route('users.unlockAccount', [$locale, $user->id]) }}" class="btn icon btn-success" title="{{ __('users.unlock_account') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                                <path fill="currentColor" d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6h2c0-1.66 1.34-3 3-3s3 1.34 3 3v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2z"/>
                                            </svg>
                                        </a>
                                    @endif
                                    @if($user->status == 2 || $user->status == 3)
                                        <a href="{{ route('users.reinitializePassword', [$locale, $user->id]) }}" 
                                        class="btn icon btn-secondary" 
                                        title="{{ __('menus.change_password') }}"
                                        onclick="return confirm('{{ __('auth.confirm_reset_password') }}');">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                                <path fill="currentColor" d="M12 4c-4.42 0-8 3.58-8 8s3.58 8 8 8s8-3.58 8-8h-2c0 3.31-2.69 6-6 6s-6-2.69-6-6s2.69-6 6-6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35C16.17 4.78 14.2 4 12 4z"/>
                                            </svg>
                                        </a>
                                    @endif
                                    <a href="{{ route('users.destroy', [$locale, $user->id]) }}" 
                                    class="btn icon btn-danger" 
                                    title="{{ __('app.delete') }}"
                                    onclick="return confirm('{{ __('app.are_you_sure_delete_user') }}');">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                            <path fill="currentColor" d="M19 6.41L17.59 5L12 10.59L6.41 5L5 6.41L10.59 12L5 17.59L6.41 19L12 13.41L17.59 19L19 17.59L13.41 12L19 6.41z"/>
                                        </svg>
                                    </a>
                                    @if ($user->email || $user->email)
                                    <a href="{{ route('users.sendNotification', [$locale, $user]) }}" class="btn icon btn-primary" title="{{ __('app.send_email') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-mail">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                            <polyline points="22,6 12,13 2,6"></polyline>
                                        </svg>

                                    </a>
                                    @endif
                                @endif
                            </td>
                            <td class="sticky-search-button"><a href="{{ route('users.view', [$locale, $user->id]) }}">{{ $user->uid }}</a></td>
                            <td class="sticky-search-button">{{ $user->fname }}</td>
                            <td class="sticky-search-button">{{ $user->lname }}</td>
                            <td><a href="{{ route('users.view', [$locale, $user->id]) }}">{{ $user->username }}</a></td>
                            @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                <td>{{ $user->dateofbirth }}</td>
                                <td>{{ optional($user->place_of_birth)->name }}</td>
                            @endif
                            <td>{{ $user->person_id }}</td>
                            <td>{{ optional(optional($user->role_user)->role)->name }}</td>
                            <td>{{ optional($user->work)->name }}</td>
                            @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->email2 }}</td>
                            @endif
                            <td>
                                @switch($user->lang)
                                    @case(1)
                                    @case('en') 
                                        {{ 'English' }}
                                        @break
                                    @case(2)
                                    @case('es')
                                        {{ 'Espagnol' }}
                                        @break
                                    @case(3)
                                    @case('fr')
                                        {{ 'Français' }}
                                        @break
                                    @case(4) 
                                    @case('pt')
                                        {{ 'Portugais' }}
                                        @break
                                    @default
                                        {{ $user->lang }}
                                @endswitch
                            </td>
                            @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                <td>{{ $user->sex == 0 ? __('users.male') : ($user->sex == 1 ? __('users.female') : __('app.other')) }}</td>
                            @endif
                            <td>{{ $user->datestart }}</td>
                            <td>{{ $user->datestop }}</td>
                            <td>{{ optional(($user->department))->name }}</td>
                            <td>{{ optional(($user->subdepartment))->name }}</td>
                            <td>{{ optional(($user->location))->name }}</td>
                            <td>{{ optional(($user->employee_category))->name }}</td>
                            <td>{{ optional(($user->employer))->name }}</td>
                            <td><span class="badge {{ $user->is_lockout_resp == 1 ? 'bg-success' : 'bg-danger' }}">{{ $user->is_lockout_resp == 1 ? 'Yes' : 'No' }}</span></td>
                            <td><span class="badge {{ $user->is_lockout_resp == 1 ? 'bg-success' : 'bg-danger' }}">{{ $user->is_lockout_resp == 1 ? 'Yes' : 'No' }}</span></td>
                            <td><span class="badge {{ $user->is_adminreq == 1 ? 'bg-success' : 'bg-danger' }}">{{ $user->is_adminreq == 1 ? 'Yes' : 'No' }}</span></td>
                            <td><span class="badge {{ $user->minority == 1 ? 'bg-success' : 'bg-danger' }}">{{ $user->minority == 1 ? 'Yes' : 'No' }}</span></td>
                            <td>
                                @if($user->job_status == 1)
                                    Permanent
                                @elseif($user->job_status == 2) 
                                    Permanent Part-time
                                @elseif($user->job_status == 3)
                                    Full-time
                                @elseif($user->job_status == 4)
                                    Temporary Part-time
                                @else
                                    {{ $user->job_status }}
                                @endif
                            </td>
                            {{-- <td><span class="badge {{ in_array($user->status, [1,2,3]) ? 'bg-success' : ($user->status == -10 ? 'bg-danger' : 'bg-warning') }}">{{ in_array($user->status, [1,2,3]) ? 'Active' : ($user->status == -10 ? 'Blocked' : 'Inactive') }}</span></td> --}}
                            <td><span class="badge {{ in_array($user->status, [1,2,3]) ? 'bg-success' : 'bg-danger' }}">{{ in_array($user->status, [1,3]) ? 'Yes' : 'No' }}</span></td>
                            <td>{{ $user->last_login_at }}</td>
                            <td style="display: none;">{{ $user->id }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<!-- Modal de confirmation -->
<div class="modal fade" id="modal-dialog-confirm" tabindex="-1" aria-labelledby="modal-title" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title" id="modal-title">{{ __('app.confirm') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-body">
                {{ __('app.are_you_sure') }}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                <button type="button" class="btn btn-primary" id="modal-confirm-button" onclick="performAction(document.getElementById('action').value)">{{ __('app.confirm') }}</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        let table = new DataTable('#default_order_with_search');

        table.columns().every(function() {
            var column = this;
            $('input, select', this.header()).on('keyup change clear', function() {
                if (column.search() !== this.value) {
                    column.search(this.value).draw();
                }
            });
        });
    });

    // Configuration des routes pour les actions en masse
    const routes = {
        reset: "{{ route('users.index', ['locale' => $locale, 'is_temporary' => 0]) }}",
        bulkstatus: "{{ route('users.bulk-edit-status', ['locale' => $locale]) }}",
        bulkeditselect: "{{ route('users.bulkEditSelect', ['locale' => $locale]) }}",
        enable: "{{ route('users.enableAllUsers', ['locale' => $locale]) }}",
        disable: "{{ route('users.disableAllUsers', ['locale' => $locale]) }}",
        exportqr: "{{ route('users.exportQrCodeUsers', ['locale' => $locale]) }}",
        blocked: "{{ route('users.showBlockedUsers', ['locale' => $locale]) }}"
    };

    function handleBulkAction() {
        var action = document.getElementById('action').value;
        
        switch(action) {
            case 'bulkstatus':
                window.location.href = routes.bulkstatus;
                break;
            case 'bulkeditselect':
                window.location.href = routes.bulkeditselect;
                break;
            case 'enable':
                if(confirm("{{ __('users.confirm_enable_all') }}")) {
                    window.location.href = routes.enable;
                }
                break;
            case 'disable':
                if(confirm("{{ __('users.confirm_disable_all') }}")) {
                    window.location.href = routes.disable;
                }
                break;
            case 'exportqr':
                window.location.href = routes.exportqr;
                break;
            case 'blocked':
                window.location.href = routes.blocked;
                break;
            case 'reset':
                window.location.reload();
                break;
        }
        
        // Reset the select to default option
        document.getElementById('action').value = '';
    }

    function performAction(val) {
        let action = document.getElementById('action');
        if (routes[val]) {
            window.location.replace(routes[val]);
        }
        
        if (action.value == 'enable' || action.value == 'disable' || action.value == 'exportqr') {
            $('#modal-dialog-confirm').modal('hide');
            if (routes[action.value]) {
                window.location.replace(routes[action.value]);
            }
            action.value = "";
        }
    }
</script>
@endsection