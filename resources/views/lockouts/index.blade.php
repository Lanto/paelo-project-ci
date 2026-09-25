@extends('layouts.app-bo')
@section('title', __('app.lockout_management'))
@php
    $sortableColumns = ['equipment_id', 'equipment_description', 'created_at'];
    $explicitSort = in_array(request('sort_by'), $sortableColumns, true);
    $currentSort = $explicitSort ? request('sort_by') : 'created_at';
    $currentDir = $explicitSort ? (request('sort_dir') === 'asc' ? 'asc' : 'desc') : 'desc';
    $sortUrl = function (string $column) use ($currentSort, $currentDir): string {
        return request()->fullUrlWithQuery([
            'sort_by' => $column,
            'sort_dir' => ($currentSort === $column && $currentDir === 'asc') ? 'desc' : 'asc',
        ]);
    };
    $sortIcon = function (string $column) use ($currentSort, $currentDir): string {
        if ($currentSort !== $column) {
            return '';
        }

        return $currentDir === 'asc'
            ? '<iconify-icon icon="tabler:chevron-up"></iconify-icon>'
            : '<iconify-icon icon="tabler:chevron-down"></iconify-icon>';
    };
@endphp
<style>
    .table thead th a.sortable-col { color: inherit; text-decoration: none; cursor: pointer; white-space: nowrap; }
    .table thead th a.sortable-col:hover { text-decoration: underline; }
    .bg-draft {
        background-color: #d5cea9;
        color: #000 !important;
    }
    .bg-writed {
        background-color: #0074ba;
        color: #fff;
    }

    .bg-verified {
        background-color: #f0ec26;
        color: #000 !important;
    }

    .bg-approved {
        background-color: #23c260;
        color: #fff;
    }

    .bg-in_verification {
        background-color: #ff6b6b;
        color: #fff;
    }

    #training-demand tr.lockouts-filters-row > th,
    tr.lockouts-filters-row > th {
        background-color: #fff !important;
        vertical-align: middle;
    }

    #training-demand .table-responsive table thead tr.lockouts-filters-row .form-control,
    #training-demand .table-responsive table thead tr.lockouts-filters-row .form-select,
    .table-responsive table thead tr.lockouts-filters-row .form-control,
    .table-responsive table thead tr.lockouts-filters-row .form-select {
        border: 1px solid #ced4da;
        background-color: #fff;
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
        min-height: 38px;
    }
