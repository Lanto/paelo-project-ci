@extends('layouts.app-bo')

@section('title', __('users.competency_user'))

@push('styles')
<style>
    .competency-users-wrap {
        container-type: inline-size;
        overflow-x: auto;
    }
    .competency-users-table {
        width: 100%;
        table-layout: fixed;
        margin-bottom: 0;
    }
    .competency-users-table th,
    .competency-users-table td {
        white-space: normal;
        overflow-wrap: break-word;
        word-break: normal;
        vertical-align: middle;
        padding: 0.45rem 0.4rem;
        font-size: 0.8125rem;
        line-height: 1.3;
        min-width: 0;
    }
    .competency-users-table thead th a {
        white-space: normal;
    }
    .competency-users-table thead th.col-1,
    .competency-users-table thead th.col-2 {
        width: auto;
    }
    .competency-users-table .form-control,
    .competency-users-table .form-select {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        padding: 0.25rem 0.4rem;
        font-size: 0.75rem;
        line-height: 1.3;
    }
    .competency-users-table .form-select {
        padding-right: 1.25rem;
        background-position: right 0.3rem center;
    }
    .competency-users-table tbody td {
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
    }
    .competency-users-table .btn-group,
    .competency-users-table .competency-user-actions {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.2rem;
    }
    .competency-users-table .btn-group > .btn,
    .competency-users-table .competency-user-actions .btn {
        width: 1.55rem;
        height: 1.55rem;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        font-size: 0.7rem;
        line-height: 1;
    }
    .competency-users-table .badge {
        font-size: 0.75rem;
        font-weight: 600;
    }
    .competency-users-table th:nth-child(1),
    .competency-users-table td:nth-child(1) {
        display: none;
    }
    .competency-users-table td:nth-child(11),
    .competency-users-table td:nth-child(12),
    .competency-users-table th:nth-child(11),
    .competency-users-table th:nth-child(12) {
        text-align: center;
    }
    @container (max-width: 1200px) {
        .competency-users-table th,
        .competency-users-table td {
            padding: 0.35rem 0.28rem;
            font-size: 0.75rem;
        }
        .competency-users-table tbody td {
            padding-top: 0.65rem;
            padding-bottom: 0.65rem;
        }
    }
</style>
@endpush

@section('content')
@php
    $defaultSort = 'user_lname';
    $defaultDir = 'asc';
    $sortUrl = function (string $column) use ($defaultSort, $defaultDir) {
        return request()->fullUrlWithQuery([
            'sort_by' => $column,
            'sort_dir' => (request('sort_by', $defaultSort) === $column && request('sort_dir', $defaultDir) === 'asc') ? 'desc' : 'asc',
            'page' => null,
        ]);
    };
    $sortIcon = function (string $column) use ($defaultSort, $defaultDir) {
        if (request('sort_by', $defaultSort) !== $column) {
            return '';
        }
        return request('sort_dir', $defaultDir) === 'asc'
            ? ' <i class="fa fa-sort-up"></i>'
            : ' <i class="fa fa-sort-down"></i>';
    };
