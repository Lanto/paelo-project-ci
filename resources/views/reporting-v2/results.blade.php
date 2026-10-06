@extends('layouts.app-bo')
@section('title', __('app.training_reports') . ' V2 - ' . __('app.results'))
@section('content')
<link rel="stylesheet" href="{{ asset('css/reporting-v2.css') }}">
<div class="main-content container-fluid">
    <div class="rv2-crumb">
        <a href="{{ route('tm-view.index', [$locale]) }}">{{ __('menus.dashboard') }}</a> /
        <a href="{{ route('reporting-v2.choice', [$locale]) }}">{{ __('app.training_reports') }}</a> /
        {{ __('app.results') }}
    </div>

    <div class="rv2-result-head">
        <div>
            <span class="rv2-mode {{ $params['mode'] }}">{{ $params['mode'] === 'instant' ? '▥ ' . strtoupper(__('app.instant_report')) : '◷ ' . strtoupper(__('app.scheduled_report')) }}</span>
            <h1>{{ __('app.training_report') }}</h1>
            <p class="rv2-muted">
                {{ __('app.period') }} : {{ $results['period']['from'] }} → {{ $results['period']['to'] }}
                — {{ $results['total_assigned'] }} {{ __('app.assignments') }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('reporting-v2.builder', [$locale, 'mode' => $params['mode']]) }}" class="btn btn-outline-secondary btn-sm">↶ {{ __('app.edit') }}</a>
            <form action="{{ route('reporting-v2.save', [$locale]) }}" method="POST" class="d-inline" id="rv2-save-form"
                  onsubmit="return rv2PrepareSave();">
                @csrf
                <input type="hidden" name="name" id="rv2-save-name" value="">
                <button type="submit" class="btn btn-outline-secondary btn-sm">
                    ☆ {{ __('app.save_to_favorites') }}
                </button>
            </form>
            <form action="{{ route('reporting-v2.export-csv', [$locale]) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-secondary btn-sm">↓ CSV</button>
            </form>
            <form action="{{ route('reporting-v2.export-excel', [$locale]) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-success btn-sm"><i class="ti ti-file-type-xls"></i> Excel</button>
            </form>
            <form action="{{ route('reporting-v2.export', [$locale]) }}" method="POST" class="d-inline" target="_blank">
                @csrf
                <button type="submit" class="btn btn-primary btn-sm">▣ {{ __('app.export_report') }}</button>
            </form>
        </div>
    </div>

    {{-- Bannière : programmation activée --}}
    @if (!empty($schedule_activated))
    <section class="rv2-program-banner card">
        <div class="rv2-program-icon">◷</div>
        <div class="rv2-program-text">
            <strong>{{ __('app.scheduled_report_activated', ['date' => $schedule_activated['next_run']]) }}</strong>
            <small>
                {{ $schedule_activated['name'] }} —
                {{ __('app.recipient') }} : {{ $schedule_activated['recipient'] }} —
                {{ __('app.frequency') }} : {{ __('app.' . $schedule_activated['frequency']) }}
            </small>
        </div>
    </section>
    @endif

    {{-- KPIs --}}
    <section class="rv2-kpis">
        <div class="rv2-kpi card assigned">
            <small>{{ __('app.users_concerned') }}</small>
            <strong>{{ $results['kpis']['users'] }}</strong>
            <em>{{ __('app.users_with_assignments') }}</em>
        </div>
        <div class="rv2-kpi card assigned">
            <small>{{ __('app.filtered_assignments') }}</small>
            <strong>{{ $results['kpis']['assigned'] }}</strong>
            <em>{{ __('app.total_assignments') }}</em>
        </div>
        <div class="rv2-kpi card completed">
            <small>{{ __('app.completed') }}</small>
            <strong>{{ $results['kpis']['completed'] }}</strong>
            <em>{{ $results['kpis']['completed_pct'] }}% {{ __('app.performance') }}</em>
        </div>
        <div class="rv2-kpi card remaining">
            <small>{{ __('app.not_completed') }}</small>
            <strong>{{ $results['kpis']['not_completed'] }}</strong>
            <em>{{ $results['kpis']['not_completed_pct'] }}%</em>
        </div>
        @if (isset($results['kpis']['hours_scheduled']))
        <div class="rv2-kpi card">
            <small>{{ __('app.scheduled_hours') }}</small>
            <strong>{{ $results['kpis']['hours_scheduled'] }}</strong>
            <em>{{ __('app.total_planned_duration') }}</em>
        </div>
        @endif
        @if (isset($results['kpis']['hours_real']))
        <div class="rv2-kpi card">
            <small>{{ __('app.hours_real') }}</small>
            <strong>{{ $results['kpis']['hours_real'] }}</strong>
            <em>{{ __('app.time_actually_spent') }}</em>
        </div>
        @endif
    </section>

    {{-- Graphiques + Résultats en 2 colonnes --}}
    <section class="rv2-charts">
        {{-- Colonne gauche : Résultats par filtre --}}
        <article class="rv2-chart card" id="rv2-bar-chart">
            <div class="rv2-chart-head">
                <div>
                    <h2>{{ __('app.results_by_applied_filters') }}</h2>
                    <p class="rv2-muted">{{ __('app.performance_comparison_description') }}</p>
                </div>
                <button class="rv2-expand-btn" onclick="rv2ToggleExpand('rv2-bar-chart')">⛶ {{ __('app.expand') }}</button>
            </div>
            <div class="rv2-chart-proof">
                <div class="rv2-proof-stat assigned">
                    <small>{{ __('app.total_assigned') }}</small>
                    <strong>{{ number_format($results['total_assigned']) }}</strong>
                </div>
                <div class="rv2-proof-stat completed">
                    <small>{{ __('app.total_completed') }}</small>
                    <strong>{{ number_format($results['total_completed']) }}</strong>
                </div>
                <div class="rv2-proof-stat remaining">
                    <small>{{ __('app.not_completed') }}</small>
                    <strong>{{ number_format($results['total_assigned'] - $results['total_completed']) }}</strong>
                </div>
                <div class="rv2-proof-stat performance">
                    <small>{{ __('app.global_performance') }}</small>
                    <strong>{{ $results['kpis']['completed_pct'] }}%</strong>
                </div>
            </div>
            <div class="rv2-formula">
                {{ __('app.calculation') }} : {{ number_format($results['total_completed']) }} ÷ {{ number_format($results['total_assigned']) }} × 100 = <strong>{{ $results['kpis']['completed_pct'] }}%</strong>
            </div>
            <div class="rv2-chart-legend">
                <span class="rv2-legend-item"><span class="rv2-legend-dot assigned"></span> {{ __('app.assigned') }}</span>
                <span class="rv2-legend-item"><span class="rv2-legend-dot completed"></span> {{ __('app.completed') }}</span>
                <span class="rv2-legend-item"><span class="rv2-legend-dot remaining"></span> {{ __('app.not_completed') }}</span>
            </div>

            {{-- MODIFICATION 1 : Ajout de data-dimension-index pour le ciblage JS --}}
            @foreach ($results['filter_results'] as $idx => $dimension)
            <details class="rv2-dimension-block" data-dimension-index="{{ $idx }}" {{ $idx === 0 ? 'open' : '' }}>
                <summary class="rv2-dimension-title">
                    {{ $dimension['dimension'] }} <small>({{ $dimension['count'] }} {{ __('app.values') }})</small>
                </summary>
                <div class="rv2-result-cards">
                    @foreach ($dimension['items'] as $item)
                    <div class="rv2-result-card">
                        <div class="rv2-result-card-head">
                            <strong>{{ $item['name'] }}</strong>
                            <span class="rv2-rate-badge">{{ $item['performance'] }}%</span>
                        </div>
                        <div class="rv2-metric-lines">
                            <div class="rv2-metric-line assigned">
                                <label>{{ __('app.assigned') }}</label>
                                <div class="rv2-track"><i style="width:100%"></i></div>
                                <b>{{ $item['assigned'] }}</b>
                            </div>
                            <div class="rv2-metric-line completed">
                                <label>{{ __('app.completed') }}</label>
                                <div class="rv2-track"><i style="width:{{ $item['assigned'] > 0 ? round(($item['completed'] / $item['assigned']) * 100) : 0 }}%"></i></div>
                                <b>{{ $item['completed'] }}</b>
                            </div>
                            <div class="rv2-metric-line remaining">
                                <label>{{ __('app.not_completed') }}</label>
                                <div class="rv2-track"><i style="width:{{ $item['assigned'] > 0 ? round(($item['not_completed'] / $item['assigned']) * 100) : 0 }}%"></i></div>
                                <b>{{ $item['not_completed'] }}</b>
                            </div>
                        </div>
                        @if (isset($item['hours_scheduled']) || isset($item['hours_real']))
                        <div class="rv2-hours-proof">
                            @if (isset($item['hours_scheduled'])) <span class="rv2-hours-badge scheduled">{{ $item['hours_scheduled'] }} {{ __('app.scheduled_hours_short') }}</span> @endif
                            @if (isset($item['hours_real'])) <span class="rv2-hours-badge real">{{ $item['hours_real'] }} {{ __('app.real_hours_short') }}</span> @endif
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </details>
            @endforeach
        </article>

        {{-- Colonne droite : Tous les graphiques --}}
        <article class="rv2-chart card" id="rv2-graphs-panel">
            <div class="rv2-chart-head">
                <div>
                    <h2>{{ __('app.completion_distribution') }}</h2>
                    <p class="rv2-muted">{{ __('app.donut_description') }}</p>
                </div>
                <button class="rv2-expand-btn" onclick="rv2ToggleExpand('rv2-graphs-panel')">⛶ {{ __('app.expand') }}</button>
            </div>
            @php
                $angle = $results['total_assigned'] > 0 ? round(($results['total_completed'] / $results['total_assigned']) * 360) : 0;
                $pct = $results['kpis']['completed_pct'];
            @endphp
            <div class="rv2-donut-wrap">
                <div class="rv2-donut" style="--angle:{{ $angle }}deg">
                    <strong>{{ $pct }}%</strong>
                </div>
                <div class="rv2-donut-details">
                    <div class="rv2-donut-detail assigned">
                        <small>{{ __('app.total_filtered_assignments') }}</small>
                        <strong>{{ number_format($results['total_assigned']) }}</strong>
                    </div>
                    <div class="rv2-donut-detail completed">
                        <small>{{ __('app.completed_assignments') }}</small>
                        <strong>{{ number_format($results['total_completed']) }}</strong>
                    </div>
                    <div class="rv2-donut-detail remaining">
                        <small>{{ __('app.not_completed_assignments') }}</small>
                        <strong>{{ number_format($results['total_assigned'] - $results['total_completed']) }}</strong>
                    </div>
                </div>
            </div>
            <div class="rv2-donut-formula">
                {{ __('app.calculation') }} : {{ number_format($results['total_completed']) }} ÷ {{ number_format($results['total_assigned']) }} × 100 = <strong>{{ $pct }}%</strong>
            </div>

            <hr class="my-3">
            <h3 class="rv2-sub-title">{{ __('app.performance_by_category') }}</h3>
            <div id="rv2-apex-bar"></div>

            <hr class="my-3">
            <h3 class="rv2-sub-title">{{ __('app.assignment_distribution') }}</h3>
            <div id="rv2-apex-donut"></div>

            <hr class="my-3">
            <h3 class="rv2-sub-title">{{ __('app.overview_assigned_vs_completed') }}</h3>
            <div id="rv2-apex-column"></div>

            <hr class="my-3">
            <h3 class="rv2-sub-title">{{ __('app.completion_rate_overview') }}</h3>
            <div id="rv2-apex-radial"></div>

            <hr class="my-3">
            <h3 class="rv2-sub-title">{{ __('app.performance_trend') }}</h3>
            <div id="rv2-apex-area"></div>
        </article>
    </section>

    {{-- Tableau détaillé --}}
    <section class="rv2-table-card card">
        <header class="rv2-table-head">
            <div>
                <h2>{{ __('app.detail_of_filtered_trainings') }}</h2>
                <div class="d-flex align-items-center gap-3 mt-1">
                    <select id="rv2-per-page" class="form-select form-select-sm" style="width:70px;" onchange="rv2ChangePage(1)">
                        <option value="10">10</option>
                        <option value="25" selected>25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                    <span class="rv2-muted" id="rv2-pagination-info"></span>
                </div>
            </div>
            <input id="rv2-search" class="form-control form-control-sm" placeholder="{{ __('app.search') }}..." style="width:200px;" oninput="rv2ChangePage(1)">
        </header>
        <div class="table-responsive">
            <table class="table table-sm mb-0" id="rv2-table">
                <thead>
                    <tr>
                        <th class="rv2-sortable" data-col="0" data-sort-type="text" onclick="rv2SortTable(0,'text')">{{ __('app.training') }} <span class="rv2-sort-ind"></span></th>
                        <th class="rv2-sortable" data-col="1" data-sort-type="text" onclick="rv2SortTable(1,'text')">{{ __('app.category') }} <span class="rv2-sort-ind"></span></th>
                        @foreach ($results['dynamic_columns'] as $colKey => $col)
                        @php $ci = 2 + $loop->index; @endphp
                        <th class="text-center rv2-sortable" data-col="{{ $ci }}" data-sort-type="text" onclick="rv2SortTable({{ $ci }},'text')" style="color:var(--rv2-coral);background:var(--rv2-primary-soft);font-size:9px;">{{ $col['label'] }} <span class="rv2-sort-ind"></span></th>
                        @endforeach
                        @php $base = 2 + count($results['dynamic_columns']); @endphp
                        <th class="text-center rv2-col-assigned rv2-sortable" data-col="{{ $base }}" data-sort-type="number" onclick="rv2SortTable({{ $base }},'number')">{{ __('app.assigned') }} <span class="rv2-sort-ind"></span></th>
                        <th class="text-center rv2-col-completed rv2-sortable" data-col="{{ $base + 1 }}" data-sort-type="number" onclick="rv2SortTable({{ $base + 1 }},'number')">{{ __('app.completed') }} <span class="rv2-sort-ind"></span></th>
                        <th class="text-center rv2-col-remaining rv2-sortable" data-col="{{ $base + 2 }}" data-sort-type="number" onclick="rv2SortTable({{ $base + 2 }},'number')">{{ __('app.not_completed') }} <span class="rv2-sort-ind"></span></th>
                        <th class="text-center rv2-col-perf rv2-sortable" data-col="{{ $base + 3 }}" data-sort-type="number" onclick="rv2SortTable({{ $base + 3 }},'number')">{{ __('app.performance') }} <span class="rv2-sort-ind"></span></th>
                        @php $extra = $base + 4; @endphp
                        @if (in_array('hours_scheduled', $results['metrics']))
                        <th class="text-center rv2-sortable" data-col="{{ $extra }}" data-sort-type="text" onclick="rv2SortTable({{ $extra }},'text')">{{ __('app.scheduled_hours') }} <span class="rv2-sort-ind"></span></th>
                        @php $extra++; @endphp
                        @endif
                        @if (in_array('hours_real', $results['metrics']))
                        <th class="text-center rv2-sortable" data-col="{{ $extra }}" data-sort-type="text" onclick="rv2SortTable({{ $extra }},'text')">{{ __('app.hours_real') }} <span class="rv2-sort-ind"></span></th>
                        @php $extra++; @endphp
                        @endif
                        <th class="text-center">{{ __('app.raw_data') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($results['table_data'] as $row)
                    <tr>
                        <td>{{ $row['prefix'] ? $row['prefix'] . ' - ' : '' }}{{ $row['name'] }}</td>
                        <td><span class="badge bg-light text-dark">{{ $row['category'] }}</span></td>
                        @foreach ($results['dynamic_columns'] as $colKey => $col)
                        <td class="text-center"><span class="badge" style="background:var(--rv2-primary-soft);color:var(--rv2-coral);font-size:8px;">{{ $row['dynamic_' . $colKey] ?? '-' }}</span></td>
                        @endforeach
                        <td class="text-center fw-bold" style="color:var(--bs-primary)">{{ $row['assigned'] }}</td>
                        <td class="text-center fw-bold text-success">{{ $row['completed'] }}</td>
                        <td class="text-center fw-bold text-danger">{{ $row['not_completed'] }}</td>
                        <td class="text-center fw-bold text-success">{{ $row['performance'] }}%</td>
                        @if (in_array('hours_scheduled', $results['metrics']))
                        <td class="text-center">{{ $row['hours_scheduled'] ?? '-' }}</td>
                        @endif
                        @if (in_array('hours_real', $results['metrics']))
                        <td class="text-center">{{ $row['hours_real'] ?? '-' }}</td>
                        @endif
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-primary rv2-raw-link"
                                onclick="rv2OpenRawModal({{ $row['training_id'] }}, '{{ addslashes(($row['prefix'] ? $row['prefix'] . ' - ' : '') . $row['name']) }}')">
                                {{ __('app.view_assignments', ['count' => $row['assigned']]) }}
                            </button>
                        </td>
                    </tr>
                    @endforeach
                    @if (empty($results['table_data']))
                    <tr><td colspan="{{ 7 + count($results['dynamic_columns']) }}" class="text-center text-muted py-4">{{ __('app.no_results_found') }}</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="d-flex align-items-center justify-content-center gap-2 p-3" id="rv2-pagination-btns"></div>
    </section>
</div>

{{-- Modale : Données brutes des assignations --}}
<div id="rv2-raw-modal" class="rv2-raw-modal" style="display:none;" role="dialog" aria-modal="true">
    <div class="rv2-raw-dialog">
        <header class="rv2-raw-header">
            <div>
                <small>{{ strtoupper(__('app.raw_assignment_data')) }}</small>
                <h2 id="rv2-raw-title"></h2>
                <p id="rv2-raw-subtitle" class="rv2-muted"></p>
            </div>
            <button class="rv2-raw-close" onclick="rv2CloseRawModal()" aria-label="Close">×</button>
        </header>
        <div class="rv2-raw-toolbar">
            <div class="rv2-raw-stats" id="rv2-raw-stats"></div>
            <div class="rv2-raw-search-wrap">
                <label>{{ __('app.search_a_user') }}</label>
                <input id="rv2-raw-search" placeholder="{{ __('app.name_or_matricule') }}" oninput="rv2RenderRawTable()">
            </div>
            <div class="rv2-raw-status-wrap">
                <label>{{ __('app.status') }}</label>
                <select id="rv2-raw-status" onchange="rv2RenderRawTable()">
                    <option value="">{{ __('app.all') }}</option>
                    <option value="completed">{{ __('app.completed') }}</option>
                    <option value="not_completed">{{ __('app.not_completed') }}</option>
                </select>
            </div>
            <a id="rv2-raw-export" href="#" class="btn btn-outline-secondary btn-sm">↓ {{ __('app.export_raw_data') }}</a>
        </div>
        <div class="rv2-raw-loading" id="rv2-raw-loading" style="display:none;text-align:center;padding:30px;">
            <div class="rv2-spinner" style="margin:0 auto;"></div>
        </div>
        <div class="rv2-raw-table-wrap">
            <table class="table table-sm">
                <thead id="rv2-raw-thead"></thead>
                <tbody id="rv2-raw-tbody"></tbody>
            </table>
        </div>
        <footer class="rv2-raw-footer">
            <span id="rv2-raw-range"></span>
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-outline-secondary" id="rv2-raw-prev" onclick="rv2ChangeRawPage(-1)">← {{ __('app.previous') }}</button>
                <button class="btn btn-sm btn-outline-secondary" id="rv2-raw-next" onclick="rv2ChangeRawPage(1)">{{ __('app.next') }} →</button>
            </div>
        </footer>
    </div>
</div>

<script>
// ============================================================
// Modale des données brutes des assignations
// ============================================================
var rv2RawState = { rows: [], filtered: [], page: 1, pageSize: 50, trainingId: null, columns: [] };
var rv2RawSort = { key: null, dir: 1 };

// Libellés des colonnes
var rv2RawLabels = {
    matricule: @json(__('app.matricule')),
    fname: @json(__('users.first_name')),
    lname: @json(__('users.last_name')),
    department: @json(__('app.department')),
    subdepartment: @json(__('app.subdepartment')),
    employer: @json(__('app.employer')),
    team: @json(__('app.team')),
    work: @json(__('users.job')),
    assign_date: @json(__('app.assignment_date')),
    completion_date: @json(__('app.completion_date')),
    status: @json(__('app.status'))
};

// Construit la liste des colonnes selon la présence de filtres actifs.
function rv2RawColumns(hasFilters) {
    var cols = [
        { key: 'matricule', type: 'text' },
        { key: 'fname', type: 'text' },
        { key: 'lname', type: 'text' }
    ];
    // Colonnes département / sous-département / employeur / équipe / poste
    // uniquement si au moins un filtre a été sélectionné.
    if (hasFilters) {
        cols.push({ key: 'department', type: 'text' });
        cols.push({ key: 'subdepartment', type: 'text' });
        cols.push({ key: 'employer', type: 'text' });
        cols.push({ key: 'team', type: 'text' });
        cols.push({ key: 'work', type: 'text' });
    }
    cols.push({ key: 'assign_date', type: 'date' });
    cols.push({ key: 'completion_date', type: 'date' });
    cols.push({ key: 'status', type: 'status' });
    return cols;
}

function rv2RenderRawThead() {
    var thead = document.getElementById('rv2-raw-thead');
    thead.innerHTML = '<tr>' + rv2RawState.columns.map(function(c) {
        var ind = (rv2RawSort.key === c.key) ? (rv2RawSort.dir === 1 ? ' ▲' : ' ▼') : '';
        return '<th class="rv2-sortable" onclick="rv2SortRaw(\'' + c.key + '\',\'' + c.type + '\')">' +
            rv2E(rv2RawLabels[c.key] || c.key) + ' <span class="rv2-sort-ind">' + ind + '</span></th>';
    }).join('') + '</tr>';
}

function rv2SortRaw(key, type) {
    if (rv2RawSort.key === key) {
        rv2RawSort.dir = -rv2RawSort.dir;
    } else {
        rv2RawSort.key = key;
        rv2RawSort.dir = 1;
    }
    var dir = rv2RawSort.dir;

    var parseVal = function(row) {
        if (type === 'status') {
            return row.completed ? 1 : 0;
        }
        var v = row[key];
        if (type === 'date') {
            if (!v || v === '-') return -Infinity;
            var parts = String(v).split('/');
            if (parts.length === 3) return new Date(parts[2], parts[1] - 1, parts[0]).getTime();
            return -Infinity;
        }
        return (v === null || v === undefined) ? '' : String(v).toLowerCase();
    };

    rv2RawState.rows.sort(function(a, b) {
        var va = parseVal(a), vb = parseVal(b);
        if (va < vb) return -1 * dir;
        if (va > vb) return 1 * dir;
        return 0;
    });

    rv2RenderRawThead();
    rv2RawState.page = 1;
    rv2RenderRawTable();
}

function rv2OpenRawModal(trainingId, trainingName) {
    rv2RawState = { rows: [], filtered: [], page: 1, pageSize: 50, trainingId: trainingId, columns: [] };
    rv2RawSort = { key: null, dir: 1 };
    document.getElementById('rv2-raw-title').textContent = trainingName;
    document.getElementById('rv2-raw-subtitle').textContent = '';
    document.getElementById('rv2-raw-search').value = '';
    var statusSel = document.getElementById('rv2-raw-status');
    if (statusSel) statusSel.value = '';
    document.getElementById('rv2-raw-stats').innerHTML = '';
    document.getElementById('rv2-raw-thead').innerHTML = '';
    document.getElementById('rv2-raw-tbody').innerHTML = '';
    document.getElementById('rv2-raw-export').setAttribute('href',
        '{{ url($locale . "/rapport-v2/assignations") }}/' + trainingId + '/export');

    var modal = document.getElementById('rv2-raw-modal');
    modal.style.display = 'flex';
    document.body.classList.add('rv2-raw-open');

    document.getElementById('rv2-raw-loading').style.display = 'block';

    fetch('{{ url($locale . "/rapport-v2/assignations") }}/' + trainingId, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('rv2-raw-loading').style.display = 'none';
        rv2RawState.rows = data.rows || [];
        rv2RawState.columns = rv2RawColumns(!!data.has_filters);
        document.getElementById('rv2-raw-stats').innerHTML =
            '<span class="rv2-raw-stat assigned"><b>' + (data.total || 0) + '</b> {{ __("app.assigned_plural") }}</span>' +
            '<span class="rv2-raw-stat completed"><b>' + (data.completed || 0) + '</b> {{ __("app.completed_plural") }}</span>' +
            '<span class="rv2-raw-stat remaining"><b>' + (data.not_completed || 0) + '</b> {{ __("app.not_completed_plural") }}</span>';
        rv2RenderRawThead();
        rv2RenderRawTable();
    })
    .catch(() => {
        document.getElementById('rv2-raw-loading').style.display = 'none';
        document.getElementById('rv2-raw-tbody').innerHTML =
            '<tr><td colspan="10" class="text-center text-muted py-4">{{ __("app.no_results_found") }}</td></tr>';
    });
}

function rv2CloseRawModal() {
    document.getElementById('rv2-raw-modal').style.display = 'none';
    document.body.classList.remove('rv2-raw-open');
}

function rv2ChangeRawPage(dir) {
    rv2RawState.page += dir;
    rv2RenderRawTable();
}

function rv2RenderRawTable() {
    var q = document.getElementById('rv2-raw-search').value.trim().toLowerCase();
    var statusEl = document.getElementById('rv2-raw-status');
    var statusFilter = statusEl ? statusEl.value : '';
    var filtered = rv2RawState.rows.filter(function(r) {
        // Filtre de statut (menu déroulant), séparé de la recherche texte
        if (statusFilter === 'completed' && !r.completed) return false;
        if (statusFilter === 'not_completed' && r.completed) return false;
        if (!q) return true;
        // Recherche texte : matricule, prénom, nom (plus colonnes org. si présentes)
        var hay = [r.matricule, r.fname, r.lname, r.department, r.employer, r.subdepartment, r.team, r.work].join(' ').toLowerCase();
        return hay.indexOf(q) !== -1;
    });
    rv2RawState.filtered = filtered;

    var total = filtered.length;
    var pages = Math.max(1, Math.ceil(total / rv2RawState.pageSize));
    if (rv2RawState.page > pages) rv2RawState.page = pages;
    if (rv2RawState.page < 1) rv2RawState.page = 1;

    var start = (rv2RawState.page - 1) * rv2RawState.pageSize;
    var pageRows = filtered.slice(start, start + rv2RawState.pageSize);

    var cols = rv2RawState.columns;
    var colCount = cols.length || 1;

    document.getElementById('rv2-raw-tbody').innerHTML = pageRows.length ? pageRows.map(function(r) {
        return '<tr>' + cols.map(function(c) {
            if (c.key === 'status') {
                return '<td>' + (r.completed
                    ? '<span class="rv2-status-pill done">' + rv2E(r.status_label) + '</span>'
                    : '<span class="rv2-status-pill pending">' + rv2E(r.status_label) + '</span>') + '</td>';
            }
            return '<td>' + rv2E(r[c.key]) + '</td>';
        }).join('') + '</tr>';
    }).join('') : '<tr><td colspan="' + colCount + '" class="text-center text-muted py-4">{{ __("app.no_results_found") }}</td></tr>';

    var from = total === 0 ? 0 : start + 1;
    var to = Math.min(start + rv2RawState.pageSize, total);
    document.getElementById('rv2-raw-range').textContent = from + ' - ' + to + ' / ' + total;
    document.getElementById('rv2-raw-prev').disabled = rv2RawState.page <= 1;
    document.getElementById('rv2-raw-next').disabled = rv2RawState.page >= pages;
}

function rv2E(str) {
    var div = document.createElement('div');
    div.textContent = (str === null || str === undefined) ? '' : str;
    return div.innerHTML;
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') rv2CloseRawModal();
});
document.getElementById('rv2-raw-modal').addEventListener('click', function(e) {
    if (e.target === this) rv2CloseRawModal();
});
</script>

