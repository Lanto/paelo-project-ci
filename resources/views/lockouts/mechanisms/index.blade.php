@extends('layouts.app-bo')
@section('title', __('mechanisms.mechanism_management'))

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
    $filterKeys = ['id', 'type'];
@endphp
<style>
    .table thead th a.sortable-col {
        color: inherit;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
    }
    .table thead th a.sortable-col:hover {
        text-decoration: underline;
    }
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
                                {{ __("mechanisms.mechanism_management") }}
                            </h4>
                            <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ $mechanisms->total() }}</b> {{ __('mechanisms.items') }}</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-6 mb-2 flex-wrap">
                            <button type="button"
                                    class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modal-dialog-export-mechanisms">
                                <iconify-icon icon="tabler:file-export"></iconify-icon>
                                <span class="d-none d-md-inline ms-2">{{ __('app.export') }}</span>
                            </button>
                            <a href="{{ route('lockouts.download-pdf', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <iconify-icon icon="streamline:download-file"></iconify-icon>
                                {{ __("lockouts.links.blank_lockout_sheet") }}
                            </a>
                            @if(Auth::user()->is_lockout_resp)
                            <a href="{{ route('mechanisms.create', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <iconify-icon icon="tabler:plus"></iconify-icon>
                                {{ __("app.button.add") }}
                            </a>
                            @endif
                            <a href="{{ route('lockouts.statistics', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                {{ __('app.back') }}
                            </a>
                        </div>
                    </div>
                    <form action="{{ route('mechanisms.index', ['locale' => app()->getLocale()]) }}" method="GET" id="form-search">
                        <input type="hidden" name="sort_by" value="{{ request('sort_by', $defaultSort) }}">
                        <input type="hidden" name="sort_dir" value="{{ request('sort_dir', $defaultDir) }}">
                    </form>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th class="sticky-search-button table-actions">{{ __("app.actions") }}</th>
                                <th>
                                    <a href="{{ $sortUrl('id') }}" class="sortable-col">
                                        {{ __("mechanisms.table.id") }}
                                        {!! $sortIcon('id') !!}
                                    </a>
                                </th>
                                <th>
                                    <a href="{{ $sortUrl('type') }}" class="sortable-col">
                                        {{ __("mechanisms.table.type") }}
                                        {!! $sortIcon('type') !!}
                                    </a>
                                </th>
                                <th>{{ __("mechanisms.table.icon") }}</th>
                            </tr>
                            <tr class="lockouts-filters-row">
                                <th class="sticky-search-button table-actions">
                                    <div class="d-flex gap-1">
                                        <button type="submit" form="form-search" class="btn btn-primary" title="{{ __('app.search') }}" aria-label="{{ __('app.search') }}">
                                            <iconify-icon icon="tabler:search"></iconify-icon>
                                        </button>
                                        @if(request()->anyFilled($filterKeys))
                                            <a href="{{ route('mechanisms.index', ['locale' => app()->getLocale()]) }}"
                                               class="btn btn-secondary"
                                               title="{{ __('app.reset_filter') }}"
                                               aria-label="{{ __('app.reset_filter') }}">
                                                <iconify-icon icon="tabler:x"></iconify-icon>
                                            </a>
                                        @endif
                                    </div>
                                </th>
                                <th>
                                    <input type="text" form="form-search" name="id" class="form-control" value="{{ request('id') }}">
                                </th>
                                <th>
                                    <input type="text" form="form-search" name="type" class="form-control" value="{{ request('type') }}">
                                </th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @forelse ($mechanisms as $mechanism)
                                    <tr>
                                        <td class="sticky-search-button">
                                            <a href="{{ route('mechanisms.show', [$locale, 'mechanisms' => $mechanism]) }}" class="text-primary view" title="{{ __('app.button.title.show') }}">
                                                <i class="ti ti-eye fs-5"></i>
                                            </a>
                                            @if(Auth::user()->is_lockout_resp)
                                            <a href="{{ route('mechanisms.edit', [$locale, 'mechanisms' => $mechanism]) }}" class="text-primary check" title="{{ __('app.button.title.edit') }}">
                                                <i class="ti ti-edit fs-5 text-success"></i>
                                            </a>
                                            <form action="{{ route('mechanisms.destroy', [$locale, 'mechanisms' => $mechanism]) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link p-0" onclick="return confirm('{{ __('Êtes-vous sûr de vouloir supprimer ce mécanisme ?') }}')">
                                                    <i class="ti ti-trash fs-5 text-danger" title="{{ __('app.button.title.delete') }}"></i>
                                                </button>
                                            </form>
                                            @endif
                                        </td>
                                        <td>{{ $mechanism->id }}</td>
                                        <td>{{ $mechanism->type }}</td>
                                        <td>
                                            <img src="{{ $mechanism->icon }}" alt="{{ $mechanism->type }}" title="{{ $mechanism->title }}" class="img-fluid" style="max-width: 50px;">
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">{{ __('mechanisms.message.empty_list') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-3">
                            {{ $mechanisms->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @include('lockouts.partials.export-modal', [
        'exportRoute' => route('mechanisms.export', ['locale' => app()->getLocale()]),
        'title' => 'mechanisms.export.title',
        'formatCsv' => 'mechanisms.export.format_csv',
        'formatXlsx' => 'mechanisms.export.format_xlsx',
        'exportColumns' => $exportColumns,
        'filterKeys' => $filterKeys,
        'formId' => 'modal-dialog-export-mechanisms-form',
        'modalId' => 'modal-dialog-export-mechanisms',
    ])
@endsection
