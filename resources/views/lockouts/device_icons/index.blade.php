@extends('layouts.app-bo')
@section('title', __('device_icons.device_icon_management'))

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
    $filterKeys = ['id', 'description_fr', 'description_en'];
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
                                {{ __("device_icons.device_icon_management") }}
                            </h4>
                            <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ $deviceIcons->total() }}</b> {{ __('device_icons.items') }}</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-6 mb-2 flex-wrap">
                            <button type="button" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9"
                                    data-bs-toggle="modal" data-bs-target="#modal-dialog-export-device-icons">
                                <iconify-icon icon="tabler:file-export"></iconify-icon>
                                <span class="d-none d-md-inline ms-2">{{ __('app.export') }}</span>
                            </button>
                            @include('lockouts.partials.configuration-actions')
                            @if(Auth::user()->is_lockout_resp)
                            <a href="{{ route('device_icons.create', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <iconify-icon icon="tabler:plus"></iconify-icon>
                                {{ __("app.button.add") }}
                            </a>
                            @endif
                            <a href="{{ route('lockouts.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                {{ __('app.back') }}
                            </a>
                        </div>
                    </div>
                    <form action="{{ route('device_icons.index', ['locale' => app()->getLocale()]) }}" method="GET" id="form-search">
                        <input type="hidden" name="sort_by" value="{{ request('sort_by', $defaultSort) }}">
                        <input type="hidden" name="sort_dir" value="{{ request('sort_dir', $defaultDir) }}">
                    </form>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th class="sticky-search-button table-actions">{{ __("app.actions") }}</th>
                                <th><a href="{{ $sortUrl('id') }}" class="sortable-col">{{ __("device_icons.table.id") }} {!! $sortIcon('id') !!}</a></th>
                                <th>{{ __("device_icons.table.icon") }}</th>
                                <th><a href="{{ $sortUrl('description_fr') }}" class="sortable-col">{{ __("device_icons.table.description_fr") }} {!! $sortIcon('description_fr') !!}</a></th>
                                <th><a href="{{ $sortUrl('description_en') }}" class="sortable-col">{{ __("device_icons.table.description_en") }} {!! $sortIcon('description_en') !!}</a></th>
                            </tr>
                            <tr class="lockouts-filters-row">
                                <th class="sticky-search-button table-actions">
                                    <div class="d-flex gap-1">
                                        <button type="submit" form="form-search" class="btn btn-primary" title="{{ __('app.search') }}" aria-label="{{ __('app.search') }}">
                                            <iconify-icon icon="tabler:search"></iconify-icon>
                                        </button>
                                        @if(request()->anyFilled($filterKeys))
                                            <a href="{{ route('device_icons.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary" title="{{ __('app.reset_filter') }}" aria-label="{{ __('app.reset_filter') }}">
                                                <iconify-icon icon="tabler:x"></iconify-icon>
                                            </a>
                                        @endif
                                    </div>
                                </th>
                                <th><input type="text" form="form-search" name="id" class="form-control" value="{{ request('id') }}"></th>
                                <th></th>
                                <th><input type="text" form="form-search" name="description_fr" class="form-control" value="{{ request('description_fr') }}"></th>
                                <th><input type="text" form="form-search" name="description_en" class="form-control" value="{{ request('description_en') }}"></th>
                            </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @forelse ($deviceIcons as $deviceIcon)
                                    <tr>
                                        <td class="sticky-search-button">
                                            <a href="{{ route('device_icons.show', [$locale, 'deviceIcon' => $deviceIcon]) }}" class="text-primary view" title="{{ __('app.button.title.show') }}">
                                                <i class="ti ti-eye fs-5"></i>
                                            </a>
                                            @if(Auth::user()->is_lockout_resp)
                                            <a href="{{ route('device_icons.edit', [$locale, 'deviceIcon' => $deviceIcon]) }}" class="text-primary check" title="{{ __('app.button.title.edit') }}">
                                                <i class="ti ti-edit fs-5 text-success"></i>
                                            </a>
                                            <form action="{{ route('device_icons.destroy', [$locale, 'deviceIcon' => $deviceIcon]) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link p-0" onclick="return confirm('{{ __('device_icons.message.confirm.delete') }}')">
                                                    <i class="ti ti-trash fs-5 text-danger" title="{{ __('app.button.title.delete') }}"></i>
                                                </button>
                                            </form>
                                            @endif
                                        </td>
                                        <td>{{ $deviceIcon->id }}</td>
                                        <td><img src="{{ $deviceIcon->icon }}" alt="{{ $deviceIcon->icon }}" title="{{ $deviceIcon->icon }}" class="img-fluid" style="max-width: 50px;"></td>
                                        <td>{{ $deviceIcon->description_fr }}</td>
                                        <td>{{ $deviceIcon->description_en }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center">{{ __('device_icons.message.empty_list') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-3">
                            {{ $deviceIcons->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @include('lockouts.partials.export-modal', [
        'exportRoute' => route('device_icons.export', ['locale' => app()->getLocale()]),
        'title' => 'device_icons.export.title',
        'formatCsv' => 'device_icons.export.format_csv',
        'formatXlsx' => 'device_icons.export.format_xlsx',
        'exportColumns' => $exportColumns,
        'filterKeys' => $filterKeys,
        'formId' => 'modal-dialog-export-device-icons-form',
        'modalId' => 'modal-dialog-export-device-icons',
    ])
@endsection
