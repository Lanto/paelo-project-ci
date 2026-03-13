@extends('layouts.app-bo')
@section('title', __('inspection.inspection_stats'))

@section('content')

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
                        <div class="d-flex align-items-center justify-content-between gap-6 mb-2">
                            <a href="{{ route('user-inspections.index', [$locale]) }}" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <i class="ti ti-arrow-left fs-4"></i>
                                {{ __('app.back') ?? 'Back to Inspections' }}
                            </a>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <div class="card border-primary shadow-sm h-100">
                                <div class="card-body d-flex align-items-center h-100">
                                    <div class="me-3 d-flex align-items-center justify-content-center" style="min-width:48px;">
                                        <i class="ti ti-clipboard-list fs-2 text-primary"></i>
                                    </div>
                                    <div>
                                        <h3 class="fw-bold mb-1">{{ $inspectionsStats['completed'] ?? 0 }}</h3>
                                        <p class="mb-0 text-muted">{{ __('inspection.completed_inspections') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3 mb-md-0">
                            <div class="card border-success shadow-sm h-100">
                                <div class="card-body d-flex align-items-center h-100">
                                    <div class="me-3 d-flex align-items-center justify-content-center" style="min-width:48px;">
                                        <i class="ti ti-checklist fs-2 text-success"></i>
                                    </div>
                                    <div>
                                        <h3 class="fw-bold mb-1">{{ $inspectionsStats['non_conformities'] ?? 0 }}</h3>
                                        <p class="mb-0 text-muted">{{ __('inspection.non_conformities') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-warning shadow-sm h-100">
                                <div class="card-body d-flex align-items-center h-100">
                                    <div class="me-3 d-flex align-items-center justify-content-center" style="min-width:48px;">
                                        <i class="ti ti-alert-triangle fs-2 text-warning"></i>
                                    </div>
                                    <div>
                                        <h3 class="fw-bold mb-1">{{ $inspectionsStats['pending_inspections'] ?? 0 }}</h3>
                                        <p class="mb-0 text-muted">{{ __('inspection.pending_inspections') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Tableau 1 : inspections complétées --}}
                    <div class="mb-4">
                        <h5 class="mb-3">{{ __('inspection.completed_inspections') }}</h5>
                        <div class="row mb-3 g-2">
                            <div class="col-md-4">
                                <input type="text" id="filter-inspection-name" class="form-control"
                                       placeholder="{{ __('inspection.inspection_name') }}">
                            </div>
                            <div class="col-md-4">
                                <input type="text" id="filter-user-name" class="form-control"
                                       placeholder="{{ __('inspection.user_name') }}">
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
                                </tr>
                                </thead>
                                <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($userInspections->where('status', 'Completed') as $inspection)
                                    <tr style="vertical-align: middle"
                                    data-inspection="{{ strtolower($inspection->inspection?->inspection_name ?? '') }}"
                                    data-user="{{ strtolower(trim(($inspection->user->fname ?? '') . ' ' . ($inspection->user->lname ?? ''))) }}">
                                        <td>{{ $inspection->inspection?->inspection_name ?? '-' }}</td>
                                        <td>{{ $inspection->user ? $inspection->user->fname . ' ' . $inspection->user->lname : '-' }}</td>
                                        <td>{{ $inspection->employee_name ?? '-' }}</td>
                                        <td>{{ $inspection->inspection_date ? $inspection->inspection_date->format('Y-m-d') : '-' }}</td>
                                        <td>{{ $inspection->status }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <h5 class="mt-4 mb-3">{{ __('inspection.non_conformities') }} ({{ __('inspection.not_resolved') }})</h5>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                            <tr>                               
                                <th>{{ __('inspection.inspections') }}</th>
                                <th>{{ __('inspection.table.level_name') }}</th>
                                <th>{{ __('inspection.table.location_name') }}</th>
                                <th>{{ __('inspection.table.component_name') }}</th>
                                <th>{{ __('inspection.table.details_name') }}</th>
                                <th>{{ __('inspection.observation_date') }}</th>
                                <th>{{ __('inspection.deadline_date') }}</th>
                                <th>{{ __('inspection.responsible') }}</th>
                                <th>{{ __('inspection.status') }}</th>
                            </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($userInspections->filter(fn($i) => ($i->nonConformities->isNotEmpty() && $i->where('status', 'Assigned'))) as $inspection)
                                    <tr style="vertical-align: middle">
                                        <td>{{ $inspection->inspection?->inspection_name ?? '-' }}</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="row">
                        <div class="col-12 mt-3">
                            {{-- {{ $inspections->links() }} --}}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@push('scripts')
<script>
    function applyFilters() {
        console.log('we are here');
        const inspectionFilter = document.getElementById('filter-inspection-name').value.toLowerCase().trim();
        const userFilter = document.getElementById('filter-user-name').value.toLowerCase().trim();
        document.querySelectorAll('#table-completed-inspections tbody tr').forEach(function (row) {
            const inspection = row.dataset.inspection ?? '';
            const user = row.dataset.user ?? '';
            const matchInspection = inspection.includes(inspectionFilter);
            const matchUser = user.includes(userFilter);
            row.style.display = (matchInspection && matchUser) ? '' : 'none';
        });
    }
    document.getElementById('filter-inspection-name').addEventListener('input', applyFilters);
    document.getElementById('filter-user-name').addEventListener('input', applyFilters);
</script>
@endpush
