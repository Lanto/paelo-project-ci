@extends('layouts.app-bo')
@section('title', __('users.blocked_users_list'))
@section('content')
<style>
    .scrool-btn {
        position: fixed;
        bottom: 85px;
        right: 25px;
        z-index: 10;
    }
</style>

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h4 class="card-title">
                            <iconify-icon icon="majesticons:users-line"></iconify-icon>
                            {{ __('users.blocked_users_list') }}
                        </h4>
                        <p class="text-muted">{{ $users->total() }} {{ __('users.account_blocked') }}</p>
                    </div>
                    <div class="d-flex gap-3">
                        <a href="{{ route('users.index', [$locale, 0]) }}" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-left fs-4"></i>
                            {{ __('users.back_to_users') }}
                        </a>
                    <a href="{{ route('users.exportBlocked', $locale) }}" class="btn btn-primary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                        <i class="ti ti-file-export fs-4"></i>
                        {{ __('app.export') }}
                    </a>
                    </div>
                </div>

                <form action="{{ route('users.showBlockedUsers', $locale) }}" method="GET" id="form-search">
                    <!-- Pagination avant tableau -->
                    <div class="mt-3 ms-2 me-2">
                        {{ $users->appends(request()->query())->links() }}
                    </div>

                    <div class="{{ $setting->table_div_class }}" id="table-users">
                        <table class="{{ $setting->table_class }}" id="table-users">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th>{{ __('users.actions') }}</th>
                                    <th>
                                        <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'uid', 'sort_dir' => (request('sort_by') === 'uid' && request('sort_dir') === 'asc') ? 'desc' : 'asc']) }}">
                                            {{ __('users.id_matricule_num') }}
                                            @if(request('sort_by') === 'uid')
                                                {!! request('sort_dir') === 'asc' ? '<i class="ti ti-chevron-up"></i>' : '<i class="ti ti-chevron-down"></i>' !!}
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'fname', 'sort_dir' => (request('sort_by') === 'fname' && request('sort_dir') === 'asc') ? 'desc' : 'asc']) }}">
                                            {{ __('users.first_name') }}
                                            @if(request('sort_by') === 'fname')
                                                {!! request('sort_dir') === 'asc' ? '<i class="ti ti-chevron-up"></i>' : '<i class="ti ti-chevron-down"></i>' !!}
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'lname', 'sort_dir' => (request('sort_by') === 'lname' && request('sort_dir') === 'asc') ? 'desc' : 'asc']) }}">
                                            {{ __('users.last_name') }}
                                            @if(request('sort_by') === 'lname')
                                                {!! request('sort_dir') === 'asc' ? '<i class="ti ti-chevron-up"></i>' : '<i class="ti ti-chevron-down"></i>' !!}
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'username', 'sort_dir' => (request('sort_by') === 'username' && request('sort_dir') === 'asc') ? 'desc' : 'asc']) }}">
                                            {{ __('users.username') }}
                                            @if(request('sort_by') === 'username')
                                                {!! request('sort_dir') === 'asc' ? '<i class="ti ti-chevron-up"></i>' : '<i class="ti ti-chevron-down"></i>' !!}
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'department_id', 'sort_dir' => (request('sort_by') === 'department_id' && request('sort_dir') === 'asc') ? 'desc' : 'asc']) }}">
                                            {{ __('users.department') }}
                                            @if(request('sort_by') === 'department_id')
                                                {!! request('sort_dir') === 'asc' ? '<i class="ti ti-chevron-up"></i>' : '<i class="ti ti-chevron-down"></i>' !!}
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'email', 'sort_dir' => (request('sort_by') === 'email' && request('sort_dir') === 'asc') ? 'desc' : 'asc']) }}">
                                            {{ __('users.corporate_e_mail') }}
                                            @if(request('sort_by') === 'email')
                                                {!! request('sort_dir') === 'asc' ? '<i class="ti ti-chevron-up"></i>' : '<i class="ti ti-chevron-down"></i>' !!}
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'subdepartment_id', 'sort_dir' => (request('sort_by') === 'subdepartment_id' && request('sort_dir') === 'asc') ? 'desc' : 'asc']) }}">
                                            {{ __('users.sub_department') }}
                                            @if(request('sort_by') === 'subdepartment_id')
                                                {!! request('sort_dir') === 'asc' ? '<i class="ti ti-chevron-up"></i>' : '<i class="ti ti-chevron-down"></i>' !!}
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'date_last_login', 'sort_dir' => (request('sort_by') === 'date_last_login' && request('sort_dir') === 'asc') ? 'desc' : 'asc']) }}">
                                            {{ __('users.last_login') }}
                                            @if(request('sort_by') === 'date_last_login')
                                                {!! request('sort_dir') === 'asc' ? '<i class="ti ti-chevron-up"></i>' : '<i class="ti ti-chevron-down"></i>' !!}
                                            @endif
                                        </a>
                                    </th>
                                </tr>
                            </thead>

                            <thead class="thead-light">
                                <tr>
                                    <th class="text-center">
                                        <a class="btn bg-danger-subtle text-danger" href="{{ route('users.showBlockedUsers', $locale) }}" title="{{ __('app.reset_filter') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            <i class="ti ti-filter-off fs-4"></i>
                                        </a>
                                        <button class="btn bg-success-subtle text-success" type="submit" title="{{ __('app.search') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            <i class="ti ti-search fs-4"></i>
                                        </button>
                                    </th>
                                    <th><input type="text" class="form-control" name="matricule_id" value="{{ request('matricule_id') }}" placeholder="{{ __('users.id_matricule_num') }}"></th>
                                    <th><input type="text" class="form-control" name="fname" value="{{ request('fname') }}" placeholder="{{ __('users.first_name') }}"></th>
                                    <th><input type="text" class="form-control" name="lname" value="{{ request('lname') }}" placeholder="{{ __('users.last_name') }}"></th>
                                    <th><input type="text" class="form-control" name="username" value="{{ request('username') }}" placeholder="{{ __('users.username') }}"></th>
                                    <th>
                                        <select class="form-select select2" name="department_id">
                                            <option value="">&nbsp;</option>
                                            @foreach ($departments as $dept)
                                                <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th><input type="text" class="form-control" name="email" value="{{ request('email') }}" placeholder="{{ __('users.corporate_e_mail') }}"></th>
                                    <th>
                                        <select class="form-select select2" name="subdepartment_id">
                                            <option value="">&nbsp;</option>
                                            @foreach ($subdepartments as $sub)
                                                <option value="{{ $sub->id }}" {{ request('subdepartment_id') == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th>
                                        <input type="text" class="form-control daterange" name="date_last_login" 
                                               value="{{ request('date_last_login') }}" 
                                               placeholder="{{ __('users.last_login') }}">
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="{{ $setting->table_tbody_class }}">
                                @forelse ($users as $user)
                                    <tr>
                                        <td class="sticky-search-button">
                                            <a href="{{ route('users.view', [$locale, $user->id]) }}" class="btn icon btn-info" title="{{ __('app.view') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                                    <path d="M12 4c-4.9 0-8.8 5.1-8.8 6s3.9 6 8.8 6 8.8-5.1 8.8-6-3.9-6-8.8-6zm0 10c-2.2 0-4-1.8-4-4s1.8-4 4-4 4 1.8 4 4-1.8 4-4 4z" />
                                                </svg>
                                            </a>
                                            @if(in_array(Auth::user()->role_user->role_id, [1, 4]))
                                                <a href="{{ route('users.unlockAccount', [$locale, $user->id]) }}" class="btn icon btn-success" title="{{ __('users.unlock_account') }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                                        <path fill="currentColor" d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6h2c0-1.66 1.34-3 3-3s3 1.34 3 3v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2z"/>
                                                    </svg>
                                                </a>
                                                @if($user->email)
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
                                        <td>{{ optional($user->department)->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ optional($user->subdepartment)->name }}</td>
                                        <td>{{ $user->last_login_at }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted py-4">{{ __('users.no_blocked_users_found') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </form>

                <!-- Pagination après tableau -->
                <div class="mt-3 ms-2 me-2">
                    {{ $users->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </section>
</div>

<div class="scrool-btn">
    <button class="btn btn-info scrool-btn-left" type="button" onclick="document.getElementById('table-users').scrollLeft -= 100;">
        <i class="ti ti-arrow-big-left-line fs-6"></i>
    </button>
    <button class="btn btn-info scrool-btn-right" type="button" onclick="document.getElementById('table-users').scrollLeft += 100;">
        <i class="ti ti-arrow-big-right-line fs-6"></i>
    </button>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Initialiser les date ranges si vous utilisez daterangepicker
    $('.daterange').each(function() {
        var $this = $(this);
        $this.daterangepicker({
            autoUpdateInput: false,
            locale: {
                cancelLabel: '{{ __("app.clear") }}',
                format: 'YYYY-MM-DD'
            }
        }).on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('YYYY-MM-DD') + '|' + picker.endDate.format('YYYY-MM-DD'));
        }).on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
        });

        // Réappliquer la valeur existante
        if ($this.val()) {
            var parts = $this.val().split('|');
            if (parts.length === 2) {
                $this.data('daterangepicker').setStartDate(parts[0]);
                $this.data('daterangepicker').setEndDate(parts[1]);
                $this.val($this.val()); // garder le format "start|end"
            }
        }
    });

    // Initialiser Select2
    $('.select2').select2();
});
</script>
@endsection