@endphp
<div class="main-content container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>{{ __('users.competency_user') }}</h3>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6 text-start">
                        <a href="{{ route('competency.list', [$locale]) }}" class="btn btn-info">
                            <i class="fas fa-arrow-left"></i> {{ __("app.back") }}
                        </a>
                        <a class="btn btn-success" href="{{ route('competencyuser.create', ['locale' => app()->getLocale()]) }}">
                            <i class="fas fa-plus"></i> {{ __('users.create_competency_one_user') }}
                        </a>
                        @if(auth()->user()->role_user->role_id != 6)
                        <a class="btn btn-secondary" href="{{ route('competencyuser.export', array_merge(['locale' => app()->getLocale()], request()->except('page', 'per_page'))) }}">
                            <i class="fas fa-file-excel"></i> {{ __('other.export') }}
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body competency-users-wrap">
                <table class="table table-striped table-bordered table-sm competency-users-table">
                    <colgroup>
                        <col style="width:9%">
                        <col style="width:8%">
                        <col style="width:9%">
                        <col style="width:10%">
                        <col style="width:8%">
                        <col style="width:10%">
                        <col style="width:10%">
                        <col style="width:8%">
                        <col style="width:8%">
                        <col style="width:5%">
                        <col style="width:5%">
                        <col style="width:10%">
                    </colgroup>
                    <thead>
                        <tr>
                            <th class="col-1" style="display: none;">#</th>
                            <th class="col-2">
                                <a href="{{ $sortUrl('user_lname') }}" class="text-decoration-none text-dark">
                                    {{ __('users.last_name') }}{!! $sortIcon('user_lname') !!}
                                </a>
                            </th>
                            <th class="col-2">
                                <a href="{{ $sortUrl('user_fname') }}" class="text-decoration-none text-dark">
                                    {{ __('users.first_name') }}{!! $sortIcon('user_fname') !!}
                                </a>
                            </th>
                            <th class="col-1">
                                <a href="{{ $sortUrl('matricule') }}" class="text-decoration-none text-dark">
                                    {{ __('app.matricule') }}{!! $sortIcon('matricule') !!}
                                </a>
                            </th>
                            <th class="col-2">
                                <a href="{{ $sortUrl('employer') }}" class="text-decoration-none text-dark">
                                    {{ __('users.employer') }}{!! $sortIcon('employer') !!}
                                </a>
                            </th>
                            <th class="col-1">
                                <a href="{{ $sortUrl('user_status') }}" class="text-decoration-none text-dark">
                                    {{ __('app.user_status') }}{!! $sortIcon('user_status') !!}
                                </a>
                            </th>
                            <th class="col-2">
                                <a href="{{ $sortUrl('service_name') }}" class="text-decoration-none text-dark">
                                    {{ __('users.service_name') }}{!! $sortIcon('service_name') !!}
                                </a>
                            </th>
                            <th class="col-2">
                                <a href="{{ $sortUrl('competency_name') }}" class="text-decoration-none text-dark">
                                    {{ __('users.competency') }}{!! $sortIcon('competency_name') !!}
                                </a>
                            </th>
                            <th class="col-1">
                                <a href="{{ $sortUrl('date_of_issue') }}" class="text-decoration-none text-dark">
                                    {{ __('users.Date_of_issue') }}{!! $sortIcon('date_of_issue') !!}
                                </a>
                            </th>
                            <th class="col-1">
                                <a href="{{ $sortUrl('validity') }}" class="text-decoration-none text-dark">
                                    {{ __('users.Validity_in_years') }}{!! $sortIcon('validity') !!}
                                </a>
                            </th>
                            <th class="col-1">
                                <a href="{{ $sortUrl('validate') }}" class="text-decoration-none text-dark">
                                    {{ __('users.validity') }}{!! $sortIcon('validate') !!}
                                </a>
                            </th>
                            <th class="col-1">
                                <a href="{{ $sortUrl('certificate') }}" class="text-decoration-none text-dark">
                                    {{ __('users.certificate') }}{!! $sortIcon('certificate') !!}
                                </a>
                            </th>
                            <th class="col-2">{{ __('other.action') }}</th>
                        </tr>
                        <tr>
                            <form method="GET" action="{{ route('competencyuser.list', ['locale' => app()->getLocale()]) }}" class="mb-0">
                                <input type="hidden" name="sort_by" value="{{ request('sort_by', 'user_lname') }}">
                                <input type="hidden" name="sort_dir" value="{{ request('sort_dir', 'asc') }}">
                                <th class="col-1" style="display: none;"></th>
                                <th class="col-2">
                                    <input type="text" name="user_lname" class="form-control" placeholder="{{ __('users.last_name') }}" value="{{ request('user_lname') }}">
                                </th>
                                <th class="col-2">
                                    <input type="text" name="user_fname" class="form-control" placeholder="{{ __('users.first_name') }}" value="{{ request('user_fname') }}">
                                </th>
                                <th class="col-1">
                                    <input type="text" name="matricule" class="form-control" placeholder="{{ __('app.matricule') }}" value="{{ request('matricule') }}">
                                </th>
                                <th class="col-2">
                                    <input type="text" name="employer" class="form-control" placeholder="{{ __('users.employer') }}" value="{{ request('employer') }}">
                                </th>
                                <th class="col-1">
                                    <select name="user_status" class="form-select">
                                        <option value="">{{ __('other.all') }}</option>
                                        <option value="1" {{ request('user_status') === '1' ? 'selected' : '' }}>{{ __('users.active') }}</option>
                                        <option value="0" {{ request('user_status') === '0' ? 'selected' : '' }}>{{ __('users.inactive') }}</option>
                                    </select>
                                </th>
                                <th class="col-2">
                                    <input type="text" name="service_name" class="form-control" placeholder="{{ __('users.service_name') }}" value="{{ request('service_name') }}">
                                </th>
                                <th class="col-2">
                                    <input type="text" name="competency_name" class="form-control" placeholder="{{ __('users.competency') }}" value="{{ request('competency_name') }}">
                                </th>
                                <th class="col-1">
                                    <input type="text" name="date_of_issue" class="form-control filter-daterange" value="{{ request('date_of_issue') }}" placeholder="{{ __('users.Date_of_issue') }}" autocomplete="off">
                                </th>
                                <th class="col-1">
                                    <input type="text" name="validity" class="form-control" placeholder="{{ __('users.Validity_in_years') }}" value="{{ request('validity') }}">
                                </th>
                                <th class="col-1">
                                    <select name="validate" class="form-select">
                                        <option value="">{{ __('other.all') }}</option>
                                        <option value="1" {{ request('validate') == '1' ? 'selected' : '' }}>{{ __('users.validated') }}</option>
                                        <option value="0" {{ request('validate') == '0' ? 'selected' : '' }}>{{ __('users.not_validated') }}</option>
                                    </select>
                                </th>
                                <th class="col-1">
                                    <select name="certificate" class="form-select">
                                        <option value="">{{ __('other.all') }}</option>
                                        <option value="1" {{ request('certificate') === '1' ? 'selected' : '' }}>{{ __('users.yes') }}</option>
                                        <option value="0" {{ request('certificate') === '0' ? 'selected' : '' }}>{{ __('users.no') }}</option>
                                    </select>
                                </th>
                                <th class="col-2">
                                    <div class="d-flex flex-wrap gap-1 align-items-center competency-user-actions">
                                        <button type="submit" class="btn btn-primary btn-sm" title="{{ __('app.search') }}">
                                            <i class="fa fa-search"></i>
                                        </button>
                                        <a href="{{ route('competencyuser.list', ['locale' => app()->getLocale()]) }}" class="btn btn-info btn-sm" title="{{ __('app.reset_filter') }}">
                                            <i class="fa fa-undo"></i>
                                        </a>
                                        <button type="submit" class="btn btn-warning btn-sm text-nowrap" name="per_page" value="all" title="{{ __('groups.show_all') }}">
                                            <i class="fa fa-eye" title="{{ __('groups.show_all') }}"></i> 
                                        </button>
                                        @if(auth()->user()->role_user->role_id != 6)
                                        <a class="btn btn-secondary btn-sm text-nowrap" href="{{ route('competencyuser.export', array_merge(['locale' => app()->getLocale()], request()->except('page', 'per_page'))) }}" title="{{ __('other.export') }}">
                                            <i class="fas fa-file-excel" title="{{ __('other.export') }}"></i> 
                                        </a>
                                        @endif
                                    </div>
                                </th>
                            </form>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($competencyUsers as $index => $location)
                        <tr>
                            <td style="display: none;">{{ $competencyUsers->firstItem() + $index }}</td>
                            <td>{{ $location->user?->lname ?: '—' }}</td>
                            <td>{{ $location->user?->fname ?: '—' }}</td>
                            <td>{{ $location->user?->uid ?: '—' }}</td>
                            <td>{{ $location->user?->employer?->name ?: '—' }}</td>
                            <td>
                                @if($location->user)
                                    @php
                                        $isUserActive = \App\Models\User::isStatusActive((int) $location->user->status);
                                    @endphp
                                    <span class="badge {{ $isUserActive ? 'bg-success' : 'bg-danger' }}">
                                        {{ \App\Models\User::statusLabel((int) $location->user->status) }}
                                    </span>
                                @else
                                    &mdash;
                                @endif
                            </td>
                            <td>{{ $location->service->name ?? '—' }}</td>
                            <td>{{ $location->competency->name ?? '—' }}</td>
                            <td>{{ $location->date ?? '—' }}</td>
                            <td>
                                {{ $location->validity ?? 0 }} {{ __('users.years') }}
                            </td>
                            <td>
                                @if($location->is_valid)
                                <i class="fa fa-check-circle text-success"></i>
                                @else
                                <i class="fa fa-times-circle text-danger"></i>
                                @endif
                            </td>
                            <td>
                                @if(!empty($location->certification))
                                <i class="fa fa-check-circle text-success"></i>
                                @else
                                <i class="fa fa-times-circle text-danger"></i>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    @if($canEditModal)
                                    <a href="{{ route('competencyuser.view', ['locale' => app()->getLocale(), 'id' => $location->id]) }}" class="btn btn-info" data-bs-toggle="tooltip" title="{{ __('title.view') }}">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <button type="button"
                                        class="btn btn-warning btn-edit-competency-user"
                                        data-bs-toggle="modal"
                                        data-bs-target="#edit-competency-user-modal"
                                        data-id="{{ $location->id }}"
                                        data-user-id="{{ $location->user_id }}"
                                        data-competency-id="{{ $location->competency_id }}"
                                        data-service-id="{{ $location->service_id }}"
                                        data-date="{{ $location->date }}"
                                        data-validity="{{ $location->validity ?? 0 }}"
                                        title="{{ __('title.edit') }}">
                                        <i class="fa fa-pencil-alt"></i>
                                    </button>
                                    @endif
                                    @if(auth()->user()->role_user->role_id != 6)
                                    @php
                                        $deleteUserName = $location->user
                                            ? trim($location->user->fname . ' ' . $location->user->lname)
                                            : '—';
                                    @endphp
                                    <button type="button"
                                        class="btn btn-danger btn-delete-competency-user"
                                        title="{{ __('title.delete') }}"
                                        data-action="{{ route('competencyuser.destroy', ['locale' => app()->getLocale(), 'id' => $location->id]) }}"
                                        data-confirm="{{ __('users.delete_competency_user_confirm', ['name' => $deleteUserName]) }}"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modal-delete-competency-user">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="d-flex justify-content-center">
                    {{ $competencyUsers->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </section>
</div>

@if($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@if($canEditModal)
<div class="modal fade" id="edit-competency-user-modal" tabindex="-1" aria-labelledby="editCompetencyUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h5 class="modal-title" id="editCompetencyUserModalLabel">{{ __('users.update_service') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="edit-competency-user-form" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_user_id" class="form-label">{{ __('users.users') }}</label>
                                <select id="edit_user_id" class="form-control select2" name="user_id" required>
                                    @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->fname }} {{ $user->lname }} [{{ $user->uid }}]</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_competency_id" class="form-label">{{ __('users.competency') }}</label>
                                <select id="edit_competency_id" class="form-control" name="competency_id" required>
                                    <option value="">{{ __('other.select') }}</option>
                                    @foreach($competencies as $competency)
                                    <option value="{{ $competency->id }}">{{ $competency->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_service_id" class="form-label">{{ __('users.service') }}</label>
                                <select id="edit_service_id" class="form-control" name="service_id" required>
                                    <option value="">{{ __('users.section') }} {{ __('users.service') }}</option>
                                    @foreach($services as $service)
                                    <option value="{{ $service->id }}" data-competency-id="{{ $service->competency_id }}">{{ $service->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="edit_date" class="form-label">{{ __('users.Date_of_issue') }}</label>
                                <input type="date" id="edit_date" class="form-control" name="date" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="edit_validity" class="form-label">{{ __('users.Validity_in_years') }}</label>
                                <input type="number" id="edit_validity" class="form-control" name="validity" min="0" value="0" placeholder="0">
                                <small class="form-text text-muted">{{ __('users.validity_lifetime_hint') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_coursePlan" class="form-label">{{ __('users.download_certificate') }}</label>
                                <input type="file" id="edit_coursePlan" class="form-control" name="coursePlan">
                            </div>
                        </div>
                    </div>
                    <div class="form-check mb-4">
                        <input type="checkbox" id="edit_declaration" class="form-check-input" required>
                        <label for="edit_declaration" class="form-check-label">{{ __('users.declaration') }}</label>
                    </div>
                    <div class="form-group d-flex justify-content-between">
                        <button type="submit" class="btn btn-success">{{ __('other.save') }}</button>
                        <a href="{{ route('competency.index', ['locale' => app()->getLocale()]) }}" class="btn btn-primary">{{ __('users.request') }}</a>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">{{ __('other.close') }}</button>
            </div>
        </div>
    </div>
</div>
@endif

@if(auth()->user()->role_user->role_id != 6)
<form action="#" method="POST" id="form-delete-competency-user">
    @csrf
    @method('DELETE')
    <div class="modal fade" id="modal-delete-competency-user" tabindex="-1" aria-labelledby="modal-delete-competency-user-title" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title" id="modal-delete-competency-user-title">{{ __('title.delete') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modal-delete-competency-user-message">
                    {{ __('other.confirm_delete') }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('other.delete') }}</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endif
@endsection

@section('scripts')
<script>
$(document).ready(function () {
    $('.filter-daterange').each(function () {
        var $this = $(this);
        $this.daterangepicker({
            autoUpdateInput: false,
            locale: {
                cancelLabel: '{{ __("groups.clear") }}',
                applyLabel: '{{ __("app.search") }}',
                format: 'YYYY-MM-DD'
            }
        }).on('apply.daterangepicker', function (ev, picker) {
            $(this).val(picker.startDate.format('YYYY-MM-DD') + '|' + picker.endDate.format('YYYY-MM-DD'));
        }).on('cancel.daterangepicker', function () {
            $(this).val('');
        });

        if ($this.val()) {
            var parts = $this.val().split('|');
            if (parts.length === 2) {
                $this.data('daterangepicker').setStartDate(parts[0]);
                $this.data('daterangepicker').setEndDate(parts[1]);
            }
        }
    });
});
</script>
@if($canEditModal)
@php
    $competencyUserUpdateUrlBase = rtrim(route('competencyuser.update', ['locale' => app()->getLocale(), 'id' => 0]), '0');
@endphp
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('edit-competency-user-modal');
        const form = document.getElementById('edit-competency-user-form');
        const updateUrlBase = @json($competencyUserUpdateUrlBase);
        const editCompetencySelect = document.getElementById('edit_competency_id');
        const editServiceSelect = document.getElementById('edit_service_id');
        const editServicePlaceholder = editServiceSelect.querySelector('option[value=""]');
        const editServices = Array.from(editServiceSelect.querySelectorAll('option[data-competency-id]')).map(function (option) {
            return {
                value: option.value,
                label: option.textContent,
                competencyId: String(option.dataset.competencyId || '')
            };
        });

        function renderEditServices(selectedId) {
            const competencyId = String(editCompetencySelect.value || '');
            editServiceSelect.innerHTML = '';
            if (editServicePlaceholder) {
                editServiceSelect.appendChild(editServicePlaceholder.cloneNode(true));
            }

            editServices.forEach(function (service) {
                if (competencyId === '' || service.competencyId !== competencyId) {
                    return;
                }
                const option = document.createElement('option');
                option.value = service.value;
                option.textContent = service.label;
                option.dataset.competencyId = service.competencyId;
                if (selectedId && String(selectedId) === service.value) {
                    option.selected = true;
                }
                editServiceSelect.appendChild(option);
            });
        }

        renderEditServices('');
        editCompetencySelect.addEventListener('change', function () {
            renderEditServices('');
        });

        document.querySelectorAll('.btn-edit-competency-user').forEach(function (button) {
            button.addEventListener('click', function () {
                const id = button.dataset.id;
                form.action = updateUrlBase + id;
                document.getElementById('edit_user_id').value = button.dataset.userId || '';
                editCompetencySelect.value = button.dataset.competencyId || '';
                renderEditServices(button.dataset.serviceId || '');
                document.getElementById('edit_date').value = button.dataset.date || '';
                document.getElementById('edit_validity').value = button.dataset.validity !== undefined && button.dataset.validity !== ''
                    ? button.dataset.validity
                    : '0';
                document.getElementById('edit_declaration').checked = false;
            });
        });

        if (typeof $ !== 'undefined' && $.fn.select2) {
            $('#edit_user_id').select2({ dropdownParent: $(modal) });
        }
    });
</script>
@endif
@if(auth()->user()->role_user->role_id != 6)
<script>
    $(document).ready(function () {
        $('.btn-delete-competency-user').on('click', function () {
            $('#form-delete-competency-user').attr('action', $(this).data('action'));
            $('#modal-delete-competency-user-message').text($(this).data('confirm'));
        });
    });
</script>
@endif
@endsection
