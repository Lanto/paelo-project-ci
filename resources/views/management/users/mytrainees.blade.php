@extends('layouts.app-bo')
@section('title', __('app.training'))
@section('content')
@php
    $statusFilter = $statusFilter ?? request('status', 'active');
    $dossierFilter = $dossierFilter ?? request('dossier', 'all');
    $showAll = $showAll ?? (request('show_all') === '1');
    $dossierSummary = $dossierSummary ?? ['completed' => 0, 'in_progress' => 0, 'none' => 0, 'unassigned' => 0];
    $dossiers = $dossiers ?? [];
    $sortUrl = function (string $column) use ($statusFilter, $dossierFilter, $showAll, $locale): string {
        $query = array_merge(
            request()->except(['sort_by', 'sort_dir', 'page', 'show_all']),
            [
                'sort_by' => $column,
                'sort_dir' => (request('sort_by', 'fname') === $column && request('sort_dir', 'asc') === 'asc') ? 'desc' : 'asc',
                'status' => $statusFilter,
                'dossier' => $dossierFilter,
                'page' => 1,
            ]
        );
        if ($showAll) {
            $query['show_all'] = '1';
        }

        return route('users.mytrainees', array_merge(['locale' => $locale], $query));
    };
    $sortIcon = function (string $column): string {
        if (request('sort_by', 'fname') !== $column) {
            return '';
        }
        return request('sort_dir', 'asc') === 'asc'
            ? '<i class="ti ti-chevron-up"></i>'
            : '<i class="ti ti-chevron-down"></i>';
    };
    $emptyCategory = ['percent' => 0, 'assigned' => false, 'state' => 'unassigned', 'roles' => null];
    $emptyDossier = [
        'overall' => 0,
        'state' => 'unassigned',
        'categories' => [1 => $emptyCategory, 2 => $emptyCategory, 3 => $emptyCategory, 6 => $emptyCategory],
    ];
