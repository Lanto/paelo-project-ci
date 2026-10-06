<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('app.training_report') }} - PAELO</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        :root{
            --rv2x-primary: {{ $theme_primary ?? '#009efb' }};
            --rv2x-secondary: {{ $theme_secondary ?? '#963BF1' }};
            --rv2x-primary-rgb: {{ $theme_primary_rgb ?? '0, 158, 251' }};
            --rv2x-primary-soft: rgba({{ $theme_primary_rgb ?? '0, 158, 251' }}, 0.10);
        }
        *{box-sizing:border-box;-webkit-print-color-adjust:exact !important;print-color-adjust:exact !important}
        body{margin:0;font:12px Inter,"Segoe UI",Arial,sans-serif;color:#26394f;background:#fff;-webkit-print-color-adjust:exact;print-color-adjust:exact}
        .header{padding:18px 30px;background:linear-gradient(100deg, var(--rv2x-primary), var(--rv2x-secondary));color:#fff;display:flex;justify-content:space-between;align-items:center;gap:20px}
        .header h1{margin:0;font-size:20px}.header small{opacity:.85}
        .header-logos{display:flex;align-items:center;gap:14px}
        .header-logo-box{background:#fff;padding:7px 11px;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,.18);display:flex;align-items:center;justify-content:center;min-height:48px}
        .header-logo-box img{max-height:40px;width:auto;display:block}
        .header-logo-sep{width:1px;height:38px;background:rgba(255,255,255,.4)}
        .content{padding:30px;max-width:1200px;margin:auto}
        h2{font-size:15px;margin:28px 0 12px;padding-bottom:8px;border-bottom:2px solid #e3e8ec}
        h3{font-size:12px;margin:16px 0 8px;color:#334b61}
        .kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px;margin-bottom:24px}
        .kpi{padding:14px;border:1px solid #e3e8ec;border-radius:8px}
        .kpi small{color:#7b8998;font-size:9px;display:block}.kpi strong{font-size:20px;display:block;margin-top:6px}
        .kpi.assigned{border-top:3px solid #087dbc}.kpi.assigned strong{color:#087dbc}
        .kpi.completed{border-top:3px solid #11a965}.kpi.completed strong{color:#11a965}
        .kpi.remaining{border-top:3px solid #e55252}.kpi.remaining strong{color:#e55252}
        .kpi.hours{border-top:3px solid var(--rv2x-primary);background:var(--rv2x-primary-soft)}.kpi.hours strong{color:var(--rv2x-primary)}
        .dim-hours{margin-top:6px;padding-top:6px;border-top:1px dashed #e4eaed;display:flex;gap:10px;flex-wrap:wrap}
        .dim-hours span{font-size:8px;font-weight:800;color:var(--rv2x-primary);background:var(--rv2x-primary-soft);padding:2px 7px;border-radius:99px}
        .formula{padding:8px 12px;margin:12px 0;color:#526679;background:#f8fafb;border:1px dashed #dce4e8;border-radius:6px;font-size:10px}
        .formula strong{color:#26394f}
        /* Graphiques CSS */
        .charts-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin:16px 0}
        .chart-box{padding:14px;border:1px solid #e3e8ec;border-radius:8px;page-break-inside:avoid}
        .chart-box h3{margin:0 0 10px}
        .bar-chart .bar-row{display:grid;grid-template-columns:120px 1fr 45px;gap:8px;align-items:center;padding:5px 0;border-bottom:1px solid #f0f3f5}
        .bar-chart .bar-row:last-child{border:0}
        .bar-chart .bar-label{font-size:9px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .bar-chart .bar-track{height:16px;background:#e9eef1;border-radius:8px;overflow:hidden;position:relative}
        .bar-chart .bar-fill{height:100%;border-radius:8px;display:flex;align-items:center}
        .bar-chart .bar-fill.green{background:#11a965}
        .bar-chart .bar-fill.red{background:#e55252}
        .bar-chart .bar-fill.blue{background:var(--rv2x-primary)}
        .bar-chart .bar-value{font-size:9px;font-weight:700;text-align:right}
        .bar-chart .bar-value.blue{color:var(--rv2x-primary)}
        /* Donut SVG (rendu fiable en impression ET en PDF dompdf) */
        .donut-container{display:flex;align-items:center;justify-content:center;gap:24px;padding:16px}
        .donut-svg{position:relative;width:150px;height:150px;flex:0 0 150px}
        .donut-svg svg{transform:rotate(-90deg)}
        .donut-center{position:absolute;top:0;left:0;width:150px;height:150px;display:flex;align-items:center;justify-content:center}
        .donut-center strong{font-size:24px;font-weight:800;color:#26394f}
        .donut-info{display:grid;gap:8px}
        .donut-info div{padding:7px 10px;border-radius:6px;font-size:9px;border:1px solid #e7edf1}
        .donut-info small{color:#7b8998;font-size:9px}
        .donut-info .d-assigned{border-left:3px solid var(--rv2x-primary);background:var(--rv2x-primary-soft)}
        .donut-info .d-completed{border-left:3px solid #11a965;background:#effaf5}
        .donut-info .d-remaining{border-left:3px solid #e55252;background:#fff3f3}
        .donut-info strong{font-size:14px;display:block;margin-top:2px;color:#26394f}
        /* Dimension blocks */
        .dimension{margin:12px 0;padding:12px;border:1px solid #e8edf0;border-radius:8px;page-break-inside:avoid}
        .dimension h3{margin:0 0 8px;display:flex;align-items:center;gap:6px}
        .dimension h3:before{content:'';width:4px;height:14px;background:linear-gradient(#087dbc,#11a965);border-radius:4px}
        .dimension-cards{display:grid;grid-template-columns:1fr 1fr;gap:8px}
        .dim-card{padding:8px;border:1px solid #e4eaed;border-radius:6px}
        .dim-card-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:6px}
        .dim-card-head strong{font-size:9px}.dim-card-head span{font-size:9px;color:#14794a;background:#e8f8f0;padding:2px 5px;border-radius:99px;font-weight:800}
        .metric-row{display:grid;grid-template-columns:60px 1fr 35px;gap:5px;align-items:center;margin:3px 0}
        .metric-row label{font-size:8px;color:#607284}.metric-row b{font-size:8px;text-align:right}
        .metric-track{height:6px;background:#e9eef1;border-radius:99px;overflow:hidden}
        .metric-track i{display:block;height:100%;border-radius:99px}
        .metric-track i.blue{background:#087dbc}.metric-track i.green{background:#11a965}.metric-track i.red{background:#e55252}
        /* Table */
        table{width:100%;border-collapse:collapse;margin-top:16px;font-size:10px}
        th{background:#f8fafb;padding:8px;text-align:left;border-bottom:2px solid #e3e8ec;font-size:9px}
        td{padding:6px 8px;border-bottom:1px solid #edf0f2}
        .text-center{text-align:center}.fw-bold{font-weight:bold}
        .text-success{color:#11a965}.text-danger{color:#e55252}.text-primary{color:#087dbc}
        .footer{margin-top:40px;padding:20px 30px;border-top:1px solid #e3e8ec;color:#7b8998;font-size:9px;text-align:center}
        .print-btn{position:fixed;top:10px;right:10px;padding:10px 18px;background:#087dbc;color:#fff;border:0;border-radius:6px;cursor:pointer;font-size:12px;z-index:10}
        @media print{.print-btn{display:none}.content{padding:10px}}
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">🖨 {{ __('app.print') }} / PDF</button>
    <div class="header">
        <div class="header-logos">
            {{-- Logo PAELO --}}
            <div class="header-logo-box">
                <img src="{{ $paelo_logo ?? url('assets/images/logos/dark-logo.svg') }}" alt="PAELO">
            </div>
            {{-- Logo client (si disponible) --}}
            @if (!empty($company_logo))
            <div class="header-logo-sep"></div>
            <div class="header-logo-box">
                <img src="{{ $company_logo }}" alt="{{ $company->name ?? '' }}">
            </div>
            @endif
        </div>
        <div>
            <h1>{{ __('app.training_report') }}</h1>
            <small>{{ __('app.period') }} : {{ $results['period']['from'] }} → {{ $results['period']['to'] }}</small>
        </div>
        <div style="text-align:right">
            <strong>{{ $company->name ?? 'PAELO' }}</strong><br>
            <small>{{ __('app.generated_on') }} {{ now()->format('d/m/Y H:i') }}</small>
        </div>
    </div>
    <div class="content">
        {{-- KPIs --}}
        <div class="kpis">
            <div class="kpi assigned"><small>{{ __('app.filtered_assignments') }}</small><strong>{{ number_format($results['kpis']['assigned']) }}</strong></div>
            <div class="kpi completed"><small>{{ __('app.completed') }}</small><strong>{{ number_format($results['kpis']['completed']) }} ({{ $results['kpis']['completed_pct'] }}%)</strong></div>
            <div class="kpi remaining"><small>{{ __('app.not_completed') }}</small><strong>{{ number_format($results['kpis']['not_completed']) }}</strong></div>
            <div class="kpi"><small>{{ __('app.users_concerned') }}</small><strong>{{ number_format($results['kpis']['users']) }}</strong></div>
            @if (isset($results['kpis']['hours_scheduled']))
            <div class="kpi hours"><small>{{ __('app.scheduled_hours') }}</small><strong>{{ $results['kpis']['hours_scheduled'] }}</strong></div>
            @endif
            @if (isset($results['kpis']['hours_real']))
            <div class="kpi hours"><small>{{ __('app.hours_real') }}</small><strong>{{ $results['kpis']['hours_real'] }}</strong></div>
            @endif
        </div>

        <div class="formula">
            {{ __('app.calculation') }} : {{ number_format($results['total_completed']) }} ÷ {{ number_format($results['total_assigned']) }} × 100 = <strong>{{ $results['kpis']['completed_pct'] }}%</strong>
        </div>

        {{-- Graphiques --}}
        <h2>{{ __('app.completion_distribution') }}</h2>
        <div class="charts-grid">
            {{-- Donut CSS --}}
            <div class="chart-box">
                <h3>{{ __('app.completion_distribution') }}</h3>
                @php
                    $pct = $results['kpis']['completed_pct'];
                    // Cercle SVG : rayon 60, circonférence = 2πr ≈ 376.99
                    $circ = 376.99;
                    $completedLen = round($circ * min(max($pct, 0), 100) / 100, 2);
                    $remainingLen = round($circ - $completedLen, 2);
                @endphp
                <div class="donut-container">
                    <div class="donut-svg">
                        <svg width="150" height="150" viewBox="0 0 150 150">
                            {{-- Fond (non complété = rouge) --}}
                            <circle cx="75" cy="75" r="60" fill="none" stroke="#e55252" stroke-width="22"></circle>
                            {{-- Portion complétée (vert) --}}
                            <circle cx="75" cy="75" r="60" fill="none" stroke="#11a965" stroke-width="22"
                                stroke-dasharray="{{ $completedLen }} {{ $remainingLen }}"></circle>
                            {{-- Trou central --}}
                            <circle cx="75" cy="75" r="49" fill="#fff"></circle>
                        </svg>
                        <div class="donut-center"><strong>{{ $pct }}%</strong></div>
                    </div>
                    <div class="donut-info">
                        <div class="d-assigned"><small>{{ __('app.total_filtered_assignments') }}</small><strong>{{ number_format($results['total_assigned']) }}</strong></div>
                        <div class="d-completed"><small>{{ __('app.completed_assignments') }}</small><strong>{{ number_format($results['total_completed']) }}</strong></div>
                        <div class="d-remaining"><small>{{ __('app.not_completed_assignments') }}</small><strong>{{ number_format($results['total_assigned'] - $results['total_completed']) }}</strong></div>
                    </div>
                </div>
            </div>

            {{-- Barres horizontales par catégorie --}}
            <div class="chart-box">
                <h3>{{ __('app.performance_by_category') }}</h3>
                <div class="bar-chart">
                    @php
                        $perfItems = !empty($results['filter_results'][0]['items']) ? array_slice($results['filter_results'][0]['items'], 0, 8) : [];
                        $maxCompleted = 1;
                        foreach ($perfItems as $pi) { $maxCompleted = max($maxCompleted, $pi['completed']); }
                    @endphp
                    @foreach ($perfItems as $item)
                    <div class="bar-row">
                        <span class="bar-label" title="{{ $item['name'] }}">{{ $item['name'] }}</span>
                        <div class="bar-track">
                            <div class="bar-fill green" style="width:{{ $maxCompleted > 0 ? round(($item['completed'] / $maxCompleted) * 100) : 0 }}%"></div>
                        </div>
                        <span class="bar-value text-success">{{ $item['completed'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Barres assignées vs complétées --}}
        <div class="charts-grid">
            <div class="chart-box">
                <h3>{{ __('app.overview_assigned_vs_completed') }}</h3>
                <div class="bar-chart">
                    @if (!empty($results['filter_results'][0]['items']))
                    @foreach (array_slice($results['filter_results'][0]['items'], 0, 6) as $item)
                    @php $maxVal = max($results['filter_results'][0]['items'][0]['assigned'] ?? 1, 1); @endphp
                    <div class="bar-row">
                        <span class="bar-label" title="{{ $item['name'] }}">{{ $item['name'] }}</span>
                        <div class="bar-track">
                            <div class="bar-fill blue" style="width:{{ $maxVal > 0 ? round(($item['assigned'] / $maxVal) * 100) : 0 }}%"></div>
                        </div>
                        <span class="bar-value blue">{{ $item['assigned'] }}</span>
                    </div>
                    <div class="bar-row">
                        <span class="bar-label"></span>
                        <div class="bar-track">
                            <div class="bar-fill green" style="width:{{ $maxVal > 0 ? round(($item['completed'] / $maxVal) * 100) : 0 }}%"></div>
                        </div>
                        <span class="bar-value text-success">{{ $item['completed'] }}</span>
                    </div>
                    @endforeach
                    @endif
                </div>
            </div>

            {{-- Performance % par catégorie --}}
            <div class="chart-box">
                <h3>{{ __('app.performance_trend') }}</h3>
                <div class="bar-chart">
                    @if (!empty($results['filter_results'][0]['items']))
                    @foreach ($results['filter_results'][0]['items'] as $item)
                    <div class="bar-row">
                        <span class="bar-label" title="{{ $item['name'] }}">{{ $item['name'] }}</span>
                        <div class="bar-track">
                            <div class="bar-fill green" style="width:{{ $item['performance'] }}%"></div>
                        </div>
                        <span class="bar-value" style="color:#11a965">{{ $item['performance'] }}%</span>
                    </div>
                    @endforeach
                    @endif
                </div>
            </div>
        </div>

        {{-- Résultats par dimension --}}
        <h2>{{ __('app.results_by_applied_filters') }}</h2>
        @foreach ($results['filter_results'] as $dimension)
        <div class="dimension">
            <h3>{{ $dimension['dimension'] }} <small style="color:#7b8998;font-weight:400;margin-left:auto">({{ $dimension['count'] }} {{ __('app.values') }})</small></h3>
            <div class="dimension-cards">
                @foreach ($dimension['items'] as $item)
                <div class="dim-card">
                    <div class="dim-card-head">
                        <strong>{{ $item['name'] }}</strong>
                        <span>{{ $item['performance'] }}%</span>
                    </div>
                    <div class="metric-row">
                        <label>{{ __('app.assigned') }}</label>
                        <div class="metric-track"><i class="blue" style="width:100%"></i></div>
                        <b>{{ $item['assigned'] }}</b>
                    </div>
                    <div class="metric-row">
                        <label>{{ __('app.completed') }}</label>
                        <div class="metric-track"><i class="green" style="width:{{ $item['assigned'] > 0 ? round(($item['completed'] / $item['assigned']) * 100) : 0 }}%"></i></div>
                        <b>{{ $item['completed'] }}</b>
                    </div>
                    <div class="metric-row">
                        <label>{{ __('app.not_completed') }}</label>
                        <div class="metric-track"><i class="red" style="width:{{ $item['assigned'] > 0 ? round(($item['not_completed'] / $item['assigned']) * 100) : 0 }}%"></i></div>
                        <b>{{ $item['not_completed'] }}</b>
                    </div>
                    @if (isset($item['hours_scheduled']) || isset($item['hours_real']))
                    <div class="dim-hours">
                        @if (isset($item['hours_scheduled']))<span>{{ $item['hours_scheduled'] }} {{ __('app.scheduled_hours_short') }}</span>@endif
                        @if (isset($item['hours_real']))<span>{{ $item['hours_real'] }} {{ __('app.real_hours_short') }}</span>@endif
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endforeach

        {{-- Tableau détaillé --}}
        <h2>{{ __('app.detail_of_filtered_trainings') }}</h2>
        <table>
            <thead>
                <tr>
                    <th>{{ __('app.training') }}</th>
                    <th>{{ __('app.category') }}</th>
                    @foreach ($results['dynamic_columns'] as $colKey => $col)
                    <th class="text-center" style="color:var(--rv2x-primary);background:var(--rv2x-primary-soft);">{{ $col['label'] }}</th>
                    @endforeach
                    <th class="text-center">{{ __('app.assigned') }}</th>
                    <th class="text-center">{{ __('app.completed') }}</th>
                    <th class="text-center">{{ __('app.not_completed') }}</th>
                    <th class="text-center">{{ __('app.performance') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($results['table_data'] as $row)
                <tr>
                    <td>{{ $row['prefix'] ? $row['prefix'] . ' - ' : '' }}{{ $row['name'] }}</td>
                    <td>{{ $row['category'] }}</td>
                    @foreach ($results['dynamic_columns'] as $colKey => $col)
                    <td class="text-center" style="font-size:9px;color:var(--rv2x-primary);">{{ $row['dynamic_' . $colKey] ?? '-' }}</td>
                    @endforeach
                    <td class="text-center fw-bold text-primary">{{ $row['assigned'] }}</td>
                    <td class="text-center fw-bold text-success">{{ $row['completed'] }}</td>
                    <td class="text-center fw-bold text-danger">{{ $row['not_completed'] }}</td>
                    <td class="text-center fw-bold text-success">{{ $row['performance'] }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="footer">
        {{ __('app.generated_by_paelo') }} — {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