<script>
// Enregistrer / Mettre à jour : demander (ou confirmer) le nom du rapport.
function rv2PrepareSave() {
    var nameInput = document.getElementById('rv2-save-name');
    var current = nameInput ? nameInput.value : '';
    var defaultName = current || '{{ __("app.training_report") }} ' + new Date().toLocaleDateString();
    var name = window.prompt('{{ __("app.report_name") }}', defaultName);
    if (name === null) return false; // annulé
    if (nameInput) nameInput.value = name.trim() || defaultName;
    return true;
}

var rv2CurrentPage = 1;
var rv2SortState = { col: null, dir: 1 };

function rv2SortTable(colIndex, type) {
    var tbody = document.querySelector('#rv2-table tbody');
    if (!tbody) return;
    var rows = Array.from(tbody.querySelectorAll('tr'));
    // Ignorer la ligne "aucun résultat"
    if (rows.length === 1 && rows[0].querySelectorAll('td').length <= 1) return;

    // Basculer la direction si on reclique sur la même colonne
    if (rv2SortState.col === colIndex) {
        rv2SortState.dir = -rv2SortState.dir;
    } else {
        rv2SortState.col = colIndex;
        rv2SortState.dir = 1;
    }
    var dir = rv2SortState.dir;

    var getVal = function(tr) {
        var cell = tr.children[colIndex];
        if (!cell) return '';
        var txt = cell.textContent.trim();
        if (type === 'number') {
            var n = parseFloat(txt.replace(/[^0-9.\-]/g, ''));
            return isNaN(n) ? -Infinity : n;
        }
        return txt.toLowerCase();
    };

    rows.sort(function(a, b) {
        var va = getVal(a), vb = getVal(b);
        if (va < vb) return -1 * dir;
        if (va > vb) return 1 * dir;
        return 0;
    });

    rows.forEach(function(tr) { tbody.appendChild(tr); });

    // Mettre à jour les indicateurs visuels
    document.querySelectorAll('#rv2-table thead .rv2-sortable').forEach(function(th) {
        var ind = th.querySelector('.rv2-sort-ind');
        if (!ind) return;
        if (parseInt(th.getAttribute('data-col')) === colIndex) {
            ind.textContent = dir === 1 ? ' ▲' : ' ▼';
            th.classList.add('rv2-sorted');
        } else {
            ind.textContent = '';
            th.classList.remove('rv2-sorted');
        }
    });

    rv2CurrentPage = 1;
    rv2RenderTable();
}

