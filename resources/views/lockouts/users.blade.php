@extends('layouts.app-bo')
@section('title', __('lockouts.users_management'))

@section('content')
@php
    $defaultSort = 'lname';
    $defaultDir = 'asc';
    $sortUrl = function (string $column) use ($defaultSort, $defaultDir): string {
        $currentSort = request('sort_by', $defaultSort);
        $currentDir = request('sort_dir', $defaultDir);
        return request()->fullUrlWithQuery([
            'sort_by' => $column,
            'sort_dir' => ($currentSort === $column && $currentDir === 'asc') ? 'desc' : 'asc',
        ]);
    };
    $sortIcon = function (string $column) use ($defaultSort, $defaultDir): string {
        if (request('sort_by', $defaultSort) !== $column) {
            return '';
        }
        return request('sort_dir', $defaultDir) === 'asc'
            ? '<iconify-icon icon="tabler:chevron-up"></iconify-icon>'
            : '<iconify-icon icon="tabler:chevron-down"></iconify-icon>';
    };
    $filterKeys = ['uid', 'fname', 'lname', 'is_lockout_resp', 'lockout_role'];
@endphp
<style>
    .table thead th a.sortable-col { color: inherit; text-decoration: none; cursor: pointer; white-space: nowrap; }
    .table thead th a.sortable-col:hover { text-decoration: underline; }
</style>
@include('lockouts.partials.filters-row-styles')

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
                        <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ $users->total() }}</b> {{ __('lockouts.users') }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6 mb-2 flex-wrap">
                        <button type="button" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9"
                                data-bs-toggle="modal" data-bs-target="#modal-dialog-export-lockouts-users">
                            <iconify-icon icon="tabler:file-export"></iconify-icon>
                            <span class="d-none d-md-inline ms-2">{{ __('app.export') }}</span>
                        </button>
                        <a href="{{ route('lockouts.statistics', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __('app.back') }}
                        </a>
                    </div>
                </div>

                <form action="{{ route('lockouts.users', ['locale' => app()->getLocale()]) }}" method="GET" id="form-search">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by', $defaultSort) }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir', $defaultDir) }}">
                </form>

                <div class="{{ $setting->table_div_class ?? 'table-responsive' }}">
                    <table class="table mb-0 table-hover display">
                        <thead class="{{ $setting->table_thead_class ?? 'table-light' }}">
                            <tr>
                                <th class="sticky-search-button table-actions">{{ __('app.actions') }}</th>
                                <th><a href="{{ $sortUrl('uid') }}" class="sortable-col">{{ __('lockouts.table.matricule') }} {!! $sortIcon('uid') !!}</a></th>
                                <th>{{ __('lockouts.table.name') }}</th>
                                <th><a href="{{ $sortUrl('fname') }}" class="sortable-col">{{ __('lockouts.table.first_name') }} {!! $sortIcon('fname') !!}</a></th>
                                <th><a href="{{ $sortUrl('lname') }}" class="sortable-col">{{ __('lockouts.table.last_name') }} {!! $sortIcon('lname') !!}</a></th>
                                <th class="text-center"><a href="{{ $sortUrl('is_lockout_resp') }}" class="sortable-col">{{ __('lockouts.table.is_lockout_resp') }} {!! $sortIcon('is_lockout_resp') !!}</a></th>
                                <th><a href="{{ $sortUrl('lockout_role') }}" class="sortable-col">{{ __('lockouts.table.lockout_role') }} {!! $sortIcon('lockout_role') !!}</a></th>
                            </tr>
                            <tr class="lockouts-filters-row">
                                <th class="sticky-search-button table-actions">
                                    <div class="d-flex gap-1">
                                        <button type="submit" form="form-search" class="btn btn-primary" title="{{ __('app.search') }}" aria-label="{{ __('app.search') }}">
                                            <iconify-icon icon="tabler:search"></iconify-icon>
                                        </button>
                                        @if(request()->anyFilled($filterKeys))
                                            <a href="{{ route('lockouts.users', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary" title="{{ __('app.reset_filter') }}" aria-label="{{ __('app.reset_filter') }}">
                                                <iconify-icon icon="tabler:x"></iconify-icon>
                                            </a>
                                        @endif
                                    </div>
                                </th>
                                <th><input type="text" form="form-search" name="uid" class="form-control" value="{{ request('uid') }}"></th>
                                <th></th>
                                <th><input type="text" form="form-search" name="fname" class="form-control" value="{{ request('fname') }}"></th>
                                <th><input type="text" form="form-search" name="lname" class="form-control" value="{{ request('lname') }}"></th>
                                <th>
                                    <select form="form-search" name="is_lockout_resp" class="form-select">
                                        <option value=""></option>
                                        <option value="1" @selected(request('is_lockout_resp') === '1')>{{ __('app.Yes') }}</option>
                                        <option value="0" @selected(request('is_lockout_resp') === '0')>{{ __('app.No') }}</option>
                                    </select>
                                </th>
                                <th>
                                    <select form="form-search" name="lockout_role" class="form-select">
                                        <option value=""></option>
                                        <option value="{{ \App\Models\User::LOCKOUT_ROLE_CHECKER }}" @selected(request('lockout_role') === \App\Models\User::LOCKOUT_ROLE_CHECKER)>{{ __('lockouts.role.checker') }}</option>
                                        <option value="{{ \App\Models\User::LOCKOUT_ROLE_APPROVER }}" @selected(request('lockout_role') === \App\Models\User::LOCKOUT_ROLE_APPROVER)>{{ __('lockouts.role.approver') }}</option>
                                        <option value="none" @selected(request('lockout_role') === 'none')>{{ __('lockouts.no_role') }}</option>
                                    </select>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class ?? '' }}">
                            @forelse ($users as $user)
                                <tr>
                                    <td class="sticky-search-button table-actions">
                                        @if(in_array(Auth::user()->role_user->role_id, App\Models\Role::CAN_ACCESS_LOCKOUTS_USER_ADMINISTRATION))
                                        <a href="{{ route('lockouts.users.edit', ['locale' => $locale, 'user' => $user->id]) }}"
                                           class="btn icon btn-warning"
                                           title="{{ __('lockouts.edit_user') }}">
                                            <iconify-icon icon="tabler:edit"></iconify-icon>
                                        </a>
                                        @endif
                                    </td>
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
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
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
                <div class="row">
                    <div class="col-12 mt-3">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@include('lockouts.partials.export-modal', [
    'exportRoute' => route('lockouts.users.export', ['locale' => app()->getLocale()]),
    'title' => 'lockouts.export.users_title',
    'formatCsv' => 'lockouts.export.format_csv',
    'formatXlsx' => 'lockouts.export.format_xlsx',
    'exportColumns' => $exportColumns,
    'filterKeys' => $filterKeys,
    'formId' => 'modal-dialog-export-lockouts-users-form',
    'modalId' => 'modal-dialog-export-lockouts-users',
])
@endsection
