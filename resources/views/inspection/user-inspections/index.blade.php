@extends('layouts.app-bo')
@section('title', __('inspection.my_inspections'))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        @if(request()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="ti ti-check fs-4 me-2"></i>
            {{ request()->get('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
       @if(Auth::user()->role_user->role_id == \App\Models\Role::SUPER_TRAINER_ROLE_ID)
        <div class="mb-4 d-flex justify-content-end gap-2">
            <div class="d-flex w-100">
                <div class="me-auto">
                    <a href="{{ route('inspections.index', [$locale]) }}" class="btn btn-primary d-inline-flex align-items-center gap-1 fs-3 py-2 px-9">
                        <i class="ti ti-file-text fs-4"></i>
                        {{ __('inspection.inspection_reports_management') }}
                    </a>
                </div>
                <div class="ms-auto">
                    <a href="{{ route('user-inspections.stats', [$locale]) }}" class="btn btn-secondary d-inline-flex align-items-center gap-1 fs-3 py-2 px-9">
                        <i class="ti ti-chart-bar fs-4"></i>
                        {{ __('inspection.inspection_stats') }}
                    </a>
                </div>
            </div>
        </div>
       @endif
        <!-- Tableau des inspections vierges -->
        <div class="card mb-4" id="user-inspections-blank">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="material-symbols-light:inspection-outline"></iconify-icon>
                            {{ __("inspection.blank_inspections") }}
                        </h4>
                        <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ $blank_inspections->count() }}</b> {{ __('inspection.inspection_items') }}</div>
                    </div>
                </div>
                <div class="{{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }}">
                        <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th>{{ __("inspection.inspections") }}</th>
                                <th>{{ __('inspection.periodicity') }}</th>
                                <th>{{ __('inspection.expiration_date') }}</th>
                                <th class="sticky-search-button table-actions">{{ __("app.actions") }}</th>
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @forelse ($blank_inspections as $user_inspection)
                            <tr style="vertical-align: middle" data-user-inspection-id="{{ $user_inspection->id }}">
                                <td>{{ $user_inspection->inspection->inspection_name }}</td>
                                <td>{{ $user_inspection->periodicity == 1 ? __('inspection.monthly') : __('inspection.quarterly') }}</td>
                                <td>{{ $user_inspection->expiration_date ? $user_inspection->expiration_date->format('Y-m-d') : '-' }}</td>
                                <td class="sticky-search-button">
                                    <a href="{{ route('inspections.show-all-details', [$locale, 'inspection' => $user_inspection->inspection]) }}" class="text-primary view" title="{{ __('inspection.inspection_all_details') }}">
                                        <i class="ti ti-list-check fs-5 text-info" title="{{ __('inspection.inspection_all_details') }}"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center">{{ __('inspection.no_blank_inspections') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tableau des inspections à compléter -->
        <div class="card" id="user-inspections-to-complete">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="material-symbols-light:inspection-outline"></iconify-icon>
                            {{ __("inspection.inspections_to_complete_and_close") }}
                        </h4>
                        <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ $inspections_to_complete->count() }}</b> {{ __('inspection.inspection_items') }}</div>
                    </div>
                </div>

                <form method="GET" action="{{ route('user-inspections.index', [$locale]) }}" class="row g-4 align-items-end mb-3">
                    <div class="col-auto">
                        <label class="form-label mb-1">{{ __('app.year') }}</label>
                        <select name="year" class="form-select" onchange="this.form.submit()">
                            <option value="">{{ __('app.all') }}</option>
                            @foreach($availableYears as $year)
                                <option value="{{ $year }}" @selected($filterYear === $year)>{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <label class="form-label mb-1">{{ __('app.month') }}</label>
                        <select name="month" class="form-select" onchange="this.form.submit()">
                            <option value="">{{ __('app.all') }}</option>
                            @foreach(range(1, 12) as $m)
                                <option value="{{ $m }}" @selected($filterMonth === $m)>
                                    {{ ucfirst(\Carbon\Carbon::create()->month($m)->translatedFormat('F')) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <label class="form-label mb-1">{{ __('inspection.status') }}</label>
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">{{ __('app.all') }}</option>
                            <option value="completed" @selected(strtolower($filterStatus ?? '') === 'completed')>{{ __('inspection.completed') }}</option>
                            <option value="closed" @selected(strtolower($filterStatus ?? '') === 'closed')>{{ __('inspection.closed') }}</option>
                        </select>
                    </div>
                    @if($filterYear || $filterMonth || $filterStatus)
                    <div class="col-auto">
                        <a href="{{ route('user-inspections.index', [$locale]) }}" class="btn btn-outline-secondary">
                            <i class="ti ti-x"></i> {{ __('app.reset') }}
                        </a>
                    </div>
                    @endif
                </form>
                <div class="{{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }}">
                        <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th>{{ __("inspection.inspections") }}</th>
                                <th>{{ __('inspection.assigned_date') }}</th>   
                                <th>{{ __('inspection.last_modified_date') }}</th>
                                <th>{{ __('inspection.expiration_date') }}</th>
                                <th>{{ __('inspection.status') }}</th>
                                <th class="sticky-search-button table-actions">{{ __("app.actions") }}</th>
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @forelse ($inspections_to_complete as $user_inspection)
                            <tr style="vertical-align: middle" data-user-inspection-id="{{ $user_inspection->id }}">
                                <td>{{ $user_inspection->inspection->inspection_name }}</td>
                                <td>{{ $user_inspection->assigned_date ? $user_inspection->assigned_date->format('Y-m-d') : '-' }}</td>
                                <td>{{ $user_inspection->updated_at ? $user_inspection->updated_at->format('Y-m-d') : ($user_inspection->assigned_date ? $user_inspection->assigned_date->format('Y-m-d') : '-') }}</td>
                                <td>{{ $user_inspection->expiration_date ? $user_inspection->expiration_date->format('Y-m-d') : '-' }}</td>
                                <td>
                                    @if(strtolower($user_inspection->status) === 'completed')
                                        <span class="badge bg-success">
                                            {{ __('inspection.' . strtolower($user_inspection->status)) }}
                                        </span>
                                    @elseif(strtolower($user_inspection->status) === 'closed')
                                        <span class="badge bg-danger">
                                            {{ __('inspection.' . strtolower($user_inspection->status)) }}
                                        </span>
                                    @else
                                        {{ __('inspection.' . strtolower($user_inspection->status)) }}
                                    @endif
                                </td>
                                <td class="sticky-search-button">
                                    @if($user_inspection->status == 'Completed' || $user_inspection->status == 'Closed')
                                        <a href="{{ route('user-inspections.view-completed', [$locale, 'userInspection' => $user_inspection->id]) }}" class="text-primary view" title="{{ __('inspection.view_completed_inspection') }}">
                                            <i class="ti ti-eye fs-5"></i>
                                        </a>
                                    @else
                                        <a href="{{ route('inspections.show-all-details', [$locale, 'inspection' => $user_inspection->inspection]) }}" class="text-primary view" title="{{ __('inspection.inspection_all_details') }}">
                                            <i class="ti ti-list-check fs-5 text-info" title="{{ __('inspection.inspection_all_details') }}"></i>
                                        </a>
                                        <a href="{{ route('inspections.show', [$locale, 'inspection' => $user_inspection->inspection]) }}" class="text-primary view" title="{{ __('app.button.title.show') }}">
                                            <i class="ti ti-eye fs-5"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center">{{ __('inspection.no_inspections_to_complete') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@push('scripts')
<script>
(function () {
    'use strict';

    async function _applyPendingCompletes() {
        try {
            var db = await window.PwaOffline.openDB();
            var allMeta = await new Promise(function (resolve, reject) {
                var tx  = db.transaction('inspections_meta', 'readonly');
                var req = tx.objectStore('inspections_meta').getAll();
                req.onsuccess = function () { resolve(req.result); };
                req.onerror   = function () { reject(req.error); };
            });

            var pending = allMeta.filter(function (m) {
                return m.key && m.key.indexOf('pending_complete_') === 0;
            });

            if (!pending.length) return;

            var tbody = document.querySelector('#user-inspections-to-complete tbody');
            if (!tbody) return;

            var today = new Date().toISOString().slice(0, 10);
            var completedLabel = @js(__('inspection.completed'));
            var completedBadge = '<span class="badge bg-success">' + completedLabel + '</span>';
            var syncNote       = ' <small class="text-muted ms-1">(sync)</small>';

            var toDelete = [];

            var blankTbody = document.querySelector('#user-inspections-blank tbody');

            pending.forEach(function (meta) {
                var uiid = meta.userInspectionId;
                var row  = tbody.querySelector('tr[data-user-inspection-id="' + uiid + '"]');

                // Retirer la ligne du tableau "blank" si elle s'y trouve
                if (blankTbody) {
                    var blankRow = blankTbody.querySelector('tr[data-user-inspection-id="' + uiid + '"]');
                    if (blankRow) blankRow.remove();
                }

                if (row) {
                    var statusCell = row.querySelector('td:nth-child(5)');
                    // Déjà synchronisé côté serveur → nettoyer IndexedDB
                    if (statusCell && statusCell.querySelector('.badge.bg-success')) {
                        toDelete.push(meta.key);
                        return;
                    }
                    if (statusCell) {
                        statusCell.innerHTML = completedBadge + syncNote;
                    }
                    var lastModCell = row.querySelector('td:nth-child(3)');
                    if (lastModCell) lastModCell.textContent = today;
                } else {
                    // Injecter une nouvelle ligne en tête du tableau
                    var emptyRow = tbody.querySelector('td[colspan]');
                    if (emptyRow) emptyRow.closest('tr').remove();

                    var tr = document.createElement('tr');
                    tr.style.verticalAlign = 'middle';
                    tr.setAttribute('data-user-inspection-id', uiid);
                    tr.innerHTML =
                        '<td>' + (meta.inspectionName || '') + '</td>' +
                        '<td>' + (meta.assignedDate || '-') + '</td>' +
                        '<td>' + today + '</td>' +
                        '<td>' + (meta.expirationDate || '-') + '</td>' +
                        '<td>' + completedBadge + syncNote + '</td>' +
                        '<td class="sticky-search-button"></td>';
                    tbody.prepend(tr);
                }
            });

            if (toDelete.length) {
                var db2 = await window.PwaOffline.openDB();
                toDelete.forEach(function (key) {
                    var tx2 = db2.transaction('inspections_meta', 'readwrite');
                    tx2.objectStore('inspections_meta').delete(key);
                });
            }
        } catch (e) {
            console.warn('_applyPendingCompletes error:', e);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        window.PwaOffline.dispatchSync();
        _applyPendingCompletes();
    });

    window.addEventListener('online', function () { window.PwaOffline.dispatchSync(); });

    // Après une sync réussie, nettoyer les entrées obsolètes
    window.addEventListener('pwa-sync-complete', function (e) {
        if (e.detail && e.detail.queue === 'complete' && e.detail.results && e.detail.results.success > 0) {
            _applyPendingCompletes();
        }
    });
})();
</script>
@endpush
@endsection