function rv2ChangePage(page) {
    rv2CurrentPage = page;
    rv2RenderTable();
}

function rv2RenderTable() {
    const q = document.getElementById('rv2-search').value.toLowerCase();
    const perPage = parseInt(document.getElementById('rv2-per-page').value);
    const rows = Array.from(document.querySelectorAll('#rv2-table tbody tr'));

    const filtered = rows.filter(tr => tr.textContent.toLowerCase().includes(q));
    const total = filtered.length;
    const totalPages = Math.ceil(total / perPage) || 1;

    if (rv2CurrentPage > totalPages) rv2CurrentPage = totalPages;
    if (rv2CurrentPage < 1) rv2CurrentPage = 1;

    const start = (rv2CurrentPage - 1) * perPage;
    const end = start + perPage;

    rows.forEach(tr => tr.style.display = 'none');
    filtered.forEach((tr, i) => {
        tr.style.display = (i >= start && i < end) ? '' : 'none';
    });

    document.getElementById('rv2-pagination-info').innerHTML =
        'Total <b>' + total + '</b> {{ __("app.items") }} — Page <b>' + rv2CurrentPage + '</b> {{ __("app.of") }} <b>' + totalPages + '</b>';

    let btns = '';
    if (rv2CurrentPage > 1) {
        btns += '<button class="btn btn-sm btn-outline-secondary" onclick="rv2ChangePage(' + (rv2CurrentPage - 1) + ')">←</button>';
    }
    for (let p = 1; p <= totalPages; p++) {
        if (p === rv2CurrentPage) {
            btns += '<button class="btn btn-sm btn-primary">' + p + '</button>';
        } else if (p <= 3 || p > totalPages - 2 || Math.abs(p - rv2CurrentPage) <= 1) {
            btns += '<button class="btn btn-sm btn-outline-secondary" onclick="rv2ChangePage(' + p + ')">' + p + '</button>';
        } else if (p === 4 || p === totalPages - 2) {
            btns += '<span class="px-1">...</span>';
        }
    }
    if (rv2CurrentPage < totalPages) {
        btns += '<button class="btn btn-sm btn-outline-secondary" onclick="rv2ChangePage(' + (rv2CurrentPage + 1) + ')">→</button>';
    }
    document.getElementById('rv2-pagination-btns').innerHTML = btns;
}

