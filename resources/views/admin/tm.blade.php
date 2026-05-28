@extends('layouts.app-bo')


@section('title', __('menus.dashboard'))

@section('content')
<div class="main-content container-fluid">
    <h1>{{ __('menus.dashboard') }}</h1>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4 pb-8">
                        <h2 class="align-items-stretch">{{ __('menus.trainings') }}</h2>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-lg-4 d-flex align-items-stretch">
                            <div class="card w-100 position-relative overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-end justify-content-between">
                                        <div>
                                            <p class="card-subtitle">
                                                @if(optional(auth()->user()->role_user)->role_id == \App\Models\Role::CONTRACTOR_RESPONSIBLE_ROLE_ID && empty(auth()->user()->employer_id))
                                                <a href="#" type="button" class="btn d-flex bg-primary-subtle w-100 d-block text-primary" id="result-training-follow-up-link">
                                                    {{ __('menus.result_and_training_follow_up') }}
                                                </a>
                                                @else
                                                <a href="{{ route('assigned-training.filter', [$locale]) }}" type="button" class="btn d-flex bg-primary-subtle w-100 d-block text-primary ">
                                                    {{ __('menus.result_and_training_follow_up') }}
                                                </a>
                                                @endif
                                            </p>
                                        </div>
                                        <span class="text-success fw-normal">
                                            <span class="text-body fw-bold">{{ $assign_trainings }} </span> 
                                            ({{ ($assign_trainings*1)/100 }} %)
                                        </span>
                                    </div>
                                </div>
                                <div id="widgest-chart-1"></div>
                            </div>
                        </div>
                        @if(auth()->user()->role_user->role_id != 3 && auth()->user()->role_user->role_id != 8)
                        <div class="col-sm-6 col-lg-4 d-flex align-items-stretch">
                            <div class="card w-100 position-relative overflow-hidden">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-end justify-content-between mb-3">
                                        <div>
                                            <p class="card-subtitle">
                                                @if (in_array(auth()->user()->role_user->role_id, [1, 2, 5]))
                                                <a href="{{ route('dashboard.supervisor', [$locale]) }}" class="btn btn-info m-1">
                                                    <i class="ti ti-dashboard fs-4"></i>
                                                    {{ __('app.supervisor_dashboard') }}
                                                </a>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div id="widgest-chart-2" class="ms-n2"></div>
                                </div>
                            </div>
                        </div>
                        @endif
                        @if(auth()->user()->role_user->role->id != 6 && auth()->user()->role_user->role_id != 3 && auth()->user()->role_user->role_id != 8)
                        <div class="col-sm-6 col-lg-4 d-flex align-items-stretch">
                            <div class="card w-100 position-relative overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-end justify-content-between">
                                        <div>
                                            <p class="card-subtitle">
                                                @if (in_array(auth()->user()->role_user->role_id, [1, 2, 5]))
                                                <a href="{{ route('dashboard.itinerary-job', [$locale]) }}" class="btn btn-success m-1">
                                                    <i class="ti ti-gauge fs-4"></i>
                                                    {{ __('app.itinerary_job_dashboard') }} <br/> ({{ __('app.training_matrix') }})
                                                </a>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div id="widgest-chart-3"></div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @if(auth()->user()->role_user->role_id != 3 && auth()->user()->role_user->role_id != 8)
        <div class="col-12">
            <div class="card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4 pb-8">
                        <h2 class="align-items-stretch">{{ __('app.report') }}</h2>
                    </div>
                    <div class="row"> @if (in_array(auth()->user()->role_user->role_id, [1, 5]))
                        <div class="col-md-4 d-flex align-items-stretch">
                            <div class="card w-100 position-relative overflow-hidden border shadow-none mb-7 mb-lg-0">
                                <div class="card-body">
                                    <div id="widgest-chart-5"></div>
                                    <div class="d-flex align-items-end justify-content-between mt-7">
                                        <div>
                                            <p class="card-subtitle">
                                                <a href="{{ route('competency.list', [$locale]) }}" type="button" class="btn d-flex bg-primary-subtle w-100 d-block text-primary ">
                                                    {{ __('menus.competency_cards') }}
                                                </a>
                                            </p>
                                        </div>
                                        <span class="text-success fw-normal">
                                            <span class="text-body fw-bold">{{ $competancy_cards }} </span> 
                                            ({{ ($competancy_cards*1)/100 }} %)
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div> @endif
                        @if(auth()->user()->role_user->role->id != 6 && auth()->user()->role_user->role_id != 8)                           
                        <div class="col-md-4 d-flex align-items-stretch">
                            <div class="card w-100 position-relative overflow-hidden border shadow-none mb-7 mb-lg-0">
                                <div class="card-body">
                                    <div id="widgest-chart-6"></div>
                                    <div class="d-flex align-items-end justify-content-between mt-7">
                                        <div>
                                            <p class="card-subtitle">
                                                <a href="{{ route('training-report.list', [$locale]) }}" type="button" class="btn d-flex bg-primary-subtle w-100 d-block text-primary ">
                                                    {{ __('menus.statistics_and_training_reports') }}
                                                </a>
                                            </p>
                                        </div>
                                        <span class="text-success fw-normal">
                                            <span class="text-body fw-bold">{{ $training_reports }} </span> 
                                            ({{ ($training_reports*1)/100 }} %)
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Carte Utilisateurs : visible pour tous sauf role_id 3 --}}
        @if(auth()->user()->role_user->role_id != 3)
        <div class="col-12">
            <div class="card">
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-4 d-flex align-items-stretch">
                            <div class="card w-100 position-relative overflow-hidden border shadow-none mb-7 mb-lg-0">
                                <div class="card-body">
                                    <div id="current-years"></div>
                                    <div class="d-flex align-items-end justify-content-between mt-7">
                                        <div>
                                            <p class="card-subtitle">
                                                @if(optional(auth()->user()->role_user)->role_id == \App\Models\Role::CONTRACTOR_RESPONSIBLE_ROLE_ID && empty(auth()->user()->employer_id))
                                                <a href="#" type="button" class="btn d-flex bg-primary-subtle w-100 d-block text-primary" id="users-list-link">
                                                    {{ __('app.user') }}
                                                </a>
                                                @else
                                                <a href="{{ route('users.list', [$locale,0]) }}" type="button" class="btn d-flex bg-primary-subtle w-100 d-block text-primary ">
                                                    {{ __('app.user') }}
                                                </a>
                                                @endif
                                            </p>
                                        </div>
                                        <span class="text-success fw-normal">
                                            <span class="text-body fw-bold">{{ $users }} </span> 
                                            ({{ ($users*1)/100 }} %)
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>


