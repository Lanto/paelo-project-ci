@extends('layouts.app-bo')
@section('title', __('inspection.inspection_stats'))

@section('content')
    @php
        $allFilterNcs          = $userInspections->flatMap(fn($ui) => $ui->nonConformities->whereNotNull('level_name'));
        $ncFilterReports       = $userInspections->filter(fn($ui) => $ui->nonConformities->whereNotNull('level_name')->isNotEmpty())->map(fn($ui) => $ui->inspection?->inspection_name ?? '-')->unique()->sort()->values();
        $ncFilterLevels        = $allFilterNcs->pluck('level_name')->filter()->unique()->sort()->values();
        $ncFilterLocs          = $allFilterNcs->pluck('location_name')->filter()->unique()->sort()->values();
        $ncFilterComps         = $allFilterNcs->pluck('component_name')->filter()->unique()->sort()->values();
        $ncFilterDetails       = $allFilterNcs->pluck('detail_name')->filter()->unique()->sort()->values();

        $completedInspections  = $userInspections->whereIn('status', ['Completed', 'Closed']);
        $cFilterInspections    = $completedInspections->map(fn($ui) => $ui->inspection?->inspection_name)->filter()->unique()->sort()->values();
        $cFilterUsers          = $completedInspections->map(fn($ui) => $ui->user ? trim($ui->user->fname . ' ' . $ui->user->lname) : null)->filter()->unique()->sort()->values();
    @endphp
    <div class="main-content container-fluid">
        <section class="section">
            <div class="card" id="inspections">
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                <iconify-icon icon="material-symbols-light:inspection-outline"></iconify-icon>
                                {{ __("inspection.inspection_stats") }}
                            </h4>
                            <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ $inspectionsStats['all'] }}</b> {{ __('inspection.inspection_items') }}</div>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <a href="{{ route('user-inspections.stats.export', [$locale]) }}"
                               class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-4">
                                <i class="ti ti-file-spreadsheet fs-4"></i>
                                {{ __('app.export_to_excel') }}
                            </a>
                            <a href="{{ route('user-inspections.index', [$locale]) }}" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <i class="ti ti-arrow-left fs-4"></i>
                                {{ __('app.back') ?? 'Back to Inspections' }}
                            </a>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3 mb-md-0">
                            <div class="card border-primary shadow-sm h-100">
                                <div class="card-body d-flex align-items-center h-100">
                                    <div class="me-3 d-flex align-items-center justify-content-center" style="min-width:48px;">
                                        <i class="ti ti-clipboard-list fs-2 text-primary"></i>
                                    </div>
                                    <div>
                                        <h3 class="fw-bold mb-1">{{ $inspectionsStats['completed'] ?? 0 }}</h3>
                                        <p class="mb-0 text-muted">{{ __('inspection.complete_inspections') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3 mb-md-0">
                            <div class="card border-primary shadow-sm h-100">
                                <div class="card-body d-flex align-items-center h-100">
                                    <div class="me-3 d-flex align-items-center justify-content-center" style="min-width:48px;">
                                        <i class="ti ti-clipboard-list fs-2 text-primary"></i>
                                    </div>
                                    <div>
                                        <h3 class="fw-bold mb-1">{{ $inspectionsStats['not_completed'] ?? 0 }}</h3>
                                        <p class="mb-0 text-muted">{{ __('inspection.not_completed') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3 mb-md-0">
                            <div class="card border-success shadow-sm h-100">
                                <div class="card-body d-flex align-items-center h-100">
                                    <div class="me-3 d-flex align-items-center justify-content-center" style="min-width:48px;">
                                        <i class="ti ti-checklist fs-2 text-success"></i>
                                    </div>
                                    <div>
                                        <h3 class="fw-bold mb-1">{{ $allFilterNcs->count() ?? 0 }}</h3>
                                        <p class="mb-0 text-muted">{{ __('inspection.non_conformities') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-warning shadow-sm h-100">
                                <div class="card-body d-flex align-items-center h-100">
                                    <div class="me-3 d-flex align-items-center justify-content-center" style="min-width:48px;">
                                        <i class="ti ti-alert-triangle fs-2 text-warning"></i>
                                    </div>
                                    <div>
                                        <h3 class="fw-bold mb-1">{{ $inspectionsStats['assigned'] ?? 0 }}</h3>
                                        <p class="mb-0 text-muted">{{ __('inspection.pending_inspections') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Onglets --}}
                    <ul class="nav nav-tabs mb-0" id="stats-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="tab-completed-btn" data-bs-toggle="tab" data-bs-target="#tab-completed" type="button" role="tab">
                                <i class="ti ti-clipboard-check me-1"></i>
                                {{ __('inspection.completed_inspections') }}
                                <span class="badge bg-primary ms-1" id="count-completed">{{ $userInspections->whereIn('status', ['Completed', 'Closed'])->count() }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-nc-btn" data-bs-toggle="tab" data-bs-target="#tab-nc" type="button" role="tab">
                                <i class="ti ti-alert-triangle me-1"></i>
                                {{ __('inspection.non_conformities') }}
                                <span class="badge bg-danger ms-1" id="count-nc">{{ $allFilterNcs->count() }}</span>
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content border border-top-0 rounded-bottom p-3" id="stats-tabs-content">

                        {{-- Onglet 1 : Inspections complétées --}}
                        <div class="tab-pane fade show active" id="tab-completed" role="tabpanel">
                        <div class="row mb-3 g-2 mt-1">
                            <div class="col-md">
                                <select id="filter-inspection-name" class="form-select">
                                    <option value="">{{ __('inspection.inspection_name') }}</option>
                                    @foreach($cFilterInspections as $v)
                                        <option value="{{ strtolower($v) }}">{{ $v }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md">
                                <select id="filter-user-name" class="form-select">
                                    <option value="">{{ __('inspection.user_name') }}</option>
                                    @foreach($cFilterUsers as $v)
                                        <option value="{{ strtolower($v) }}">{{ $v }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-auto">
                                <button class="btn btn-secondary" id="completed-filter-reset">{{ __('app.reset') }}</button>
                            </div>
                        </div>
                        <div class="{{ $setting->table_div_class }}">
                            <table class="{{ $setting->table_class }}" id="table-completed-inspections">
                                <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th>{{ __('inspection.inspection_name') }}</th>
                                    <th>{{ __('inspection.user_name') }}</th>
                                    <th>{{ __('inspection.employee_name') }}</th>
                                    <th>{{ __('inspection.inspection_date') }}</th>
                                    <th>{{ __('inspection.status') }}</th>
                                    <th class="sticky-search-button table-actions">{{ __('app.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($userInspections->whereIn('status', ['Completed', 'Closed'])->sortByDesc('updated_at') as $inspection)
                                    <tr style="vertical-align: middle"
                                    data-inspection="{{ strtolower($inspection->inspection?->inspection_name ?? '') }}"
                                    data-user="{{ strtolower(trim(($inspection->user->fname ?? '') . ' ' . ($inspection->user->lname ?? ''))) }}">
                                        <td>{{ $inspection->inspection?->inspection_name ?? '-' }}</td>
                                        <td>{{ $inspection->user ? $inspection->user->fname . ' ' . $inspection->user->lname : '-' }}</td>
                                        <td>{{ $inspection->employee_name ?? '-' }}</td>
                                        <td>{{ $inspection->inspection_date?->format('Y-m-d') ?? $inspection->updated_at?->format('Y-m-d') ?? '-' }}</td>
                                        <td>
                                            @if(strtolower($inspection->status) === 'completed')
                                                <span class="badge bg-success">
                                                    {{ __('inspection.' . strtolower($inspection->status)) }}
                                                </span>
                                            @elseif(strtolower($inspection->status) === 'closed')
                                                <span class="badge bg-danger">
                                                    {{ __('inspection.' . strtolower($inspection->status)) }}
                                                </span>
                                            @else
                                                {{ __('inspection.' . strtolower($inspection->status)) }}
                                            @endif
                                        </td>
                                        <td class="sticky-search-button">
                                            @if(strtolower($inspection->status) === 'closed' || $inspection->nonConformities->isNotEmpty())
                                                <a href="{{ route('user-inspections.view-completed', [$locale, 'userInspection' => $inspection->id]) }}"
                                                   class="text-primary view"
                                                   title="{{ __('inspection.view_non_conformities') }}">
                                                    <i class="ti ti-eye fs-5"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        <div id="table-completed-pagination" class="mt-2"></div>
                        </div>
                        </div>

                        {{-- Onglet 2 : Non-conformités --}}
                        <div class="tab-pane fade" id="tab-nc" role="tabpanel">
                        <div class="row g-2 mt-1 mb-3">
                            <div class="col-md">
                                <select id="nc-filter-report" class="form-select">
                                    <option value="">{{ __('inspection.inspection_name') }}</option>
                                    @foreach($ncFilterReports as $v)
                                        <option value="{{ strtolower($v) }}">{{ $v }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md">
                                <select id="nc-filter-level" class="form-select">
                                    <option value="">{{ __('inspection.level') }}</option>
                                    @foreach($ncFilterLevels as $v)
                                        <option value="{{ strtolower($v) }}">{{ $v }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md">
                                <select id="nc-filter-location" class="form-select">
                                    <option value="">{{ __('inspection.location') }}</option>
                                    @foreach($ncFilterLocs as $v)
                                        <option value="{{ strtolower($v) }}">{{ $v }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md">
                                <select id="nc-filter-component" class="form-select">
                                    <option value="">{{ __('inspection.component') }}</option>
                                    @foreach($ncFilterComps as $v)
                                        <option value="{{ strtolower($v) }}">{{ $v }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md">
                                <select id="nc-filter-detail" class="form-select">
                                    <option value="">{{ __('inspection.specific_point') }}</option>
                                    @foreach($ncFilterDetails as $v)
                                        <option value="{{ strtolower($v) }}">{{ $v }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md">
                                <select id="nc-filter-status" class="form-select">
                                    <option value="">{{ __('inspection.status') }}</option>
                                    <option value="resolved">{{ __('inspection.resolved') }}</option>
                                    <option value="not_resolved">{{ __('inspection.not_resolved') }}</option>
                                </select>
                            </div>
                            <div class="col-md-auto">
                                <button class="btn btn-secondary" id="nc-filter-reset">{{ __('app.reset') ?? 'Reset' }}</button>
                            </div>
                        </div>

                        <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}" id="table-nc">
                            <thead class="{{ $setting->table_thead_class }}">
                            <tr>                               
                                <th>{{ __('inspection.inspections') }}</th>
                                <th>{{ __('inspection.table.level_name') }}</th>
                                <th>{{ __('inspection.table.location_name') }}</th>
                                <th>{{ __('inspection.table.component_name') }}</th>
                                <th>{{ __('inspection.table.details_name') }}</th>
                                <th>{{ __('inspection.observation_date') }}</th>
                                <th>{{ __('inspection.deadline_date') }}</th>
                                <th>{{ __('inspection.resolution_date') }}</th>
                                <th>{{ __('inspection.responsible') }}</th>
                                <th>{{ __('inspection.status') }}</th>
                                <th class="sticky-search-button table-actions">{{ __('app.actions') }}</th>
                            </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @forelse($userInspections->filter(fn($ui) => $ui->nonConformities->whereNotNull('level_name')->isNotEmpty())->sortByDesc('updated_at') as $userInspection)
                                    @php
                                        $unresolvedNcs     = $userInspection->nonConformities->whereNotNull('level_name')->sortByDesc('updated_at');
                                        $inspectionRowCount = $unresolvedNcs->count();
                                        $inspectionFirstRow = true;
                                        $ncsByLevel         = $unresolvedNcs->groupBy('level_name');
                                    @endphp
                                    @foreach($ncsByLevel->sortKeys() as $levelName => $levelNcs)
                                        @php
                                            $levelRowCount  = $levelNcs->count();
                                            $levelFirstRow  = true;
                                            $ncsByLocation  = $levelNcs->groupBy('location_name');
                                        @endphp
                                        @foreach($ncsByLocation->sortKeys() as $locationName => $locationNcs)
                                            @php
                                                $locationRowCount  = $locationNcs->count();
                                                $locationFirstRow  = true;
                                                $ncsByComponent    = $locationNcs->groupBy('component_name');
                                            @endphp
                                            @foreach($ncsByComponent->sortKeys() as $componentName => $componentNcs)
                                                @php
                                                    $componentRowCount = $componentNcs->count();
                                                    $componentFirstRow = true;
                                                @endphp
                                                @foreach($componentNcs->sortBy('detail_name') as $nc)
                                                    <tr style="vertical-align: middle;"
                                                        data-nc-report="{{ strtolower($userInspection->inspection?->inspection_name ?? '') }}"
                                                        data-nc-level="{{ strtolower($levelName ?? '') }}"
                                                        data-nc-location="{{ strtolower($locationName ?? '') }}"
                                                        data-nc-component="{{ strtolower($componentName ?? '') }}"
                                                        data-nc-detail="{{ strtolower($nc->detail_name ?? '') }}"
                                                        data-nc-status="{{ $nc->resolved ? 'resolved' : 'not_resolved' }}">
                                                        @if($inspectionFirstRow)
                                                            <td rowspan="{{ $inspectionRowCount }}" style="vertical-align: middle;">
                                                                <strong>{{ $userInspection->inspection?->inspection_name ?? '-' }}</strong>
                                                            </td>
                                                            @php $inspectionFirstRow = false; @endphp
                                                        @endif
                                                        @if($levelFirstRow)
                                                            <td rowspan="{{ $levelRowCount }}" style="vertical-align: middle;">{{ $levelName ?: '-' }}</td>
                                                            @php $levelFirstRow = false; @endphp
                                                        @endif
                                                        @if($locationFirstRow)
                                                            <td rowspan="{{ $locationRowCount }}" style="vertical-align: middle;">{{ $locationName ?: '-' }}</td>
                                                            @php $locationFirstRow = false; @endphp
                                                        @endif
                                                        @if($componentFirstRow)
                                                            <td rowspan="{{ $componentRowCount }}" style="vertical-align: middle;">{{ $componentName ?: '-' }}</td>
                                                            @php $componentFirstRow = false; @endphp
                                                        @endif
                                                        <td>{{ $nc->detail_name ?? '-' }}</td>
                                                        <td>{{ $nc->observation_date?->format('Y-m-d') ?? '-' }}</td>
                                                        <td>{{ $nc->deadline_date?->format('Y-m-d') ?? '-' }}</td>
                                                        <td>{{ $nc->resolution_date?->format('Y-m-d') ?? '-' }}</td>
                                                        <td>{{ $nc->responsible ? $nc->responsible->fname . ' ' . $nc->responsible->lname : '-' }}</td>
                                                        <td>
                                                            @if($nc->resolved)
                                                                <span class="badge bg-success">{{ __('inspection.resolved') }}</span>
                                                            @else
                                                                <span class="badge bg-danger">{{ __('inspection.not_resolved') }}</span>
                                                            @endif
                                                        </td>
                                                        <td class="sticky-search-button">
                                                            <a href="{{ route('user-inspections.view-completed', [$locale, 'userInspection' => $userInspection->id]) }}"
                                                               class="text-primary view"
                                                               title="{{ __('inspection.view_non_conformities') }}">
                                                                <i class="ti ti-eye fs-5"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endforeach
                                        @endforeach
                                    @endforeach
                                @empty
                                    <tr><td colspan="11" class="text-center text-muted">-</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div id="table-nc-pagination" class="mt-2"></div>
                        </div>
                        </div>{{-- fin tab-pane NC --}}

                    </div>{{-- fin tab-content --}}
                </div>
            </div>
        </section>
    </div>
@endsection
@push('scripts')
<script>
    class TablePaginator {
        constructor(tableId, badgeId, paginationId, pageSize) {
            this.tableId      = tableId;
            this.badgeId      = badgeId;
            this.paginationId = paginationId;
            this.pageSize     = pageSize || 10;
            this.currentPage  = 1;
            this.filterFn     = null;
        }

        _rows() {
            const t = document.getElementById(this.tableId);
            return t ? Array.from(t.querySelectorAll('tbody tr')) : [];
        }

        setFilter(fn) {
            this.filterFn    = fn;
            this.currentPage = 1;
            this.render();
        }

        render() {
            const allRows     = this._rows();
            const filtered    = this.filterFn ? allRows.filter(r => this.filterFn(r)) : allRows;
            const total       = filtered.length;
            const totalPages  = Math.max(1, Math.ceil(total / this.pageSize));
            if (this.currentPage > totalPages) this.currentPage = totalPages;

            const start = (this.currentPage - 1) * this.pageSize;
            const end   = start + this.pageSize;

            allRows.forEach(row => {
                const idx = filtered.indexOf(row);
                row.style.display = (idx >= start && idx < end) ? '' : 'none';
            });

            const badge = document.getElementById(this.badgeId);
            if (badge) badge.textContent = total;

            this._renderNav(totalPages);
        }

        _renderNav(totalPages) {
            const container = document.getElementById(this.paginationId);
            if (!container) return;
            if (totalPages <= 1) { container.innerHTML = ''; return; }

            const cp = this.currentPage;
            let items = '';

            items += `<li class="page-item ${cp===1?'disabled':''}"><button class="page-link" data-p="${cp-1}">&lsaquo;</button></li>`;

            for (let i = 1; i <= totalPages; i++) {
                const near = Math.abs(i - cp) <= 1;
                const edge = i === 1 || i === totalPages;
                if (!near && !edge) {
                    if (i === cp - 2 || i === cp + 2) items += `<li class="page-item disabled"><span class="page-link">…</span></li>`;
                    continue;
                }
                items += `<li class="page-item ${i===cp?'active':''}"><button class="page-link" data-p="${i}">${i}</button></li>`;
            }

            items += `<li class="page-item ${cp===totalPages?'disabled':''}"><button class="page-link" data-p="${cp+1}">&rsaquo;</button></li>`;

            container.innerHTML = `<nav aria-label="pagination"><ul class="pagination pagination-sm mb-0 justify-content-end">${items}</ul></nav>`;

            container.querySelectorAll('[data-p]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const p = parseInt(btn.getAttribute('data-p'));
                    if (p >= 1 && p <= totalPages && p !== this.currentPage) {
                        this.currentPage = p;
                        this.render();
                    }
                });
            });
        }
    }

    const completedPaginator = new TablePaginator('table-completed-inspections', 'count-completed', 'table-completed-pagination', 10);
    const ncPaginator         = new TablePaginator('table-nc',                    'count-nc',        'table-nc-pagination',        10);

    // --- Tableau 1 : Inspections complétées ---
    function applyFilters() {
        const inspectionFilter = document.getElementById('filter-inspection-name').value;
        const userFilter       = document.getElementById('filter-user-name').value;
        completedPaginator.setFilter(row =>
            (!inspectionFilter || (row.dataset.inspection ?? '') === inspectionFilter) &&
            (!userFilter       || (row.dataset.user       ?? '') === userFilter)
        );
    }
    document.getElementById('filter-inspection-name').addEventListener('change', applyFilters);
    document.getElementById('filter-user-name').addEventListener('change', applyFilters);
    document.getElementById('completed-filter-reset')?.addEventListener('click', () => {
        document.getElementById('filter-inspection-name').value = '';
        document.getElementById('filter-user-name').value = '';
        completedPaginator.setFilter(null);
    });

    // --- Tableau 2 : Non-conformités ---
    function applyNcFilters() {
        const report    = document.getElementById('nc-filter-report')?.value    ?? '';
        const level     = document.getElementById('nc-filter-level')?.value     ?? '';
        const location  = document.getElementById('nc-filter-location')?.value  ?? '';
        const component = document.getElementById('nc-filter-component')?.value ?? '';
        const detail    = document.getElementById('nc-filter-detail')?.value    ?? '';
        const status    = document.getElementById('nc-filter-status')?.value    ?? '';

        ncPaginator.setFilter(row =>
            (!report    || (row.dataset.ncReport    ?? '') === report)    &&
            (!level     || (row.dataset.ncLevel     ?? '') === level)     &&
            (!location  || (row.dataset.ncLocation  ?? '') === location)  &&
            (!component || (row.dataset.ncComponent ?? '') === component) &&
            (!detail    || (row.dataset.ncDetail    ?? '') === detail)    &&
            (!status    || (row.dataset.ncStatus    ?? '') === status)
        );
    }

    ['nc-filter-report','nc-filter-level','nc-filter-location','nc-filter-component','nc-filter-detail','nc-filter-status'].forEach(id => {
        document.getElementById(id)?.addEventListener('change', applyNcFilters);
    });

    document.getElementById('nc-filter-reset')?.addEventListener('click', () => {
        ['nc-filter-report','nc-filter-level','nc-filter-location','nc-filter-component','nc-filter-detail','nc-filter-status'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.value = '';
        });
        ncPaginator.setFilter(null);
    });

    // Rendu initial
    completedPaginator.render();
    ncPaginator.render();
</script>
@endpush