document.addEventListener('DOMContentLoaded', function() {
    rv2RenderTable();

    // Barre d'actions flottante au scroll (visible en scroll bas, cachée en scroll haut)
    var resultHead = document.querySelector('.rv2-result-head');
    if (resultHead) {
        var headOffsetTop = resultHead.getBoundingClientRect().top + window.scrollY;
        var placeholder = document.createElement('div');
        var lastScrollY = window.scrollY;

        window.addEventListener('scroll', function() {
            var currentScrollY = window.scrollY;
            var scrollingDown = currentScrollY > lastScrollY;
            var pastOrigin = currentScrollY > headOffsetTop + 20;

            if (pastOrigin && scrollingDown) {
                // Scroll vers le bas et au-delà de l'origine : afficher la barre flottante
                if (!resultHead.classList.contains('rv2-floating')) {
                    placeholder.style.height = resultHead.offsetHeight + 'px';
                    resultHead.parentNode.insertBefore(placeholder, resultHead.nextSibling);
                    resultHead.classList.add('rv2-floating');
                }
            } else if (!scrollingDown || !pastOrigin) {
                // Scroll vers le haut OU retour à l'origine : cacher la barre flottante
                if (resultHead.classList.contains('rv2-floating')) {
                    resultHead.classList.remove('rv2-floating');
                    if (placeholder.parentNode) placeholder.parentNode.removeChild(placeholder);
                }
            }

            lastScrollY = currentScrollY;
        });
    }
});

