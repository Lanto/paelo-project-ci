@extends('layouts.app-bo')
@section('title', __('lockouts.history_list'))
@php
    $sortableColumns = ['date', 'user', 'action', 'object', 'comment'];
    $explicitSort = in_array(request('sort_by'), $sortableColumns, true);
    $currentSort = $explicitSort ? request('sort_by') : 'date';
    $currentDir = $explicitSort ? (request('sort_dir') === 'asc' ? 'asc' : 'desc') : 'desc';
    $sortUrl = function (string $column) use ($currentSort, $currentDir): string {
        return request()->fullUrlWithQuery([
            'sort_by' => $column,
            'sort_dir' => ($currentSort === $column && $currentDir === 'asc') ? 'desc' : 'asc',
            'page' => null,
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
    $filterKeys = ['date', 'user', 'action', 'object', 'comment'];
@endphp
<style>
    .table thead th a.sortable-col { color: inherit; text-decoration: none; cursor: pointer; white-space: nowrap; }
    .table thead th a.sortable-col:hover { text-decoration: underline; }
</style>
@include('lockouts.partials.filters-row-styles')

@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="card" id="lockout-history">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="material-symbols:history"></iconify-icon>
                            {{ __('lockouts.history_list') }}
                        </h4>
                        <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ $lockoutHistories->total() }}</b> {{ __('app.items') }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6 mb-2 flex-wrap">
                        <a href="{{ route('lockouts.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <iconify-icon icon="tabler:arrow-left"></iconify-icon>
                            <span class="d-none d-md-inline ms-2">{{ __('app.back') }}</span>
                        </a>
                    </div>
                </div>

                <form action="{{ route('lockout_histories.index', ['locale' => app()->getLocale()]) }}" method="GET" id="form-search">
                    <input type="hidden" name="sort_by" value="{{ $currentSort }}">
                    <input type="hidden" name="sort_dir" value="{{ $currentDir }}">
                </form>

                <div class="{{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }}">
                        <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th class="sticky-search-button table-actions"></th>
                                <th>
                                    <a href="{{ $sortUrl('date') }}" class="sortable-col">
                                        {{ __('app.date') }}
                                        {!! $sortIcon('date') !!}
                                    </a>
                                </th>
                                <th>
                                    <a href="{{ $sortUrl('user') }}" class="sortable-col">
                                        {{ __('lockouts.users') }}
                                        {!! $sortIcon('user') !!}
                                    </a>
                                </th>
                                <th>
                                    <a href="{{ $sortUrl('action') }}" class="sortable-col">
                                        {{ __('app.actions') }}
                                        {!! $sortIcon('action') !!}
                                    </a>
                                </th>
                                <th>
                                    <a href="{{ $sortUrl('object') }}" class="sortable-col">
                                        {{ __('app.object') }}
                                        {!! $sortIcon('object') !!}
                                    </a>
                                </th>
                                <th>
                                    <a href="{{ $sortUrl('comment') }}" class="sortable-col">
                                        {{ __('app.comment') }}
                                        {!! $sortIcon('comment') !!}
                                    </a>
                                </th>
                            </tr>
                            <tr class="lockouts-filters-row">
                                <th class="sticky-search-button table-actions">
                                    <div class="d-flex gap-1">
                                        <button type="submit" form="form-search" class="btn btn-primary" title="{{ __('app.search') }}" aria-label="{{ __('app.search') }}">
                                            <iconify-icon icon="tabler:search"></iconify-icon>
                                        </button>
                                        @if(request()->anyFilled($filterKeys))
                                            <a href="{{ route('lockout_histories.index', ['locale' => app()->getLocale()]) }}"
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
                                           name="date"
                                           class="form-control filter-daterange"
                                           value="{{ request('date') }}"
                                           autocomplete="off">
                                </th>
                                <th>
                                    <input type="text"
                                           form="form-search"
                                           name="user"
                                           class="form-control"
                                           value="{{ request('user') }}">
                                </th>
                                <th>
                                    <select form="form-search" name="action" class="form-select">
                                        <option value=""></option>
                                        @foreach(\App\Models\LockoutHistory::ACTION_CHOICES as $key => $value)
                                            <option value="{{ $key }}" @selected(request('action') === $key)>
                                                {{ __('lockouts.history.action.'.$value) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </th>
                                <th>
                                    <select form="form-search" name="object" class="form-select">
                                        <option value=""></option>
                                        @foreach(\App\Models\LockoutHistory::OBJECT_CHOICES as $key => $value)
                                            <option value="{{ $key }}" @selected(request('object') === $key)>
                                                {{ __('lockouts.history.object.'.$value) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </th>
                                <th>
                                    <input type="text"
                                           form="form-search"
                                           name="comment"
                                           class="form-control"
                                           value="{{ request('comment') }}">
                                </th>
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @forelse ($lockoutHistories as $history)
                                @php
                                    $userName = trim(($history->user->fname ?? '').' '.($history->user->lname ?? ''));
                                    $userName = $userName !== '' ? $userName : __('lockouts.history.unknown_user');
                                @endphp
                                <tr style="vertical-align: middle">
                                    <td class="sticky-search-button"></td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold">{{ $history->date->format('d/m/Y') }}</span>
                                            <small class="text-muted">{{ $history->date->format('H:i:s') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-medium">{{ $userName }}</div>
                                    </td>
                                    <td>
                                        @php
                                            $badgeClass = match($history->action) {
                                                'CREATE' => 'bg-success',
                                                'UPDATE' => 'bg-primary',
                                                'DELETE' => 'bg-danger',
                                                'DUPLICATION' => 'bg-info',
                                                'PRINT' => 'bg-secondary',
                                                default => 'bg-dark'
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ __('lockouts.history.action.'.$history->action_label) }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $objectBadgeClass = match($history->object) {
                                                'LOCKOUT' => 'bg-warning text-dark',
                                                'TRADE' => 'bg-info',
                                                'NOTE' => 'bg-secondary',
                                                'DEVICE' => 'bg-primary',
                                                'MECHANISM' => 'bg-success',
                                                default => 'bg-light text-dark'
                                            };
                                        @endphp
                                        @if($history->object_label)
                                            <span class="badge {{ $objectBadgeClass }}">{{ __('lockouts.history.object.'.$history->object_label) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($history->comment)
                                            <div class="comment-cell">
                                                <span class="text-truncate d-inline-block" title="{{ $history->comment }}">
                                                    {{ $history->comment }}
                                                </span>
                                                @if(strlen($history->comment) > 50)
                                                    <button type="button" class="btn btn-sm btn-link p-0 ms-1" data-bs-toggle="modal" data-bs-target="#commentModal{{ $history->id }}" aria-label="{{ __('app.comment') }}">
                                                        <iconify-icon icon="tabler:eye" class="fs-6"></iconify-icon>
                                                    </button>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>

                                @if($history->comment && strlen($history->comment) > 50)
                                <div class="modal fade" id="commentModal{{ $history->id }}" tabindex="-1" aria-labelledby="commentModalLabel{{ $history->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="commentModalLabel{{ $history->id }}">
                                                    {{ __('app.comment') }} — {{ __('lockouts.history.action.'.$history->action_label) }}
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('app.close') }}"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <strong>{{ __('app.date') }}:</strong> {{ $history->date->format('d/m/Y H:i:s') }}<br>
                                                    <strong>{{ __('lockouts.users') }}:</strong> {{ $userName }}<br>
                                                    <strong>{{ __('app.actions') }}:</strong> {{ __('lockouts.history.action.'.$history->action_label) }}<br>
                                                    <strong>{{ __('app.object') }}:</strong> {{ __('lockouts.history.object.'.$history->object_label) }}
                                                </div>
                                                <div class="alert alert-light">
                                                    {{ $history->comment }}
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.close') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif

                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <iconify-icon icon="material-symbols:history" class="fs-1 text-muted mb-2"></iconify-icon>
                                            <h6 class="text-muted">{{ __('lockouts.history.empty') }}</h6>
                                            <p class="text-muted mb-0">{{ __('lockouts.history.empty_hint') }}</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="row">
                    <div class="col-12 mt-3">
                        {{ $lockoutHistories->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.comment-cell {
    position: relative;
    max-width: 300px;
}

.badge {
    font-size: 0.75rem;
    font-weight: 500;
}

.text-truncate {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 250px;
}

@media (max-width: 767.98px) {
    .comment-cell {
        max-width: 150px;
    }

    .text-truncate {
        max-width: 120px;
    }
}
</style>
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
