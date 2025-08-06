@extends('layouts.app-bo')
@section('title', __('users.users'))
@section('content')

<style>
    .main-content {
        margin-right: 4rem;
        margin-left: 4rem;
    }

    .card1{
        padding: 2rem;
    }

    .bg-authorized {
        background-color: Green;
        color : white;
    }

    .bg-pending {
        background-color: Red;
        color : white;
    }
    
    .badge{
        font-size: 13px;
        font-weight: bold;
        border-radius: 8px;
        padding: 10px;
    }

    
</style>
<div class="main-content container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>{{ __('users.temporary_users') }}</h3>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-body">

                <div class="d-flex align-items-center gap-3 mb-7 mt-4">
                    <div class="mb-4 mb-md-0 d-flex align-items-center gap-3">
                        <a href="{{ route('users.index', ['locale' => $locale, 'is_temporary' => 1]) }}" class="btn btn-secondary" title="{{ __('app.back') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" class="me-1">
                                <path fill="currentColor" d="M20 11H7.83l5.59-5.59L12 4l-8 8l8 8l1.41-1.41L7.83 13H20v-2z"/>
                            </svg>
                            {{ __('app.back') }}
                        </a>
                       
                    </div>
                    <div>
                        <a href="{{ route('users.temporary-log', $locale) }}" class="btn btn-info" title="{{ __('app.view_temporary_logs') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" class="me-1">
                                <path fill="currentColor" d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1s-1-.45-1-1s.45-1 1-1zm-2 14l-4-4l1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/>
                            </svg>
                            {{ __('users.view_temporary_logs') }}
                        </a>
                    </div>
                </div>
            <div class="{{ $setting->table_div_class }}">
                <table id="default_order" class="{{ $setting->table_class }} display text-nowrap">
                    <thead class="{{ $setting->table_thead_class }}">
                        <tr>
                            <th>ID</th>
                            <th class="table-actions">Actions</th>
                            <th>{{ __('users.status') }}</th>
                            <th>{{ __('users.id_matricule_num') }}</th>
                            <th>{{ __('users.first_name') }}</th>
                            <th>{{ __('users.last_name') }}</th>
                            <th>{{ __('users.username') }}</th>
                            @if(auth()->user()->role_user->role_id != 5)
                            <th>{{ __('users.date_of_birth') }}</th>
                            @endif
                            <th style="display: none;">{{ __('users.work_name') }}</th>
                            @if(auth()->user()->role_user->role_id != 5)
                            <th>{{ __('users.corporate_e_mail') }}</th>
                            <th>{{ __('users.personal_e_mail') }}</th>
                            @endif
                            <th>{{ __('users.language') }}</th>
                            <th>{{ __('users.start_date') }}</th>
                            <th>{{ __('users.stop_date') }}</th>
                            <th>{{ __('users.department') }}</th>
                            <th>{{ __('users.sub_department') }}</th>
                            <th>{{ __('users.location_division') }}</th>
                            <th>{{ __('users.employer') }}</th>
                            <th>{{ __('users.job_status') }}</th>
                            <th>ID</th>
                        </tr>
                        <tr class="no-sort">
                            <th><input type="number" class="form-control" placeholder="ID"></th>
                            <th class="table-actions"></th>
                            <th>
                                <select class="form-control">
                                    <option value="">Status</option>
                                    <option value="-2">Pending</option>
                                    <option value="-1">Authorized</option>
                                </select>
                            </th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.id_matricule_num') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.first_name') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.last_name') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.username') }}"></th>
                            @if(auth()->user()->role_user->role_id != 5)
                            <th><input type="date" class="form-control" placeholder="{{ __('users.date_of_birth') }}"></th>
                            @endif
                            <th style="display: none;"><input type="text" class="form-control" placeholder="{{ __('users.work_name') }}"></th>
                            @if(auth()->user()->role_user->role_id != 5)
                            <th><input type="email" class="form-control" placeholder="{{ __('users.corporate_e_mail') }}"></th>
                            <th><input type="email" class="form-control" placeholder="{{ __('users.personal_e_mail') }}"></th>
                            @endif
                            <th>
                                <select class="form-control">
                                    <option value="">{{ __('users.language') }}</option>
                                    <option value="en">English</option>
                                    <option value="es">Espagnol</option>
                                    <option value="fr">Francais</option>
                                    <option value="pt">Portugais</option>
                                </select>
                            </th>
                            <th><input type="date" class="form-control" placeholder="{{ __('users.start_date') }}"></th>
                            <th><input type="date" class="form-control" placeholder="{{ __('users.stop_date') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.department') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.sub_department') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.location_division') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.employer') }}"></th>
                            <th>
                                <select class="form-control">
                                    <option value="">{{ __('users.job_status') }}</option>
                                    <option value="1">Permanent</option>
                                    <option value="2">Permanent Part-time</option>
                                    <option value="3">Full-time</option>
                                    <option value="4">Temporary Part-time</option>
                                </select>
                            </th>
                            <th><input type="text" class="form-control" placeholder="#"></th>
                        </tr>
                    </thead>
                    <tbody class="{{ $setting->table_tbody_class }}">
                        @foreach ($users as $user)
                        <tr>
                            <td><a href="{{ route('users.view', [$locale, $user->id]) }}">{{ $user->id }}</a></td>
                            <td>
                                <a href="{{ route('users.approve', [$locale, $user->id]) }}" class="btn icon btn-success" title="{{ __('app.approved') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                        <path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19L21 7l-1.41-1.41L9 16.17z"/>
                                    </svg>
                                </a>
                                <a href="{{ route('users.view', [$locale, $user->id]) }}" class="btn icon btn-info" title="{{ __('app.view') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                        <path d="M12 4c-4.9 0-8.8 5.1-8.8 6s3.9 6 8.8 6 8.8-5.1 8.8-6-3.9-6-8.8-6zm0 10c-2.2 0-4-1.8-4-4s1.8-4 4-4 4 1.8 4 4-1.8 4-4 4z" />
                                    </svg>
                                </a>                                
                                <a href="{{ route('users.destroy', [$locale, $user->id]) }}" 
                                    class="btn icon btn-danger" 
                                    title="{{ __('app.delete') }}"
                                    onclick="return confirm('{{ __('app.are_you_sure_delete_user') }}');">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                        <path fill="currentColor" d="M19 6.41L17.59 5L12 10.59L6.41 5L5 6.41L10.59 12L5 17.59L6.41 19L12 13.41L17.59 19L19 17.59L13.41 12L19 6.41z"/>
                                    </svg>
                                </a>
                            </td>
                            <td>
                                @if($user->status == -2)
                                    <span class="badge bg-pending">{{ __('app.pending') }}</span>
                                @elseif($user->status == -1)
                                    <span class="badge bg-authorized">{{ __('app.authorized') }}</span>
                                @endif
                            </td>
                            <td><a href="{{ route('users.view', [$locale, $user->id]) }}">{{ $user->uid }}</a></td>
                            <td>{{ $user->fname }}</td>
                            <td>{{ $user->lname }}</td>
                            <td><a href="{{ route('users.view', [$locale, $user->id]) }}">{{ $user->username }}</a></td>
                            @if(auth()->user()->role_user->role_id != 5)
                            <td>{{ $user->dateofbirth }}</td>
                            @endif
                            <td style="display: none;">{{ optional($user->work)->name }}</td>
                            @if(auth()->user()->role_user->role_id != 5)
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->email2 }}</td>
                            @endif
                            <td>{{ $user->lang == 1 || $user->lang == "en" ? __('app.language_english') : ($user->lang == 2 || $user->lang == "es" ? __('app.language_spanish') : ($user->lang == 3 || $user->lang == "fr" ? __('app.language_french') : ($user->lang == 4 || $user->lang == "pt" ? __('app.language_portuguese') : $user->lang))) }}</td>
                            <td>{{ $user->datestart }}</td>
                            <td>{{ $user->datestop }}</td>
                            <td>{{ optional(($user->department))->name }}</td>
                            <td>{{ optional(($user->subdepartment))->name }}</td>
                            <td>{{ optional(($user->location))->name }}</td>
                            <td>{{ optional(($user->employer))->name }}</td>
                            <td>
                                @if($user->job_status == 1)
                                    {{ __('app.permanent') }}
                                @elseif($user->job_status == 2) 
                                    {{ __('app.permanent_part_time') }}
                                @elseif($user->job_status == 3)
                                    {{ __('app.full_time') }}
                                @elseif($user->job_status == 4)
                                    {{ __('app.temporary_part_time') }}
                                @else
                                    {{ $user->job_status }}
                                @endif
                            </td>
                            <td>{{ $user->id }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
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
        let table = new DataTable('#default_order');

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