@include('lib.profile-misconfiguration-modal')

<script>
document.addEventListener('DOMContentLoaded', function () {
    ['result-training-follow-up-link', 'users-list-link'].forEach(function (id) {
        var blockedLink = document.getElementById(id);
        if (blockedLink) {
            blockedLink.addEventListener('click', function (e) {
                e.preventDefault();
                if (typeof window.showProfileMisconfigurationModal === 'function') {
                    window.showProfileMisconfigurationModal();
                }
            });
        }
    });
});
</script>

<script>
// =====================================
// Current Year Chart
// =====================================

// Définir les options d'abord

document.addEventListener("DOMContentLoaded", function () {
var options = {
    series: [{{ $users ?? 0 }}, 55, {{ $users_temporary ?? 0 }}],
    labels: ["{{ __('app.user') }}", "Expanse","{{ __('app.user') }} {{ __('app.temporary') }}"],
    chart: {
        type: "donut",
        fontFamily: "inherit",
        foreColor: "#adb0bb",
    },
    plotOptions: {
        pie: {
            donut: {
                size: "89%",
                background: "transparent",
                labels: {
                    show: true,
                    name: {
                        show: true,
                        offsetY: 7,
                    },
                    value: {
                        show: false,
                    },
                    total: {
                        show: true,
                        label: "{{ $users }}",
                        fontSize: "20px",
                        fontWeight: "600",
                        color: "#5A6A85"
                    },
                },
            },
        },
    },
    dataLabels: {
        enabled: false,
    },
    stroke: {
        show: false,
    },
    legend: {
        show: false,
    },
    colors: ["var(--bs-primary)", "#EAEFF4", "var(--bs-secondary)"],
    tooltip: {
        theme: "dark",
        fillSeriesColor: false,
    },
};

// Ensuite, créer et rendre le graphique
var chart = new ApexCharts(document.querySelector("#current-years"), options);
chart.render();

// Fonction de changement de thème (si utilisée ailleurs)
function handleColorTheme(e) {
    document.documentElement.setAttribute("data-color-theme", e);
}
});
</script>


<!-- solar icons -->
<script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
<script src="../assets/libs/apexcharts/dist/apexcharts.min.js"></script>
<script src="../assets/js/widget/widgets-charts.js"></script>
@endsection