</style>
@section('content')
    <div class="main-content container-fluid">
        <section class="section">
            <div class="card" id="training-demand">
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                <iconify-icon icon="material-symbols-light:flowsheet-outline"></iconify-icon>
                                {{ __("app.lockout_management") }}
                            </h4>
                           <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ $lockouts->total() }}</b> {{ __('app.items') }}</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-6 mb-2 flex-wrap">
                            <button type="button"
                                    class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modal-dialog-export-lockouts">
                                <iconify-icon icon="tabler:file-export"></iconify-icon>
                                <span class="d-none d-md-inline ms-2">{{ __('app.export') }}</span>
                            </button>
                            <a href="{{ route('lockouts.download-pdf', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <iconify-icon icon="streamline:download-file"></iconify-icon>
                                {{ __("lockouts.links.blank_lockout_sheet") }}
                            </a>
                            <div class="dropdown">
                                <button class="btn btn-secondary dropdown-toggle d-flex align-items-center gap-1 fs-3 py-2 px-9"
                                        type="button"
                                        id="lockouts-configurations-dropdown"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                    <iconify-icon icon="tabler:settings"></iconify-icon>
                                    <span class="d-none d-md-inline ms-2">{{ __('lockouts.configurations') }}</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="lockouts-configurations-dropdown">
                                    <li><a class="dropdown-item" href="{{ route('devices.index', ['locale' => app()->getLocale()]) }}">{{ __('devices.device_management') }}</a></li>
                                    <li><a class="dropdown-item" href="{{ route('mechanisms.index', ['locale' => app()->getLocale()]) }}">{{ __('mechanisms.mechanism_management') }}</a></li>
                                    <li><a class="dropdown-item" href="{{ route('notes.index', ['locale' => app()->getLocale()]) }}">{{ __('notes.notes_management') }}</a></li>
                                    <li><a class="dropdown-item" href="{{ route('energies.index', ['locale' => app()->getLocale()]) }}">{{ __('energies.energies_management') }}</a></li>
                                    <li><a class="dropdown-item" href="{{ route('trades.index', ['locale' => app()->getLocale()]) }}">{{ __('trades.trades_management') }}</a></li>
                                    <li><a class="dropdown-item" href="{{ route('positions.index', ['locale' => app()->getLocale()]) }}">{{ __('positions.position_management') }}</a></li>
                                    <li><a class="dropdown-item" href="{{ route('instructions.index', ['locale' => app()->getLocale()]) }}">{{ __('instructions.instruction_management') }}</a></li>
                                    <li><a class="dropdown-item" href="{{ route('device_icons.index', ['locale' => app()->getLocale()]) }}">{{ __('device_icons.device_icon_management') }}</a></li>
                                    @if(in_array(Auth::user()->role_user->role_id, App\Models\Role::CAN_ACCESS_LOCKOUTS_USER_ADMINISTRATION))
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="{{ route('lockouts.users', ['locale' => app()->getLocale()]) }}">{{ __('lockouts.users_management') }}</a></li>
                                    @endif
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('lockouts.statistics', ['locale' => app()->getLocale()]) }}">{{ __('lockouts.statistics') }}</a></li>
                                    <li><a class="dropdown-item" href="{{ route('lockout_histories.index', ['locale' => app()->getLocale()]) }}">{{ __('lockouts.history_list') }}</a></li>
                                </ul>
                            </div>
                            @if(Auth::user()->is_lockout_resp)
                            <a href="{{ route('lockouts.create', [$locale]) }}" class="btn btn-primary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <iconify-icon icon="tabler:plus"></iconify-icon>
                                {{ __("app.add") }}
                            </a>
                            @endif
                            <a href="{{ route('dashboard', $locale) }}" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">{{ __('app.back') }}</a>
                        </div>
                    </div>
                    <form action="{{ route('lockouts.index', ['locale' => app()->getLocale()]) }}" method="GET" id="form-search">
                        <input type="hidden" name="sort_by" value="{{ $currentSort }}">
                        <input type="hidden" name="sort_dir" value="{{ $currentDir }}">
                    </form>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th class="sticky-search-button table-actions">{{ __("app.actions") }}</th>
                                <th>{{ __("lockouts.table.id") }}</th>
                                <th><a href="{{ $sortUrl('equipment_id') }}" class="sortable-col">{{ __("lockouts.table.equipment_id") }} {!! $sortIcon('equipment_id') !!}</a></th>
                                <th><a href="{{ $sortUrl('equipment_description') }}" class="sortable-col">{{ __("lockouts.table.equipment_description") }} {!! $sortIcon('equipment_description') !!}</a></th>
                                <th>{{ __("lockouts.table.equipment_location") }}</th>
                                <th>{{ __("lockouts.table.equipment_image") }}</th>
                                <th>{{ __("lockouts.table.title") }}</th>
                                <th>{{ __("lockouts.table.status") }}</th>
                                <th><a href="{{ $sortUrl('created_at') }}" class="sortable-col">{{ __("lockouts.date_de_creation") }} {!! $sortIcon('created_at') !!}</a></th>
                                <th>{{ __("lockouts.table.lieu_division") }}</th>
                                <th>{{ __("lockouts.table.department") }}</th>
                                <th>{{ __("lockouts.table.sub_department") }}</th>
                                <th>{{ __("lockouts.table.created_by") }}</th>
                            </tr>
                            <tr class="lockouts-filters-row">
                                <th class="sticky-search-button table-actions">
                                    <div class="d-flex gap-1">
                                        <button type="submit" form="form-search" class="btn btn-primary" title="{{ __('app.search') }}" aria-label="{{ __('app.search') }}">
                                            <iconify-icon icon="tabler:search"></iconify-icon>
                                        </button>
                                        @if(request()->anyFilled(['id', 'equipment_id', 'equipment_description', 'equipment_location', 'title', 'status', 'created_at', 'location_id', 'department_id', 'sub_department_id', 'created_by']))
                                            <a href="{{ route('lockouts.index', ['locale' => app()->getLocale()]) }}"
                                               class="btn btn-secondary"
                                               title="{{ __('app.reset_filter') }}"
                                               aria-label="{{ __('app.reset_filter') }}">
                                                <iconify-icon icon="tabler:x"></iconify-icon>
                                            </a>
                                        @endif
                                    </div>
                                </th>
                                <th>
                                    <input type="text"
                                           form="form-search"
                                           name="id"
                                           class="form-control"
                                           value="{{ request('id') }}">
                                </th>
                                <th>
                                    <input type="text"
                                           form="form-search"
                                           name="equipment_id"
                                           class="form-control"
                                           value="{{ request('equipment_id') }}">
                                </th>
                                <th>
                                    <input type="text"
                                           form="form-search"
                                           name="equipment_description"
                                           class="form-control"
                                           value="{{ request('equipment_description') }}">
                                </th>
                                <th>
                                    <input type="text"
                                           form="form-search"
                                           name="equipment_location"
                                           class="form-control"
                                           value="{{ request('equipment_location') }}">
                                </th>
                                <th></th>
                                <th>
                                    <input type="text"
                                           form="form-search"
                                           name="title"
                                           class="form-control"
                                           value="{{ request('title') }}">
                                </th>
                                <th>
                                    <select form="form-search" name="status" class="form-select">
                                        <option value=""></option>
                                        @foreach (\App\Models\Lockouts::STATUSES as $status)
                                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                                {{ __('lockouts.status.'.$status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </th>
                                <th>
                                    <input type="text"
                                           form="form-search"
                                           name="created_at"
                                           class="form-control filter-daterange"
                                           value="{{ request('created_at') }}"
                                           autocomplete="off">
                                </th>
                                <th>
                                    <select form="form-search" name="location_id" class="form-select">
                                        <option value=""></option>
                                        @foreach ($locations as $location)
                                            <option value="{{ $location->id }}" @selected((string) request('location_id') === (string) $location->id)>
                                                {{ $location->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </th>
                                <th>
                                    <select form="form-search" name="department_id" class="form-select">
                                        <option value=""></option>
                                        @foreach ($departments as $department)
                                            <option value="{{ $department->id }}" @selected((string) request('department_id') === (string) $department->id)>
                                                {{ $department->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </th>
                                <th>
                                    <select form="form-search" name="sub_department_id" class="form-select">
                                        <option value=""></option>
                                        @foreach ($subDepartments as $subDepartment)
                                            <option value="{{ $subDepartment->id }}" @selected((string) request('sub_department_id') === (string) $subDepartment->id)>
                                                {{ $subDepartment->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </th>
                                <th>
                                    <select form="form-search" name="created_by" class="form-select">
                                        <option value=""></option>
                                        @foreach ($creators as $creator)
                                            <option value="{{ $creator->id }}" @selected((string) request('created_by') === (string) $creator->id)>
                                                {{ $creator->fname }} {{ $creator->lname }}
                                            </option>
                                        @endforeach
                                    </select>
                                </th>
                            </tr>
                            </thead>
                                <tbody class="{{ $setting->table_tbody_class }}">
                                    @forelse ($lockouts as $lockout)
                                        <tr>
                                            <td class="sticky-search-button table-actions">
                                                <a href="{{ route('lockouts.show', [$locale, 'lockout' => $lockout]) }}" class="text-primary view" title="{{ __('lockouts.button.title_show') }}">
                                                    <i class="ti ti-eye fs-5"></i>
                                                </a>
                                                @if(Auth::user()->is_lockout_resp)
                                                <a href="{{ route('lockouts.edit', [$locale, 'lockout' => $lockout]) }}" class="text-primary check" title="{{ __('lockouts.button.title_edit') }}">
                                                    <i class="ti ti-edit fs-5 text-success"></i>
                                                </a>
                                                <a href="{{ route('lockouts.configure', [$locale, 'lockout' => $lockout]) }}" class="text-primary check" title="{{ __('lockouts.button.title_configure') }}">
                                                    <i class="ti ti-settings fs-5 text-primary"></i>
                                                </a>
                                                @endif
                                                <a href="{{ route('lockouts.print', [$locale, 'lockout' => $lockout]) }}" class="text-primary check" title="{{ __('lockouts.button.title_print') }}">
                                                    <i class="ti ti-printer fs-5 text-success"></i>
                                                </a>
                                                @if(Auth::user()->is_lockout_resp)
                                                <a href="{{ route('lockouts.copy', [$locale, 'lockout' => $lockout]) }}" class="text-primary check" title="{{ __('lockouts.button.title_copy') }}">
                                                    <i class="ti ti-copy fs-5 text-success"></i>
                                                </a>
                                                <a href="{{ route('lockouts.link', [$locale, 'lockout' => $lockout]) }}" class="text-primary check" title="{{ __('lockouts.button.title_link') }}">
                                                    <i class="ti ti-link fs-5 text-success"></i>
                                                </a>
                                                <a href="{{ route('lockouts.merge', [$locale, 'lockout' => $lockout]) }}" class="text-primary check" title="{{ __('lockouts.button.title_merge') }}">
                                                    <i class="ti ti-plus fs-5 text-success"></i>
                                                </a>
                                                <form action="{{ route('lockouts.destroy', [$locale, 'lockout' => $lockout]) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-link p-0" onclick="return confirm('{{ __('lockouts.message.confirm_delete') }}')">
                                                        <i class="ti ti-trash fs-5 text-danger" title="{{ __('lockouts.button.title_delete') }}"></i>
                                                    </button>
                                                </form>
                                                @endif
                                            </td>
                                            <td>{{ $lockout->id }}</td>
                                            <td>{{ $lockout->equipment_id }}</td>
                                            <td>
                                                {{ $lockout->equipment_description }}
                                            <br>
                                                @if($lockout->linkedLockout)
                                                    <div class="d-flex align-items-center gap-2">
                                                        <a href="{{ route('lockouts.show', [$locale, $lockout->linkedLockout]) }}" class="text-primary">
                                                            {{ $lockout->linkedLockout->code }} - {{ $lockout->linkedLockout->title }}
                                                        </a>

                                                        @if(Auth::user()->is_lockout_resp)
                                                            <form action="{{ route('lockouts.unlink', [$locale, $lockout]) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                <button type="submit" class="btn btn-link p-0" onclick="return confirm('{{ __('lockouts.message.confirm.unlink') }}')">
                                                                    <i class="ti ti-link-off fs-5 text-danger" title="{{ __('lockouts.button.title.unlink') }}"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                @endif
                                            </td>
                                            <td>{{ $lockout->equipment_location }}</td>
                                            <td>
                                                <img src="{{ $lockout->equipment_image_filepath }}"
                                                     alt="{{ $lockout->equipment_description }}"
                                                     title="{{ $lockout->equipment_description }}"
                                                     class="img-thumbnail"
                                                     style="max-width: 64px;">
                                            </td>
                                            <td>{{ $lockout->title }}</td>
                                            <td>
                                                <span class="badge bg-{{ $lockout->status }}">{{ __("lockouts.status.$lockout->status") }}</span>
                                            </td>
                                            <td>{{ $lockout->created_at }}</td>
                                            <td>{{ $lockout->location?->name }}</td>
                                            <td>{{ $lockout->department?->name }}</td>
                                            <td>{{ $lockout->subDepartment?->name }}</td>
                                            <td>{{ $lockout->createdBy ? $lockout->createdBy->fname . ' ' . $lockout->createdBy->lname : '' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="13" class="text-center">{{ __('lockouts.message.empty_list') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            {{ $lockouts->links() }}
                    </div>
                </div>
            </div>
        </section>
    </div>

    @include('lockouts.partials.export-modal', [
        'exportRoute' => route('lockouts.export', ['locale' => app()->getLocale()]),
        'title' => 'lockouts.export.title',
        'formatCsv' => 'lockouts.export.format_csv',
        'formatXlsx' => 'lockouts.export.format_xlsx',
        'exportColumns' => $exportColumns,
        'filterKeys' => ['id', 'equipment_id', 'equipment_description', 'equipment_location', 'title', 'status', 'created_at', 'location_id', 'department_id', 'sub_department_id', 'created_by'],
        'formId' => 'modal-dialog-export-lockouts-form',
        'modalId' => 'modal-dialog-export-lockouts',
    ])
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('.filter-daterange').each(function () {
        var $this = $(this);
        $this.daterangepicker({
            autoUpdateInput: false,
            locale: {
                cancelLabel: '{{ __("app.reset_filter") }}',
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
@endpush
