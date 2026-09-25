@extends('layouts.app-bo')
@section('title', __('devices.device_management'))

@section('content')
@php
    $defaultSort = 'id';
    $defaultDir = 'desc';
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
    $filterKeys = ['id', 'device_id', 'description', 'emplacement', 'icon_id', 'energy_id', 'position_id', 'instruction_id', 'mechanism_id', 'position_decad_id', 'need_lockpad'];
@endphp
<style>
    .table thead th a.sortable-col { color: inherit; text-decoration: none; cursor: pointer; white-space: nowrap; }
    .table thead th a.sortable-col:hover { text-decoration: underline; }
</style>
@include('lockouts.partials.filters-row-styles')

    <div class="main-content container-fluid">
        <section class="section">
            <div class="card" id="training-demand">
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                <iconify-icon icon="material-symbols-light:flowsheet-outline"></iconify-icon>
                                {{ __("devices.device_management") }}
                            </h4>
                            <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ $devices->total() }}</b> {{ __('devices.items') }}</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-6 mb-2 flex-wrap">
                            <button type="button" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9"
                                    data-bs-toggle="modal" data-bs-target="#modal-dialog-export-devices">
                                <iconify-icon icon="tabler:file-export"></iconify-icon>
                                <span class="d-none d-md-inline ms-2">{{ __('app.export') }}</span>
                            </button>
                            @include('lockouts.partials.configuration-actions')
                            @if(Auth::user()->is_lockout_resp)
                            <a href="{{ route('devices.create', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <iconify-icon icon="tabler:plus"></iconify-icon>
                                {{ __("app.button.add") }}
                            </a>
                            @endif
                            <a href="{{ route('lockouts.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                {{ __('app.back') }}
                            </a>
                        </div>
                    </div>
                    <form action="{{ route('devices.index', ['locale' => app()->getLocale()]) }}" method="GET" id="form-search">
                        <input type="hidden" name="sort_by" value="{{ request('sort_by', $defaultSort) }}">
                        <input type="hidden" name="sort_dir" value="{{ request('sort_dir', $defaultDir) }}">
                    </form>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="table mb-0 table-hover display">
                            <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th class="sticky-search-button table-actions">{{ __("app.actions") }}</th>
                                <th><a href="{{ $sortUrl('id') }}" class="sortable-col">{{ __("devices.table.id") }} {!! $sortIcon('id') !!}</a></th>
                                <th><a href="{{ $sortUrl('device_id') }}" class="sortable-col">{{ __("devices.table.device_id") }} {!! $sortIcon('device_id') !!}</a></th>
                                <th width="15%"><a href="{{ $sortUrl('description') }}" class="sortable-col">{{ __("devices.table.description") }} {!! $sortIcon('description') !!}</a></th>
                                <th>{{ __("devices.table.icon") }}</th>
                                <th width="5%"><a href="{{ $sortUrl('energy_id') }}" class="sortable-col">{{ __("devices.table.energy") }} {!! $sortIcon('energy_id') !!}</a></th>
                                <th width="10%"><a href="{{ $sortUrl('emplacement') }}" class="sortable-col">{{ __("devices.table.emplacement") }} {!! $sortIcon('emplacement') !!}</a></th>
                                <th width="5%"><a href="{{ $sortUrl('position_id') }}" class="sortable-col">{{ __("devices.table.position_cad") }} {!! $sortIcon('position_id') !!}</a></th>
                                <th width="20%"><a href="{{ $sortUrl('instruction_id') }}" class="sortable-col">{{ __("devices.table.instruction") }} {!! $sortIcon('instruction_id') !!}</a></th>
                                <th width="5%">{{ __("devices.table.image") }}</th>
                                <th width="5%"><a href="{{ $sortUrl('position_decad_id') }}" class="sortable-col">{{ __("devices.table.position_decad") }} {!! $sortIcon('position_decad_id') !!}</a></th>
                                <th><a href="{{ $sortUrl('need_lockpad') }}" class="sortable-col">{{ __("devices.table.need_lockpad") }} {!! $sortIcon('need_lockpad') !!}</a></th>
                                <th><a href="{{ $sortUrl('mechanism_id') }}" class="sortable-col">{{ __("devices.table.mechanism") }} {!! $sortIcon('mechanism_id') !!}</a></th>
                            </tr>
                            <tr class="lockouts-filters-row">
                                <th class="sticky-search-button table-actions">
                                    <div class="d-flex gap-1">
                                        <button type="submit" form="form-search" class="btn btn-primary" title="{{ __('app.search') }}" aria-label="{{ __('app.search') }}">
                                            <iconify-icon icon="tabler:search"></iconify-icon>
                                        </button>
                                        @if(request()->anyFilled($filterKeys))
                                            <a href="{{ route('devices.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary" title="{{ __('app.reset_filter') }}" aria-label="{{ __('app.reset_filter') }}">
                                                <iconify-icon icon="tabler:x"></iconify-icon>
                                            </a>
                                        @endif
                                    </div>
                                </th>
                                <th><input type="text" form="form-search" name="id" class="form-control" value="{{ request('id') }}"></th>
                                <th><input type="text" form="form-search" name="device_id" class="form-control" value="{{ request('device_id') }}"></th>
                                <th><input type="text" form="form-search" name="description" class="form-control" value="{{ request('description') }}"></th>
                                <th>
                                    <select form="form-search" name="icon_id" class="form-select">
                                        <option value=""></option>
                                        @foreach($icons as $icon)
                                            <option value="{{ $icon->id }}" @selected(request('icon_id') == $icon->id)>{{ $icon->description_fr ?: $icon->description_en }}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th>
                                    <select form="form-search" name="energy_id" class="form-select">
                                        <option value=""></option>
                                        @foreach($energies as $energy)
                                            <option value="{{ $energy->id }}" @selected(request('energy_id') == $energy->id)>{{ $energy->label_fr ?: $energy->label_en }}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th><input type="text" form="form-search" name="emplacement" class="form-control" value="{{ request('emplacement') }}"></th>
                                <th>
                                    <select form="form-search" name="position_id" class="form-select">
                                        <option value=""></option>
                                        @foreach($positions as $position)
                                            <option value="{{ $position->id }}" @selected(request('position_id') == $position->id)>{{ $position->label_fr ?: $position->label_en }}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th>
                                    <select form="form-search" name="instruction_id" class="form-select">
                                        <option value=""></option>
                                        @foreach($instructions as $instruction)
                                            <option value="{{ $instruction->id }}" @selected(request('instruction_id') == $instruction->id)>{{ $instruction->label_fr ?: $instruction->label_en }}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th></th>
                                <th>
                                    <select form="form-search" name="position_decad_id" class="form-select">
                                        <option value=""></option>
                                        @foreach($positions as $position)
                                            <option value="{{ $position->id }}" @selected(request('position_decad_id') == $position->id)>{{ $position->label_fr ?: $position->label_en }}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th>
                                    @php
                                        $lockpadOptions = collect([
                                            '1' => __('app.Yes'),
                                            '0' => __('app.No'),
                                        ])->sort(fn (string $a, string $b): int => strnatcasecmp($a, $b));
                                    @endphp
                                    <select form="form-search" name="need_lockpad" class="form-select">
                                        <option value=""></option>
                                        @foreach ($lockpadOptions as $value => $label)
                                            <option value="{{ $value }}" @selected(request('need_lockpad') === (string) $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th>
                                    <select form="form-search" name="mechanism_id" class="form-select">
                                        <option value=""></option>
                                        @foreach($mechanisms as $mechanism)
                                            <option value="{{ $mechanism->id }}" @selected(request('mechanism_id') == $mechanism->id)>{{ $mechanism->type }}</option>
                                        @endforeach
                                    </select>
                                </th>
                            </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @forelse ($devices as $device)
                                    <tr>
                                        <td class="sticky-search-button">
                                            <a href="{{ route('devices.show', [$locale, 'device' => $device]) }}" class="text-primary view" title="{{ __('app.button.title.show') }}">
                                                <i class="ti ti-eye fs-5"></i>
                                            </a>
                                            @if(Auth::user()->is_lockout_resp)
                                            <a href="{{ route('devices.edit', [$locale, 'device' => $device]) }}" class="text-primary check" title="{{ __('app.button.title.edit') }}">
                                                <i class="ti ti-edit fs-5 text-success"></i>
                                            </a>
                                            <form action="{{ route('devices.destroy', [$locale, 'device' => $device]) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link p-0" onclick="return confirm('{{ __('devices.message.confirm_delete') }}')">
                                                    <i class="ti ti-trash fs-5 text-danger" title="{{ __('app.button.title.delete') }}"></i>
                                                </button>
                                            </form>
                                            @endif
                                        </td>
                                        <td>{{ $device->id }}</td>
                                        <td>{{ $device->device_id }}</td>
                                        <td>{{ $device->description }}</td>
                                        <td><img src="{{ $device->icon?->icon }}" alt="{{ $device->icon?->icon }}" title="{{ $device->icon?->title }}" class="img-fluid" style="max-width: 50px;"></td>
                                        <td>{{ $device->energy?->label }}</td>
                                        <td>{{ $device->emplacement }}</td>
                                        <td>{{ $device->position?->label }}</td>
                                        <td>{{ $device->instruction?->label }}</td>
                                        <td><img src="{{ $device->image }}" alt="{{ $device->image }}" title="{{ $device->image }}" class="img-fluid" style="max-width: 50px;"></td>
                                        <td>{{ $device->position_decad?->label }}</td>
                                        <td>{!! $device->need_lockpad ? '<iconify-icon icon="ph:check-bold" style="font-size: 24px; color: green;"></iconify-icon>' : '<iconify-icon icon="ph:x-bold" style="font-size: 24px; color: red;"></iconify-icon>' !!}</td>
                                        <td>
                                            <img src="{{ $device->mechanism?->icon }}" alt="{{ $device->mechanism?->type }}" title="{{ $device->mechanism?->title }}" class="img-fluid" style="max-width: 50px;">
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="13" class="text-center">{{ __('devices.message.empty_list') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-3">
                            {{ $devices->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @include('lockouts.partials.export-modal', [
        'exportRoute' => route('devices.export', ['locale' => app()->getLocale()]),
        'title' => 'devices.export.title',
        'formatCsv' => 'devices.export.format_csv',
        'formatXlsx' => 'devices.export.format_xlsx',
        'exportColumns' => $exportColumns,
        'filterKeys' => $filterKeys,
        'formId' => 'modal-dialog-export-devices-form',
        'modalId' => 'modal-dialog-export-devices',
    ])
@endsection
