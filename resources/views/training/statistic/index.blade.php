@extends('layouts.app-bo')
@section('title', __("menus.trainings_statistics"))
@section('content')
<style>
    #carouselExampleControls .card {
        margin-bottom: 15px;
        /* Ajustez la marge si nécessaire */
        height: 100%;
        /* Assure que les cartes ont une hauteur égale */
    }

    .info-box {
        background-color: #fff3cd;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 10px;
    }

    .legend-box {
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 10px;
    }

    .legend-box span {
        display: inline-block;
        width: 20px;
        height: 20px;
        margin-right: 5px;
        border-radius: 50%;
    }

    .legend-box .nothing-assigned {
        background-color: #0000ff;
    }

    .legend-box .not-started {
        background-color: #ff0000;
    }

    .legend-box .in-progress {
        background-color: #ffbf00;
    }

    .legend-box .all-done {
        background-color: #00ff00;
    }

    .notAllowed {
        cursor: not-allowed;
        box-shadow: none;
        pointer-events: none;
    }

    .notAllowed:hover {
        transform: none;
        box-shadow: none;
    }

    .card {
        border: 1px solid #ccc;
        border-radius: 5px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    /*
    .card:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
    */

    .card img {
        border-radius: 5px 5px 0 0;
        object-fit: cover;
        height: 200px;
        width: 100%;
    }

    .card.logo-img img {
        width: unset;
    }

    .card-body {
        padding: 10px;
    }

    .grp-company {
        width: auto;
        height: auto !important;
    }

    /* Logo parent (haut de page) */
    .logo-parent-img {
        max-height: 120px;
        width: auto;
        object-fit: contain;
    }

    /* Logos des companies du groupe (cartes du bas) */
    .logo-group-company {
        max-height: 100px;
        max-width: 100%;
        width: auto;
        object-fit: contain;
    }
</style>
<div class="main-content container-fluid">
    <div class="text-center mb-4">
        <h2>
            {{ __("menus.trainings_statistics") }}
            @if ($filter_company_id)
            [{{ __('users.company') }} : {{ $company_list[$filter_company_id]->name ?? '' }}]
            @else
            [{{ __('users.global') }}]
            @endif
        </h2>
    </div>
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('statistic-training.index', $locale) }}" method="GET">
                <div class="row">
                    <div class="col-lg-12 row">
                        <div class="col-lg-3 mt-3 text-center">
                            <h4>{{ __('app.filters') }}</h4>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-floating">
                                <select class="form-select" id="year" name="filter_year" aria-label="{{ __('users.year') }}" onchange="this.form.submit()">
                                    <option value="">[{{ __('app.all') }}]</option>
                                    @foreach ($year_list as $key => $val)
                                    <option value="{{ $key }}" {{ $key == $filter_year ? 'selected' : '' }}>{{ $val }}</option>
                                    @endforeach
                                </select>
                                <label for="year">{{ __('users.year') }}</label>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-floating">
                                <select class="form-select" id="month" name="filter_month" aria-label="{{ __('calendar.month') }}" onchange="this.form.submit()">
                                    <option value="">[{{ __('app.all') }}]</option>
                                    @foreach ($month_list as $key => $val)
                                    <option value="{{ $key }}" {{ $key == $filter_month ? 'selected' : '' }}>{{ $val }}</option>
                                    @endforeach
                                </select>
                                <label for="month">{{ __('calendar.month') }}</label>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-floating">
                                <select class="form-select" id="company_id" name="filter_company_id" aria-label="{{ __('app.company') }}" onchange="this.form.submit()">
                                    <option value="">[{{ __('users.global') }}]</option>
                                    @foreach ($company_list as $company)
                                    <option value="{{ $company->id }}" {{ $company->id == $filter_company_id ? 'selected' : '' }}>{{ $company->name }}</option>
                                    @endforeach
                                </select>
                                <label for="company_id">{{ __('app.company') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-7">
            <div class="card uncover-exciting-enhancements notAllowed-xxx" style="height: 100%;">
                <div class="card-body position-relative z-1 row p-3">
                    <div class="col-xl-7 col-xxl-10">
                        <div class="row gap-2">
                            <div class="col-md-10">
                                <div class="ms-n3" id="training-chart-area-spline"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="row">
                <div class="col-md-12">
                    <div class="card logo-img" style="cursor: unset">
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center py-3" style="min-height: 140px;">
                                <img
                                    src="{{ $parent_company && $parent_company->logo ? Storage::url($parent_company->logo) : url('assets/images/logos/dark-logo.svg') }}"
                                    alt="{{ $parent_company->name ?? 'Logo' }}"
                                    class="dark-logo logo-parent-img" />
                                <img
                                    src="{{ $parent_company && $parent_company->logo2 ? Storage::url($parent_company->logo2) : url('assets/images/logos/light-logo.svg') }}"
                                    alt="{{ $parent_company->name ?? 'Logo' }}"
                                    class="light-logo logo-parent-img" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="card logo-img" style="cursor: unset">
                        <div class="card-body">
                            <div class="brand-logo d-flex justify-content-center text-center mt-3">
                                <h1 class="text-primary">{{ __('admin.total_duration_all_companies') }}</h1>
                            </div>
                            <div class="mt-3 mb-3">
                                <button type="button" class="btn d-flex bg-secondary-subtle w-100 d-block text-secondary fs-7">
                                    <span class="fs-7">{{ __('admin.total_hours') }}</span>
                                    <span class="badge ms-auto text-bg-secondary fs-7">{{ $duration_all_company }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-lg-3">
            <div class="card logo-img" style="cursor: unset">
                <div class="card-body">
                    @php $i = 0; @endphp
                    @foreach ($training_statistic as $key => $val)
                    @php $color = $color_training_statistic[$i]; @endphp
                    <div class="mt-4 mb-4" data-bs-toggle-tooltip="{{ __('menus.assign_trainings') }}">
                        <button type="button" class="btn d-flex bg-{{ $color }}-subtle w-100 d-block text-{{ $color }}">
                            <span>{{ $key }}</span>
                            <span class="badge ms-auto text-bg-{{ $color }}">{{ $val }}</span>
                        </button>
                    </div>
                    @php $i++; @endphp
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-lg-9">
            <div class="card logo-img" style="cursor: unset">
                <div class="card-body">
                    <div class="ms-n3" id="training-chart-bar"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="card logo-img" style="cursor: unset">
                <div class="card-body">
                    <div class="row">
                        @foreach($groups_companies as $company_line)
                        @php $training_stats_graph_c = $training_stats_graph_company[$company_line->id]; @endphp
                        <div class="col-sm-12 col-xxl-6 mt-3">
                            <div class="card overflow-hidden rounded-2 border">
                                <div class="position-relative row border-bottom">
                                    <div class="col-md-7 d-flex align-items-center justify-content-center bg-light" style="min-height: 120px; max-height: 120px; overflow: hidden;">
                                        <img
                                            src="{{ $company_line && $company_line->logo ? Storage::url($company_line->logo) : url('assets/images/logos/dark-logo.svg') }}"
                                            alt="{{ $company_line->name }}"
                                            class="dark-logo logo-group-company" />
                                        <img
                                            src="{{ $company_line && $company_line->logo2 ? Storage::url($company_line->logo2) : url('assets/images/logos/light-logo.svg') }}"
                                            alt="{{ $company_line->name }}"
                                            class="light-logo logo-group-company" />
                                    </div>
                                    <div class="col-md-5 text-start d-flex align-items-center">
                                        <h2 class="mt-4">
                                            {{ $company_line->name }}
                                        </h2>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="card-body pt-3 p-4 ">
                                            <button type="button" class="btn d-flex bg-primary-subtle w-100 d-block text-primary mt-1">
                                                <span class="">{{ __('admin.total_hours') }}</span>
                                                <span class="badge ms-auto text-bg-primary">{{ $training_stats_graph_c['duration'] }}</span>
                                            </button>
                                            <button type="button" class="btn d-flex bg-secondary-subtle w-100 d-block text-secondary mt-1">
                                                <span class="">{{ __('admin.percentage_of_total_hours') }}</span>
                                                <span class="badge ms-auto text-bg-secondary">{{ $duration_all_company ? round(($training_stats_graph_c['duration'] / $duration_all_company) * 100, 2) : 0 }}%</span>
                                            </button>
                                            <button type="button" class="btn d-flex bg-info-subtle w-100 d-block text-info mt-1">
                                                <span class="">{{ __('menus.assign_trainings') }}</span>
                                                <span class="badge ms-auto text-bg-info">{{ $training_stats_graph_c['assigned'] }}</span>
                                            </button>
                                            <button type="button" class="btn d-flex bg-success-subtle w-100 d-block text-success mt-1">
                                                <span class="">{{ __('users.completed_trainings') }}</span>
                                                <span class="badge ms-auto text-bg-success">{{ $training_stats_graph_c['completed'] }}</span>
                                            </button>
                                            <button type="button" class="btn d-flex bg-warning-subtle w-100 d-block text-warning mt-1">
                                                <span class="">{{ __('app.in_progress_training') }}</span>
                                                <span class="badge ms-auto text-bg-warning">{{ $training_stats_graph_c['in_progress'] }}</span>
                                            </button>
                                            <button type="button" class="btn d-flex bg-danger-subtle w-100 d-block text-danger mt-1">
                                                <span class="">{{ __('app.not_started_training') }}</span>
                                                <span class="badge ms-auto text-bg-danger">{{ $training_stats_graph_c['not_started'] }}</span>
                                            </button>
                                            <button type="button" class="btn d-flex bg-dark-subtle w-100 d-block text-dark mt-1">
                                                <span class="">{{ __('users.users') }}</span>
                                                <span class="badge ms-auto text-bg-dark">{{ $training_stats_graph_c['users'] }} / {{ $company_line->max_users }}</span>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <br /><br />
                                        <div id="chart-pie-simple-{{ $company_line->id }}"></div>
                                    </div>
                                    <script>
                                        document.addEventListener("DOMContentLoaded", function() {
                                            let completed  = {{ (int)$training_stats_graph_c['completed'] }};
                                            let in_progress = {{ (int)$training_stats_graph_c['in_progress'] }};
                                            let not_started = {{ (int)$training_stats_graph_c['not_started'] }};
                                            let hasData = completed || in_progress || not_started;
                                            var options_simple = {
                                                series: [
                                                    completed,
                                                    in_progress,
                                                    not_started,
                                                    hasData ? 0 : 0.01
                                                ],
                                                chart: {
                                                    fontFamily: "inherit",
                                                    width: "100%",
                                                    type: "pie",
                                                },
                                                colors: [
                                                    "var(--bs-success)",
                                                    "var(--bs-warning)",
                                                    "var(--bs-danger)",
                                                    "var(--bs-dark)",
                                                ],
                                                labels: [
                                                    "{{ __('users.completed_trainings') }}",
                                                    "{{ __('app.in_progress_training') }}",
                                                    "{{ __('app.not_started_training') }}",
                                                    "{{ __('users.no_training_found') }}"
                                                ],
                                                responsive: [{
                                                    options: {
                                                        chart: { width: 200 },
                                                        legend: { position: "bottom" },
                                                    },
                                                }],
                                                legend: {
                                                    labels: { colors: "#a1aab2" },
                                                    position: 'bottom',
                                                    horizontalAlign: 'center',
                                                    show: false,
                                                },
                                                dataLabels: {
                                                    enabled: true,
                                                    formatter: function(val, opts) {
                                                        return Math.round(val) + '%';
                                                    }
                                                },
                                                tooltip: {
                                                    y: {
                                                        formatter: function(value) {
                                                            return Math.round(value);
                                                        }
                                                    }
                                                },
                                                plotOptions: {
                                                    pie: {
                                                        donut: { labels: { show: false } }
                                                    }
                                                }
                                            };

                                            var chart_pie_simple = new ApexCharts(
                                                document.querySelector("#chart-pie-simple-{{ $company_line->id }}"),
                                                options_simple
                                            );
                                            chart_pie_simple.render();
                                        });
                                    </script>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Javascript -->
<script type="text/javascript">
    $(function() {

        training_chart_area_spline();

        training_chart_bar();
    });

    // training_chart_area_spline
    function training_chart_area_spline() {
        const bsPrimary = getComputedStyle(document.documentElement).getPropertyValue('--bs-primary').trim();
        const bsInfo = getComputedStyle(document.documentElement).getPropertyValue('--bs-info').trim();
        const bsWarning = getComputedStyle(document.documentElement).getPropertyValue('--bs-warning').trim();
        const bsDanger = getComputedStyle(document.documentElement).getPropertyValue('--bs-danger').trim();
        const bsSuccess = getComputedStyle(document.documentElement).getPropertyValue('--bs-success').trim();
        const dates = <?= json_encode($training_stats_graph['date']) ?>;
        const durations = <?= json_encode($training_stats_graph['duration']) ?>;
        var options_spline = {
            series: [{
                    name: "{{ __('menus.assign_trainings') }}",
                    data: <?= json_encode($training_stats_graph['assigned']) ?>,
                },
                {
                    name: "{{ __('users.completed_trainings') }}",
                    data: <?= json_encode($training_stats_graph['completed']) ?>,
                },
                {
                    name: "{{ __('app.in_progress_training') }}",
                    data: <?= json_encode($training_stats_graph['in_progress']) ?>,
                },
                {
                    name: "{{ __('app.not_started_training') }}",
                    data: <?= json_encode($training_stats_graph['not_started']) ?>,
                },
            ],
            chart: {
                fontFamily: "inherit",
                height: 350,
                type: "area",
                toolbar: {
                    show: false,
                },
            },
            grid: {
                show: true,
            },
            colors: [bsInfo, bsSuccess, bsWarning, bsDanger],
            dataLabels: {
                enabled: true,
            },
            stroke: {
                curve: "smooth",
            },
            xaxis: {
                categories: <?= json_encode($training_stats_graph['date']) ?>,
                labels: {
                    style: {
                        colors: bsPrimary,
                    },
                },
            },
            yaxis: {
                labels: {
                    style: {
                        colors: bsPrimary,
                    },
                },
            },
            tooltip: {
                x: {
                    formatter: function(val) {
                        val = val - 1;
                        return dates[val] + ", {{ __('users.timespent') }}: " + secondsToTime(durations[val]) + "";
                    }
                },
                theme: "dark",
            },
            legend: {
                labels: {
                    colors: [bsInfo, bsSuccess, bsWarning, bsDanger],
                },
            },
        };

        var chart_area_spline = new ApexCharts(document.querySelector("#training-chart-area-spline"), options_spline);
        chart_area_spline.render();
    }

    // training_chart_bar
    function training_chart_bar() {
        const primary = getComputedStyle(document.documentElement).getPropertyValue('--bs-primary').trim();
        const info = getComputedStyle(document.documentElement).getPropertyValue('--bs-info').trim();
        const warning = getComputedStyle(document.documentElement).getPropertyValue('--bs-warning').trim();
        const danger = getComputedStyle(document.documentElement).getPropertyValue('--bs-danger').trim();
        const success = getComputedStyle(document.documentElement).getPropertyValue('--bs-success').trim();
        const secondary = getComputedStyle(document.documentElement).getPropertyValue('--bs-secondary').trim();
        const colors = <?= str_replace('"', '', json_encode(array_values($color_training_statistic))) ?>;
        var options_basic = {
            series: [{
                name: '{{ __("app.total") }}',
                data: <?= json_encode(array_values($training_statistic)) ?>,
            }, ],
            chart: {
                fontFamily: "inherit",
                type: "bar",
                height: 535,
                toolbar: {
                    show: false,
                },
            },
            grid: {
                borderColor: "transparent",
                show: true,
            },
            colors: colors,
            plotOptions: {
                bar: {
                    horizontal: false,
                    distributed: true
                },
            },
            dataLabels: {
                enabled: false,
            },
            xaxis: {
                categories: <?= json_encode(array_keys($training_statistic)) ?>,
                labels: {
                    style: {
                        colors: colors,
                    },
                },
            },
            yaxis: {
                labels: {
                    style: {
                        colors: colors,
                    },
                },
            },
            tooltip: {
                theme: "dark",
            },
            legend: {
                position: 'top',
                horizontalAlign: 'center',
                show: false
            },
        };

        var chart_bar_basic = new ApexCharts(document.querySelector("#training-chart-bar"), options_basic);
        chart_bar_basic.render();
    }

    // secondsToTime
    function secondsToTime(sec) {
        let hours = Math.floor(sec / 3600);
        let minutes = Math.floor((sec % 3600) / 60);
        let seconds = sec % 60;

        return [
            hours.toString().padStart(2, '0'),
            minutes.toString().padStart(2, '0'),
            seconds.toString().padStart(2, '0')
        ].join(':');
    }
</script>
@endsection