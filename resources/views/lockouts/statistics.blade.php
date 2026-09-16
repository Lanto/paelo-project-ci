@extends('layouts.app-bo')
@section('title', __('lockouts.statistics'))

@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="material-symbols-light:analytics-outline"></iconify-icon>
                            {{ __('lockouts.statistics') }}
                        </h4>
                        <p class="text-muted">{{ __('lockouts.statistics_description') }}</p>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6 mb-2">
                        <a href="{{ route('lockouts.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __('app.back') }}
                        </a>
                    </div>
                </div>

                <!-- Informations sur la compagnie -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="alert alert-info">
                            <h6 class="alert-heading">
                                <iconify-icon icon="material-symbols-light:business-outline"></iconify-icon>
                                {{ __('lockouts.company_statistics') }}
                            </h6>
                            <p class="mb-0">
                                <strong>{{ __('lockouts.company') }}:</strong> {{ $company->name ?? 'N/A' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Statistiques principales -->
                <div class="row">
                    <!-- Nombre de fiches -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="mb-0">{{ $statistics['lockouts_count'] }}</h3>
                                        <p class="mb-0">{{ __('lockouts.lockouts_count') }}</p>
                                        <a href="{{ route('lockouts.index', [app()->getLocale()]) }}" class="btn btn-light btn-sm mt-2">
                                            {{ __('lockouts.view_lockouts') }}
                                            <i class="ti ti-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                    <div class="align-self-center">
                                        <iconify-icon icon="material-symbols-light:description-outline" style="font-size: 2rem;"></iconify-icon>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Nombre de dispositifs -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="mb-0">{{ $statistics['devices_count'] }}</h3>
                                        <p class="mb-0">{{ __('lockouts.devices_count') }}</p>
                                        <a href="{{ route('devices.index', [app()->getLocale()]) }}" class="btn btn-light btn-sm mt-2">
                                            {{ __('lockouts.view_devices') }}
                                            <i class="ti ti-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                    <div class="align-self-center">
                                        <iconify-icon icon="material-symbols-light:devices-outline" style="font-size: 2rem;"></iconify-icon>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Nombre de mécanismes -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="mb-0">{{ $statistics['mechanisms_count'] }}</h3>
                                        <p class="mb-0">{{ __('lockouts.mechanisms_count') }}</p>
                                        <a href="{{ route('mechanisms.index', [app()->getLocale()]) }}" class="btn btn-light btn-sm mt-2">
                                            {{ __('lockouts.view_mechanisms') }}
                                            <i class="ti ti-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                    <div class="align-self-center">
                                        <iconify-icon icon="material-symbols-light:settings-outline" style="font-size: 2rem;"></iconify-icon>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Nombre de notes -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="mb-0">{{ $statistics['notes_count'] }}</h3>
                                        <p class="mb-0">{{ __('lockouts.notes_count') }}</p>
                                        <a href="{{ route('notes.index', [app()->getLocale()]) }}" class="btn btn-light btn-sm mt-2">
                                            {{ __('lockouts.view_notes') }}
                                            <i class="ti ti-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                    <div class="align-self-center">
                                        <iconify-icon icon="material-symbols-light:note-outline" style="font-size: 2rem;"></iconify-icon>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistiques secondaires -->
                <div class="row">
                    <!-- Nombre d'énergies -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card bg-danger text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="mb-0">{{ $statistics['energies_count'] }}</h3>
                                        <p class="mb-0">{{ __('lockouts.energies_count') }}</p>
                                        <a href="{{ route('energies.index', [app()->getLocale()]) }}" class="btn btn-light btn-sm mt-2">
                                            {{ __('lockouts.view_energies') }}
                                            <i class="ti ti-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                    <div class="align-self-center">
                                        <iconify-icon icon="material-symbols-light:bolt-outline" style="font-size: 2rem;"></iconify-icon>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Nombre de métiers -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card bg-secondary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="mb-0">{{ $statistics['trades_count'] }}</h3>
                                        <p class="mb-0">{{ __('lockouts.trades_count') }}</p>
                                        <a href="{{ route('trades.index', [app()->getLocale()]) }}" class="btn btn-light btn-sm mt-2">
                                            {{ __('lockouts.view_trades') }}
                                            <i class="ti ti-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                    <div class="align-self-center">
                                        <iconify-icon icon="material-symbols-light:work-outline" style="font-size: 2rem;"></iconify-icon>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Nombre de positions -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card" style="background: linear-gradient(135deg, #205975 0%, #205975 100%); color: #fff;">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="mb-0 text-white">{{ $statistics['positions_count'] }}</h3>
                                        <p class="mb-0">{{ __('lockouts.positions_count') }}</p>
                                        <a href="{{ route('positions.index', [app()->getLocale()]) }}" class="btn btn-light btn-sm mt-2">
                                            {{ __('lockouts.view_positions') }}
                                            <i class="ti ti-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                    <div class="align-self-center">
                                        <iconify-icon icon="ep:place" style="font-size: 2rem;"></iconify-icon>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Nombre d'instructions -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card bg-light text-dark">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="mb-0">{{ $statistics['instructions_count'] }}</h3>
                                        <p class="mb-0">{{ __('lockouts.instructions_count') }}</p>
                                        <a href="{{ route('instructions.index', [app()->getLocale()]) }}" class="btn btn-light btn-sm mt-2">
                                            {{ __('lockouts.view_instructions') }}
                                            <i class="ti ti-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                    <div class="align-self-center">
                                        <iconify-icon icon="material-symbols-light:list-alt-outline" style="font-size: 2rem;"></iconify-icon>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Graphique en secteurs des statuts -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <iconify-icon icon="material-symbols-light:pie-chart-outline"></iconify-icon>
                                    {{ __('lockouts.status_distribution') }}
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-8">
                                        <canvas id="statusPieChart" width="400" height="200"></canvas>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="chart-legend">
                                            @if(count($chartData['labels']) > 0)
                                                @foreach($chartData['labels'] as $index => $label)
                                                    <div class="d-flex align-items-center mb-2">
                                                        <div class="legend-color" style="width: 20px; height: 20px; background-color: {{ $chartData['colors'][$index] }}; border-radius: 3px; margin-right: 10px;"></div>
                                                        <span class="legend-label">{{ $label }}</span>
                                                        <span class="legend-count ms-auto fw-bold">{{ $chartData['data'][$index] }}</span>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="text-muted text-center">
                                                    <iconify-icon icon="material-symbols-light:info-outline"></iconify-icon>
                                                    <p class="mb-0">{{ __('lockouts.no_data_available') }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <iconify-icon icon="material-symbols-light:pie-chart-outline"></iconify-icon>
                                {{ __('lockouts.status_distribution_by_department') }}
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach($departments as $department)
                                    <div class="col-lg-3 mb-4">
                                        <div class="card h-100">
                                            <div class="card-header py-2">
                                                <h6 class="mb-0">
                                                    <iconify-icon icon="mdi:office-building"></iconify-icon>
                                                    {{ $department->name }} ({{ \App\Models\Lockouts::where('department_id', $department->id)->where('company_id', $company->id)->count() }} fiches)
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="chart-container" style="position: relative; height: 200px; width: 100%;">
                                                    <canvas id="statusPieChartByDepartment_{{ $department->id }}"></canvas>
                                                </div>
                                                <div class="chart-legend mt-3">
                                                    @php
                                                        $deptChart = $departmentCharts[$department->id] ?? ['labels'=>[], 'data'=>[], 'colors'=>[]];
                                                    @endphp
                                                    @if(count($deptChart['labels']) > 0)
                                                        @foreach($deptChart['labels'] as $index => $label)
                                                            <div class="d-flex align-items-center mb-2">
                                                                <div class="legend-color" style="width: 20px; height: 20px; background-color: {{ $deptChart['colors'][$index] ?? '#ccc' }}; border-radius: 3px; margin-right: 10px;"></div>
                                                                <span class="legend-label">{{ $label }}</span>
                                                                <span class="legend-count ms-auto fw-bold">{{ $deptChart['data'][$index] }}</span>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <div class="text-muted text-center">
                                                            <iconify-icon icon="material-symbols-light:info-outline"></iconify-icon>
                                                            <p class="mb-0">{{ __('lockouts.no_data_available') }}</p>   
                                                        </div>
                                                    @endif
                                                </div>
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
    </section>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Configuration des charts par département
        const departmentChartsData = @json($departmentCharts);
        const departments = @json($departments);
        
        // Créer les charts de manière optimisée avec délai pour éviter les conflits de rendu
        departments.forEach(function(department, index) {
            setTimeout(function() {
                const ctx = document.getElementById('statusPieChartByDepartment_' + department.id);
                if (!ctx) return;
                
                const chartData = departmentChartsData[department.id];
                if (!chartData || !chartData.labels || chartData.labels.length === 0) {
                    return;
                }
                
                new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: chartData.labels,
                        datasets: [{
                            data: chartData.data,
                            backgroundColor: chartData.colors,
                            borderColor: '#fff',
                            borderWidth: 2,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        animation: {
                            duration: 800,
                            easing: 'easeInOutQuart'
                        }
                    }
                });
            }, index * 100); // Délai de 100ms entre chaque chart
        });
    });
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('statusPieChart');
        
        if (!ctx) {
            console.error('Canvas element not found');
            return;
        }
        
        const chartData = {
            labels: @json($chartData['labels']),
            datasets: [{
                data: @json($chartData['data']),
                backgroundColor: @json($chartData['colors']),
                borderColor: '#fff',
                borderWidth: 2,
                hoverOffset: 4
            }]
        };
        
        // Debug: afficher les données dans la console
        console.log('Chart data:', chartData);
        
        // Vérifier si on a des données
        if (chartData.labels.length === 0 || chartData.datasets[0].data.length === 0) {
            console.warn('No data available for chart');
            ctx.getContext('2d').fillText('Aucune donnée disponible', 10, 50);
            return;
        }
        
        const config = {
            type: 'pie',
            data: chartData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false // On utilise notre légende personnalisée
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        };
        
        try {
            new Chart(ctx, config);
            console.log('Chart created successfully');
        } catch (error) {
            console.error('Error creating chart:', error);
        }
    });
</script>

<style>
.chart-legend {
    padding: 20px 0;
}

.legend-color {
    border: 1px solid #dee2e6;
}

@media print {
    .btn, .d-flex.justify-content-between:last-child {
        display: none !important;
    }
    
    .card {
        border: 1px solid #000 !important;
        box-shadow: none !important;
    }
    
    .bg-primary, .bg-success, .bg-warning, .bg-info, 
    .bg-danger, .bg-secondary, .bg-dark, .bg-light {
        background-color: #f8f9fa !important;
        color: #000 !important;
        border: 1px solid #dee2e6 !important;
    }
    
    #statusPieChart {
        max-width: 300px !important;
        max-height: 300px !important;
    }
}
</style>
@endsection
