@extends('layouts.app-bo')
@section('title', __('inspection.inspection_all_details'))

@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="card inspection-card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between mb-4">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="material-symbols-light:inspection-outline"></iconify-icon>
                            {{ __('inspection.inspection_all_details') }}
                        </h4>
                        <div class="mb-3 card-subtitle">
                            <strong>{{ __('inspection.table.inspection_name') }}:</strong> {{ $inspection->inspection_name }}
                        </div>
                        <div class="mb-3 card-subtitle">
                            {{ __('app.Total') }} <b>{{ $totalDetails }}</b> {{ __('inspection.elements') }}
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6 mb-2">
                        <a href="{{ route('inspections.index', app()->getLocale()) }}" class="btn btn-secondary">
                            <i class="ti ti-arrow-left fs-4"></i>
                            {{ __('app.button.back_to_list') }}
                        </a>
                    </div>
                </div>

                <div class="table-responsive inspection-table-wrapper">
                    <table class="table inspection-table">
                        <thead>
                            <tr>
                                <th style="width: 20%;">{{ __('inspection.table.level_name') }}</th>
                                <th style="width: 20%;">{{ __('inspection.table.location_name') }}</th>
                                <th style="width: 20%;">{{ __('inspection.table.component_name') }}</th>
                                <th style="width: 30%;">{{ __('inspection.table.details_name') }}</th>
                                <th class="text-center" style="width: 10%;">{{ __('inspection.table.conform') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($inspection->levels as $levelIndex => $level)
                                @php
                                    // Calculer le nombre total de lignes pour ce level
                                    $levelRowCount = 0;
                                    foreach($level->locations as $location) {
                                        foreach($location->components as $component) {
                                            $detailCount = count($component->details);
                                            $levelRowCount += ($detailCount > 0 ? $detailCount : 1);
                                        }
                                        if(count($location->components) == 0) {
                                            $levelRowCount += 1;
                                        }
                                    }
                                    if($levelRowCount == 0) $levelRowCount = 1;
                                    
                                    $levelRowDisplayed = false;
                                @endphp
                                
                                @foreach($level->locations as $locationIndex => $location)
                                    @php
                                        // Calculer le nombre de lignes pour cette location
                                        $locationRowCount = 0;
                                        foreach($location->components as $component) {
                                            $detailCount = count($component->details);
                                            $locationRowCount += ($detailCount > 0 ? $detailCount : 1);
                                        }
                                        if($locationRowCount == 0) $locationRowCount = 1;
                                        
                                        $locationRowDisplayed = false;
                                    @endphp
                                    
                                    @foreach($location->components as $componentIndex => $component)
                                        @php
                                            $detailCount = count($component->details);
                                            $componentRowCount = ($detailCount > 0 ? $detailCount : 1);
                                        @endphp
                                        
                                        @if($detailCount > 0)
                                            @foreach($component->details as $detailIndex => $detail)
                                                <tr class="row-level-5 level-{{ $levelIndex }}" data-detail-id="{{ $detail->id }}">
                                                    @if(!$levelRowDisplayed && $locationIndex == 0 && $componentIndex == 0 && $detailIndex == 0)
                                                        <td class="level-name row-level-2" rowspan="{{ $levelRowCount }}">
                                                            <strong>{{ $level->level_name }}</strong>
                                                        </td>
                                                        @php $levelRowDisplayed = true; @endphp
                                                    @endif
                                                    
                                                    @if(!$locationRowDisplayed && $componentIndex == 0 && $detailIndex == 0)
                                                        <td class="location-name row-level-3" rowspan="{{ $locationRowCount }}">
                                                            <strong>{{ $location->location_name }}</strong>
                                                        </td>
                                                        @php $locationRowDisplayed = true; @endphp
                                                    @endif
                                                    
                                                    @if($detailIndex == 0)
                                                        <td class="component-name row-level-4" rowspan="{{ $componentRowCount }}">
                                                            <strong>{{ $component->component_name }}</strong>
                                                        </td>
                                                    @endif
                                                    
                                                    <td class="task-name">
                                                        <strong>{{ $detail->details_name }}</strong>
                                                    </td>
                                                    <td class="text-center">
                                                        @php
                                                            $isConform = $detail->is_conform == 1 || $detail->is_conform === true || $detail->is_conform === '1';
                                                        @endphp
                                                        <button 
                                                            type="button" 
                                                            class="btn btn-link p-0 status-toggle-btn{{ $isConform ? ' conform' : ' non-conform' }}" 
                                                            data-detail-id="{{ $detail->id }}"
                                                            onclick="toggleConformStatus(this)"
                                                            title="{{ __('inspection.table.conform') }}">
                                                            @if($isConform)
                                                                <i class="ti ti-check fs-4 text-success"></i>
                                                            @else
                                                                <i class="ti ti-x fs-4 text-danger"></i>
                                                            @endif
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr class="row-level-4 level-{{ $levelIndex }}">
                                                @if(!$levelRowDisplayed && $locationIndex == 0 && $componentIndex == 0)
                                                    <td class="level-name row-level-2" rowspan="{{ $levelRowCount }}">
                                                        <strong>{{ $level->level_name }}</strong>
                                                    </td>
                                                    @php $levelRowDisplayed = true; @endphp
                                                @endif
                                                
                                                @if(!$locationRowDisplayed && $componentIndex == 0)
                                                    <td class="location-name row-level-3" rowspan="{{ $locationRowCount }}">
                                                        <strong>{{ $location->location_name }}</strong>
                                                    </td>
                                                    @php $locationRowDisplayed = true; @endphp
                                                @endif
                                                
                                                <td class="component-name">
                                                    <strong>{{ $component->component_name }}</strong>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-muted">-</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-muted">-</span>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                    
                                    @if(count($location->components) == 0)
                                        <tr class="row-level-3 level-{{ $levelIndex }}">
                                            @if(!$levelRowDisplayed && $locationIndex == 0)
                                                <td class="level-name row-level-2" rowspan="{{ $levelRowCount }}">
                                                    <strong>{{ $level->level_name }}</strong>
                                                </td>
                                                @php $levelRowDisplayed = true; @endphp
                                            @endif
                                            
                                            <td class="location-name">
                                                <strong>{{ $location->location_name }}</strong>
                                            </td>
                                            <td class="text-center">
                                                <span class="text-muted">-</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="text-muted">-</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="text-muted">-</span>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                                
                                @if(count($level->locations) == 0)
                                    <tr class="row-level-2 level-{{ $levelIndex }}">
                                        <td class="level-name">
                                            <strong>{{ $level->level_name }}</strong>
                                        </td>
                                        <td class="text-center">
                                            <span class="text-muted">-</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="text-muted">-</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="text-muted">-</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="text-muted">-</span>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                            
                            @if($totalDetails === 0)
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="ti ti-inbox fs-1"></i>
                                            <p class="mt-2">{{ __('inspection.no_details') }}</p>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal pour choisir le statut conforme/non conforme -->
<div class="modal fade" id="conformStatusModal" tabindex="-1" aria-labelledby="conformStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="conformStatusModalLabel">
                    <i class="ti ti-check fs-4 me-2"></i>
                    {{ __('inspection.select_status') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-4">{{ __('inspection.table.conform') }} : <strong id="modalDetailName"></strong></p>
                <div class="d-flex justify-content-center gap-3">
                    <button type="button" class="btn btn-success btn-lg px-5" onclick="updateConformStatus(1)" id="btnConform">
                        <i class="ti ti-check me-2"></i>
                        {{ __('inspection.table.conform') }}
                    </button>
                    <button type="button" class="btn btn-danger btn-lg px-5" onclick="updateConformStatus(0)" id="btnNonConform">
                        <i class="ti ti-x me-2"></i>
                        {{ __('inspection.table.non_conform') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Design moderne avec structure hiérarchique */
    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }

    /* Card principale - style moderne */
    .inspection-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        background: white;
        position: relative;
        margin: 20px 0;
    }

    .inspection-card::before {
        display: none;
    }

    /* Wrapper du tableau - style moderne */
    .inspection-table-wrapper {
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        background: white;
        border: 1px solid rgba(255, 255, 255, 0.8);
    }

    .inspection-table {
        margin-bottom: 0;
        background: white;
        border-collapse: collapse;
        width: 100%;
    }

    /* En-tête vert comme dans l'image Excel */
    .inspection-table thead th {
        background: #4caf50;
        color: white;
        font-weight: 600;
        font-size: 0.95rem;
        padding: 18px 24px;
        border: 1px solid #45a049;
        text-align: center;
        vertical-align: middle;
        position: sticky;
        top: 0;
        z-index: 10;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .inspection-table thead th:first-child {
        border-left: none;
    }

    .inspection-table thead th:last-child {
        border-right: none;
    }

    .inspection-table thead th:first-child {
        border-top-left-radius: 16px;
        padding-left: 28px;
    }

    .inspection-table thead th:last-child {
        border-top-right-radius: 16px;
        padding-right: 28px;
    }

    /* Corps du tableau - style avec bordures */
    .inspection-table tbody td {
        padding: 16px 24px;
        vertical-align: middle;
        border: 1px solid #e0e0e0;
        font-size: 0.95rem;
        transition: all 0.2s ease;
        background: white;
        text-align: center;
    }

    .inspection-table tbody td:first-child {
        border-left: none;
    }

    .inspection-table tbody td:last-child {
        border-right: none;
        width: 120px;
    }

    /* Cellules avec rowspan - alignement centré */
    .inspection-table tbody td[rowspan] {
        vertical-align: middle;
        text-align: center;
    }

    /* Styles par niveau - chaque niveau a le même fond pour toutes ses lignes */
    
    /* Niveau 0 - Fond bleu ciel doux */
    .level-0 td {
        background: #e8f4fd !important;
        border-color: #b8d4f0 !important;
    }
    
    .level-0 .level-name,
    .level-0 .location-name,
    .level-0 .component-name,
    .level-0 .task-name {
        background: #e8f4fd !important;
    }
    
    .level-0 .level-name {
        border-left: 4px solid #3498db !important;
        font-weight: 700;
        font-size: 1.1rem;
        color: #21618c;
        vertical-align: middle;
        text-align: center;
        padding: 20px 24px !important;
    }
    
    .level-0:hover td {
        background: #d1e7f5 !important;
    }

    /* Niveau 1 - Fond vert menthe doux */
    .level-1 td {
        background: #e8f8f5 !important;
        border-color: #a8e6cf !important;
    }
    
    .level-1 .level-name,
    .level-1 .location-name,
    .level-1 .component-name,
    .level-1 .task-name {
        background: #e8f8f5 !important;
    }
    
    .level-1 .level-name {
        border-left: 4px solid #1abc9c !important;
        font-weight: 700;
        font-size: 1.1rem;
        color: #138d75;
        vertical-align: middle;
        text-align: center;
        padding: 20px 24px !important;
    }
    
    .level-1:hover td {
        background: #d1f2eb !important;
    }

    /* Niveau 2 - Fond lavande doux */
    .level-2 td {
        background: #f4ecf7 !important;
        border-color: #d7bde2 !important;
    }
    
    .level-2 .level-name,
    .level-2 .location-name,
    .level-2 .component-name,
    .level-2 .task-name {
        background: #f4ecf7 !important;
    }
    
    .level-2 .level-name {
        border-left: 4px solid #9b59b6 !important;
        font-weight: 700;
        font-size: 1.1rem;
        color: #6c3483;
        vertical-align: middle;
        text-align: center;
        padding: 20px 24px !important;
    }
    
    .level-2:hover td {
        background: #ebdef5 !important;
    }

    /* Niveau 3 - Fond pêche doux */
    .level-3 td {
        background: #fef5e7 !important;
        border-color: #fad7a0 !important;
    }
    
    .level-3 .level-name,
    .level-3 .location-name,
    .level-3 .component-name,
    .level-3 .task-name {
        background: #fef5e7 !important;
    }
    
    .level-3 .level-name {
        border-left: 4px solid #f39c12 !important;
        font-weight: 700;
        font-size: 1.1rem;
        color: #b9770e;
        vertical-align: middle;
        text-align: center;
        padding: 20px 24px !important;
    }
    
    .level-3:hover td {
        background: #fdebd0 !important;
    }

    /* Niveau 4 - Fond saumon doux */
    .level-4 td {
        background: #fdeaea !important;
        border-color: #f5b7b1 !important;
    }
    
    .level-4 .level-name,
    .level-4 .location-name,
    .level-4 .component-name,
    .level-4 .task-name {
        background: #fdeaea !important;
    }
    
    .level-4 .level-name {
        border-left: 4px solid #e74c3c !important;
        font-weight: 700;
        font-size: 1.1rem;
        color: #a93226;
        vertical-align: middle;
        text-align: center;
        padding: 20px 24px !important;
    }
    
    .level-4:hover td {
        background: #fadbd8 !important;
    }

    /* Niveau 5+ - Répétition bleu ciel */
    .level-5 td,
    .level-10 td {
        background: #e8f4fd !important;
        border-color: #b8d4f0 !important;
    }
    
    .level-5 .level-name,
    .level-5 .location-name,
    .level-5 .component-name,
    .level-5 .task-name,
    .level-10 .level-name,
    .level-10 .location-name,
    .level-10 .component-name,
    .level-10 .task-name {
        background: #e8f4fd !important;
    }
    
    .level-5 .level-name,
    .level-10 .level-name {
        border-left: 4px solid #3498db !important;
        font-weight: 700;
        font-size: 1.1rem;
        color: #21618c;
        vertical-align: middle;
        text-align: center;
        padding: 20px 24px !important;
    }
    
    .level-5:hover td,
    .level-10:hover td {
        background: #d1e7f5 !important;
    }

    /* Niveau 6+ - Répétition vert menthe */
    .level-6 td,
    .level-11 td {
        background: #e8f8f5 !important;
        border-color: #a8e6cf !important;
    }
    
    .level-6 .level-name,
    .level-6 .location-name,
    .level-6 .component-name,
    .level-6 .task-name,
    .level-11 .level-name,
    .level-11 .location-name,
    .level-11 .component-name,
    .level-11 .task-name {
        background: #e8f8f5 !important;
    }
    
    .level-6 .level-name,
    .level-11 .level-name {
        border-left: 4px solid #1abc9c !important;
        font-weight: 700;
        font-size: 1.1rem;
        color: #138d75;
        vertical-align: middle;
        text-align: center;
        padding: 20px 24px !important;
    }
    
    .level-6:hover td,
    .level-11:hover td {
        background: #d1f2eb !important;
    }

    /* Niveau 7+ - Répétition lavande */
    .level-7 td,
    .level-12 td {
        background: #f4ecf7 !important;
        border-color: #d7bde2 !important;
    }
    
    .level-7 .level-name,
    .level-7 .location-name,
    .level-7 .component-name,
    .level-7 .task-name,
    .level-12 .level-name,
    .level-12 .location-name,
    .level-12 .component-name,
    .level-12 .task-name {
        background: #f4ecf7 !important;
    }
    
    .level-7 .level-name,
    .level-12 .level-name {
        border-left: 4px solid #9b59b6 !important;
        font-weight: 700;
        font-size: 1.1rem;
        color: #6c3483;
        vertical-align: middle;
        text-align: center;
        padding: 20px 24px !important;
    }
    
    .level-7:hover td,
    .level-12:hover td {
        background: #ebdef5 !important;
    }

    /* Niveau 8+ - Répétition pêche */
    .level-8 td,
    .level-13 td {
        background: #fef5e7 !important;
        border-color: #fad7a0 !important;
    }
    
    .level-8 .level-name,
    .level-8 .location-name,
    .level-8 .component-name,
    .level-8 .task-name,
    .level-13 .level-name,
    .level-13 .location-name,
    .level-13 .component-name,
    .level-13 .task-name {
        background: #fef5e7 !important;
    }
    
    .level-8 .level-name,
    .level-13 .level-name {
        border-left: 4px solid #f39c12 !important;
        font-weight: 700;
        font-size: 1.1rem;
        color: #b9770e;
        vertical-align: middle;
        text-align: center;
        padding: 20px 24px !important;
    }
    
    .level-8:hover td,
    .level-13:hover td {
        background: #fdebd0 !important;
    }

    /* Niveau 9+ - Répétition saumon */
    .level-9 td,
    .level-14 td {
        background: #fdeaea !important;
        border-color: #f5b7b1 !important;
    }
    
    .level-9 .level-name,
    .level-9 .location-name,
    .level-9 .component-name,
    .level-9 .task-name,
    .level-14 .level-name,
    .level-14 .location-name,
    .level-14 .component-name,
    .level-14 .task-name {
        background: #fdeaea !important;
    }
    
    .level-9 .level-name,
    .level-14 .level-name {
        border-left: 4px solid #e74c3c !important;
        font-weight: 700;
        font-size: 1.1rem;
        color: #a93226;
        vertical-align: middle;
        text-align: center;
        padding: 20px 24px !important;
    }
    
    .level-9:hover td,
    .level-14:hover td {
        background: #fadbd8 !important;
    }

    /* Colonne Conform - toujours fond blanc pour la visibilité des boutons */
    .inspection-table tbody td:last-child {
        background: white !important;
    }

    /* Styles généraux pour les noms de location et component */
    .location-name {
        font-weight: 700;
        font-size: 1.05rem;
        vertical-align: middle;
        text-align: center;
        padding: 18px 24px !important;
    }

    .component-name {
        font-weight: 600;
        font-size: 1rem;
        vertical-align: middle;
        text-align: center;
        padding: 16px 24px !important;
    }

    .task-name {
        font-weight: 500;
        font-size: 0.95rem;
        color: #424242;
        line-height: 1.6;
        text-align: center;
    }

    .task-name strong {
        font-weight: 600;
    }

    /* Bouton de statut - style moderne et simple */
    .status-toggle-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border-radius: 8px;
        transition: all 0.2s ease;
        border: 2px solid transparent;
        position: relative;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .status-toggle-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .status-toggle-btn.conform {
        background: #4caf50;
        border-color: #45a049;
    }

    .status-toggle-btn.conform:hover {
        background: #45a049;
        box-shadow: 0 4px 12px rgba(76, 175, 80, 0.4);
    }

    .status-toggle-btn.non-conform {
        background: #f44336;
        border-color: #d32f2f;
    }

    .status-toggle-btn.non-conform:hover {
        background: #d32f2f;
        box-shadow: 0 4px 12px rgba(244, 67, 54, 0.4);
    }

    .status-toggle-btn i {
        font-weight: 700;
        font-size: 1.3rem;
        transition: all 0.2s ease;
        position: relative;
        z-index: 1;
        color: white !important;
    }

    /* Animations subtiles */
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    .inspection-table tbody tr {
        animation: fadeIn 0.3s ease-out;
        animation-fill-mode: both;
    }

    .inspection-table tbody tr:nth-child(1) { animation-delay: 0.02s; }
    .inspection-table tbody tr:nth-child(2) { animation-delay: 0.04s; }
    .inspection-table tbody tr:nth-child(3) { animation-delay: 0.06s; }
    .inspection-table tbody tr:nth-child(4) { animation-delay: 0.08s; }
    .inspection-table tbody tr:nth-child(5) { animation-delay: 0.1s; }
    .inspection-table tbody tr:nth-child(n+6) { animation-delay: 0.12s; }

    /* Card header amélioré */
    .card-title {
        font-weight: 700;
        color: #1e293b;
        font-size: 1.5rem;
        letter-spacing: -0.02em;
    }

    .card-subtitle {
        color: #64748b;
        font-size: 0.9375rem;
        font-weight: 500;
    }

    /* Scrollbar moderne */
    .inspection-table-wrapper::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    .inspection-table-wrapper::-webkit-scrollbar-track {
        background: #f5f5f5;
        border-radius: 4px;
    }

    .inspection-table-wrapper::-webkit-scrollbar-thumb {
        background: #9e9e9e;
        border-radius: 4px;
        transition: background 0.3s;
    }

    .inspection-table-wrapper::-webkit-scrollbar-thumb:hover {
        background: #757575;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .inspection-table-wrapper {
            overflow-x: auto;
        }
        
        .inspection-table {
            min-width: 800px;
        }

        .inspection-table thead th,
        .inspection-table tbody td {
            padding: 12px 16px;
        }

        .row-level-1 .task-name { font-size: 1.1rem; }
        .row-level-2 .task-name { font-size: 1rem; }
        .row-level-3 .task-name { font-size: 0.95rem; }
        .row-level-4 .task-name { font-size: 0.9rem; }
        .row-level-5 .task-name { font-size: 0.85rem; }
    }

    /* Effets de focus et accessibilité */
    .status-toggle-btn:focus-visible {
        outline: 2px solid #2196f3;
        outline-offset: 2px;
    }

    /* Amélioration de la lisibilité */
    .inspection-table tbody tr:focus-within {
        background: #e3f2fd !important;
    }
</style>
@endpush

@push('scripts')
<script>
    let currentDetailId = null;
    let currentButton = null;
    let currentDetailName = '';

    // Ouvrir le modal au lieu de basculer directement
    function toggleConformStatus(button) {
        const detailId = button.getAttribute('data-detail-id');
        const detailRow = button.closest('tr');
        const detailNameCell = detailRow.querySelector('.task-name strong');
        
        if (!detailId) {
            console.error('Missing detail ID');
            alert('{{ __("inspection.error_updating") }}');
            return;
        }
        
        // Stocker les informations pour la mise à jour
        currentDetailId = detailId;
        currentButton = button;
        currentDetailName = detailNameCell ? detailNameCell.textContent.trim() : '';
        
        // Afficher le nom du détail dans le modal
        document.getElementById('modalDetailName').textContent = currentDetailName;
        
        // Ouvrir le modal
        const modal = new bootstrap.Modal(document.getElementById('conformStatusModal'));
        modal.show();
    }

    // Mettre à jour le statut conforme/non conforme
    function updateConformStatus(newStatus) {
        if (!currentDetailId || !currentButton) {
            console.error('Missing detail ID or button');
            alert('{{ __("inspection.error_updating") }}');
            return;
        }
        
        // Récupérer le token CSRF depuis le meta tag
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (!csrfToken) {
            console.error('CSRF token not found');
            alert('{{ __("inspection.error_updating") }}');
            return;
        }
        
        // S'assurer que newStatus est bien 1 ou 0 (pas null ou undefined)
        const statusValue = newStatus === 1 || newStatus === true ? 1 : 0;
        
        console.log('updateConformStatus called', {
            newStatus: newStatus,
            statusValue: statusValue,
            type: typeof statusValue
        });
        
        const icon = currentButton.querySelector('i');
        
        // Utiliser URLSearchParams pour envoyer les données (plus fiable que FormData avec PUT)
        const params = new URLSearchParams();
        params.append('_token', csrfToken);
        params.append('_method', 'PUT');
        params.append('is_conform', statusValue.toString());
        
        // Utiliser la route simplifiée qui ne nécessite que l'ID du détail
        const url = '{{ route("inspection-details.update-conform-status-simple", [":locale", ":id"]) }}'
            .replace(':locale', '{{ app()->getLocale() }}')
            .replace(':id', currentDetailId);
        
        console.log('Updating status:', {
            detailId: currentDetailId, 
            newStatus: newStatus, 
            statusValue: statusValue,
            statusValueType: typeof statusValue,
            params: params.toString(),
            url: url
        });
        
        // Désactiver les boutons du modal
        const modalButtons = document.querySelectorAll('#conformStatusModal .btn');
        modalButtons.forEach(btn => {
            btn.disabled = true;
            btn.style.opacity = '0.6';
        });
        
        // Utiliser POST avec URLSearchParams pour que Laravel reçoive correctement les données
        fetch(url, {
            method: 'POST',
            body: params,
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(async response => {
            console.log('Response status:', response.status);
            const contentType = response.headers.get('content-type');
            
            if (!response.ok) {
                let errorText = '';
                try {
                    if (contentType && contentType.includes('application/json')) {
                        const errorData = await response.json();
                        errorText = errorData.message || errorData.error || 'Unknown error';
                        console.error('Error response JSON:', errorData);
                    } else {
                        errorText = await response.text();
                        console.error('Error response text:', errorText);
                    }
                } catch (e) {
                    errorText = 'HTTP error! status: ' + response.status;
                }
                throw new Error(errorText);
            }
            
            if (contentType && contentType.includes('application/json')) {
                return response.json();
            } else {
                const text = await response.text();
                console.warn('Non-JSON response:', text);
                throw new Error('Expected JSON response but got: ' + contentType);
            }
        })
        .then(data => {
            console.log('Response data:', data);
            if (data && data.success) {
                // Mettre à jour l'icône et les classes
                if (newStatus === 1) {
                    icon.classList.remove('ti-x', 'text-danger');
                    icon.classList.add('ti-check', 'text-success');
                    currentButton.classList.remove('non-conform');
                    currentButton.classList.add('conform');
                } else {
                    icon.classList.remove('ti-check', 'text-success');
                    icon.classList.add('ti-x', 'text-danger');
                    currentButton.classList.remove('conform');
                    currentButton.classList.add('non-conform');
                }
                
                // Fermer le modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('conformStatusModal'));
                if (modal) {
                    modal.hide();
                }
            } else {
                console.error('Error response:', data);
                const errorMessage = data?.message || data?.error || '{{ __("inspection.error_updating") }}';
                alert(errorMessage);
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            const errorMessage = error.message || '{{ __("inspection.error_updating") }}';
            alert(errorMessage);
        })
        .finally(() => {
            // Réactiver les boutons du modal
            modalButtons.forEach(btn => {
                btn.disabled = false;
                btn.style.opacity = '1';
            });
            
            // Réinitialiser les variables
            currentDetailId = null;
            currentButton = null;
            currentDetailName = '';
        });
    }
</script>
@endpush
@endsection

