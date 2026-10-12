@extends('layouts.app-bo')
@section('title', __('inspection.inspection_stats'))

@section('content')
    @php
        $allFilterNcs = $userInspections->flatMap(fn($ui) => $ui->nonConformities->whereNotNull('level_name'));
        $ncFilterReports = $userInspections->filter(fn($ui) => $ui->nonConformities->whereNotNull('level_name')->isNotEmpty())->map(fn($ui) => $ui->inspection?->inspection_name ?? '-')->unique()->sort()->values();
        $ncFilterLevels = $allFilterNcs->pluck('level_name')->filter()->unique()->sort()->values();
        $ncFilterLocs = $allFilterNcs->pluck('location_name')->filter()->unique()->sort()->values();
        $ncFilterComps = $allFilterNcs->pluck('component_name')->filter()->unique()->sort()->values();
        $ncFilterDetails = $allFilterNcs->pluck('detail_name')->filter()->unique()->sort()->values();

        $completedInspections = $userInspections->whereIn('status', ['Completed', 'Closed']);
        $cFilterInspections = $completedInspections->map(fn($ui) => $ui->inspection?->inspection_name)->filter()->unique()->sort()->values();
        $cFilterUsers = $completedInspections->map(fn($ui) => $ui->user ? trim($ui->user->fname . ' ' . $ui->user->lname) : null)->filter()->unique()->sort()->values();

        // Manquée : affectée, non complétée, fermée (échéance dépassée).
        $isMissedInspection = function ($ui): bool {
            return $ui->assigned_date !== null
                && strcasecmp((string) $ui->status, 'Completed') !== 0
                && strcasecmp((string) $ui->status, 'Closed') === 0;
        };

        $statsSupervisorRows = $userInspections->filter(fn($ui) => $ui->user);
        $statsSupervisorTotal = $statsSupervisorRows->count();
        $statsSupervisors = $statsSupervisorRows
            ->groupBy('user_id')
            ->map(function ($rows) use ($statsSupervisorTotal, $isMissedInspection) {
                $user = $rows->first()->user;
                $assigned = $rows->count();
                $completed = $rows->filter(fn($ui) => strcasecmp((string) $ui->status, 'Completed') === 0)->count();
                $missed = $rows->filter($isMissedInspection)->count();

                return [
                    'name' => trim($user->fname . ' ' . $user->lname),
                    'assigned' => $assigned,
                    'completed' => $completed,
                    'missed' => $missed,
                    'pending' => max(0, $assigned - $completed - $missed),
                    'factor' => $statsSupervisorTotal > 0 ? $assigned / $statsSupervisorTotal : 0,
                ];
            })
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $statsMonthStart = now()->startOfMonth()->subMonths(11);
        $statsNcs = $userInspections->flatMap(fn($ui) => $ui->nonConformities);
        $statsMonths = collect(range(0, 11))->map(function (int $offset) use ($statsMonthStart, $userInspections, $statsNcs, $isMissedInspection) {
            $start = $statsMonthStart->copy()->addMonths($offset)->startOfMonth();
            $end = $start->copy()->endOfMonth();
            $rows = $userInspections->filter(function ($ui) use ($start, $end) {
                $date = $ui->assigned_date ?? $ui->created_at;

                return $date && $date->between($start, $end);
            });
            $assigned = $rows->count();
            $completed = $rows->filter(fn($ui) => strcasecmp((string) $ui->status, 'Completed') === 0)->count();
            $missed = $rows->filter($isMissedInspection)->count();
            $ncs = $statsNcs->filter(fn($nc) => $nc->observation_date && $nc->observation_date->between($start, $end));

            return [
                'key' => $start->format('Y-m'),
                'label' => $start->copy()->locale(app()->getLocale())->translatedFormat('M y'),
                'assigned' => $assigned,
                'completed' => $completed,
                'missed' => $missed,
                'pending' => max(0, $assigned - $completed - $missed),
                'found' => $ncs->count(),
                'resolved' => $ncs->filter(fn($nc) => (bool) $nc->resolved)->count(),
            ];
        })->values();

        $statsStructure = $userInspections
            ->pluck('inspection')
            ->filter()
            ->unique('id')
            ->mapWithKeys(function ($inspection) {
                $points = collect();
                foreach ($inspection->levels as $level) {
                    foreach ($level->locations as $location) {
                        if ($location->components->isEmpty()) {
                            $points->push([
                                'level' => (string) ($level->level_name ?? ''),
                                'place' => (string) ($location->location_name ?? ''),
                                'component' => '',
                                'point' => '',
                            ]);

                            continue;
                        }
                        foreach ($location->components as $component) {
                            if ($component->details->isEmpty()) {
                                $points->push([
                                    'level' => (string) ($level->level_name ?? ''),
                                    'place' => (string) ($location->location_name ?? ''),
                                    'component' => (string) ($component->component_name ?? ''),
                                    'point' => '',
                                ]);

                                continue;
                            }
                            foreach ($component->details as $detail) {
                                $points->push([
                                    'level' => (string) ($level->level_name ?? ''),
                                    'place' => (string) ($location->location_name ?? ''),
                                    'component' => (string) ($component->component_name ?? ''),
                                    'point' => (string) ($detail->details_name ?? ''),
                                ]);
                            }
                        }
                    }
                }

                return [(string) $inspection->id => $points->values()];
            });

        $statsDemoInspections = $userInspections->map(function ($ui) use ($isMissedInspection) {
            $date = $ui->assigned_date ?? $ui->created_at;
            $status = strcasecmp((string) $ui->status, 'Completed') === 0
                ? 'completed'
                : ($isMissedInspection($ui) ? 'missed' : 'pending');

            return [
                'id' => $ui->id,
                'inspectionId' => $ui->inspection_id,
                'report' => $ui->inspection?->inspection_name ?? '',
                'supervisor' => $ui->user ? trim($ui->user->fname . ' ' . $ui->user->lname) : '',
                'userHash' => $ui->user_id ? \Vinkla\Hashids\Facades\Hashids::encode($ui->user_id) : '',
                'date' => $date ? $date->format('Y-m-d') : '',
                'status' => $status,
            ];
        })->filter(fn($row) => $row['date'] !== '')->values();

        $statsDemoNcs = $userInspections->flatMap(function ($ui) {
            $report = $ui->inspection?->inspection_name ?? '';
            $supervisor = $ui->user ? trim($ui->user->fname . ' ' . $ui->user->lname) : '';

            return $ui->nonConformities
                ->filter(fn ($nc) => $nc->observation_date !== null)
                ->map(fn ($nc) => [
                    'date' => $nc->observation_date->format('Y-m-d'),
                    'resolved' => (bool) $nc->resolved,
                    'report' => $report,
                    'supervisor' => $supervisor,
                    'level' => (string) ($nc->level_name ?? ''),
                    'place' => (string) ($nc->location_name ?? ''),
                    'component' => (string) ($nc->component_name ?? ''),
                    'point' => (string) ($nc->detail_name ?? ''),
                ]);
        })->values();

        $alertUnresolvedInspections = $userInspections->filter(function ($ui) {
            return $ui->nonConformities->contains(fn($nc) => !$nc->resolved);
        })->count();

        $alertDueStart = now()->startOfDay();
        $alertDueEnd = now()->startOfDay()->addDays(5)->endOfDay();
        $alertDueInspections = $userInspections->filter(function ($ui) use ($alertDueStart, $alertDueEnd) {
            if (!$ui->expiration_date) {
                return false;
            }

            $status = strtolower((string) $ui->status);
            if (in_array($status, ['completed', 'closed'], true)) {
                return false;
            }

            return $ui->expiration_date->between($alertDueStart, $alertDueEnd);
        })->count();
    @endphp
    <div class="main-content container-fluid">
        <section class="section">
            <div class="card" id="inspections">
                <div class="card-body">
                    {{-- Titre, button export and return --}}
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                <iconify-icon icon="material-symbols-light:inspection-outline"></iconify-icon>
                                {{ __("inspection.inspection_stats") }}
                            </h4>
                            <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ $inspectionsStats['all'] }}</b>
                                {{ __('inspection.inspection_items') }}</div>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <a href="{{ route('user-inspections.stats.export', [$locale]) }}"
                                class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-4">
                                <i class="ti ti-file-spreadsheet fs-4"></i>
                                {{ __('app.export_to_excel') }}
                            </a>
                            <a href="{{ route('user-inspections.index', [$locale]) }}"
                                class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <i class="ti ti-arrow-left fs-4"></i>
                                {{ __('app.back') ?? 'Back to Inspections' }}
                            </a>
                        </div>
                    </div>
                    {{-- End of title, button export and return --}}
                    {{-- Filter --}}
                    <div class="row g-2 align-items-end mb-4" aria-label="{{ __('inspection.stats_demo.filters') }}">
                        <div class="col-12 col-md-6 col-xl-3">
                            <label class="form-label mb-1"
                                for="filter-period">{{ __('inspection.stats_demo.period') }}</label>
                            <input type="text" id="filter-period" class="form-control" autocomplete="off">
                        </div>
                        <div class="col-12 col-md-6 col-xl-3">
                            <label class="form-label mb-1"
                                for="filter-supervisor">{{ __('inspection.stats_demo.supervisor') }}</label>
                            <select id="filter-supervisor" class="form-select"></select>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3">
                            <label class="form-label mb-1"
                                for="filter-report">{{ __('inspection.stats_demo.report') }}</label>
                            <select id="filter-report" class="form-select"></select>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3">
                            <label class="form-label mb-1"
                                for="filter-level">{{ __('inspection.stats_demo.level') }}</label>
                            <select id="filter-level" class="form-select"></select>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3">
                            <label class="form-label mb-1"
                                for="filter-place">{{ __('inspection.stats_demo.place') }}</label>
                            <select id="filter-place" class="form-select"></select>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3">
                            <label class="form-label mb-1"
                                for="filter-component">{{ __('inspection.stats_demo.component') }}</label>
                            <select id="filter-component" class="form-select"></select>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3">
                            <label class="form-label mb-1"
                                for="filter-point">{{ __('inspection.stats_demo.point') }}</label>
                            <select id="filter-point" class="form-select"></select>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3">
                            <button type="button" id="filter-reset" class="btn btn-secondary w-100">
                                {{ __('app.reset') }}
                            </button>
                        </div>
                    </div>
                    {{-- End of filter --}}
                    {{-- Carte stats --}}
                    <div class="row mb-4">
                        <div class="col-12 col-md-6 col-xl mb-3 mb-xl-0">
                            <div class="card border-primary shadow-sm h-100">
                                <div class="card-body d-flex align-items-center h-100">
                                    <div class="me-3 d-flex align-items-center justify-content-center"
                                        style="min-width:48px;">
                                        <i class="ti ti-clipboard-list fs-2 text-primary"></i>
                                    </div>
                                    <div>
                                        <h3 class="fw-bold mb-1" id="card-assigned">{{ $statsMonths->sum('assigned') }}</h3>
                                        <p class="mb-0 text-muted">{{ __('inspection.stats_demo.card_assigned') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl mb-3 mb-xl-0">
                            <div class="card border-success shadow-sm h-100">
                                <div class="card-body d-flex align-items-center h-100">
                                    <div class="me-3 d-flex align-items-center justify-content-center"
                                        style="min-width:48px;">
                                        <i class="ti ti-checklist fs-2 text-success"></i>
                                    </div>
                                    <div>
                                        <h3 class="fw-bold mb-1" id="card-completed">{{ $statsMonths->sum('completed') }}</h3>
                                        <p class="mb-0 text-muted">{{ __('inspection.stats_demo.card_completed') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl mb-3 mb-xl-0">
                            <div class="card border-danger shadow-sm h-100">
                                <div class="card-body d-flex align-items-center h-100">
                                    <div class="me-3 d-flex align-items-center justify-content-center"
                                        style="min-width:48px;">
                                        <i class="ti ti-clipboard-x fs-2 text-danger"></i>
                                    </div>
                                    <div>
                                        <h3 class="fw-bold mb-1" id="card-missed">{{ $statsMonths->sum('missed') }}</h3>
                                        <p class="mb-0 text-muted">{{ __('inspection.stats_demo.card_closed') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl mb-3 mb-xl-0">
                            <div class="card border-warning shadow-sm h-100">
                                <div class="card-body d-flex align-items-center h-100">
                                    <div class="me-3 d-flex align-items-center justify-content-center"
                                        style="min-width:48px;">
                                        <i class="ti ti-clock fs-2 text-warning"></i>
                                    </div>
                                    <div>
                                        <h3 class="fw-bold mb-1" id="card-pending">{{ $statsMonths->sum('pending') }}</h3>
                                        <p class="mb-0 text-muted">{{ __('inspection.stats_demo.card_pending') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl">
                            <div class="card border-info shadow-sm h-100">
                                <div class="card-body d-flex align-items-center gap-3">
                                    <div id="performance-ring" class="stats-demo-ring" style="--value: 0">
                                        <span id="performance-value">0%</span>
                                    </div>
                                    <div>
                                        <p class="mb-1 text-muted">{{ __('inspection.stats_demo.performance_rate') }}</p>
                                        <h5 class="fw-bold mb-1" id="performance-label">
                                            {{ __('inspection.stats_demo.below_target') }}</h5>
                                        <small class="text-muted">{{ __('inspection.stats_demo.target') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- End of carte stats --}}
                    {{-- @include('inspection.user-inspections.partials.stats-demo') --}}

                    {{-- Onglets title --}}
                    <ul class="nav nav-tabs mb-0" id="stats-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="demo-tab-overview-btn" data-bs-toggle="tab"
                                data-bs-target="#demo-pane-overview" type="button" role="tab">
                                <iconify-icon icon="tabler:layout-dashboard"></iconify-icon>
                                <span class="ms-1">{{ __('inspection.stats_demo.tab_overview') }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-completed-btn" data-bs-toggle="tab"
                                data-bs-target="#tab-completed" type="button" role="tab">
                                <i class="ti ti-clipboard-check me-1"></i>
                                {{ __('inspection.completed_inspections') }}
                                <span class="badge bg-primary ms-1"
                                    id="count-completed">{{ $userInspections->whereIn('status', ['Completed', 'Closed'])->count() }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-nc-btn" data-bs-toggle="tab" data-bs-target="#tab-nc"
                                type="button" role="tab">
                                <i class="ti ti-alert-triangle me-1"></i>
                                {{ __('inspection.non_conformities') }}
                                <span class="badge bg-danger ms-1" id="count-nc">{{ $allFilterNcs->count() }}</span>
                            </button>
                        </li>
                    </ul>
                    {{-- End of onglets title --}}

                    {{-- Onglets content --}}
                    <div class="tab-content border border-top-0 rounded-bottom p-3" id="stats-tabs-content">
                        {{-- Onglet 0 : vue d'ensemble --}}
                        <div class="tab-pane fade show active" id="demo-pane-overview" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-12 col-xl-6">
                                    <div class="card h-100 mb-0">
                                        <div class="card-body">
                                            <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-3">
                                                <div>
                                                    <h5 class="mb-1">
                                                        {{ __('inspection.stats_demo.chart_inspections_title') }}</h5>
                                                    <p class="text-muted mb-0">
                                                        {{ __('inspection.stats_demo.chart_inspections_text') }}
                                                    </p>
                                                </div>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-secondary align-self-start"
                                                    data-demo-zoom="inspections"
                                                    aria-label="{{ __('inspection.stats_demo.zoom') }}">
                                                    <iconify-icon icon="tabler:arrows-maximize"></iconify-icon>
                                                    <span
                                                        class="d-none d-md-inline ms-1">{{ __('inspection.stats_demo.zoom') }}</span>
                                                </button>
                                            </div>
                                            <div id="inspections-summary" class="d-flex flex-wrap gap-3 mb-2 small"></div>
                                            <div id="chart-inspections"></div>
                                            <div
                                                class="d-flex flex-column flex-md-row justify-content-between gap-2 mt-2 small">
                                                <span class="text-muted">{{ __('inspection.stats_demo.chart_note') }}</span>
                                                <strong id="demo-best-month"></strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-xl-6">
                                    <div class="card h-100 mb-0">
                                        <div class="card-body">
                                            <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-3">
                                                <div>
                                                    <h5 class="mb-1">{{ __('inspection.stats_demo.chart_nc_title') }}</h5>
                                                    <p class="text-muted mb-0">
                                                        {{ __('inspection.stats_demo.chart_nc_text') }}</p>
                                                </div>
                                                <div class="d-flex align-items-start gap-2">
                                                    <div id="demo-nc-score" class="text-end small"></div>
                                                    <button type="button" class="btn btn-sm btn-outline-secondary"
                                                        data-demo-zoom="nc"
                                                        aria-label="{{ __('inspection.stats_demo.zoom') }}">
                                                        <iconify-icon icon="tabler:arrows-maximize"></iconify-icon>
                                                        <span
                                                            class="d-none d-md-inline ms-1">{{ __('inspection.stats_demo.zoom') }}</span>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column flex-sm-row align-items-center gap-3">
                                                <div class="text-center">
                                                    <div id="demo-nc-ring" class="stats-demo-ring stats-demo-ring-nc"
                                                        style="--value: 0">
                                                        <span id="demo-nc-ring-value">0</span>
                                                    </div>
                                                    <div id="demo-nc-ring-caption" class="small text-muted mt-1"></div>
                                                </div>
                                                <div class="flex-grow-1 w-100">
                                                    <div id="demo-nc-legend" class="small mb-2"></div>
                                                    <div id="demo-chart-nc"></div>
                                                    {{-- <p class="mb-0 mt-2 small text-muted">
                                                        {{ __('inspection.stats_demo.avg_delay') }}
                                                    </p>
                                                    <strong>{{ __('inspection.stats_demo.avg_delay_value') }}</strong> --}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-xl-7">
                                    <div class="card h-100 mb-0">
                                        <div class="card-body">
                                            <div
                                                class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
                                                <div>
                                                    <h5 class="mb-1">{{ __('inspection.stats_demo.ranking_title') }}</h5>
                                                    <p class="text-muted mb-0">
                                                        {{ __('inspection.stats_demo.ranking_text') }}</p>
                                                </div>
                                            </div>
                                            <div class="{{ $setting->table_div_class }}">
                                                <table class="{{ $setting->table_class }}">
                                                    <thead class="{{ $setting->table_thead_class }}">
                                                        <tr>
                                                            <th>{{ __('inspection.stats_demo.rank') }}</th>
                                                            <th>{{ __('inspection.stats_demo.supervisor') }}</th>
                                                            <th>{{ __('inspection.stats_demo.assigned') }}</th>
                                                            <th>{{ __('inspection.stats_demo.pending') }}</th>
                                                            <th>{{ __('inspection.stats_demo.completed') }}</th>
                                                            <th>{{ __('inspection.stats_demo.missed_closed') }}</th>
                                                            <th>{{ __('inspection.stats_demo.performance_rate') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="ranking-body"></tbody>
                                                </table>
                                            </div>
                                            <p class="small text-muted mb-0 mt-2">
                                                {{ __('inspection.stats_demo.performance_formula') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-xl-5">
                                    <div class="card h-100 mb-0">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                                <div>
                                                    <h5 class="mb-1">{{ __('inspection.stats_demo.alerts_title') }}</h5>
                                                    <p class="text-muted mb-0">{{ __('inspection.stats_demo.alerts_text') }}
                                                    </p>
                                                </div>
                                                {{-- <span class="badge bg-danger">{{
                                                    __('inspection.stats_demo.alerts_count', ['count' => 3]) }}</span> --}}
                                            </div>
                                            <div class="list-group list-group-flush">
                                                <div class="list-group-item d-flex align-items-center gap-3 px-0">
                                                    <span
                                                        class="badge bg-danger rounded-pill">{{ $alertUnresolvedInspections }}</span>
                                                    <span class="flex-grow-1 text-start">
                                                        <span
                                                            class="d-block fw-semibold">{{ __('inspection.stats_demo.alert_overdue_title') }}</span>
                                                        <span
                                                            class="d-block small text-muted">{{ __('inspection.stats_demo.alert_overdue_text') }}</span>
                                                    </span>
                                                </div>
                                                <div class="list-group-item d-flex align-items-center gap-3 px-0">
                                                    <span
                                                        class="badge bg-warning text-dark rounded-pill">{{ $alertDueInspections }}</span>
                                                    <span class="flex-grow-1 text-start">
                                                        <span
                                                            class="d-block fw-semibold">{{ __('inspection.stats_demo.alert_due_title') }}</span>
                                                        <span
                                                            class="d-block small text-muted">{{ __('inspection.stats_demo.alert_due_text') }}</span>
                                                    </span>
                                                </div>
                                                {{-- <button type="button"
                                                    class="list-group-item list-group-item-action d-flex align-items-center gap-3 px-0"
                                                    data-bs-toggle="tab" data-bs-target="#demo-pane-nc">
                                                    <span class="badge bg-primary rounded-pill">2</span>
                                                    <span class="flex-grow-1 text-start">
                                                        <span class="d-block fw-semibold">{{
                                                            __('inspection.stats_demo.alert_owner_title') }}</span>
                                                        <span class="d-block small text-muted">{{
                                                            __('inspection.stats_demo.alert_owner_text') }}</span>
                                                    </span>
                                                    <iconify-icon icon="tabler:arrow-right"></iconify-icon>
                                                </button> --}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Onglet 1 : Inspections complétées --}}
                        <div class="tab-pane fade" id="tab-completed" role="tabpanel">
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
                                    <button class="btn btn-secondary"
                                        id="completed-filter-reset">{{ __('app.reset') }}</button>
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
                                                <td>{{ $inspection->user ? $inspection->user->fname . ' ' . $inspection->user->lname : '-' }}
                                                </td>
                                                <td>{{ $inspection->employee_name ?? '-' }}</td>
                                                <td>{{ $inspection->inspection_date?->format('Y-m-d') ?? $inspection->updated_at?->format('Y-m-d') ?? '-' }}
                                                </td>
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
                                    <button class="btn btn-secondary"
                                        id="nc-filter-reset">{{ __('app.reset') ?? 'Reset' }}</button>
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
                                        @foreach($userInspections->filter(fn($ui) => $ui->nonConformities->whereNotNull('level_name')->isNotEmpty())->sortByDesc('updated_at') as $userInspection)
                                            @php
                                                $unresolvedNcs = $userInspection->nonConformities->whereNotNull('level_name')->sortByDesc('updated_at');
                                                $inspectionRowCount = $unresolvedNcs->count();
                                                $inspectionFirstRow = true;
                                                $ncsByLevel = $unresolvedNcs->groupBy('level_name');
                                            @endphp
                                            @foreach($ncsByLevel->sortKeys() as $levelName => $levelNcs)
                                                @php
                                                    $levelRowCount = $levelNcs->count();
                                                    $levelFirstRow = true;
                                                    $ncsByLocation = $levelNcs->groupBy('location_name');
                                                @endphp
                                                @foreach($ncsByLocation->sortKeys() as $locationName => $locationNcs)
                                                    @php
                                                        $locationRowCount = $locationNcs->count();
                                                        $locationFirstRow = true;
                                                        $ncsByComponent = $locationNcs->groupBy('component_name');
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
                                                                    <td rowspan="{{ $levelRowCount }}" style="vertical-align: middle;">
                                                                        {{ $levelName ?: '-' }}</td>
                                                                    @php $levelFirstRow = false; @endphp
                                                                @endif
                                                                @if($locationFirstRow)
                                                                    <td rowspan="{{ $locationRowCount }}" style="vertical-align: middle;">
                                                                        {{ $locationName ?: '-' }}</td>
                                                                    @php $locationFirstRow = false; @endphp
                                                                @endif
                                                                @if($componentFirstRow)
                                                                    <td rowspan="{{ $componentRowCount }}" style="vertical-align: middle;">
                                                                        {{ $componentName ?: '-' }}</td>
                                                                    @php $componentFirstRow = false; @endphp
                                                                @endif
                                                                <td>{{ $nc->detail_name ?? '-' }}</td>
                                                                <td>{{ $nc->observation_date?->format('Y-m-d') ?? '-' }}</td>
                                                                <td>{{ $nc->deadline_date?->format('Y-m-d') ?? '-' }}</td>
                                                                <td>{{ $nc->resolution_date?->format('Y-m-d') ?? '-' }}</td>
                                                                <td>{{ $nc->responsible ? $nc->responsible->fname . ' ' . $nc->responsible->lname : '-' }}
                                                                </td>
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
                                        @endforeach
                                    </tbody>
                                </table>
                                <div id="table-nc-pagination" class="mt-2"></div>
                            </div>
                        </div>{{-- fin tab-pane NC --}}

                    </div>
                    {{-- End of onglets content --}}
                </div>
            </div>
        </section>
    </div>

    {{-- Modal zoom --}}
    <div class="modal fade" id="stats-demo-zoom" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <div class="text-uppercase text-muted small">{{ __('inspection.stats_demo.zoom_view') }}</div>
                        <h5 class="modal-title" id="demo-zoom-title"></h5>
                        <p class="mb-0 text-muted" id="demo-zoom-text"></p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="{{ __('app.close') }}"></button>
                </div>
                <div class="modal-body">
                    <div id="demo-zoom-summary" class="d-flex flex-wrap gap-3 mb-3"></div>
                    <div id="demo-zoom-chart"></div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('styles')
    <style>
        .stats-demo-ring {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            flex: none;
            background: conic-gradient(#fd7e14 calc(var(--value) * 1%), #e9ecef 0);
        }

        .stats-demo-ring span {
            width: 66px;
            height: 66px;
            border-radius: 50%;
            background: var(--bs-card-bg, #fff);
            display: grid;
            place-items: center;
            font-weight: 700;
        }

        .stats-demo-ring-nc {
            background: conic-gradient(#198754 calc(var(--value) * 1%), #e9ecef 0);
        }

        .stats-demo-ring-nc span {
            font-size: 0.95rem;
        }

        #ranking-body tr[data-href] {
            cursor: pointer;
        }

        #ranking-body tr[data-href]:hover {
            background: var(--bs-tertiary-bg, #f8f9fa);
        }

        [data-bs-theme="dark"] .apexcharts-tooltip.apexcharts-theme-light,
        [data-bs-theme="dark"] .apexcharts-tooltip.apexcharts-theme-dark {
            background: rgba(17, 28, 45, .96);
            color: #f1f5f9;
            border-color: rgba(255, 255, 255, .12);
        }

        [data-bs-theme="dark"] .apexcharts-tooltip.apexcharts-theme-light .apexcharts-tooltip-title,
        [data-bs-theme="dark"] .apexcharts-tooltip.apexcharts-theme-dark .apexcharts-tooltip-title {
            background: rgba(17, 28, 45, .7);
            color: #f1f5f9;
            border-bottom-color: rgba(255, 255, 255, .12);
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow b {
            margin-left: -4px;
            margin-top: -2px;
            position: absolute;
            top: 110%;
        }

        .select2-container--default .select2-selection--single .select2-selection__clear {
            margin-right: 15px;
            color: gray;
        }
    </style>
@endpush

@push('scripts')
    <script>
        class TablePaginator {
            constructor(tableId, badgeId, paginationId, pageSize) {
                this.tableId = tableId;
                this.badgeId = badgeId;
                this.paginationId = paginationId;
                this.pageSize = pageSize || 10;
                this.currentPage = 1;
                this.filterFn = null;
            }

            _rows() {
                const t = document.getElementById(this.tableId);
                return t ? Array.from(t.querySelectorAll('tbody tr')) : [];
            }

            setFilter(fn) {
                this.filterFn = fn;
                this.currentPage = 1;
                this.render();
            }

            render() {
                const allRows = this._rows();
                const filtered = this.filterFn ? allRows.filter(r => this.filterFn(r)) : allRows;
                const total = filtered.length;
                const totalPages = Math.max(1, Math.ceil(total / this.pageSize));
                if (this.currentPage > totalPages) this.currentPage = totalPages;

                const start = (this.currentPage - 1) * this.pageSize;
                const end = start + this.pageSize;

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

                items += `<li class="page-item ${cp === 1 ? 'disabled' : ''}"><button class="page-link" data-p="${cp - 1}">&lsaquo;</button></li>`;

                for (let i = 1; i <= totalPages; i++) {
                    const near = Math.abs(i - cp) <= 1;
                    const edge = i === 1 || i === totalPages;
                    if (!near && !edge) {
                        if (i === cp - 2 || i === cp + 2) items += `<li class="page-item disabled"><span class="page-link">…</span></li>`;
                        continue;
                    }
                    items += `<li class="page-item ${i === cp ? 'active' : ''}"><button class="page-link" data-p="${i}">${i}</button></li>`;
                }

                items += `<li class="page-item ${cp === totalPages ? 'disabled' : ''}"><button class="page-link" data-p="${cp + 1}">&rsaquo;</button></li>`;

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
        const ncPaginator = new TablePaginator('table-nc', 'count-nc', 'table-nc-pagination', 10);

        // --- Tableau 1 : Inspections complétées ---
        function applyFilters() {
            const inspectionFilter = document.getElementById('filter-inspection-name').value;
            const userFilter = document.getElementById('filter-user-name').value;
            completedPaginator.setFilter(row =>
                (!inspectionFilter || (row.dataset.inspection ?? '') === inspectionFilter) &&
                (!userFilter || (row.dataset.user ?? '') === userFilter)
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
            const report = document.getElementById('nc-filter-report')?.value ?? '';
            const level = document.getElementById('nc-filter-level')?.value ?? '';
            const location = document.getElementById('nc-filter-location')?.value ?? '';
            const component = document.getElementById('nc-filter-component')?.value ?? '';
            const detail = document.getElementById('nc-filter-detail')?.value ?? '';
            const status = document.getElementById('nc-filter-status')?.value ?? '';

            ncPaginator.setFilter(row =>
                (!report || (row.dataset.ncReport ?? '') === report) &&
                (!level || (row.dataset.ncLevel ?? '') === level) &&
                (!location || (row.dataset.ncLocation ?? '') === location) &&
                (!component || (row.dataset.ncComponent ?? '') === component) &&
                (!detail || (row.dataset.ncDetail ?? '') === detail) &&
                (!status || (row.dataset.ncStatus ?? '') === status)
            );
        }

        ['nc-filter-report', 'nc-filter-level', 'nc-filter-location', 'nc-filter-component', 'nc-filter-detail', 'nc-filter-status'].forEach(id => {
            document.getElementById(id)?.addEventListener('change', applyNcFilters);
        });

        document.getElementById('nc-filter-reset')?.addEventListener('click', () => {
            ['nc-filter-report', 'nc-filter-level', 'nc-filter-location', 'nc-filter-component', 'nc-filter-detail', 'nc-filter-status'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.value = '';
            });
            ncPaginator.setFilter(null);
        });

        // Rendu initial
        completedPaginator.render();
        ncPaginator.render();

        // new stats page
        const charts = { inspections: null, nc: null, zoom: null };
        const state = {
            period: '12',
            supervisor: '',
            report: '',
            level: '',
            place: '',
            component: '',
            point: '',
            search: '',
            start: '',
            end: '',
            pageInspections: 1,
            pageNc: 1,
            zoom: 'inspections',
        };
        const i18n = @json(__('inspection.stats_demo'));
        const chartLocale = @json(app()->getLocale());

        const supervisors = @json($statsSupervisors);
        let rankingBase = supervisors;
        let months = @json($statsMonths);
        const demoNcs = @json($statsDemoNcs);
        const structure = @json($statsStructure);
        const supervisorInspectionUrl = @json(route('user-inspections.for-user', ['locale' => app()->getLocale(), 'inspectionUser' => '__USER__']));
        const palette = {
            assigned: '#539BFF',
            completed: '#13DEB9',
            missed: '#FA896B',
            pending: '#FFAE1F',
            found: '#FD7E14',
            resolved: '#198754',
        };

        const inspections = @json($statsDemoInspections);

        document.querySelectorAll('[data-demo-zoom]').forEach(function (button) {
            button.addEventListener('click', function () {
                state.zoom = button.getAttribute('data-demo-zoom');
                bootstrap.Modal.getOrCreateInstance(document.getElementById('stats-demo-zoom')).show();
            });
        });

        function monthLabel(row) {
            return row.label || row.key;
        }

        function sliceMonths(period) {
            if (period === 'current') {
                return months.slice(-1);
            }
            if (period === 'last') {
                return months.slice(-2, -1);
            }
            return months.slice(-Number(period));
        }

        function scaledMonths() {
            return months;
        }

        function text(key, vars) {
            let value = i18n[key];
            if (typeof value !== 'string') {
                return key;
            }
            if (vars) {
                Object.keys(vars).forEach(function (name) {
                    value = value.replaceAll(':' + name, String(vars[name]));
                });
            }
            return value;
        }

        function sum(rows, key) {
            return rows.reduce(function (total, row) {
                return total + row[key];
            }, 0);
        }

        function dot(color) {
            return '<span class="d-inline-block rounded-circle me-1" style="width:8px;height:8px;background:' + color + '"></span>';
        }

        function esc(value) {
            return String(value)
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;');
        }

        function upsertChart(key, element, options) {
            if (!window.ApexCharts || !element) {
                return;
            }
            if (charts[key]) {
                charts[key].updateOptions({
                    xaxis: options.xaxis,
                    dataLabels: options.dataLabels,
                }, false, true);
                charts[key].updateSeries(options.series, true);
                return;
            }
            charts[key] = new ApexCharts(element, options);
            charts[key].render();
        }

        function inspectionSeries(rows) {
            return [
                { name: text('assigned'), color: palette.assigned, data: rows.map(function (row) { return row.assigned; }) },
                { name: text('completed'), color: palette.completed, data: rows.map(function (row) { return row.completed; }) },
                { name: text('missed'), color: palette.missed, data: rows.map(function (row) { return row.missed; }) },
                { name: text('pending'), color: palette.pending, data: rows.map(function (row) { return row.pending; }) },
            ];
        }

        function ncSeries(rows) {
            return [
                { name: text('detected'), color: palette.found, data: rows.map(function (row) { return row.found; }) },
                { name: text('resolved'), color: palette.resolved, data: rows.map(function (row) { return row.resolved; }) },
            ];
        }

        function isDarkTheme() {
            return document.documentElement.getAttribute('data-bs-theme') === 'dark';
        }

        function barOptions(rows, series, height, showLabels) {
            const mode = isDarkTheme() ? 'dark' : 'light';
            return {
                chart: {
                    type: 'bar',
                    height: height,
                    toolbar: { show: false },
                    fontFamily: 'inherit',
                    background: 'transparent',
                    foreColor: mode === 'dark' ? '#e9ecef' : '#373d3f',
                },
                theme: { mode: mode },
                series: series,
                colors: series.map(function (item) { return item.color; }),
                xaxis: { categories: rows.map(monthLabel) },
                plotOptions: { bar: { columnWidth: '62%', borderRadius: 2 } },
                dataLabels: { enabled: showLabels },
                legend: { show: false },
                grid: { strokeDashArray: 4 },
                tooltip: { shared: true, intersect: false, theme: mode },
            };
        }

        function summaryChips(items) {
            return items.map(function (item) {
                return '<span>' + dot(item.color) + esc(item.label) + ' <b>' + item.value + '</b></span>';
            }).join('');
        }

        function toIso(date) {
            return date.getFullYear() + '-' + String(date.getMonth() + 1).padStart(2, '0') + '-' + String(date.getDate()).padStart(2, '0');
        }

        function periodBounds(period) {
            const today = new Date();
            let start;
            let end;
            if (period === 'current') {
                start = new Date(today.getFullYear(), today.getMonth(), 1);
                end = new Date(today.getFullYear(), today.getMonth() + 1, 0);
            } else if (period === 'last') {
                start = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                end = new Date(today.getFullYear(), today.getMonth(), 0);
            } else {
                const count = Number(period);
                start = new Date(today.getFullYear(), today.getMonth() - count + 1, 1);
                end = today;
            }
            return { start: toIso(start), end: toIso(end), startDate: start, endDate: end };
        }

        function filteredInspections() {
            return inspections.filter(matchesDemoFilters);
        }

        function filteredNonConformities() {
            return [];
        }

        function render() {
            const series = scaledMonths();
            const assigned = sum(series, 'assigned');
            const completed = sum(series, 'completed');
            const missed = sum(series, 'missed');
            const pending = sum(series, 'pending');
            const found = sum(series, 'found');
            const resolved = sum(series, 'resolved');
            const closed = completed + missed;
            const performance = closed ? Math.round(completed / closed * 100) : 0;
            const resolution = found ? Math.round(resolved / found * 100) : 100;

            document.getElementById('card-assigned').textContent = String(assigned);
            document.getElementById('card-completed').textContent = String(completed);
            document.getElementById('card-missed').textContent = String(missed);
            document.getElementById('card-pending').textContent = String(pending);

            const ring = document.getElementById('performance-ring');
            ring.style.setProperty('--value', String(performance));
            document.getElementById('performance-value').textContent = performance + '%';
            const label = document.getElementById('performance-label');
            label.textContent = text(performance >= 70 ? 'on_target' : 'below_target');
            label.className = 'fw-bold mb-1 ' + (performance >= 70 ? 'text-success' : 'text-danger');

            document.getElementById('inspections-summary').innerHTML = summaryChips([
                { color: palette.assigned, label: text('assigned'), value: assigned },
                { color: palette.completed, label: text('completed'), value: completed },
                { color: palette.missed, label: text('missed'), value: missed },
                { color: palette.pending, label: text('pending'), value: pending },
            ]);

            let best = series[0];
            let bestRate = -1;
            series.forEach(function (row) {
                const base = row.completed + row.missed;
                const rate = base ? row.completed / base : 0;
                if (rate > bestRate) {
                    bestRate = rate;
                    best = row;
                }
            });
            document.getElementById('demo-best-month').textContent = text('best_month', {
                month: monthLabel(best),
                rate: Math.round(bestRate * 100),
            });

            // analysing here
            upsertChart('inspections', document.getElementById('chart-inspections'), barOptions(series, inspectionSeries(series), 260, false));
            upsertChart('nc', document.getElementById('demo-chart-nc'), barOptions(series, ncSeries(series), 220, false));

            document.getElementById('demo-nc-score').innerHTML = '<span class="badge bg-secondary me-1">' + esc(text('nc_total', { count: found })) + '</span>'
                + '<span class="badge bg-success">' + esc(text('nc_resolved_rate', { rate: resolution })) + '</span>';
            const ncRing = document.getElementById('demo-nc-ring');
            ncRing.style.setProperty('--value', String(resolution));
            document.getElementById('demo-nc-ring-value').textContent = String(resolved);
            document.getElementById('demo-nc-ring-caption').textContent = text('of_total', { count: found });
            document.getElementById('demo-nc-legend').innerHTML = '<div>' + dot(palette.resolved) + esc(text('resolved')) + ' <b>' + resolved + '</b></div>'
                + '<div>' + dot(palette.found) + esc(text('detected')) + ' <b>' + found + '</b></div>';

            const ranking = rankingBase
                .filter(function (row) {
                    return !state.supervisor || row.name === state.supervisor;
                })
                .map(function (row) {
                    const closed = row.completed + row.missed;
                    return {
                        name: row.name,
                        userHash: row.userHash || '',
                        assigned: row.assigned,
                        completed: row.completed,
                        missed: row.missed,
                        pending: row.pending,
                        rate: closed ? Math.round(row.completed / closed * 100) : 0,
                    };
                })
                .sort(function (left, right) {
                    return right.rate - left.rate;
                });

            const rankingBody = document.getElementById('ranking-body');
            if (ranking.length === 0 || ranking.every(function (row) { return row.assigned === 0; })) {
                rankingBody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">' + esc(text('ranking_empty')) + '</td></tr>';
            } else {
                rankingBody.innerHTML = ranking.map(function (row, index) {
                    const rateClass = row.rate < 50 ? 'text-danger fw-semibold' : 'fw-semibold';
                    const href = row.userHash ? supervisorInspectionUrl.replace('__USER__', encodeURIComponent(row.userHash)) : '';
                    const openLabel = text('ranking_open', { name: row.name });
                    const rowAttrs = href
                        ? ' data-href="' + esc(href) + '" tabindex="0" role="link" title="' + esc(openLabel) + '"'
                        : '';
                    return '<tr' + rowAttrs + '><td>' + (index + 1) + '</td><td>' + esc(row.name) + '</td><td>' + row.assigned + '</td><td>' + row.pending + '</td><td>' + row.completed + '</td><td>' + row.missed + '</td><td class="' + rateClass + '">' + row.rate + '%</td></tr>';
                }).join('');
            }

            const inspectionRows = filteredInspections();
            const ncRows = filteredNonConformities();
            const inspectionCount = document.getElementById('demo-count-inspections');
            const ncCount = document.getElementById('demo-count-nc');
            if (inspectionCount) {
                inspectionCount.textContent = String(inspectionRows.length);
            }
            if (ncCount) {
                ncCount.textContent = String(ncRows.length);
            }

            if (typeof renderTable === 'function' && document.getElementById('demo-inspections-body')) {
                state.pageInspections = renderTable(inspectionRows, state.pageInspections, 'demo-inspections-body', 'demo-inspections-range', 'demo-inspections-pager', [
                    function (row) { return esc(row.report); },
                    function (row) { return esc(row.supervisor); },
                    function (row) { return esc(formatDate(row.date)); },
                    function (row) { return statusBadge(row.status); },
                ], function (page) {
                    state.pageInspections = page;
                    render();
                });
            }

            if (typeof renderTable === 'function' && document.getElementById('demo-nc-body')) {
                state.pageNc = renderTable(ncRows, state.pageNc, 'demo-nc-body', 'demo-nc-range', 'demo-nc-pager', [
                    function (row) { return esc(row.report); },
                    function (row) { return esc(row.component); },
                    function (row) { return esc(formatDate(row.due)); },
                    function (row) { return statusBadge(row.status); },
                ], function (page) {
                    state.pageNc = page;
                    render();
                });
            }
        }

        function renderZoom() {
                const series = scaledMonths();
                const isInspections = state.zoom === 'inspections';
                document.getElementById('demo-zoom-title').textContent = text(isInspections ? 'chart_inspections_title' : 'chart_nc_title');
                document.getElementById('demo-zoom-text').textContent = text(isInspections ? 'zoom_inspections_text' : 'zoom_nc_text');
                if (isInspections) {
                    document.getElementById('demo-zoom-summary').innerHTML = summaryChips([
                        { color: palette.assigned, label: text('assigned'), value: sum(series, 'assigned') },
                        { color: palette.completed, label: text('completed'), value: sum(series, 'completed') },
                        { color: palette.missed, label: text('missed'), value: sum(series, 'missed') },
                        { color: palette.pending, label: text('pending'), value: sum(series, 'pending') },
                    ]);
                } else {
                    const found = sum(series, 'found');
                    const resolved = sum(series, 'resolved');
                    const rate = found ? Math.round(resolved / found * 100) : 100;
                    document.getElementById('demo-zoom-summary').innerHTML = summaryChips([
                        { color: palette.found, label: text('detected'), value: found },
                        { color: palette.resolved, label: text('resolved'), value: resolved },
                        { color: palette.missed, label: text('unresolved'), value: found - resolved },
                        { color: palette.resolved, label: text('resolution_rate'), value: rate + '%' },
                    ]);
                }
                if (charts.zoom) {
                    charts.zoom.destroy();
                    charts.zoom = null;
                }
                upsertChart('zoom', document.getElementById('demo-zoom-chart'), barOptions(
                    series,
                    isInspections ? inspectionSeries(series) : ncSeries(series),
                    420,
                    true
                ));
            }

            const zoomModal = document.getElementById('stats-demo-zoom');
            zoomModal.addEventListener('shown.bs.modal', renderZoom);
            zoomModal.addEventListener('hidden.bs.modal', function () {
                if (charts.zoom) {
                    charts.zoom.destroy();
                    charts.zoom = null;
                }
            });

        function matchesDemoFilters(row) {
            if (!row.date || row.date < state.start || row.date > state.end) {
                return false;
            }
            if (state.supervisor && row.supervisor !== state.supervisor) {
                return false;
            }
            if (state.report && row.report !== state.report) {
                return false;
            }
            return matchesStructure(row);
        }

        function rowPoints(row) {
            if (row.inspectionId && structure[String(row.inspectionId)]) {
                return structure[String(row.inspectionId)];
            }
            return [{
                level: row.level || '',
                place: row.place || '',
                component: row.component || '',
                point: row.point || '',
            }];
        }

        function matchesStructure(row) {
            if (!state.level && !state.place && !state.component && !state.point) {
                return true;
            }
            return rowPoints(row).some(function (point) {
                return (!state.level || point.level === state.level)
                    && (!state.place || point.place === state.place)
                    && (!state.component || point.component === state.component)
                    && (!state.point || point.point === state.point);
            });
        }

        function uniqueLabels(rows, key) {
            return Array.from(new Set(rows.map(function (row) {
                return row[key];
            }).filter(Boolean))).sort(function (a, b) {
                return a.localeCompare(b, chartLocale);
            });
        }

        function buildMonths(rows, ncs) {
            const start = new Date(state.start + 'T12:00:00');
            const end = new Date(state.end + 'T12:00:00');
            const buckets = [];
            const cursor = new Date(start.getFullYear(), start.getMonth(), 1);
            const last = new Date(end.getFullYear(), end.getMonth(), 1);
            while (cursor <= last) {
                const key = cursor.getFullYear() + '-' + String(cursor.getMonth() + 1).padStart(2, '0');
                const label = cursor.toLocaleDateString(chartLocale, { month: 'short', year: 'numeric' });
                buckets.push({
                    key: key,
                    label: label,
                    assigned: 0,
                    completed: 0,
                    missed: 0,
                    pending: 0,
                    found: 0,
                    resolved: 0,
                });
                cursor.setMonth(cursor.getMonth() + 1);
            }
            const index = {};
            buckets.forEach(function (bucket) {
                index[bucket.key] = bucket;
            });
            rows.forEach(function (row) {
                const bucket = index[row.date.slice(0, 7)];
                if (!bucket) {
                    return;
                }
                bucket.assigned += 1;
                if (row.status === 'completed') {
                    bucket.completed += 1;
                } else if (row.status === 'missed') {
                    bucket.missed += 1;
                } else {
                    bucket.pending += 1;
                }
            });
            ncs.forEach(function (nc) {
                const bucket = index[nc.date.slice(0, 7)];
                if (!bucket) {
                    return;
                }
                bucket.found += 1;
                if (nc.resolved) {
                    bucket.resolved += 1;
                }
            });
            return buckets;
        }

        function buildRanking(rows) {
            const map = {};
            rows.forEach(function (row) {
                const name = row.supervisor || '—';
                const key = row.userHash || name;
                if (!map[key]) {
                    map[key] = { name: name, userHash: row.userHash || '', assigned: 0, completed: 0, missed: 0, pending: 0 };
                }
                map[key].assigned += 1;
                if (row.status === 'completed') {
                    map[key].completed += 1;
                } else if (row.status === 'missed') {
                    map[key].missed += 1;
                } else {
                    map[key].pending += 1;
                }
            });
            return Object.values(map);
        }

        function applyFilters() {
            const rows = inspections.filter(matchesDemoFilters);
            const ncs = demoNcs.filter(matchesDemoFilters);
            months = buildMonths(rows, ncs);
            rankingBase = buildRanking(rows);
            render();
        }

        function fillSearchSelect(id, placeholder, values) {
            const select = document.getElementById(id);
            select.innerHTML = '';
            const blank = document.createElement('option');
            blank.value = '';
            select.appendChild(blank);
            values.forEach(function (value) {
                const option = document.createElement('option');
                option.value = value;
                option.textContent = value;
                select.appendChild(option);
            });
            $(select).select2({
                width: '100%',
                allowClear: true,
                placeholder: placeholder,
            });
        }

        function defaultRange() {
            const end = new Date();
            const start = new Date(end.getFullYear(), end.getMonth() - 11, 1);
            return { start: toIso(start), end: toIso(end) };
        }

        const initialRange = defaultRange();
        state.start = initialRange.start;
        state.end = initialRange.end;

        $('#filter-period').daterangepicker({
            startDate: moment(state.start),
            endDate: moment(state.end),
            autoUpdateInput: true,
            locale: {
                format: 'YYYY-MM-DD',
                separator: ' – ',
                applyLabel: @json(__('app.search')),
                cancelLabel: @json(__('app.reset')),
            },
        }).on('apply.daterangepicker', function (event, picker) {
            state.start = picker.startDate.format('YYYY-MM-DD');
            state.end = picker.endDate.format('YYYY-MM-DD');
            applyFilters();
        });

        fillSearchSelect('filter-supervisor', i18n.all_supervisors, uniqueLabels(inspections, 'supervisor'));
        fillSearchSelect('filter-report', i18n.all_reports, uniqueLabels(inspections, 'report'));

        const structuralFilters = [
            { id: 'filter-level', key: 'level', placeholder: i18n.all_levels },
            { id: 'filter-place', key: 'place', placeholder: i18n.all_places },
            { id: 'filter-component', key: 'component', placeholder: i18n.all_components },
            { id: 'filter-point', key: 'point', placeholder: i18n.all_points },
        ];
        let refreshingStructure = false;

        function allStructurePoints() {
            const list = [];
            Object.keys(structure).forEach(function (id) {
                (structure[id] || []).forEach(function (point) {
                    list.push(point);
                });
            });
            return list;
        }

        function structureOptions(field) {
            return Array.from(new Set(allStructurePoints().filter(function (point) {
                if (field !== 'level' && state.level && point.level !== state.level) {
                    return false;
                }
                if (field !== 'level' && field !== 'place' && state.place && point.place !== state.place) {
                    return false;
                }
                if (field === 'point' && state.component && point.component !== state.component) {
                    return false;
                }
                return Boolean(point[field]);
            }).map(function (point) {
                return point[field];
            }))).sort(function (left, right) {
                return left.localeCompare(right, chartLocale);
            });
        }

        function refillStructureSelect(filter) {
            const select = document.getElementById(filter.id);
            const $select = $(select);
            const values = structureOptions(filter.key);
            const keep = values.indexOf(state[filter.key]) >= 0 ? state[filter.key] : '';
            if ($select.hasClass('select2-hidden-accessible')) {
                $select.off('change.statsStructure');
                $select.select2('destroy');
            }
            select.innerHTML = '';
            const blank = document.createElement('option');
            blank.value = '';
            select.appendChild(blank);
            values.forEach(function (value) {
                const option = document.createElement('option');
                option.value = value;
                option.textContent = value;
                select.appendChild(option);
            });
            select.value = keep;
            $select.select2({
                width: '100%',
                allowClear: true,
                placeholder: filter.placeholder,
            });
            $select.on('change.statsStructure', function () {
                if (refreshingStructure) {
                    return;
                }
                state[filter.key] = this.value;
                const order = ['level', 'place', 'component', 'point'];
                const index = order.indexOf(filter.key);
                order.slice(index + 1).forEach(function (key) {
                    state[key] = '';
                });
                refillStructureFilters();
                applyFilters();
            });
            state[filter.key] = keep;
        }

        function refillStructureFilters() {
            refreshingStructure = true;
            structuralFilters.forEach(refillStructureSelect);
            refreshingStructure = false;
        }

        refillStructureFilters();

        $('#filter-supervisor').on('change', function () {
            state.supervisor = this.value;
            applyFilters();
        });
        $('#filter-report').on('change', function () {
            state.report = this.value;
            applyFilters();
        });

        const rankingBodyEl = document.getElementById('ranking-body');
        rankingBodyEl.addEventListener('click', function (event) {
            const row = event.target.closest('tr[data-href]');
            if (row) {
                window.location.assign(row.getAttribute('data-href'));
            }
        });
        rankingBodyEl.addEventListener('keydown', function (event) {
            if (event.key !== 'Enter' && event.key !== ' ') {
                return;
            }
            const row = event.target.closest('tr[data-href]');
            if (!row) {
                return;
            }
            event.preventDefault();
            window.location.assign(row.getAttribute('data-href'));
        });

        document.getElementById('filter-reset').addEventListener('click', function () {
            const range = defaultRange();
            state.start = range.start;
            state.end = range.end;
            state.supervisor = '';
            state.report = '';
            state.level = '';
            state.place = '';
            state.component = '';
            state.point = '';
            const picker = $('#filter-period').data('daterangepicker');
            picker.setStartDate(moment(range.start));
            picker.setEndDate(moment(range.end));
            $('#filter-period').val(picker.startDate.format('YYYY-MM-DD') + ' – ' + picker.endDate.format('YYYY-MM-DD'));
            $('#filter-supervisor').val('').trigger('change.select2');
            $('#filter-report').val('').trigger('change.select2');
            refillStructureFilters();
            applyFilters();
        });

        applyFilters();
    </script>
@endpush