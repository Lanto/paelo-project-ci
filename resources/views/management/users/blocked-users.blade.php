@extends('layouts.app-bo')
@section('title', __('users.blocked_users_list'))
@section('content')
<style>
    .main-content {
        padding: 2rem;
    }
    
    .fs-6 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #2c3e50;
    }
    
    .btn {
        border-radius: 6px;
    }
    
    .card {
        border-radius: 12px;
        box-shadow: 0 0 25px rgba(0, 0, 0, 0.05);
    }
    
    table {
        width: 100%;
    }
    
    th, td {
        padding: 12px 16px;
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
    }
    
    .form-control {
        border: 1px solid #e9ecef;
        border-radius: 6px;
        padding: 8px 12px;
        font-size: 0.9rem;
    }
    
    .icon {
        padding: 6px;
        margin: 0 2px;
    }
</style>
<div class="main-content container-fluid">
    <div class="d-md-flex align-items-center justify-content-between mb-7">
        <div class="mb-4 mb-md-0">
            <h4 class="fs-6 mb-0">{{ __('users.blocked_users_list') }}</h4>
            <p class="text-muted mt-2">
                {{ __('users.blocked_users_description') }}
            </p>
        </div>
        <div class="d-flex align-items-center gap-6">
            <a href="{{ route('users.index', [$locale, 0]) }}" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                <i class="ti ti-arrow-left fs-4"></i>
                {{ __('users.back_to_users') }}
            </a>
            <a href="{{ route('users.export', $locale) }}" class="btn btn-primary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                <i class="ti ti-file-export fs-4"></i>
                {{ __('app.export') }}
            </a>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="{{ $setting->table_div_class }}">
                <table id="default_order" class="{{ $setting->table_class }}">
                    <thead class="{{ $setting->table_thead_class }}">
                        <tr>
                            <th>#</th>
                            <th>{{ __('users.actions') }}</th>
                            <th>{{ __('users.id_matricule_num') }}</th>
                            <th>{{ __('users.first_name') }}</th>
                            <th>{{ __('users.last_name') }}</th>
                            <th>{{ __('users.username') }}</th>
                            <th>{{ __('users.department') }}</th>
                            <th>{{ __('users.corporate_e_mail') }}</th>
                            <th>{{ __('users.sub_department') }}</th>
                            <th>{{ __('users.last_login') }}</th>
                        </tr>
                        <tr class="no-sort">
                            <th><input type="text" class="form-control" placeholder="{{ __('app.search') }}"></th>
                            <th></th> <!-- Vide pour la colonne actions -->
                            <th><input type="text" class="form-control" placeholder="{{ __('users.id_matricule_num') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.first_name') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.last_name') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.username') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.department') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.corporate_e_mail') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.sub_department') }}"></th>
                            <th><input type="text" class="form-control" placeholder="{{ __('users.last_login') }}"></th>
                        </tr>
                    </thead>
                    <tbody class="{{ $setting->table_tbody_class }}">
                        @foreach ($users as $user)
                        <tr>
                            <td><a href="{{ route('users.view', [$locale, $user->id]) }}">{{ $user->id }}</a></td>
                            <td>
                                <a href="{{ route('users.view', [$locale, $user->id]) }}" class="btn icon btn-info" title="View">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                        <path d="M12 4c-4.9 0-8.8 5.1-8.8 6s3.9 6 8.8 6 8.8-5.1 8.8-6-3.9-6-8.8-6zm0 10c-2.2 0-4-1.8-4-4s1.8-4 4-4 4 1.8 4 4-1.8 4-4 4z" />
                                    </svg>
                                </a>
                                @if (in_array(Auth::user()->role_user->role->id, array(1, 5)))
                                <a href="{{ route('users.unlockAccount', [$locale, $user->id]) }}" class="btn icon btn-success" title="Unlock Account">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                        <path fill="currentColor" d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6h2c0-1.66 1.34-3 3-3s3 1.34 3 3v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2z"/>
                                    </svg>
                                </a>
                                <a href="{{ route('users.reinitializePassword', [$locale, $user->id]) }}" 
                                   class="btn icon btn-secondary" 
                                   title="Reset Password"
                                   onclick="return confirm('{{ __('auth.confirm_reset_password') }}');">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                        <path fill="currentColor" d="M12 4c-4.42 0-8 3.58-8 8s3.58 8 8 8s8-3.58 8-8h-2c0 3.31-2.69 6-6 6s-6-2.69-6-6s2.69-6 6-6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35C16.17 4.78 14.2 4 12 4z"/>
                                    </svg>
                                </a>
                                @if ($user->email)
                                <a href="{{ route('users.sendNotification', [$locale, $user]) }}" class="btn icon btn-primary" title="Send Email">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-mail">
                                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                        <polyline points="22,6 12,13 2,6"></polyline>
                                    </svg>
                                </a>
                                @endif
                                @endif
                            </td>
                            <td><a href="{{ route('users.view', [$locale, $user->id]) }}">{{ $user->uid }}</a></td>
                            <td>{{ $user->fname }}</td>
                            <td>{{ $user->lname }}</td>
                            <td><a href="{{ route('users.view', [$locale, $user->id]) }}">{{ $user->username }}</a></td>
                            <td>{{ optional($user->department)->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ optional($user->subdepartment)->name }}</td>
                            <td>{{ $user->last_login_at }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#default_order').DataTable({
            "order": [[0, "asc"]],
            "pageLength": 25,
            "language": {
                "search": "{{ __('app.search') }}:",
                "lengthMenu": "{{ __('app.show') }} _MENU_ {{ __('app.entries') }}",
                "info": "{{ __('app.showing') }} _START_ {{ __('app.to') }} _END_ {{ __('app.of') }} _TOTAL_ {{ __('app.entries') }}",
                "paginate": {
                    "first": "{{ __('app.first') }}",
                    "last": "{{ __('app.last') }}",
                    "next": "{{ __('app.next') }}",
                    "previous": "{{ __('app.previous') }}"
                }
            }
        });

        // Appliquer les filtres de recherche par colonne
        $('#default_order thead tr:eq(1) th').each(function(i) {
            $('input, select', this).on('keyup change', function() {
                if ($('#default_order').DataTable().column(i).search() !== this.value) {
                    $('#default_order').DataTable().column(i).search(this.value).draw();
                }
            });
        });
    });
</script>
@endsection 