function rv2ToggleExpand(id) {
    var el = document.getElementById(id);
    var opening = !el.classList.contains('rv2-expanded');
    el.classList.toggle('rv2-expanded', opening);
    document.body.classList.toggle('rv2-chart-open', opening);
    var btn = el.querySelector('.rv2-expand-btn');
    if (btn) {
        btn.textContent = opening ? '× {{ __("app.reduce") }}' : '⛶ {{ __("app.expand") }}';
    }

    // Panneau de gauche (résultats par filtres) : à l'agrandissement, ouvrir
    // TOUS les accordéons (catégorie, département, etc.) pour tout afficher.
    if (id === 'rv2-bar-chart') {
        el.querySelectorAll('details.rv2-dimension-block').forEach(function(d) {
            d.open = opening;
        });
    }

    // Masquer le bouton flottant "Voir tout" tant qu'un panneau est agrandi.
    rv2UpdateFloatingBtnVisibility();
}

// Cache le bouton flottant "Voir tout" si un panneau est agrandi, le réaffiche sinon.
function rv2UpdateFloatingBtnVisibility() {
    var btn = document.getElementById('rv2-toggle-view-btn');
    if (!btn) return;
    var anyExpanded = document.querySelector('.rv2-expanded') !== null;
    if (anyExpanded) {
        btn.dataset.hiddenByExpand = '1';
        btn.style.display = 'none';
    } else {
        delete btn.dataset.hiddenByExpand;
        // La visibilité réelle est gérée par updateShowAllButton (selon le nombre d'items).
        if (typeof updateShowAllButton === 'function' && typeof currentDimensionIndex !== 'undefined' && allDimensions[currentDimensionIndex]) {
            updateShowAllButton(allDimensions[currentDimensionIndex].items.length);
        }
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.rv2-expanded').forEach(function(el) {
            el.classList.remove('rv2-expanded');
            var b = el.querySelector('.rv2-expand-btn');
            if (b) b.textContent = '⛶ {{ __("app.expand") }}';
        });
        document.body.classList.remove('rv2-chart-open');
        rv2UpdateFloatingBtnVisibility();
    }
});
</script>