@endphp
<style>
    .my-trainees .card-header {
        background: #fff;
        border-bottom: 1px solid #eef1f4;
    }
    .my-trainees .dossier-summary {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        justify-content: flex-end;
    }
    .my-trainees .dossier-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 999px;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }
    .my-trainees .dossier-pill__dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
        display: inline-block;
    }
    .my-trainees .dossier-pill--completed {
        color: #1c9b4b;
        background: #e8f8ee;
    }
    .my-trainees .dossier-pill--in_progress {
        color: #d48806;
        background: #fff6e5;
    }
    .my-trainees .dossier-pill--none {
        color: #d64545;
        background: #fdecec;
    }
    .my-trainees .dossier-pill--unassigned {
        color: #6b7280;
        background: #f3f4f6;
    }
    .my-trainees .pagination-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        margin-bottom: 16px;
        padding: 10px 14px;
        border: 1px solid #eef1f4;
        border-radius: 10px;
        background: #fbfcfd;
    }
    .my-trainees .pagination-bar__actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }
    .my-trainees .pagination-bar nav > .d-none.flex-sm-fill > div:first-child {
        display: none !important;
    }
    .my-trainees .pagination-bar nav,
    .my-trainees .pagination-bar nav > .d-none.flex-sm-fill {
        justify-content: flex-end !important;
        width: auto;
        flex: 0 0 auto;
    }
    .my-trainees .pagination-bar .pagination {
        margin-bottom: 0;
        gap: 4px;
    }
    .my-trainees .pagination-bar .page-link {
        border: none;
        border-radius: 8px !important;
        min-width: 34px;
        height: 34px;
        padding: 0 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #3d4754;
        background: transparent;
        font-size: 13px;
        font-weight: 600;
    }
    .my-trainees .pagination-bar .page-item.active .page-link {
        background: #2f6fed;
        color: #fff;
    }
    .my-trainees .pagination-bar .page-item.disabled .page-link {
        color: #a0a8b3;
        background: transparent;
    }
    .my-trainees .pagination-bar .page-link:hover {
        background: #e8eef5;
        color: #243140;
    }
    .my-trainees .pagination-bar .page-item.active .page-link:hover {
        background: #2f6fed;
        color: #fff;
    }
    .my-trainees .pagination-bar__toggle {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid #d7dee7;
        border-radius: 8px;
        padding: 6px 12px;
        background: #fff;
        color: #3d4754;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: background-color .15s ease, border-color .15s ease;
    }
    .my-trainees .pagination-bar__toggle:hover {
        background: #f3f6f9;
        border-color: #c5cfdb;
        color: #243140;
    }
    .my-trainees .pagination-bar__toggle.is-active {
        background: #e8f0ff;
        border-color: #c5d8ff;
        color: #2f6fed;
    }
    .my-trainees .table thead th {
        font-size: 13px;
        font-weight: 700;
        color: #3d4754;
        vertical-align: middle;
        white-space: nowrap;
        background: #fbfcfd;
    }
    .my-trainees .table thead th a.sortable-col {
        color: inherit;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
    }
    .my-trainees .table thead th a.sortable-col:hover {
        text-decoration: underline;
    }
    .my-trainees .table td {
        vertical-align: middle;
        min-width: 148px;
    }
    .my-trainees .table td.trainee-name {
        min-width: 190px;
        font-weight: 600;
        color: #243140;
        white-space: nowrap;
    }
    .my-trainees .table td.trainee-actions {
        min-width: 120px;
        white-space: nowrap;
    }
    .my-trainees tr.dossier-row--completed td {
        background: #f3fbf6;
    }
    .my-trainees tr.dossier-row--in_progress td {
        background: #fffaf0;
    }
    .my-trainees tr.dossier-row--none td {
        background: #fff5f5;
    }
    .my-trainees tr.dossier-row--unassigned td {
        background: #f7f8fa;
    }
    .my-trainees tr.dossier-row--completed:hover td {
        background: #e7f6ed;
    }
    .my-trainees tr.dossier-row--in_progress:hover td {
        background: #fff3dc;
    }
    .my-trainees tr.dossier-row--none:hover td {
        background: #ffe8e8;
    }
    .my-trainees tr.dossier-row--unassigned:hover td {
        background: #eef0f3;
    }
    .dossier-metric {
        min-width: 132px;
    }
    .dossier-metric--compact {
        min-width: 150px;
        margin-bottom: 8px;
    }
    .dossier-metric--compact:last-child {
        margin-bottom: 0;
    }
    .dossier-metric__role {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.01em;
    }
    .dossier-metric--compact .dossier-metric__head {
        justify-content: space-between;
    }
    .dossier-metric__head {
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 700;
        font-size: 13px;
        line-height: 1;
        margin-bottom: 4px;
    }
    .dossier-metric__head .ti {
        font-size: 16px;
    }
    .dossier-metric__label {
        margin-top: 4px;
        font-size: 11px;
        line-height: 1.2;
    }
    .dossier-bar {
        height: 7px;
        border-radius: 99px;
        background: #e6ebf0;
        overflow: hidden;
    }
    .dossier-bar__fill {
        height: 100%;
        border-radius: 99px;
        min-width: 0;
    }
    .dossier-metric--completed { color: #1c9b4b; }
    .dossier-metric--completed .dossier-bar__fill { background: #2fbe63; }
    .dossier-metric--in_progress { color: #e09400; }
    .dossier-metric--in_progress .dossier-bar__fill { background: #f0a202; }
    .dossier-metric--none { color: #e15b5b; }
    .dossier-metric--none .dossier-bar__fill {
        background: #ef5b5b;
        width: 10px !important;
    }
    .dossier-metric--unassigned { color: #6b7280; }
    .dossier-metric--unassigned .dossier-bar__fill {
        width: 0 !important;
    }
    .my-trainees .status-pill {
        display: inline-block;
        border-radius: 999px;
        padding: 4px 12px;
        font-size: 12px;
        font-weight: 700;
    }

    [data-bs-theme="dark"] .my-trainees .card-header {
        background: transparent;
        border-bottom-color: rgba(255, 255, 255, 0.08);
    }
    [data-bs-theme="dark"] .my-trainees .dossier-pill--completed {
        color: #8ee7b0;
        background: rgba(47, 190, 99, 0.18);
    }
    [data-bs-theme="dark"] .my-trainees .dossier-pill--in_progress {
        color: #ffc56a;
        background: rgba(240, 162, 2, 0.18);
    }
    [data-bs-theme="dark"] .my-trainees .dossier-pill--none {
        color: #ff9b9b;
        background: rgba(239, 91, 91, 0.18);
    }
    [data-bs-theme="dark"] .my-trainees .dossier-pill--unassigned {
        color: #c5ced8;
        background: rgba(255, 255, 255, 0.08);
    }
    [data-bs-theme="dark"] .my-trainees .table thead th {
        color: #e7edf3;
        background: rgba(255, 255, 255, 0.04);
    }
    [data-bs-theme="dark"] .my-trainees .table td.trainee-name {
        color: #f3f6f9;
    }
    [data-bs-theme="dark"] .my-trainees tr.dossier-row--completed td {
        background: rgba(47, 190, 99, 0.16);
        color: #e7f8ee;
    }
    [data-bs-theme="dark"] .my-trainees tr.dossier-row--in_progress td {
        background: rgba(240, 162, 2, 0.14);
        color: #fff1d2;
    }
    [data-bs-theme="dark"] .my-trainees tr.dossier-row--none td {
        background: rgba(239, 91, 91, 0.16);
        color: #ffe4e4;
    }
    [data-bs-theme="dark"] .my-trainees tr.dossier-row--unassigned td {
        background: rgba(255, 255, 255, 0.04);
        color: #d5dce4;
    }
    [data-bs-theme="dark"] .my-trainees tr.dossier-row--completed:hover td {
        background: rgba(47, 190, 99, 0.26);
    }
    [data-bs-theme="dark"] .my-trainees tr.dossier-row--in_progress:hover td {
        background: rgba(240, 162, 2, 0.24);
    }
    [data-bs-theme="dark"] .my-trainees tr.dossier-row--none:hover td {
        background: rgba(239, 91, 91, 0.26);
    }
    [data-bs-theme="dark"] .my-trainees tr.dossier-row--unassigned:hover td {
        background: rgba(255, 255, 255, 0.08);
    }
    [data-bs-theme="dark"] .dossier-bar {
        background: rgba(255, 255, 255, 0.12);
    }
    [data-bs-theme="dark"] .dossier-metric--completed { color: #8ee7b0; }
    [data-bs-theme="dark"] .dossier-metric--in_progress { color: #ffc56a; }
    [data-bs-theme="dark"] .dossier-metric--none { color: #ff9b9b; }
    [data-bs-theme="dark"] .dossier-metric--unassigned { color: #c5ced8; }
    [data-bs-theme="dark"] .my-trainees .pagination-bar {
        background: rgba(255, 255, 255, 0.03);
        border-color: var(--bs-border-color);
    }
    [data-bs-theme="dark"] .my-trainees .pagination-bar .page-link {
        color: var(--bs-body-color);
    }
    [data-bs-theme="dark"] .my-trainees .pagination-bar .page-link:hover {
        background: rgba(255, 255, 255, 0.08);
        color: #fff;
    }
    [data-bs-theme="dark"] .my-trainees .pagination-bar__toggle {
        background: transparent;
        border-color: var(--bs-border-color);
        color: var(--bs-body-color);
    }
    [data-bs-theme="dark"] .my-trainees .pagination-bar__toggle:hover {
        background: rgba(255, 255, 255, 0.06);
        color: #fff;
    }
    [data-bs-theme="dark"] .my-trainees .pagination-bar__toggle.is-active {
        background: rgba(47, 111, 237, 0.2);
        border-color: rgba(47, 111, 237, 0.45);
        color: #8eb6ff;
    }
    [data-bs-theme="dark"] .my-trainees .select2-container--default .select2-selection--single {
        background-color: var(--bs-body-bg);
        border-color: var(--bs-border-color);
    }
    [data-bs-theme="dark"] .my-trainees .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: var(--bs-body-color);
    }
    [data-bs-theme="dark"] .my-trainees .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: var(--bs-secondary-color);
    }
    [data-bs-theme="dark"] .select2-dropdown.my-trainees-select2 {
        background-color: var(--bs-body-bg);
        border-color: var(--bs-border-color);
        color: var(--bs-body-color);
    }
    [data-bs-theme="dark"] .select2-dropdown.my-trainees-select2 .select2-search__field {
        background-color: transparent;
        color: var(--bs-body-color);
        border-color: var(--bs-border-color);
    }
    [data-bs-theme="dark"] .select2-dropdown.my-trainees-select2 .select2-results__option {
        color: var(--bs-body-color);
    }
    [data-bs-theme="dark"] .select2-dropdown.my-trainees-select2 .select2-results__option--highlighted.select2-results__option--selectable {
        background-color: rgba(13, 110, 253, 0.45);
        color: #fff;
    }
</style>
    <div class="main-content container-fluid my-trainees">
        <section>
            <div class="card">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <h4 class="mb-0">{{ __('app.trainee_list') }}</h4>
                    <div class="dossier-summary">
                        <span class="dossier-pill dossier-pill--completed">
                            <span class="dossier-pill__dot"></span>
                            {{ trans_choice('app.dossier_completed_count', $dossierSummary['completed'], ['count' => $dossierSummary['completed']]) }}
                        </span>
                        <span class="dossier-pill dossier-pill--in_progress">
                            <span class="dossier-pill__dot"></span>
                            {{ trans_choice('app.dossier_in_progress_count', $dossierSummary['in_progress'], ['count' => $dossierSummary['in_progress']]) }}
                        </span>
                        <span class="dossier-pill dossier-pill--none">
                            <span class="dossier-pill__dot"></span>
                            {{ trans_choice('app.dossier_none_count', $dossierSummary['none'], ['count' => $dossierSummary['none']]) }}
                        </span>
                        <span class="dossier-pill dossier-pill--unassigned">
                            <span class="dossier-pill__dot"></span>
                            {{ trans_choice('app.dossier_unassigned_count', $dossierSummary['unassigned'], ['count' => $dossierSummary['unassigned']]) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    @if($trainees instanceof \Illuminate\Pagination\LengthAwarePaginator && ($trainees->hasPages() || $showAll || $trainees->total() > 50))
                        <div class="pagination-bar">
                            <div class="pagination-bar__actions">
                                @if(!$showAll && $trainees->hasPages())
                                    {{ $trainees->appends(request()->query())->links() }}
                                @endif
                                @if($showAll)
                                    <a href="{{ route('users.mytrainees', array_merge(['locale' => $locale], request()->except(['page', 'show_all']))) }}" class="pagination-bar__toggle">
                                        <i class="ti ti-layout-list"></i>
                                        50 / page
                                    </a>
                                @elseif($trainees->total() > 50)
                                    <a href="{{ route('users.mytrainees', array_merge(['locale' => $locale], request()->except(['page']), ['show_all' => '1'])) }}" class="pagination-bar__toggle is-active">
                                        <i class="ti ti-eye"></i>
                                        {{ __('app.show_all') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                    <form method="GET" action="{{ route('users.mytrainees', $locale) }}" class="mb-3" id="filterForm">
                        <input type="hidden" name="sort_by" value="{{ request('sort_by', 'fname') }}">
                        <input type="hidden" name="sort_dir" value="{{ request('sort_dir', 'asc') }}">
                        <div class="row g-2 align-items-center">
                            <div class="col-lg-5">
                                <select name="search" id="traineeFilter" class="form-control select2" style="width: 100%;">
                                    <option value="">{{ __('app.select') }}</option>
                                    @foreach($allTrainees as $trainee)
                                        <option value="{{ $trainee->id }}" {{ ($search ?? '') == $trainee->id ? 'selected' : '' }}>
                                            {{ $trainee->fname }} {{ $trainee->lname }}
                                            @if(!empty($trainee->uid))
                                                [{{ str_pad($trainee->uid, 3, '0', STR_PAD_LEFT) }}]
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-3">
                                <select name="status" id="statusFilter" class="form-select">
                                    <option value="active" {{ $statusFilter === 'active' ? 'selected' : '' }}>{{ __('users.active') }}</option>
                                    <option value="inactive" {{ $statusFilter === 'inactive' ? 'selected' : '' }}>{{ __('users.inactive') }}</option>
                                    <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>{{ __('app.all') }}</option>
                                </select>
                            </div>
                            <div class="col-lg-3">
                                <select name="dossier" id="dossierFilter" class="form-select">
                                    <option value="all" {{ $dossierFilter === 'all' ? 'selected' : '' }}>{{ __('app.all_dossier_states') }}</option>
                                    <option value="completed" {{ $dossierFilter === 'completed' ? 'selected' : '' }}>{{ __('app.completed_at_100') }}</option>
                                    <option value="in_progress" {{ $dossierFilter === 'in_progress' ? 'selected' : '' }}>{{ __('app.in_progress') }}</option>
                                    <option value="none" {{ $dossierFilter === 'none' ? 'selected' : '' }}>{{ __('app.no_training_done') }}</option>
                                    <option value="unassigned" {{ $dossierFilter === 'unassigned' ? 'selected' : '' }}>{{ __('app.no_training_assigned') }}</option>
                                </select>
                            </div>
                            <div class="col-lg-auto">
                                @if(($search ?? '') || $statusFilter !== 'active' || $dossierFilter !== 'all' || $showAll)
                                    <a href="{{ route('users.mytrainees', $locale) }}" class="btn btn-secondary" style="white-space: nowrap;">
                                        <iconify-icon icon="ph:x-bold"></iconify-icon>
                                        {{ __('app.reset') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                            <tr>
                                <th>
                                    <a href="{{ $sortUrl('fname') }}" class="sortable-col">
                                        {{ __('app.trainee_list') }}
                                        {!! $sortIcon('fname') !!}
                                    </a>
                                </th>
                                <th>{{ __('app.status') }}</th>
                                <th>{{ __('app.dossier_state') }}</th>
                                <th>{{ __('app.online_training_short') }}</th>
                                <th>{{ __('app.procedure_reading_short') }}</th>
                                <th>{{ __('app.booklet_short') }}</th>
                                <th>{{ __('app.environment_3d_short') }}</th>
                                <th>{{ __('app.actions') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($trainees as $trainee)
                                @php
                                    $dossier = $dossiers[$trainee->id] ?? $emptyDossier;
                                    $isActive = in_array((int) $trainee->status, \App\Models\User::STATUSES_ACTIVE, true);
                                @endphp
                                <tr class="dossier-row--{{ $dossier['state'] }}">
                                    <td class="trainee-name">
                                        {{ $trainee->fname }} {{ $trainee->lname }}
                                        @if(!empty($trainee->uid))
                                            [{{ str_pad($trainee->uid, 3, '0', STR_PAD_LEFT) }}]
                                        @endif
                                    </td>
                                    <td>
                                        <span class="status-pill {{ $isActive ? 'bg-success text-white' : 'bg-danger text-white' }}">
                                            {{ \App\Models\User::statusLabel((int) $trainee->status) }}
                                        </span>
                                    </td>
                                    <td>@include('management.users.partials.dossier-progress', ['percent' => $dossier['overall'], 'state' => $dossier['state']])</td>
                                    @foreach([1, 2, 3, 6] as $categoryId)
                                        <td>
                                            {{-- Carnet : apprenti, instructeur et superviseur --}}
                                            @if($categoryId === 3 && !empty($dossier['categories'][$categoryId]['roles']))
                                                @foreach(['trainee' => __('app.trainee'), 'instructor' => __('app.instructor'), 'supervisor' => __('app.supervisor')] as $role => $roleLabel)
                                                    @include('management.users.partials.dossier-progress', [
                                                        'percent' => $dossier['categories'][$categoryId]['roles'][$role]['percent'],
                                                        'state' => $dossier['categories'][$categoryId]['roles'][$role]['state'],
                                                        'caption' => $roleLabel,
                                                    ])
                                                @endforeach
                                            @else
                                                @include('management.users.partials.dossier-progress', [
                                                    'percent' => $dossier['categories'][$categoryId]['percent'],
                                                    'state' => $dossier['categories'][$categoryId]['state'],
                                                ])
                                            @endif
                                        </td>
                                    @endforeach
                                    <td class="trainee-actions">
                                        <a href="{{ route('users.traineedetails', [$locale, 'trainee_id' => $trainee->id]) }}" class="btn btn-sm btn-primary">
                                            {{ __('app.select') }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">{{ __('app.no_trainees_found') }}</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @include('lib.training-confirm-dialog')
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#traineeFilter').select2({
            placeholder: '{{ __('app.search_by_name_or_family_name_or_matricule_id') }}',
            allowClear: true,
            width: '100%',
            dropdownCssClass: 'my-trainees-select2',
            language: {
                noResults: function() {
                    return '{{ __('app.no_results_found') }}';
                },
                searching: function() {
                    return '{{ __('app.search') }}...';
                }
            }
        });

        $('#traineeFilter, #statusFilter, #dossierFilter').on('change', function() {
            $('#filterForm').submit();
        });
    });
</script>
@endpush
