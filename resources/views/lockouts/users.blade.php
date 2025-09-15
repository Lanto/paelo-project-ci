@extends('layouts.app-bo')
@section('title', __('lockouts.users_management'))

@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="card" id="users-management">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="material-symbols-light:people-outline"></iconify-icon>
                            {{ __('lockouts.users_management') }}
                        </h4>
                        <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($users) }}</b> {{ __('lockouts.users') }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6 mb-2">
                        <a href="{{ route('lockouts.statistics', [app()->getLocale()]) }}" class="btn btn-outline-primary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <iconify-icon icon="material-symbols-light:analytics-outline"></iconify-icon>
                            {{ __('lockouts.back_to_statistics') }}
                        </a>
                    </div>
                </div>
                
                <div class="{{ $setting->table_div_class ?? 'table-responsive' }}">
                    <table class="table mb-0 table-hover display">
                        <thead class="{{ $setting->table_thead_class ?? 'table-light' }}">
                            <tr>
                                <th class="table-reference">#</th>
                                <th>{{ __('lockouts.table.matricule') }}</th>
                                <th>{{ __('lockouts.table.name') }}</th>
                                <th>{{ __('lockouts.table.first_name') }}</th>
                                <th>{{ __('lockouts.table.last_name') }}</th>
                                <th class="text-center">{{ __('lockouts.table.is_lockout_resp') }}</th>
                                <th>{{ __('lockouts.table.lockout_role') }}</th>
                                <th class="sticky-search-button table-actions">{{ __('app.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class ?? '' }}">
                            @forelse ($users as $key => $user)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $user->uid }}</td>
                                    <td>{{ $user->fname }} {{ $user->lname }}</td>
                                    <td>{{ $user->fname }}</td>
                                    <td>{{ $user->lname }}</td>                                    
                                    <td class="text-center">
                                        @if($user->is_lockout_resp == 1)
                                            <iconify-icon icon="material-symbols:check-circle" style="color: #28a745; font-size: 2rem;" title="{{ __('app.Yes') }}"></iconify-icon>
                                        @else
                                            <iconify-icon icon="material-symbols:cancel" style="color: #dc3545; font-size: 2rem;" title="{{ __('app.No') }}"></iconify-icon>
                                        @endif
                                    </td>
                                    <td>
                                        @if($user->lockout_role)
                                            @php
                                                $roleClass = match($user->lockout_role) {
                                                    \App\Models\User::LOCKOUT_ROLE_CHECKER => 'badge bg-info',
                                                    \App\Models\User::LOCKOUT_ROLE_APPROVER => 'badge bg-success',
                                                    default => 'badge bg-secondary'
                                                };
                                                $roleText = match($user->lockout_role) {
                                                    \App\Models\User::LOCKOUT_ROLE_CHECKER => __('lockouts.role.checker'),
                                                    \App\Models\User::LOCKOUT_ROLE_APPROVER => __('lockouts.role.approver'),
                                                    default => $user->lockout_role
                                                };
                                            @endphp
                                            <span class="{{ $roleClass }}">{{ $roleText }}</span>
                                        @else
                                            <span class="text-muted">{{ __('lockouts.no_role') }}</span>
                                        @endif
                                    </td>
                                    <td class="table-actions">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('lockouts.users.edit', ['locale' => $locale, 'user' => $user->id]) }}" class="btn btn-sm btn-outline-warning" data-bs-toggle="tooltip" title="{{ __('lockouts.edit_user') }}">
                                                <iconify-icon icon="material-symbols-light:edit-outline" style="font-size: 1.5rem;"></iconify-icon>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <iconify-icon icon="material-symbols-light:people-outline" style="font-size: 3rem; color: #6c757d;"></iconify-icon>
                                            <p class="text-muted mt-2 mb-0">{{ __('lockouts.no_users_found') }}</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialiser les tooltips Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endsection