{{-- Préparation des données pour l'initialisation par défaut (Index 0) --}}
@php
    $allFilterResults = $results['filter_results'];
    $chartCategories = [];
    $chartCompleted = [];
    $chartNotCompleted = [];
    $chartAssigned = [];
    if (!empty($results['filter_results'][0]['items'])) {
        foreach (array_slice($results['filter_results'][0]['items'], 0, 8) as $item) {
            $chartCategories[] = $item['name'];
            $chartCompleted[] = $item['completed'];
            $chartNotCompleted[] = $item['not_completed'];
            $chartAssigned[] = $item['assigned'];
        }
    }
    $radialValues = [];
    $radialLabels = [];
    if (!empty($results['filter_results'][0]['items'])) {
        foreach (array_slice($results['filter_results'][0]['items'], 0, 5) as $item) {
            $radialValues[] = (int)$item['performance'];
            $radialLabels[] = $item['name'];
        }
    }
    $donutSeries = [];
    $donutLabels = [];
    if (!empty($results['filter_results'][0]['items'])) {
        foreach ($results['filter_results'][0]['items'] as $item) {
            $donutSeries[] = $item['assigned'];
            $donutLabels[] = $item['name'];
        }
    }
    $perfData = [];
    if (!empty($results['filter_results'][0]['items'])) {
        foreach (array_slice($results['filter_results'][0]['items'], 0, 8) as $item) {
            $perfData[] = $item['performance'];
        }
    }
    
    // MODIFICATION 2 : Injection de TOUTES les dimensions pour la mise à jour dynamique JS
    $allFilterResults = $results['filter_results'];
@endphp

<script>
// ============================================================
// DÉTECTION IMMÉDIATE DU THÈME (avant DOMContentLoaded)
// ============================================================
(function() {
    const savedTheme = localStorage.getItem('theme');
    const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const currentTheme = savedTheme || (document.documentElement.getAttribute('data-bs-theme')) || (systemDark ? 'dark' : 'light');
    
    document.documentElement.setAttribute('data-bs-theme', currentTheme);
    if (currentTheme === 'dark') {
        document.body.classList.add('dark-layout');
    } else {
        document.body.classList.remove('dark-layout');
    }
})();

// ============================================================
// OVERLAY DE CHARGEMENT
// ============================================================
const loadingOverlayStyle = document.createElement('style');
loadingOverlayStyle.textContent = `
    #rv2-loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(4px);
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 20px;
        transition: opacity 0.4s ease, visibility 0.4s ease;
    }
    #rv2-loading-overlay.hidden {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
    }
    .rv2-spinner {
        width: 50px;
        height: 50px;
        border: 4px solid rgba(var(--bs-primary-rgb, 119, 98, 204), 0.2);
        border-top-color: var(--bs-primary, #7762cc);
        border-radius: 50%;
        animation: rv2-spin 0.8s linear infinite;
    }
    @keyframes rv2-spin {
        to { transform: rotate(360deg); }
    }
    .rv2-loading-text {
        color: #f1f5f9;
        font-size: 14px;
        font-weight: 500;
        letter-spacing: 0.5px;
    }
    [data-bs-theme="light"] #rv2-loading-overlay {
        background: rgba(255, 255, 255, 0.9);
    }
    [data-bs-theme="light"] .rv2-loading-text {
        color: #374151;
    }
`;
document.head.appendChild(loadingOverlayStyle);

const loadingOverlay = document.createElement('div');
loadingOverlay.id = 'rv2-loading-overlay';
loadingOverlay.innerHTML = `
    <div class="rv2-spinner"></div>
    <div class="rv2-loading-text">Chargement des graphiques...</div>
`;
document.body.appendChild(loadingOverlay);

// ============================================================
// STYLES POUR LE BOUTON FLOTTANT STICKY
// ============================================================
const floatingBtnStyle = document.createElement('style');
floatingBtnStyle.textContent = `
    #rv2-toggle-view-btn {
        position: fixed !important;
        bottom: 75px;
        right: 30px;
        z-index: 9999;
        background: var(--bs-primary, #7762cc) !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 50px !important;
        padding: 12px 22px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        box-shadow: 0 4px 15px rgba(119, 98, 204, 0.4) !important;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        backdrop-filter: blur(10px);
    }
    #rv2-toggle-view-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(var(--bs-primary-rgb, 119, 98, 204), 0.6) !important;
        background: var(--bs-primary, #8b77d6) !important;
        filter: brightness(1.1);
    }
    #rv2-toggle-view-btn:active {
        transform: translateY(0);
    }
    @keyframes rv2-fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    #rv2-toggle-view-btn.show {
        animation: rv2-fadeInUp 0.3s ease forwards;
    }
    [data-bs-theme="dark"] #rv2-toggle-view-btn,
    body.dark-layout #rv2-toggle-view-btn {
        background: var(--bs-primary, #8b77d6) !important;
        box-shadow: 0 4px 15px rgba(var(--bs-primary-rgb, 139, 119, 214), 0.5) !important;
        filter: brightness(1.1);
    }
    @media (max-width: 768px) {
        #rv2-toggle-view-btn {
            bottom: 65px;
            right: 20px;
            padding: 10px 16px !important;
            font-size: 12px !important;
        }
    }
    #rv2-apex-radial, #rv2-apex-donut {
        padding-top: 15px !important;
    }
`;
document.head.appendChild(floatingBtnStyle);

// ============================================================
// VARIABLES GLOBALES
// ============================================================
let chartBar, chartRadial, chartDonut, chartColumn, chartArea;
let currentDimensionIndex = 0;
let showAllItems = false;

const allDimensions = @json($allFilterResults ?? []);

// ============================================================
// FONCTION DE DÉTECTION DU THÈME
// ============================================================
function getThemeColors() {
    const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark' || document.body.classList.contains('dark-layout');
    return {
        isDark,
        textColor: isDark ? '#f1f5f9' : '#374151',
        gridColor: isDark ? '#475569' : '#e5e7eb',
        trackBg: isDark ? '#475569' : '#e9eef1',
        tooltipTheme: isDark ? 'dark' : 'light',
        strokeColor: isDark ? '#1e293b' : '#fff',
        dataLabelColor: isDark ? '#ffffff' : '#333333',
        dataLabelBg: isDark ? '#000000' : '#ffffff',
        dataLabelOpacity: isDark ? 0.8 : 0.9,
        axisTickColor: isDark ? '#424242' : '#e0e0e0'
    };
}

// ============================================================
// FONCTION DE MISE À JOUR DES GRAPHIQUES
// ============================================================
function updateCharts(dimensionIndex) {
    currentDimensionIndex = dimensionIndex;
    const data = allDimensions[dimensionIndex];
    if (!data || !data.items) return;

    const items = data.items;
    const dimensionName = data.dimension;
    const theme = getThemeColors();
    
    const maxItems = showAllItems ? items.length : Math.min(items.length, 10);
    const displayedItems = items.slice(0, maxItems);
    
    const categories = displayedItems.map(i => i.name);
    const completed = displayedItems.map(i => i.completed);
    const notCompleted = displayedItems.map(i => i.not_completed);
    const assigned = displayedItems.map(i => i.assigned);
    const perfData = displayedItems.map(i => i.performance);

    const maxAssigned = Math.max(...assigned, 0);
    
    // ✅ CORRECTION : radialItems et donutItems respectent maintenant showAllItems
    const radialItems = showAllItems ? items : (items.length <= 15 ? items : items.slice(0, 12));
    const radialValues = radialItems.map(i => parseInt(i.performance));
    const radialLabels = radialItems.map(i => i.name);

    const donutItems = showAllItems ? items : (items.length <= 20 ? items : items.slice(0, 15));
    const donutSeries = donutItems.map(i => i.assigned);
    const donutLabels = donutItems.map(i => i.name);

    // 1. Barres empilées
    if (typeof chartBar !== 'undefined') {
        chartBar.updateSeries([
            { name: '{{ __("app.completed") }}', data: completed },
            { name: '{{ __("app.not_completed") }}', data: notCompleted }
        ]);
        chartBar.updateOptions({ 
            chart: { foreColor: theme.textColor, theme: { mode: theme.tooltipTheme }, height: items.length > 10 ? Math.max(320, items.length * 35) : 320 },
            xaxis: { categories: categories, labels: { style: { colors: theme.textColor, fontSize: items.length > 10 ? '9px' : '11px' } } },
            yaxis: { labels: { style: { colors: theme.textColor, fontSize: items.length > 10 ? '9px' : '11px' } } },
            grid: { borderColor: theme.gridColor },
            legend: { labels: { colors: theme.textColor } },
            tooltip: { theme: theme.tooltipTheme },
            title: { text: '{{ __("app.performance_by_category") }} - ' + dimensionName, style: { color: theme.textColor }, offsetY: 0, margin: 10 }
        });
    }

    // 2. Colonnes
    if (typeof chartColumn !== 'undefined') {
        chartColumn.updateSeries([
            { name: '{{ __("app.assigned") }}', data: assigned },
            { name: '{{ __("app.completed") }}', data: completed }
        ]);
        chartColumn.updateOptions({ 
            chart: { foreColor: theme.textColor, theme: { mode: theme.tooltipTheme }, height: items.length > 8 ? Math.max(300, items.length * 40) : 300 },
            xaxis: { categories: categories, labels: { style: { colors: theme.textColor, fontSize: items.length > 8 ? '8px' : '9px' }, rotate: -45, rotateAlways: true } },
            yaxis: { labels: { style: { colors: theme.textColor } }, max: Math.ceil(maxAssigned * 1.15) },
            grid: { borderColor: theme.gridColor },
            legend: { labels: { colors: theme.textColor } },
            tooltip: { theme: theme.tooltipTheme },
            title: { text: '{{ __("app.overview_assigned_vs_completed") }} - ' + dimensionName, style: { color: theme.textColor }, offsetY: 0, margin: 10 }
        });
    }

    // 3. Aire
    if (typeof chartArea !== 'undefined') {
        chartArea.updateSeries([{ name: '{{ __("app.performance") }} %', data: perfData }]);
        chartArea.updateOptions({ 
            chart: { foreColor: theme.textColor, theme: { mode: theme.tooltipTheme }, height: items.length > 8 ? Math.max(280, items.length * 30) : 280 },
            xaxis: { categories: categories, labels: { style: { colors: theme.textColor, fontSize: items.length > 8 ? '8px' : '9px' }, rotate: -45, rotateAlways: true }, axisTicks: { color: theme.axisTickColor } },
            yaxis: { min: 0, max: 100, labels: { style: { colors: theme.textColor }, formatter: function(val) { return val + '%'; } }, tickAmount: 10 },
            grid: { borderColor: theme.gridColor },
            stroke: { width: items.length > 10 ? 2 : 3 },
            dataLabels: { style: { colors: [theme.dataLabelColor] }, background: { foreColor: theme.dataLabelBg, opacity: theme.dataLabelOpacity } },
            tooltip: { theme: theme.tooltipTheme },
            title: { text: '{{ __("app.performance_trend") }} - ' + dimensionName, style: { color: theme.textColor }, offsetY: 0, margin: 10 }
        });
    }

    // 4. Radial - ✅ CORRECTION : utilise radialItems qui respecte showAllItems
    if (typeof chartRadial !== 'undefined') {
        chartRadial.updateSeries(radialValues);
        chartRadial.updateOptions({ 
            chart: { foreColor: theme.textColor, height: radialItems.length > 8 ? Math.max(380, radialItems.length * 45) : 380 },
            labels: radialLabels,
            plotOptions: {
                radialBar: {
                    hollow: { size: radialItems.length > 10 ? '60%' : '50%' },
                    track: { background: theme.trackBg },
                    dataLabels: {
                        name: { fontSize: '11px', color: theme.textColor },
                        value: { fontSize: '14px', color: theme.textColor, formatter: function(val) { return val + '%'; } },
                        total: { show: true, label: '{{ __("app.global_performance") }}', color: theme.textColor, fontSize: '11px', formatter: function() { return '{{ $results["kpis"]["completed_pct"] }}%'; } }
                    }
                }
            },
            title: { text: '{{ __("app.completion_rate_overview") }} - ' + dimensionName, style: { color: theme.textColor }, offsetY: 10, margin: 15 }
        });
    }

    // 5. Donut - ✅ CORRECTION : utilise donutItems qui respecte showAllItems
    if (typeof chartDonut !== 'undefined') {
        chartDonut.updateSeries(donutSeries);
        chartDonut.updateOptions({ 
            chart: { foreColor: theme.textColor, height: donutItems.length > 12 ? Math.max(400, donutItems.length * 25) : 400 },
            labels: donutLabels,
            legend: { labels: { colors: theme.textColor }, fontSize: donutItems.length > 12 ? '9px' : '11px', height: donutItems.length > 12 ? 100 : undefined },
            plotOptions: { 
                pie: { 
                    donut: { 
                        size: donutItems.length > 15 ? '65%' : '55%',
                        labels: { 
                            show: true, 
                            name: { color: theme.textColor, fontSize: '11px' }, 
                            value: { color: theme.textColor, fontSize: donutItems.length > 10 ? '12px' : '16px' }, 
                            total: { show: true, label: '{{ __("app.total") }}', color: theme.textColor, formatter: function(w) { return w.globals.seriesTotals.reduce(function(a,b){return a+b},0); } } 
                        } 
                    } 
                } 
            },
            stroke: { colors: [theme.strokeColor] },
            tooltip: { theme: theme.tooltipTheme },
            title: { text: '{{ __("app.assignment_distribution") }} - ' + dimensionName, style: { color: theme.textColor }, offsetY: 10, margin: 15 }
        });
    }
    
    updateShowAllButton(items.length);
}

// ============================================================
// GESTION DU BOUTON FLOTTANT
// ============================================================
function updateShowAllButton(totalItems) {
    const btn = document.getElementById('rv2-toggle-view-btn');
    if (!btn) return;

    // Si un panneau est agrandi, le bouton flottant reste masqué.
    if (btn.dataset.hiddenByExpand === '1') {
        btn.classList.remove('show');
        btn.style.display = 'none';
        return;
    }

    if (totalItems <= 10) {
        btn.classList.remove('show');
        btn.style.display = 'none';
    } else {
        btn.style.display = 'inline-flex';
        btn.innerHTML = showAllItems ? 
            '<span>◐</span> {{ __("app.show_less") }}' : 
            '<span>◑</span> {{ __("app.show_all") }} <small style="opacity:0.8; font-size:11px;">(' + totalItems + ')</small>';
        setTimeout(() => btn.classList.add('show'), 10);
    }
}

function toggleShowAll() {
    showAllItems = !showAllItems;
    updateCharts(currentDimensionIndex);
}

// ============================================================
// INITIALISATION AU CHARGEMENT
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    const theme = getThemeColors();
    const defaultDimensionName = allDimensions.length > 0 ? allDimensions[0].dimension : '';

    let toggleBtn = document.getElementById('rv2-toggle-view-btn');
    if (!toggleBtn) {
        toggleBtn = document.createElement('button');
        toggleBtn.id = 'rv2-toggle-view-btn';
        toggleBtn.onclick = toggleShowAll;
        toggleBtn.style.display = 'none';
        document.body.appendChild(toggleBtn);
    }

    // 1. Barres empilées
    if (document.getElementById('rv2-apex-bar')) {
        const initItems = allDimensions[0]?.items.slice(0, 10) || [];
        var barOptions = {
            series: [{ name: '{{ __("app.completed") }}', data: initItems.map(i => i.completed) }, { name: '{{ __("app.not_completed") }}', data: initItems.map(i => i.not_completed) }],
            chart: { type: 'bar', height: 320, stacked: true, toolbar: { show: true }, foreColor: theme.textColor, background: 'transparent', theme: { mode: theme.tooltipTheme } },
            plotOptions: { bar: { horizontal: true, borderRadius: 4 } },
            colors: ['#11a965', '#e55252'],
            xaxis: { categories: initItems.map(i => i.name), labels: { style: { colors: theme.textColor, fontSize: '11px' } } },
            yaxis: { labels: { style: { colors: theme.textColor, fontSize: '11px' } } },
            grid: { borderColor: theme.gridColor },
            legend: { position: 'top', labels: { colors: theme.textColor }, fontSize: '12px' },
            dataLabels: { enabled: true, style: { fontSize: '11px', colors: ['#fff'] } },
            tooltip: { theme: theme.tooltipTheme, y: { formatter: function(val) { return val + ' {{ __("app.assignments") }}'; } } },
            title: { text: '{{ __("app.performance_by_category") }} - ' + defaultDimensionName, align: 'left', style: { color: theme.textColor, fontSize: '14px', fontWeight: 'bold' }, offsetY: 0, margin: 10 }
        };
        chartBar = new ApexCharts(document.getElementById('rv2-apex-bar'), barOptions);
        chartBar.render();
    }

    // 2. Radial
    if (document.getElementById('rv2-apex-radial')) {
        const initRadial = allDimensions[0]?.items.slice(0, 5) || [];
        var radialOptions = {
            series: initRadial.map(i => parseInt(i.performance)),
            chart: { type: 'radialBar', height: 380, foreColor: theme.textColor, background: 'transparent' },
            plotOptions: {
                radialBar: {
                    track: { background: theme.trackBg },
                    dataLabels: {
                        name: { fontSize: '12px', color: theme.textColor },
                        value: { fontSize: '18px', color: theme.textColor, formatter: function(val) { return val + '%'; } },
                        total: { show: true, label: '{{ __("app.global_performance") }}', color: theme.textColor, fontSize: '12px', formatter: function() { return '{{ $results["kpis"]["completed_pct"] }}%'; } }
                    }
                }
            },
            colors: ['#087dbc', '#11a965', '#ff826b', '#7762cc', '#38B2AC'],
            labels: initRadial.map(i => i.name),
            title: { text: '{{ __("app.completion_rate_overview") }} - ' + defaultDimensionName, align: 'center', style: { color: theme.textColor, fontSize: '14px', fontWeight: 'bold' }, offsetY: 10, margin: 15 }
        };
        chartRadial = new ApexCharts(document.getElementById('rv2-apex-radial'), radialOptions);
        chartRadial.render();
    }

    // 3. Donut
    if (document.getElementById('rv2-apex-donut')) {
        const initDonut = allDimensions[0]?.items.slice(0, 8) || [];
        var donutOptions = {
            series: initDonut.map(i => i.assigned),
            chart: { type: 'donut', height: 400, foreColor: theme.textColor, background: 'transparent' },
            labels: initDonut.map(i => i.name),
            colors: ['#087dbc', '#11a965', '#ff826b', '#7762cc', '#38B2AC', '#ED8936', '#E53E3E', '#4299E1'],
            legend: { position: 'bottom', labels: { colors: theme.textColor }, fontSize: '11px' },
            dataLabels: { enabled: true, style: { fontSize: '11px' }, dropShadow: { enabled: false } },
            plotOptions: { pie: { donut: { size: '55%', labels: { show: true, name: { color: theme.textColor }, value: { color: theme.textColor, fontSize: '16px' }, total: { show: true, label: '{{ __("app.total") }}', color: theme.textColor, formatter: function(w) { return w.globals.seriesTotals.reduce(function(a,b){return a+b},0); } } } } } },
            tooltip: { theme: theme.tooltipTheme },
            stroke: { colors: [theme.strokeColor] },
            title: { text: '{{ __("app.assignment_distribution") }} - ' + defaultDimensionName, align: 'center', style: { color: theme.textColor, fontSize: '14px', fontWeight: 'bold' }, offsetY: 10, margin: 15 }
        };
        chartDonut = new ApexCharts(document.getElementById('rv2-apex-donut'), donutOptions);
        chartDonut.render();
    }

    // 4. Colonnes
    if (document.getElementById('rv2-apex-column')) {
        const initCol = allDimensions[0]?.items.slice(0, 10) || [];
        const initAssigned = initCol.map(i => i.assigned);
        const maxInitAssigned = Math.max(...initAssigned, 0);

        var colOptions = {
            series: [{ name: '{{ __("app.assigned") }}', data: initAssigned }, { name: '{{ __("app.completed") }}', data: initCol.map(i => i.completed) }],
            chart: { type: 'bar', height: 300, foreColor: theme.textColor, background: 'transparent', toolbar: { show: true } },
            plotOptions: { bar: { borderRadius: 4, columnWidth: '55%' } },
            colors: ['#4299E1', '#11a965'],
            xaxis: { categories: initCol.map(i => i.name), labels: { style: { colors: theme.textColor, fontSize: '9px' }, rotate: -45, rotateAlways: true } },
            yaxis: { labels: { style: { colors: theme.textColor } }, max: Math.ceil(maxInitAssigned * 1.15) },
            grid: { borderColor: theme.gridColor },
            legend: { position: 'top', labels: { colors: theme.textColor } },
            dataLabels: { enabled: false },
            tooltip: { theme: theme.tooltipTheme },
            title: { text: '{{ __("app.overview_assigned_vs_completed") }} - ' + defaultDimensionName, align: 'left', style: { color: theme.textColor, fontSize: '14px', fontWeight: 'bold' }, offsetY: 0, margin: 10 }
        };
        chartColumn = new ApexCharts(document.getElementById('rv2-apex-column'), colOptions);
        chartColumn.render();
    }

    // 5. Aire
    if (document.getElementById('rv2-apex-area')) {
        const initArea = allDimensions[0]?.items.slice(0, 10) || [];
        var areaOptions = {
            series: [{ name: '{{ __("app.performance") }} %', data: initArea.map(i => i.performance) }],
            chart: { type: 'area', height: 280, foreColor: theme.textColor, background: 'transparent', toolbar: { show: false }, sparkline: { enabled: false }, theme: { mode: theme.tooltipTheme } },
            stroke: { curve: 'smooth', width: 3 },
            colors: ['#7762cc'],
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.5, opacityTo: 0.1, shade: theme.tooltipTheme } },
            xaxis: { categories: initArea.map(i => i.name), labels: { style: { colors: theme.textColor, fontSize: '9px' }, rotate: -45, rotateAlways: true }, axisTicks: { color: theme.axisTickColor } },
            yaxis: { min: 0, max: 100, labels: { style: { colors: theme.textColor }, formatter: function(val) { return val + '%'; } }, tickAmount: 10 },
            grid: { borderColor: theme.gridColor, show: true, yaxis: { lines: { show: true } }, xaxis: { lines: { show: false } } },
            dataLabels: { enabled: true, style: { colors: [theme.dataLabelColor], fontSize: '10px', fontWeight: '600' }, background: { enabled: false, foreColor: theme.dataLabelBg, borderRadius: 3, padding: 4, borderWidth: 0, opacity: theme.dataLabelOpacity }, formatter: function(val) { return val + '%'; } },
            tooltip: { theme: theme.tooltipTheme, style: { fontSize: '12px', fontFamily: 'inherit' } },
            title: { text: '{{ __("app.performance_trend") }} - ' + defaultDimensionName, align: 'left', style: { color: theme.textColor, fontSize: '14px', fontWeight: 'bold' }, offsetY: 0, margin: 10 }
        };
        chartArea = new ApexCharts(document.getElementById('rv2-apex-area'), areaOptions);
        chartArea.render();
    }

    // --- ÉCOUTEURS ACCORDÉON ---
    document.querySelectorAll('.rv2-dimension-block').forEach((details) => {
        details.addEventListener('toggle', (event) => {
            if (details.open) {
                document.querySelectorAll('.rv2-dimension-block').forEach((other) => {
                    if (other !== details) other.removeAttribute('open');
                });
                const index = parseInt(details.dataset.dimensionIndex);
                showAllItems = false;
                updateCharts(index);
            }
        });
    });

    // ============================================================
    // OBSERVER LES CHANGEMENTS DE THÈME EN TEMPS RÉEL
    // ============================================================
    const themeObserver = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            if (mutation.attributeName === 'data-bs-theme') {
                updateCharts(currentDimensionIndex);
            }
        });
    });
    themeObserver.observe(document.documentElement, { attributes: true });

    const bodyObserver = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            if (mutation.attributeName === 'class') {
                updateCharts(currentDimensionIndex);
            }
        });
    });
    bodyObserver.observe(document.body, { attributes: true });

    // ============================================================
    // CACHER L'OVERLAY DE CHARGEMENT
    // ============================================================
    setTimeout(() => {
        loadingOverlay.classList.add('hidden');
        setTimeout(() => loadingOverlay.remove(), 400);
    }, 600);
});
</script>
@endsection