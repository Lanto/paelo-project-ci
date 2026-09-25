@extends('layouts.app-bo')
@section('title', __('trades.trades_management'))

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
    $filterKeys = ['id', 'name', 'details'];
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
                                {{ __("trades.trades_management") }}
                            </h4>
                            <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ $trades->total() }}</b> {{ __('trades.items') }}</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-6 mb-2 flex-wrap">
                            <button type="button" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9"
                                    data-bs-toggle="modal" data-bs-target="#modal-dialog-export-trades">
                                <iconify-icon icon="tabler:file-export"></iconify-icon>
                                <span class="d-none d-md-inline ms-2">{{ __('app.export') }}</span>
                            </button>
                            @include('lockouts.partials.configuration-actions')
                            <a href="{{ route('trades.create', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <iconify-icon icon="tabler:plus"></iconify-icon>
                                {{ __("app.button.add") }}
                            </a>
                            <a href="{{ route('lockouts.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                {{ __('app.back') }}
                            </a>
                        </div>
                    </div>
                    <form action="{{ route('trades.index', ['locale' => app()->getLocale()]) }}" method="GET" id="form-search">
                        <input type="hidden" name="sort_by" value="{{ request('sort_by', $defaultSort) }}">
                        <input type="hidden" name="sort_dir" value="{{ request('sort_dir', $defaultDir) }}">
                    </form>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th class="sticky-search-button table-actions">{{ __("app.actions") }}</th>
                                <th><a href="{{ $sortUrl('id') }}" class="sortable-col">{{ __("trades.table.id") }} {!! $sortIcon('id') !!}</a></th>
                                <th><a href="{{ $sortUrl('name') }}" class="sortable-col">{{ __("trades.table.name") }} {!! $sortIcon('name') !!}</a></th>
                                <th><a href="{{ $sortUrl('details') }}" class="sortable-col">{{ __("trades.table.details") }} {!! $sortIcon('details') !!}</a></th>
                            </tr>
                            <tr class="lockouts-filters-row">
                                <th class="sticky-search-button table-actions">
                                    <div class="d-flex gap-1">
                                        <button type="submit" form="form-search" class="btn btn-primary" title="{{ __('app.search') }}" aria-label="{{ __('app.search') }}">
                                            <iconify-icon icon="tabler:search"></iconify-icon>
                                        </button>
                                        @if(request()->anyFilled($filterKeys))
                                            <a href="{{ route('trades.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary" title="{{ __('app.reset_filter') }}" aria-label="{{ __('app.reset_filter') }}">
                                                <iconify-icon icon="tabler:x"></iconify-icon>
                                            </a>
                                        @endif
                                    </div>
                                </th>
                                <th><input type="text" form="form-search" name="id" class="form-control" value="{{ request('id') }}"></th>
                                <th><input type="text" form="form-search" name="name" class="form-control" value="{{ request('name') }}"></th>
                                <th><input type="text" form="form-search" name="details" class="form-control" value="{{ request('details') }}"></th>
                            </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                            @forelse ($trades as $trade)
                                <tr style="vertical-align: middle">
                                    <td class="sticky-search-button">
                                        <a href="{{ route('trades.show', [$locale, 'trade' => $trade]) }}" class="text-primary view" title="{{ __('app.button.title.show') }}">
                                            <i class="ti ti-eye fs-5"></i>
                                        </a>
                                        <a href="{{ route('trades.edit', [$locale, 'trade' => $trade]) }}" class="text-primary check" title="{{ __('app.button.title.edit') }}">
                                            <i class="ti ti-edit fs-5 text-success"></i>
                                        </a>
                                        <form action="{{ route('trades.destroy', [$locale, 'trade' => $trade]) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link p-0" onclick="return confirm('{{ __('trades.message.confirm.delete') }}')">
                                                <i class="ti ti-trash fs-5 text-danger" title="{{ __('app.button.title.delete') }}"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <td>{{ $trade->id }}</td>
                                    <td>{{ $trade->name }}</td>
                                    <td>{{ $trade->details }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center">{{ __('trades.message.empty_list') }}</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-3">
                            {{ $trades->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @include('lockouts.partials.export-modal', [
        'exportRoute' => route('trades.export', ['locale' => app()->getLocale()]),
        'title' => 'trades.export.title',
        'formatCsv' => 'trades.export.format_csv',
        'formatXlsx' => 'trades.export.format_xlsx',
        'exportColumns' => $exportColumns,
        'filterKeys' => $filterKeys,
        'formId' => 'modal-dialog-export-trades-form',
        'modalId' => 'modal-dialog-export-trades',
    ])
@endsection
