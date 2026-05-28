@extends('layouts.app-bo')
@section('title', __('inspection.inspection_all_details'))

@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <!-- Nom du rapport d'inspection en grand -->
        <div class="mb-4">
            <h1 class="display-5 fw-bold text-center mb-3">{{ $inspection->inspection_name }}</h1>
        </div>
        <div class="card inspection-card">
            <div class="card-body">
                <!-- Tableau horizontal des détails de l'inspection -->
                @if($userInspection)
                <div class="mb-5 inspection-details-panel">
                    <div class="inspection-details-header d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="ti ti-user me-2"></i>
                            <span>{{ __('inspection.inspection_details') }}</span>
                        </div>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editInspectionDetailsModal">
                            <i class="ti ti-edit"></i> {{ __('app.button.edit') }}
                        </button>
                    </div>
                    <div class="inspection-details-body">
                        <table class="inspection-details-table">
                            <tbody>
                                <tr>
                                    <td class="detail-label">{{ __('inspection.responsible') }}</td>
                                    <td class="detail-value">
                                        @if($userInspection->user)
                                            {{ $userInspection->user->fname }} {{ $userInspection->user->lname }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="detail-label">{{ __('inspection.last_modified_date') }}</td>
                                    <td class="detail-value" id="detail-inspection-date">
                                        {{ $userInspection->inspection_date ? $userInspection->inspection_date->format('Y-m-d') : '-' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="detail-label">{{ __('inspection.inspection_name') }}</td>
                                    <td class="detail-value">{{ $inspection->inspection_name }}</td>
                                </tr>
                                <tr>
                                    <td class="detail-label">{{ __('inspection.employee_name') }}</td>
                                    <td class="detail-value" id="detail-employee-name">{{ $userInspection->employee_name }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif

                <div class="d-md-flex align-items-center justify-content-between mb-4">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="material-symbols-light:inspection-outline"></iconify-icon>
                            {{ __('inspection.inspection_all_details') }}
                        </h4>
                        <div class="mb-3 card-subtitle">
                            {{ __('app.Total') }} <b>{{ $totalDetails }}</b> {{ __('inspection.elements') }}
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6 mb-2">
                        <a href="{{ route('user-inspections.index', $locale) }}" class="btn btn-secondary">
                            <i class="ti ti-arrow-left fs-4"></i>
                            {{ __('app.button.back_to_list') }}
                        </a>
                    </div>
                </div>

                <div class="table-responsive inspection-table-wrapper">
                    <table class="table inspection-table">
                        <thead>
                            <tr>
                                <th style="width: 20%;z-index:auto">{{ __('inspection.level') }}</th>
                                <th style="width: 20%;z-index:auto">{{ __('inspection.table.location_name') }}</th>
                                <th style="width: 20%;z-index:auto">{{ __('inspection.table.component_name') }}</th>
                                <th style="width: 30%;z-index:auto">{{ __('inspection.table.details_name') }}</th>
                                <th class="text-center" style="width: 10%;z-index:auto">{{ __('inspection.table.conform') }}</th>
                            </tr>
                        </thead>
                            @foreach($inspection->levels as $levelIndex => $level)
                            <tbody>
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
                                                <tr class="row-level-5 level-{{ $levelIndex }}"
                                                    data-detail-id="{{ $detail->id }}"
                                                    data-level-name="{{ $level->level_name }}"
                                                    data-location-name="{{ $location->location_name }}"
                                                    data-component-name="{{ $component->component_name }}"
                                                    data-detail-name="{{ $detail->details_name }}">
                                                    @php
                                                        // Récupérer la valeur is_conform depuis userInspectionDetailsMap
                                                        $userInspectionDetail = isset($userInspectionDetailsMap[$detail->id]) ? $userInspectionDetailsMap[$detail->id] : null;
                                                        $isConformValue = $userInspectionDetail ? ($userInspectionDetail['is_conform'] ?? 1) : 1;
                                                        $isConform = $isConformValue == 1 || $isConformValue === true || $isConformValue === '1';
                                                    @endphp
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

                                                    <td class="task-name" style="{{ !$isConform ? 'background-color:rgba(222, 121, 131, 0.71) !important;' : '' }}"
                                                        title="{{ $level->level_name }} > {{ $location->location_name }} > {{ $component->component_name }}">
                                                        <strong>{{ $detail->details_name }}</strong>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                                            
                                                            @if(!$isConform)
                                                                <button
                                                                    type="button"
                                                                    class="btn btn-link p-0 form-toggle-btn"
                                                                    data-detail-id="{{ $detail->id }}"
                                                                    onclick="openNonConformityFormFromButton(this)"
                                                                    title="{{ __('inspection.fill_non_conformity_form') }}">
                                                                    <i class="ti ti-file-text fs-4"></i>
                                                                </button>
                                                            @else
                                                                <button
                                                                    type="button"
                                                                    class="btn btn-link p-0 status-toggle-btn{{ $isConform ? ' conform' : ' non-conform' }}"
                                                                    data-detail-id="{{ $detail->id }}"
                                                                    onclick="toggleConformStatus(this)"
                                                                    title="{{ __('inspection.table.conform') }}">
                                                                    @if($isConform)
                                                                        <i class="ti ti-check fs-4"></i>
                                                                    @else
                                                                        <i class="ti ti-x fs-4"></i>
                                                                    @endif
                                                                </button>
                                                            @endif
                                                        </div>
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
                            </tbody>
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
                    </table>
                </div>

                <!-- Checkbox de complétion en bas -->
                <div class="mt-4 pt-4 border-top">
                    <div class="d-flex align-items-center justify-content-center">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="inspectionCompleted" onchange="handleInspectionCompletion(this)" {{ $isCompleted ?? false ? 'checked' : '' }} style="width: 30px; height: 30px; cursor: pointer;">
                            <label class="form-check-label ms-3" for="inspectionCompleted" style="font-size: 1.2rem; font-weight: 500; cursor: pointer;">
                                {{ __('inspection.i_finished_inspection_all_conform') }}
                            </label>
                        </div>
                    </div>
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

<!-- Modal pour le formulaire de non-conformité -->
<div class="modal fade" id="nonConformityModal" tabindex="-1" aria-labelledby="nonConformityModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="nonConformityModalLabel">
                    {{ __('inspection.report_entry') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="nonConformityForm" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card bg-primary bg-opacity-10 h-100">
                                <div class="card-body d-flex flex-column justify-content-center">
                                    <label class="form-label text-muted small">{{ __('inspection.level') }}:</label>
                                    <span id="auto_level_name" class="fw-semibold text-primary"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card bg-primary bg-opacity-10 h-100">
                                <div class="card-body d-flex flex-column justify-content-center">
                                    <label class="form-label text-muted small">{{ __('inspection.location') }}:</label>
                                    <span id="auto_location_name" class="fw-semibold text-primary"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card bg-primary bg-opacity-10 h-100">
                                <div class="card-body d-flex flex-column justify-content-center">
                                    <label class="form-label text-muted small">{{ __('inspection.component') }}:</label>
                                    <span id="auto_component_name" class="fw-semibold text-primary"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card bg-info bg-opacity-10 h-100">
                                <div class="card-body d-flex flex-column justify-content-center">
                                    <label class="form-label text-muted small">{{ __('inspection.table.details_name') }}:</label>
                                    <span id="auto_detail_name" class="fw-bold text-info"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Description -->
                    <div class="mb-3">
                        <label for="description" class="form-label">{{ __('inspection.description_comment') }}</label>
                        <textarea class="form-control" id="description" name="description" rows="4"></textarea>
                    </div>
                    <!-- Dates -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="observation_date" class="form-label">{{ __('inspection.observation_date') }}</label>
                            <input type="date" class="form-control" id="observation_date" name="observation_date">
                        </div>
                        <div class="col-md-6">
                            <label for="deadline_date" class="form-label">{{ __('inspection.deadline_date') }}</label>
                            <input type="date" class="form-control" id="deadline_date" name="deadline_date">
                        </div>
                    </div>
                    <!-- Responsable -->
                    <div class="mb-3">
                        <label for="responsible_id" class="form-label">{{ __('inspection.responsible') }}</label>
                        <select class="form-select" id="responsible_id" name="responsible_id">
                            <option value="">{{ __('app.select') }}</option>
                        </select>
                    </div>
                    <!-- Image non-conforme -->
                    <div class="mb-4">
                        <h6 class="mb-3">{{ __('inspection.non_conform_image') }}</h6>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="non_conform_image_option" id="has_non_conform_image" value="1" checked>
                                <label class="form-check-label" for="has_non_conform_image">
                                    {{ __('inspection.i_uploaded_non_conform_image') }}
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="non_conform_image_option" id="no_non_conform_image" value="0">
                                <label class="form-check-label" for="no_non_conform_image">
                                    {{ __('inspection.no_images_to_upload') }}
                                </label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div id="non_conform_image_preview" class="border rounded p-2 mb-3" style="min-height: 150px;">
                                    <img id="non_conform_image_display" src="" alt="" class="img-fluid">
                                    <div id="videoContainer" class="d-none">
                                        <video id="video" class="img-fluid" autoplay></video>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div id="non_conform_image_upload">
                                    <label for="non_conform_image" class="form-label">{{ __('inspection.upload_image') }}</label>
                                    <div class="row">
                                        <div class="col d-flex align-items-center gap-3">
                                            <input type="file" class="form-control w-50" id="non_conform_image" name="non_conform_image" accept="image/*">
                                            <span class="px-3 py-2">{{ __('inspection.or') }}</span>
                                            <button class="btn btn-primary" id="take_photo_button">{{ __('inspection.take_photo') }}</button>
                                            <button class="btn btn-success d-none" id="capture_btn">{{ __('inspection.capture') }}</button>
                                            <button class="btn btn-secondary d-none" id="cancel_capture_btn">{{ __('inspection.cancel') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Checkbox Résolu -->
                    <div class="mb-3">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="resolved" name="resolved" onchange="toggleResolutionSection()">
                            <label class="form-check-label" for="resolved">
                                {{ __('inspection.resolved') }}
                            </label>
                        </div>
                    </div>
                    <!-- Image résolue (masquée par défaut) -->
                    <div id="resolved_image_section" class="mb-4">
                        <h6 class="mb-3">{{ __('inspection.resolved_image') }}</h6>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="resolved_image_option" id="has_resolved_image" value="1">
                                <label class="form-check-label" for="has_resolved_image">
                                    {{ __('inspection.i_uploaded_resolved_image') }}
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="resolved_image_option" id="no_resolved_image" value="0" checked>
                                <label class="form-check-label" for="no_resolved_image">
                                    {{ __('inspection.no_images_to_upload') }}
                                </label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div id="resolved_image_preview" class="border rounded p-2 mb-3" style="min-height: 150px;display: none;">
                                    <img id="resolved_image_display" src="" alt="" class="img-fluid">
                                    <div id="resolve_videoContainer" class="d-none">
                                        <video id="resolve_video" class="img-fluid" autoplay></video>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div id="resolved_image_upload" style="display: none;">
                                    <label for="resolved_image" class="form-label">{{ __('inspection.upload_image') }}</label>
                                    <div class="row">
                                        <div class="col d-flex align-items-center gap-3">
                                            <input type="file" class="form-control w-50" id="resolved_image" name="resolved_image" accept="image/*">
                                            <span class="px-3 py-2">{{ __('inspection.or') }}</span>
                                            <button class="btn btn-primary" id="take_resolve_photo_button">{{ __('inspection.take_photo') }}</button>
                                            <button class="btn btn-success d-none" id="resolve_capture_btn">{{ __('inspection.capture') }}</button>
                                            <button class="btn btn-secondary d-none" id="cancel_resolve_capture_btn">{{ __('inspection.cancel') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Section de résolution (masquée par défaut) -->
                    <div id="resolution_section">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="resolved_by_id" class="form-label">{{ __('inspection.resolved_by') }}</label>
                                <select class="form-select" id="resolved_by_id" name="resolved_by_id">
                                    <option value="">{{ __('app.select') }}</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="resolution_date" class="form-label">{{ __('inspection.resolution_date') }}</label>
                                <input type="date" class="form-control" id="resolution_date" name="resolution_date">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="resolution_comments" class="form-label">{{ __('inspection.resolve_comments') }}</label>
                            <textarea class="form-control" id="resolution_comments" name="resolution_comments" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                        <button type="button" class="btn btn-success" onclick="saveNonConformity()">{{ __('app.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Inspection Details Edit Modal -->
<div class="modal fade" id="editInspectionDetailsModal" tabindex="-1" aria-labelledby="editInspectionDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('user-inspections.update-details', ['userInspection' => $userInspection, 'locale' => $locale]) }}">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editInspectionDetailsModalLabel">{{ __('inspection.edit_details') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('app.button.close') }}"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="inspection_date" class="form-label">{{ __('inspection.inspection_date') }}</label>
                        <input 
                            type="date" 
                            class="form-control" 
                            id="inspection_date" 
                            name="inspection_date" 
                            value="{{ old('inspection_date', $userInspection->inspection_date ? $userInspection->inspection_date->format('Y-m-d') : '') }}" 
                            required>
                    </div>
                    <div class="mb-3">
                        <label for="employee_name" class="form-label">{{ __('inspection.employee_name') }}</label>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="employee_name" 
                            name="employee_name" 
                            value="{{ old('employee_name', $userInspection->employee_name) }}" 
                            required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.button.cancel') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('styles')
<style>
    /* Design neutre pour hommes de chantier */
    body {
        background: var(--bs-body-bg);
    }

    /* Panneau de détails de l'inspection - style comme l'image */
    .inspection-details-panel {
        background: var(--bs-body-bg);
        border-radius: 4px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .inspection-details-header {
        background: #6c757d;
        color: white;
        padding: 12px 16px;
        font-weight: 600;
        font-size: 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .inspection-details-header i {
        font-size: 1.1rem;
    }

    .inspection-details-body {
        background: var(--bs-body-bg);
        padding: 0;
    }

    .inspection-details-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .inspection-details-table tr {
        border-bottom: 1px solid var(--bs-border-color);
    }

    .inspection-details-table tr:last-child {
        border-bottom: none;
    }

    .inspection-details-table .detail-label {
        padding: 12px 16px;
        background: var(--bs-body-bg);
        color: var(--bs-body-color);
        font-weight: 500;
        font-size: 0.95rem;
        width: 30%;
        vertical-align: middle;
        border-right: 1px solid var(--bs-border-color);
    }

    .inspection-details-table .detail-value {
        padding: 12px 16px;
        background: var(--bs-body-bg);
        color: var(--bs-body-color);
        font-size: 0.95rem;
        vertical-align: middle;
    }

    /* Card principale - style moderne */
    .inspection-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        background: var(--bs-body-bg);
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
        background: var(--bs-body-bg);
        border: 1px solid var(--bs-border-color);
    }

    .inspection-table {
        margin-bottom: 0;
        background: var(--bs-body-bg);
        border-collapse: collapse;
        width: 100%;
    }

    /* En-tête gris neutre */
    .inspection-table thead th {
        background: #6c757d;
        color: white;
        font-weight: 600;
        font-size: 0.95rem;
        padding: 18px 24px;
        border: 1px solid #5a6268;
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
        border: 1px solid var(--bs-border-color);
        font-size: 0.95rem;
        transition: all 0.2s ease;
        background: var(--bs-body-bg);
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

    /* Styles par niveau - tons neutres gris */

    /* Tous les niveaux - fond gris clair uniforme */
    .level-0 td,
    .level-1 td,
    .level-2 td,
    .level-3 td,
    .level-4 td,
    .level-5 td,
    .level-6 td,
    .level-7 td,
    .level-8 td,
    .level-9 td,
    .level-10 td,
    .level-11 td,
    .level-12 td,
    .level-13 td,
    .level-14 td {
        background: var(--bs-secondary-bg) !important;
        border-color: var(--bs-border-color) !important;
    }

    .level-0 .level-name,
    .level-0 .location-name,
    .level-0 .component-name,
    .level-0 .task-name,
    .level-1 .level-name,
    .level-1 .location-name,
    .level-1 .component-name,
    .level-1 .task-name,
    .level-2 .level-name,
    .level-2 .location-name,
    .level-2 .component-name,
    .level-2 .task-name,
    .level-3 .level-name,
    .level-3 .location-name,
    .level-3 .component-name,
    .level-3 .task-name,
    .level-4 .level-name,
    .level-4 .location-name,
    .level-4 .component-name,
    .level-4 .task-name,
    .level-5 .level-name,
    .level-5 .location-name,
    .level-5 .component-name,
    .level-5 .task-name,
    .level-6 .level-name,
    .level-6 .location-name,
    .level-6 .component-name,
    .level-6 .task-name,
    .level-7 .level-name,
    .level-7 .location-name,
    .level-7 .component-name,
    .level-7 .task-name,
    .level-8 .level-name,
    .level-8 .location-name,
    .level-8 .component-name,
    .level-8 .task-name,
    .level-9 .level-name,
    .level-9 .location-name,
    .level-9 .component-name,
    .level-9 .task-name,
    .level-10 .level-name,
    .level-10 .location-name,
    .level-10 .component-name,
    .level-10 .task-name,
    .level-11 .level-name,
    .level-11 .location-name,
    .level-11 .component-name,
    .level-11 .task-name,
    .level-12 .level-name,
    .level-12 .location-name,
    .level-12 .component-name,
    .level-12 .task-name,
    .level-13 .level-name,
    .level-13 .location-name,
    .level-13 .component-name,
    .level-13 .task-name,
    .level-14 .level-name,
    .level-14 .location-name,
    .level-14 .component-name,
    .level-14 .task-name {
        background: var(--bs-secondary-bg) !important;
    }

    .level-0 .level-name,
    .level-1 .level-name,
    .level-2 .level-name,
    .level-3 .level-name,
    .level-4 .level-name,
    .level-5 .level-name,
    .level-6 .level-name,
    .level-7 .level-name,
    .level-8 .level-name,
    .level-9 .level-name,
    .level-10 .level-name,
    .level-11 .level-name,
    .level-12 .level-name,
    .level-13 .level-name,
    .level-14 .level-name {
        border-left: 4px solid #6c757d !important;
        font-weight: 700;
        font-size: 1.1rem;
        color: var(--bs-body-color);
        vertical-align: middle;
        text-align: center;
        padding: 20px 24px !important;
    }

    .level-0:hover td,
    .level-1:hover td,
    .level-2:hover td,
    .level-3:hover td,
    .level-4:hover td,
    .level-5:hover td,
    .level-6:hover td,
    .level-7:hover td,
    .level-8:hover td,
    .level-9:hover td,
    .level-10:hover td,
    .level-11:hover td,
    .level-12:hover td,
    .level-13:hover td,
    .level-14:hover td {
        background: var(--bs-tertiary-bg) !important;
    }

    /* Colonne Conform - fond adapté au thème */
    .inspection-table tbody td:last-child {
        background: var(--bs-body-bg) !important;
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
        color: var(--bs-body-color);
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
        background: #6c757d;
        border-color: #5a6268;
    }

    .status-toggle-btn.conform:hover {
        background: #5a6268;
        box-shadow: 0 4px 12px rgba(108, 117, 125, 0.4);
    }

    .status-toggle-btn.non-conform {
        background: #495057;
        border-color: #343a40;
    }

    .status-toggle-btn.non-conform:hover {
        background: #343a40;
        box-shadow: 0 4px 12px rgba(73, 80, 87, 0.4);
    }

    .status-toggle-btn i {
        font-weight: 700;
        font-size: 1.3rem;
        transition: all 0.2s ease;
        position: relative;
        z-index: 1;
        color: white !important;
    }

    .form-toggle-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border-radius: 8px;
        background: #6c757d;
        border: 2px solid #5a6268;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-left: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .form-toggle-btn:hover {
        background: #5a6268;
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(108, 117, 125, 0.4);
    }

    .form-toggle-btn i {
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
        color: var(--bs-body-color);
        font-size: 1.5rem;
        letter-spacing: -0.02em;
    }

    .card-subtitle {
        color: var(--bs-secondary-color);
        font-size: 0.9375rem;
        font-weight: 500;
    }

    /* Scrollbar moderne */
    .inspection-table-wrapper::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    .inspection-table-wrapper::-webkit-scrollbar-track {
        background: var(--bs-secondary-bg);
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
        background: rgba(33, 150, 243, 0.1) !important;
    }

    /* Style pour la case à cocher de complétion */
    #inspectionCompleted {
        transition: all 0.3s ease;
    }

    #inspectionCompleted:disabled {
        opacity: 0.5;
        cursor: not-allowed !important;
    }

    #inspectionCompleted:not(:disabled):hover {
        transform: scale(1.1);
    }

    .form-check-label:hover {
        cursor: pointer;
    }

    .inspection-table tbody:hover td.component-name, 
    .inspection-table tbody:hover td.location-name, 
    .inspection-table tbody:hover td.level-name, 
    .inspection-table tbody:hover td.task-name:hover {
        background: var(--bs-tertiary-bg) !important;
        border: 2px solid var(--bs-secondary-color) !important;
    }
</style>
@endpush

@push('scripts')
<script>
    let currentDetailId = null;
    let currentButton = null;
    let currentDetailName = '';

    // ======== PWA — Offline helpers ========

    // Liste des utilisateurs embarquée dans la page pour usage offline
    const _OFFLINE_USERS = @json($users ?? []);

    function _openOfflineDB() {
        return window.PwaOffline.openDB();
    }

    async function _queueDetails(url, csrfToken, fields) {
        var db = await _openOfflineDB();
        return new Promise(function (resolve, reject) {
            var tx = db.transaction('details_queue', 'readwrite');
            tx.objectStore('details_queue').add(Object.assign({ url: url, csrfToken: csrfToken }, fields));
            tx.oncomplete = resolve;
            tx.onerror    = function () { reject(tx.error); };
        });
    }

    async function _queueConform(detailId, statusValue, url, bodyParams, userInspectionId) {
        var db = await _openOfflineDB();
        return new Promise(function (resolve, reject) {
            var tx = db.transaction(['conform_queue', 'conform_states'], 'readwrite');
            tx.objectStore('conform_queue').add({ url: url, body: bodyParams });
            tx.objectStore('conform_states').put({ stateKey: 'detail_' + detailId, detailId: detailId, is_conform: statusValue, user_inspection_id: userInspectionId });
            tx.oncomplete = resolve;
            tx.onerror    = function () { reject(tx.error); };
        });
    }

    async function _queueNc(detailId, url, csrfToken, fields) {
        var _userInspectionId = {{ $userInspection->id }};
        var _ncKey = 'detail_' + detailId + '_ui_' + _userInspectionId;
        var db = await _openOfflineDB();
        return new Promise(function (resolve, reject) {
            var item = Object.assign({ url: url, csrfToken: csrfToken, detailId: detailId, userInspectionId: _userInspectionId }, fields);
            var tx = db.transaction(['nc_queue', 'nc_states'], 'readwrite');
            tx.objectStore('nc_queue').add(item);
            tx.objectStore('nc_states').put(Object.assign({ ncKey: _ncKey, detailId: parseInt(detailId, 10) || detailId, userInspectionId: _userInspectionId }, fields));
            tx.oncomplete = resolve;
            tx.onerror    = function () { reject(tx.error); };
        });
    }

    async function _queueComplete(url, csrfToken) {
        var db = await _openOfflineDB();
        return new Promise(function (resolve, reject) {
            var tx = db.transaction('complete_queue', 'readwrite');
            tx.objectStore('complete_queue').add({ url: url, csrfToken: csrfToken });
            tx.oncomplete = resolve;
            tx.onerror    = function () { reject(tx.error); };
        });
    }

    async function _savePendingComplete(meta) {
        try {
            var db = await _openOfflineDB();
            return new Promise(function (resolve, reject) {
                var tx = db.transaction('inspections_meta', 'readwrite');
                tx.objectStore('inspections_meta').put(meta);
                tx.oncomplete = resolve;
                tx.onerror    = function () { reject(tx.error); };
            });
        } catch (e) { /* ignore */ }
    }

    async function _registerBgSync(tag) {
        if (!('serviceWorker' in navigator)) return;
        try {
            var reg = await navigator.serviceWorker.ready;
            if (reg.sync) await reg.sync.register(tag);
        } catch (e) {
            console.warn('Background sync not available:', e);
        }
    }

    // Mettre à jour conform_states directement (sans toucher conform_queue)
    // Utilisé après la sauvegarde d'une NC résolue pour refléter l'état réel
    async function _writeConformState(detailId, isConformValue) {
        try {
            var db = await _openOfflineDB();
            return new Promise(function (resolve, reject) {
                var tx = db.transaction('conform_states', 'readwrite');
                tx.objectStore('conform_states').put({
                    stateKey:   'detail_' + detailId,
                    detailId:   detailId,
                    is_conform: isConformValue,
                    user_inspection_id: {{ $userInspection->id }},
                });
                tx.oncomplete = resolve;
                tx.onerror    = function () { reject(tx.error); };
            });
        } catch (e) { /* ignore */ }
    }

    // Applique les états conform en attente (offline) à l'UI au chargement de la page
    async function _applyOfflineConformStates() {
        try {
            var db = await _openOfflineDB();
            var states = await new Promise(function (resolve, reject) {
                var tx  = db.transaction('conform_states', 'readonly');
                var req = tx.objectStore('conform_states').getAll();
                req.onsuccess = function () { resolve(req.result); };
                req.onerror   = function () { reject(req.error); };
            });
            var _currentUserInspectionId = {{ $userInspection->id }};
            states
                .filter(function (s) { return s.user_inspection_id === _currentUserInspectionId; })
                .forEach(function (state) {
                var row = document.querySelector('tr[data-detail-id="' + state.detailId + '"]');
                if (!row) return;
                var isConform = state.is_conform === 1 || state.is_conform === true || state.is_conform === '1' || state.is_conform === 'true';
                updateTaskNameBackground(row, isConform);
                var btn = row.querySelector('.status-toggle-btn');
                if (!btn) {
                    if (!isConform) return; // Déjà non-conforme depuis le serveur, rien à faire sur les boutons
                    // isConform mais pas de status-toggle-btn → le point était non-conforme côté serveur
                    // Il faut créer le bouton conforme et supprimer le form-toggle-btn
                    var _fb = row.querySelector('.form-toggle-btn');
                    if (_fb) _fb.remove();
                    var _conformBtn = document.createElement('button');
                    _conformBtn.type = 'button';
                    _conformBtn.className = 'btn btn-link p-0 status-toggle-btn conform';
                    _conformBtn.setAttribute('data-detail-id', state.detailId);
                    _conformBtn.setAttribute('onclick', 'toggleConformStatus(this)');
                    _conformBtn.setAttribute('title', '{{ __("inspection.table.conform") }}');
                    _conformBtn.innerHTML = '<i class="ti ti-check fs-4"></i>';
                    var _container = row.querySelector('.d-flex');
                    if (_container) _container.appendChild(_conformBtn);
                    return;
                }
                if (!isConform){
                    btn.style.display = 'none';
                    btn.classList.add('non-conform');
                    btn.classList.remove('conform');
                    if (!row.querySelector('.form-toggle-btn')) {
                        var _nc = document.createElement('button');
                        _nc.type = 'button';
                        _nc.className = 'btn btn-link p-0 form-toggle-btn';
                        _nc.setAttribute('data-detail-id', state.detailId);
                        _nc.setAttribute('onclick', 'openNonConformityFormFromButton(this)');
                        _nc.setAttribute('title', '{{ __("inspection.fill_non_conformity_form") }}');
                        _nc.innerHTML = '<i class="ti ti-file-text fs-4"></i>';
                        btn.parentElement.appendChild(_nc);
                    }
                } else {
                    btn.style.display = '';
                    btn.classList.remove('non-conform');
                    btn.classList.add('conform');
                    var fb = row.querySelector('.form-toggle-btn');
                    if (fb) fb.remove();
                }
            });
            if (states.length) updateCompletionCheckboxState();
        } catch (e) {
            console.warn('Could not apply offline conform states:', e);
        }
    }

    // Lire un File en base64 (pour nc_queue)
    function _readFileAsB64(file) {
        return new Promise(function (resolve) {
            if (!file) { resolve(null); return; }
            var reader = new FileReader();
            reader.onload = function (e) { resolve(e.target.result); };
            reader.readAsDataURL(file);
        });
    }

    // Sauvegarde locale d'un état NC (sans enfile dans nc_queue — juste le state)
    async function _saveNcState(detailId, fields) {
        var _userInspectionId = {{ $userInspection->id }};
        var _ncKey = 'detail_' + detailId + '_ui_' + _userInspectionId;
        try {
            var db = await _openOfflineDB();
            return new Promise(function (resolve, reject) {
                var tx = db.transaction('nc_states', 'readwrite');
                tx.objectStore('nc_states').put(Object.assign({ ncKey: _ncKey, detailId: parseInt(detailId, 10) || detailId, userInspectionId: _userInspectionId }, fields));
                tx.oncomplete = resolve;
                tx.onerror    = function () { reject(tx.error); };
            });
        } catch (e) { /* ignore */ }
    }

    // Lecture d'un état NC sauvegardé localement
    async function _loadNcState(detailId) {
        var _userInspectionId = {{ $userInspection->id }};
        var _ncKey = 'detail_' + detailId + '_ui_' + _userInspectionId;
        try {
            var db = await _openOfflineDB();
            return new Promise(function (resolve) {
                var tx  = db.transaction('nc_states', 'readonly');
                var req = tx.objectStore('nc_states').get(_ncKey);
                req.onsuccess = function () { resolve(req.result || null); };
                req.onerror   = function () { resolve(null); };
            });
        } catch (e) { return null; }
    }

    // ======== Fin helpers offline ========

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
    async function updateConformStatus(newStatus) {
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

        // === OFFLINE : queue + mise à jour UI optimiste ===
        var _online = await isOnline();  
        if (!_online) {
            var _savedDetailId = currentDetailId;
            var _savedButton   = currentButton;

            _queueConform(_savedDetailId, statusValue, url, params.toString(), {{ $userInspection->id }})
                .then(function () { return _registerBgSync('sync-conform-updates'); })
                .catch(function (e) { console.error('Offline queue conform error:', e); });

            // Mise à jour UI
            var _detailRow = _savedButton.closest('tr');
            updateTaskNameBackground(_detailRow, newStatus === 1);
            if (newStatus === 1) {
                _savedButton.style.display = '';
                _savedButton.classList.remove('non-conform');
                _savedButton.classList.add('conform');
                var _fb = _detailRow.querySelector('.form-toggle-btn');
                if (_fb) _fb.remove();
            } else {
                _savedButton.style.display = 'none';
                _savedButton.classList.remove('conform');
                _savedButton.classList.add('non-conform');
                var _offlineFb = _detailRow.querySelector('.form-toggle-btn');
                if (!_offlineFb) {
                    var _nc = document.createElement('button');
                    _nc.type = 'button';
                    _nc.className = 'btn btn-link p-0 form-toggle-btn';
                    _nc.setAttribute('data-detail-id', _savedDetailId);
                    _nc.setAttribute('onclick', 'openNonConformityFormFromButton(this)');
                    _nc.setAttribute('title', '{{ __("inspection.fill_non_conformity_form") }}');
                    _nc.innerHTML = '<i class="ti ti-file-text fs-4"></i>';
                    _savedButton.parentElement.appendChild(_nc);
                    _offlineFb = _nc;
                }
                // Fermer le modal de statut puis ouvrir le modal NC (comme en mode online)
                var _smNc = bootstrap.Modal.getInstance(document.getElementById('conformStatusModal'));
                if (_smNc) _smNc.hide();
                updateCompletionCheckboxState();
                currentDetailId   = null;
                currentButton     = null;
                currentDetailName = '';
                var _fbToOpen = _offlineFb;
                setTimeout(function () { openNonConformityFormFromButton(_fbToOpen); }, 300);
                return;
            }
            var _sm = bootstrap.Modal.getInstance(document.getElementById('conformStatusModal'));
            if (_sm) _sm.hide();
            updateCompletionCheckboxState();
            currentDetailId  = null;
            currentButton    = null;
            currentDetailName = '';
            return;
        }
        // === FIN OFFLINE ===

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
                // Réponse synthétique du SW (offline/queued) : afficher un indicateur
                if (data.queued) {
                    const syncEl = document.getElementById('sync-status');
                    if (syncEl) {
                        syncEl.textContent = '{{ __("inspection.status_queued_offline") }}';
                        syncEl.className   = 'badge bg-warning text-dark';
                        syncEl.removeAttribute('hidden');
                    }
                }

                // Trouver la ligne du tableau correspondante
                const detailRow = currentButton.closest('tr');

                // Mettre à jour le fond de la cellule task-name
                updateTaskNameBackground(detailRow, newStatus === 1);

                if (newStatus === 1) {
                    currentButton.style.display = '';
                    currentButton.classList.remove('non-conform');
                    currentButton.classList.add('conform');

                    const formButton = detailRow.querySelector('.form-toggle-btn');
                    if (formButton) {
                        formButton.remove();
                    }
                } else {
                    currentButton.style.display = 'none';
                    currentButton.classList.remove('conform');
                    currentButton.classList.add('non-conform');

                    const formButton = detailRow.querySelector('.form-toggle-btn');
                    let newFormButton = null;
                    if (!formButton) {
                        const detailId = currentButton.getAttribute('data-detail-id');
                        const buttonContainer = currentButton.parentElement;
                        newFormButton = document.createElement('button');
                        newFormButton.type = 'button';
                        newFormButton.className = 'btn btn-link p-0 form-toggle-btn';
                        newFormButton.setAttribute('data-detail-id', detailId);
                        newFormButton.setAttribute('onclick', 'openNonConformityFormFromButton(this)');
                        newFormButton.setAttribute('title', '{{ __("inspection.fill_non_conformity_form") }}');
                        newFormButton.innerHTML = '<i class="ti ti-file-text fs-4"></i>';
                        buttonContainer.appendChild(newFormButton);
                    }

                    // Fermer le modal de statut
                    const modal = bootstrap.Modal.getInstance(document.getElementById('conformStatusModal'));
                    if (modal) modal.hide();

                    // Ouvrir le formulaire NC automatiquement uniquement si la requête est passée sur le serveur
                    if (!data.queued) {
                        setTimeout(() => {
                            const buttonToUse = formButton || newFormButton;
                            if (buttonToUse) openNonConformityFormFromButton(buttonToUse);
                        }, 300);
                    }
                }

                // Fermer le modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('conformStatusModal'));
                if (modal) modal.hide();

                updateCompletionCheckboxState();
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

    // Charge le formulaire NC en mode offline, avec restauration depuis nc_states
    function _populateUserSelects(selectedResponsibleId, selectedResolvedById) {
        var responsibleSelect = document.getElementById('responsible_id');
        var resolvedBySelect  = document.getElementById('resolved_by_id');

        // Vider les options existantes (sauf la première)
        while (responsibleSelect.options.length > 1) responsibleSelect.remove(1);
        while (resolvedBySelect.options.length > 1)  resolvedBySelect.remove(1);

        _OFFLINE_USERS.forEach(function (user) {
            var label = (user.fname || '') + ' ' + (user.lname || '');
            responsibleSelect.add(new Option(label, user.id));
            resolvedBySelect.add(new Option(label, user.id));
        });

        if (selectedResponsibleId) responsibleSelect.value = selectedResponsibleId;
        if (selectedResolvedById)  resolvedBySelect.value  = selectedResolvedById;
    }

    async function _openNcFormOffline(detailId, button) {
        var row = document.querySelector('tr[data-detail-id="' + detailId + '"]');
        document.getElementById('auto_level_name').textContent     = (row && row.getAttribute('data-level-name'))     || '-';
        document.getElementById('auto_location_name').textContent  = (row && row.getAttribute('data-location-name'))  || '-';
        document.getElementById('auto_component_name').textContent = (row && row.getAttribute('data-component-name')) || '-';
        document.getElementById('auto_detail_name').textContent    = (row && row.getAttribute('data-detail-name'))    || '-';
        document.getElementById('nonConformityForm').setAttribute('data-detail-id', detailId);

        // Tenter de restaurer les données sauvegardées localement
        var saved = await _loadNcState(detailId);

        if (saved) {
            document.getElementById('nonConformityForm').reset();

            // Peupler les selects depuis la liste embarquée, puis restaurer les valeurs sauvegardées
            _populateUserSelects(saved.responsible_id || '', saved.resolved_by_id || '');

            document.getElementById('description').value       = saved.description       || '';
            document.getElementById('observation_date').value  = saved.observation_date  || '';
            document.getElementById('deadline_date').value     = saved.deadline_date     || '';
            document.getElementById('resolved').checked        = !!saved.resolved;

            if (saved.resolved) {
                document.getElementById('resolution_date').value     = saved.resolution_date     || '';
                document.getElementById('resolution_comments').value = saved.resolution_comments || '';
            }

            // Image non-conforme (base64 stocké en offline)
            if (saved.non_conform_image_b64) {
                document.getElementById('non_conform_image_display').src = saved.non_conform_image_b64;
                document.getElementById('non_conform_image_preview').style.display = 'block';
                document.getElementById('has_non_conform_image').checked = true;
                document.getElementById('no_non_conform_image').checked  = false;
                document.getElementById('non_conform_image_upload').style.display = 'block';
            } else {
                document.getElementById('non_conform_image_display').src = '';
                document.getElementById('non_conform_image_preview').style.display = 'none';
                document.getElementById('has_non_conform_image').checked = true;
                document.getElementById('no_non_conform_image').checked  = false;
            }

            // Image résolue (base64 stocké en offline)
            if (saved.resolved && saved.resolved_image_b64) {
                document.getElementById('resolved_image_display').src = saved.resolved_image_b64;
                document.getElementById('resolved_image_preview').style.display = 'block';
                document.getElementById('has_resolved_image').checked = true;
                document.getElementById('no_resolved_image').checked  = false;
                document.getElementById('resolved_image_upload').style.display = 'block';
            } else {
                document.getElementById('resolved_image_display').src = '';
                document.getElementById('resolved_image_preview').style.display = 'none';
                document.getElementById('resolved_image_upload').style.display  = 'none';
                document.getElementById('no_resolved_image').checked = true;
                document.getElementById('has_resolved_image').checked = false;
            }

            toggleResolutionSection();
        } else {
            // Aucune donnée sauvegardée : formulaire vierge avec selects peuplés
            document.getElementById('nonConformityForm').reset();
            _populateUserSelects(null, null);
            document.getElementById('non_conform_image_display').src = '';
            document.getElementById('resolved_image_display').src = '';
            document.getElementById('resolved_image_preview').style.display = 'none';
            document.getElementById('resolved_image_upload').style.display  = 'none';
            document.getElementById('resolved_image_section').style.display = 'none';
            document.getElementById('resolution_section').style.display     = 'none';
            document.getElementById('has_non_conform_image').checked = true;
            document.getElementById('no_resolved_image').checked     = true;
        }

        var modal = new bootstrap.Modal(document.getElementById('nonConformityModal'));
        modal.show();
    }

    function getRandomString () {
        return Math.random().toString(36).substring(2, 15)
    }

    async function isOnline () {
        if (!window.navigator.onLine) return false

        const url = new URL(window.location.origin)
        url.searchParams.set('rand', getRandomString())

        try {
            const controller = new AbortController()
            const timer = setTimeout(() => controller.abort(), 4000)
            const response = await fetch(url.toString(), {
                method: 'HEAD',
                cache: 'no-store',
                signal: controller.signal,
            })
            clearTimeout(timer)
            return response.ok
        } catch {
            return false
        }
    }

    // Ouvrir le formulaire de non-conformité depuis le bouton
    async function openNonConformityFormFromButton(button) {
        const detailId = button.getAttribute('data-detail-id');
        if (!detailId) {
            alert('{{ __("inspection.error_loading_form") }}');
            return;
        }

        // Vérification réelle de la connectivité (isOnline() est async — await obligatoire)
        const online = await isOnline();
        if (!online) {
            _openNcFormOffline(detailId, button);
            return;
        }

        // Récupérer le token CSRF
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (!csrfToken) {
            console.error('CSRF token not found');
            alert('{{ __("inspection.error_loading_form") }}');
            return;
        }

        // Charger les données du formulaire
        const url = '{{ route("inspection-non-conformity.form", [":locale", ":detailId"]) }}'
            .replace(':locale', '{{ app()->getLocale() }}')
            .replace(':detailId', detailId);

        fetch(url, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(async response => {
            if (!response.ok) {
                const errorData = await response.json().catch(() => ({ message: 'Error loading form' }));
                throw new Error(errorData.message || 'Error loading form');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Remplir les champs auto-remplis
                document.getElementById('auto_level_name').textContent = data.levelName || '-';
                document.getElementById('auto_location_name').textContent = data.locationName || '-';
                document.getElementById('auto_component_name').textContent = data.componentName || '-';
                document.getElementById('auto_detail_name').textContent = data.detailName || '-';

                // Remplir les dropdowns d'utilisateurs D'ABORD
                const responsibleSelect = document.getElementById('responsible_id');
                const resolvedBySelect = document.getElementById('resolved_by_id');

                // Vider les options existantes (sauf la première)
                while (responsibleSelect.options.length > 1) {
                    responsibleSelect.remove(1);
                }
                while (resolvedBySelect.options.length > 1) {
                    resolvedBySelect.remove(1);
                }

                // Ajouter les utilisateurs
                if (data.users) {
                    data.users.forEach(user => {
                        const option1 = new Option(`${user.fname} ${user.lname}`, user.id);
                        const option2 = new Option(`${user.fname} ${user.lname}`, user.id);
                        responsibleSelect.add(option1);
                        resolvedBySelect.add(option2);
                    });
                }

                // Remplir les champs du formulaire si des données existent (APRÈS avoir rempli les selects)
                if (data.nonConformity) {
                    const nc = data.nonConformity;
                    document.getElementById('description').value = nc.description || '';
                    document.getElementById('observation_date').value = nc.observation_date || '';
                    document.getElementById('deadline_date').value = nc.deadline_date || '';
                    // Définir la valeur du responsable APRÈS avoir rempli les options
                    document.getElementById('responsible_id').value = nc.responsible_id || '';
                    document.getElementById('resolved').checked = nc.resolved || false;
                    // Définir la valeur du résolu par APRÈS avoir rempli les options
                    document.getElementById('resolved_by_id').value = nc.resolved_by_id || '';
                    document.getElementById('resolution_date').value = nc.resolution_date || '';
                    document.getElementById('resolution_comments').value = nc.resolution_comments || '';

                    // Afficher les images existantes si elles existent
                    if (nc.non_conform_image != null && nc.non_conform_image) {
                        const imageUrl = '{{ asset("storage") }}/' + nc.non_conform_image;
                        document.getElementById('non_conform_image_display').src = imageUrl;
                        document.getElementById('non_conform_image_preview').style.display = 'block';
                        document.getElementById('has_non_conform_image').checked = true;
                        document.getElementById('no_non_conform_image').checked = false;
                        document.getElementById('non_conform_image_upload').style.display = 'block';
                    } else {
                        document.getElementById('non_conform_image_display').src = '';
                        document.getElementById('non_conform_image_preview').style.display = 'none';
                        document.getElementById('has_non_conform_image').checked = true;
                        document.getElementById('no_non_conform_image').checked = false;
                    }

                    if (nc.resolved_image) {
                        const imageUrl = '{{ asset("storage") }}/' + nc.resolved_image;
                        document.getElementById('resolved_image_display').src = imageUrl;
                        document.getElementById('resolved_image_preview').style.display = 'block';
                        document.getElementById('has_resolved_image').checked = true;
                        document.getElementById('no_resolved_image').checked = false;
                        document.getElementById('resolved_image_upload').style.display = 'block';
                    } else {
                        document.getElementById('resolved_image_display').src = '';
                        document.getElementById('resolved_image_preview').style.display = 'none';
                        document.getElementById('resolved_image_upload').style.display = 'none';
                        document.getElementById('has_resolved_image').checked = false;
                        document.getElementById('no_resolved_image').checked = true;
                    }

                    // Afficher/masquer les sections de résolution
                    toggleResolutionSection();
                } else {
                    // Réinitialiser le formulaire
                    document.getElementById('nonConformityForm').reset();
                    document.getElementById('non_conform_image_display').src = '';
                    document.getElementById('resolved_image_display').src = '';
                    document.getElementById('resolved_image_preview').style.display = 'none';
                    document.getElementById('resolved_image_upload').style.display = 'none';
                    document.getElementById('resolved_image_section').style.display = 'none';
                    document.getElementById('resolution_section').style.display = 'none';
                    document.getElementById('has_non_conform_image').checked = true;
                    document.getElementById('no_non_conform_image').checked = false;
                    document.getElementById('has_resolved_image').checked = false;
                    document.getElementById('no_resolved_image').checked = true;
                }

                // Stocker le detailId pour la sauvegarde
                document.getElementById('nonConformityForm').setAttribute('data-detail-id', detailId);

                // Ouvrir le modal
                const modal = new bootstrap.Modal(document.getElementById('nonConformityModal'));
                modal.show();
            } else {
                alert(data.message || '{{ __("inspection.error_loading_form") }}');
            }
        })
        .catch(async error => {
            // Réseau coupé entre le check isOnline() et la requête → fallback offline
            var _online = await isOnline();
            if (!_online || error instanceof TypeError) {
                _openNcFormOffline(detailId, button);
            } else {
                console.error('Error loading form:', error);
                alert(error.message || '{{ __("inspection.error_loading_form") }}');
            }
        });
    }

    // Basculer l'affichage de la section de résolution
    function toggleResolutionSection() {
        const resolvedCheckbox = document.getElementById('resolved');
        const resolvedImageSection = document.getElementById('resolved_image_section');
        const resolutionSection = document.getElementById('resolution_section');

        if (resolvedCheckbox.checked) {
            resolvedImageSection.style.display = 'block';
            resolutionSection.style.display = 'block';
        } else {
            resolvedImageSection.style.display = 'none';
            resolutionSection.style.display = 'none';
        }
    }

    function initializeCameraFunctionality() {
        // non_conforme image camera
        const nc_initCameraButton = document.getElementById('take_photo_button');
        const nc_capture = document.getElementById('capture_btn');
        const nc_cancel = document.getElementById('cancel_capture_btn');
        const nc_videoElement = document.getElementById('video');
        const nc_videoContainer = document.getElementById('videoContainer');
        const nc_imageDisplay = document.getElementById('non_conform_image_display');
        const nc_imageInput = document.getElementById('non_conform_image');

        //resolve image camera
        const res_initCameraButton = document.getElementById('take_resolve_photo_button');
        const res_capture = document.getElementById('resolve_capture_btn');
        const res_cancel = document.getElementById('cancel_resolve_capture_btn');
        const res_videoElement = document.getElementById('resolve_video');
        const res_videoContainer = document.getElementById('resolve_videoContainer');
        const res_imageDisplay = document.getElementById('resolved_image_display');
        const res_imageInput = document.getElementById('resolved_image');

        // Gestion du clic sur le bouton "Prendre une photo"
        nc_initCameraButton.addEventListener('click', initCamera(nc_initCameraButton, nc_imageDisplay, nc_videoContainer, nc_videoElement, nc_imageInput, nc_capture, nc_cancel));
        res_initCameraButton.addEventListener('click', initCamera(res_initCameraButton, res_imageDisplay, res_videoContainer, res_videoElement, res_imageInput, res_capture, res_cancel));

        // Gestion du clic sur le bouton "Capture"
        nc_capture.addEventListener('click', function (event) {
            event.preventDefault();
            capturePhoto(nc_initCameraButton, nc_videoElement, nc_imageInput, nc_capture, nc_cancel, nc_imageDisplay);
        });
        res_capture.addEventListener('click', function (event) {
            event.preventDefault();
            capturePhoto(res_initCameraButton, res_videoElement, res_imageInput, res_capture, res_cancel, res_imageDisplay);
        });

        // Gestion du clic sur le bouton "Cancel"
        nc_cancel.addEventListener('click', function (event) {
            event.preventDefault();
            cancelCamera(nc_initCameraButton, nc_capture, nc_cancel, nc_videoContainer, nc_imageDisplay);
        });
        res_cancel.addEventListener('click', function (event) {
            event.preventDefault();
            cancelCamera(res_initCameraButton, res_capture, res_cancel, res_videoContainer, res_imageDisplay);
        });

        // Arrêter la caméra quand le modal se ferme
        document.getElementById('nonConformityModal').addEventListener('hidden.bs.modal', stopCamera);
    }

    // Gérer l'affichage/masquage de l'upload d'image non-conforme
    document.addEventListener('DOMContentLoaded', function() {
        // Vérifier l'état de la case à cocher au chargement de la page
        // Utiliser un petit délai pour s'assurer que le DOM est complètement rendu
        setTimeout(function() {
            updateCompletionCheckboxState();
        }, 100);

        const nonConformImageOption = document.querySelectorAll('input[name="non_conform_image_option"]');
        const nonConformImageUpload = document.getElementById('non_conform_image_upload');

        nonConformImageOption.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === '1' && this.id === 'has_non_conform_image') {
                    nonConformImageUpload.style.display = 'block';

                    document.getElementById('non_conform_image_preview').style.display = 'block';
                } else if (this.value === '0' && this.id === 'no_non_conform_image') {
                    nonConformImageUpload.style.display = 'none';
                    document.getElementById('non_conform_image').value = '';
                    document.getElementById('non_conform_image_preview').style.display = 'none';
                }
            });
        });

        // Gérer l'affichage/masquage de l'upload d'image résolue
        const resolvedImageOption = document.querySelectorAll('input[name="resolved_image_option"]');
        const resolvedImageUpload = document.getElementById('resolved_image_upload');
        const resolved_image_preview = document.getElementById('resolved_image_preview');

        resolvedImageOption.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === '1' && this.id === 'has_resolved_image') {
                    resolvedImageUpload.style.display = 'block';
                    resolved_image_preview.style.display = 'block';
                } else if (this.value === '0' && this.id === 'no_resolved_image') {
                    resolvedImageUpload.style.display = 'none';
                    document.getElementById('resolved_image').value = '';
                    document.getElementById('resolved_image_preview').style.display = 'none';
                }
            });
        });

        // Prévisualisation des images
        const nonConformImageInput = document.getElementById('non_conform_image');
        if (nonConformImageInput) {
            nonConformImageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('non_conform_image_display').src = e.target.result;
                        document.getElementById('non_conform_image_preview').style.display = 'block';
                        document.getElementById('videoContainer').classList.add('d-none');
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        const resolvedImageInput = document.getElementById('resolved_image');
        if (resolvedImageInput) {
            resolvedImageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('resolved_image_display').src = e.target.result;
                        document.getElementById('resolved_image_preview').style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        initializeCameraFunctionality();
    });

    // Sauvegarder le formulaire de non-conformité
    async function saveNonConformity() {
        const form = document.getElementById('nonConformityForm');
        const detailId = form.getAttribute('data-detail-id');

        if (!detailId) {
            console.error('Missing detail ID');
            return;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (!csrfToken) {
            console.error('CSRF token not found');
            return;
        }

        // Capturer les champs texte immédiatement (avant tout async) pour la sauvegarde locale
        const _resolvedCb = document.getElementById('resolved');
        const _localNcSnapshot = {
            description:          document.getElementById('description').value || '',
            observation_date:     document.getElementById('observation_date').value || '',
            deadline_date:        document.getElementById('deadline_date').value || '',
            responsible_id:       document.getElementById('responsible_id').value || '',
            resolved:             _resolvedCb.checked ? 1 : 0,
            resolved_by_id:       _resolvedCb.checked ? (document.getElementById('resolved_by_id').value || '') : '',
            resolution_date:      _resolvedCb.checked ? (document.getElementById('resolution_date').value || '') : '',
            resolution_comments:  _resolvedCb.checked ? (document.getElementById('resolution_comments').value || '') : '',
        };

        // Créer FormData
        const formData = new FormData();
        formData.append('_token', csrfToken);

        // Ajouter les champs du formulaire
        formData.append('description', document.getElementById('description').value || '');
        formData.append('observation_date', document.getElementById('observation_date').value || '');
        formData.append('deadline_date', document.getElementById('deadline_date').value || '');
        formData.append('responsible_id', document.getElementById('responsible_id').value || '');

        // Gérer l'image non-conforme
        const nonConformImageOption = document.querySelector('input[name="non_conform_image_option"]:checked');
        if (nonConformImageOption && nonConformImageOption.value === '1') {
            const nonConformImageFile = document.getElementById('non_conform_image').files[0];
            if (nonConformImageFile) {
                formData.append('non_conform_image', nonConformImageFile);
            }
        }

        // Checkbox résolu
        const resolvedCheckbox = document.getElementById('resolved');
        formData.append('resolved', resolvedCheckbox.checked ? '1' : '0');

        // Si résolu, ajouter les champs de résolution
        if (resolvedCheckbox.checked) {
            formData.append('resolved_by_id', document.getElementById('resolved_by_id').value || '');
            formData.append('resolution_date', document.getElementById('resolution_date').value || '');
            formData.append('resolution_comments', document.getElementById('resolution_comments').value || '');

            // Gérer l'image résolue
            const resolvedImageOption = document.querySelector('input[name="resolved_image_option"]:checked');
            if (resolvedImageOption && resolvedImageOption.value === '1') {
                const resolvedImageFile = document.getElementById('resolved_image').files[0];
                if (resolvedImageFile) {
                    formData.append('resolved_image', resolvedImageFile);
                }
            }
        }

        // Désactiver le bouton de sauvegarde
        const saveButton = form.querySelector('button[onclick="saveNonConformity()"]');
        saveButton.disabled = true;
        saveButton.textContent = '{{ __("app.saving") }}...';

        // Envoyer la requête
        const url = '{{ route("inspection-non-conformity.store", [":locale", ":detailId"]) }}'
            .replace(':locale', '{{ app()->getLocale() }}')
            .replace(':detailId', detailId);

        // === OFFLINE : queue la NC dans IndexedDB ===
        var _online = await isOnline();
        if (!_online) {
            const _ncImageOpt = document.querySelector('input[name="non_conform_image_option"]:checked');
            const _resImageOpt = document.querySelector('input[name="resolved_image_option"]:checked');
            const _ncFile  = document.getElementById('non_conform_image').files[0];
            const _resFile = document.getElementById('resolved_image').files[0];
            Promise.all([
                (_ncImageOpt && _ncImageOpt.value === '1') ? _readFileAsB64(_ncFile) : Promise.resolve(null),
                (_resImageOpt && _resImageOpt.value === '1' && resolvedCheckbox.checked) ? _readFileAsB64(_resFile) : Promise.resolve(null),
            ]).then(function (_imgs) {
                var _fields = {
                    description:          document.getElementById('description').value || '',
                    observation_date:     document.getElementById('observation_date').value || '',
                    deadline_date:        document.getElementById('deadline_date').value || '',
                    responsible_id:       document.getElementById('responsible_id').value || '',
                    resolved:             resolvedCheckbox.checked ? 1 : 0,
                    resolved_by_id:       resolvedCheckbox.checked ? (document.getElementById('resolved_by_id').value || '') : '',
                    resolution_date:      resolvedCheckbox.checked ? (document.getElementById('resolution_date').value || '') : '',
                    resolution_comments:  resolvedCheckbox.checked ? (document.getElementById('resolution_comments').value || '') : '',
                    non_conform_image_b64:  _imgs[0] || null,
                    non_conform_image_name: _ncFile  ? _ncFile.name  : null,
                    resolved_image_b64:     _imgs[1] || null,
                    resolved_image_name:    _resFile ? _resFile.name : null,
                };
                _queueNc(detailId, url, csrfToken, _fields)
                    .then(function () { return _registerBgSync('sync-nc-updates'); })
                    .catch(function (e) { console.error('Offline queue NC error:', e); });
            });

            // Mise à jour de conform_states selon que la NC est résolue ou non
            var _offlineIsConform = resolvedCheckbox.checked ? 1 : 0;
            _writeConformState(detailId, _offlineIsConform).catch(function () {});

            // Fermer le modal et mettre à jour l'UI
            const _ncModal = bootstrap.Modal.getInstance(document.getElementById('nonConformityModal'));
            if (_ncModal) _ncModal.hide();
            updateConformStatusAfterSave(_offlineIsConform);
            saveButton.disabled = false;
            saveButton.textContent = '{{ __("app.save") }}';
            return;
        }
        // === FIN OFFLINE ===

        fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(async response => {
            if (!response.ok) {
                const errorData = await response.json().catch(() => ({ message: 'Error saving' }));
                throw new Error(errorData.message || 'Error saving');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Sauvegarder localement pour disponibilité offline ultérieure
                _saveNcState(detailId, _localNcSnapshot).catch(function () { /* ignore */ });

                // Mettre à jour conform_states avec l'état réel retourné par le serveur
                // (corrige les cas où un état offline périmé persistait en IndexedDB)
                var _serverIsConform = (data.is_conform === 1 || data.is_conform === '1') ? 1 : 0;
                _writeConformState(detailId, _serverIsConform).catch(function () {});

                // Fermer le modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('nonConformityModal'));
                if (modal) {
                    modal.hide();
                }

                // Mettre à jour le statut dans le tableau selon is_conform
                if (data.is_conform === 1 || data.is_conform === '1') {
                    updateConformStatusAfterSave(1);
                } else if (data.is_conform === 0 || data.is_conform === '0') {
                    updateConformStatusAfterSave(0);
                } else {
                    updateCompletionCheckboxState();
                }
            } else {
                console.error('Error saving:', data.message || '{{ __("inspection.error_saving") }}');
            }
        })
        .catch(error => {
            if (error instanceof TypeError) {
                // Réseau coupé entre isOnline() et le fetch → fallback offline
                const _ncImageOpt = document.querySelector('input[name="non_conform_image_option"]:checked');
                const _resImageOpt = document.querySelector('input[name="resolved_image_option"]:checked');
                const _ncFile  = document.getElementById('non_conform_image').files[0];
                const _resFile = document.getElementById('resolved_image').files[0];
                Promise.all([
                    (_ncImageOpt && _ncImageOpt.value === '1') ? _readFileAsB64(_ncFile) : Promise.resolve(null),
                    (_resImageOpt && _resImageOpt.value === '1' && resolvedCheckbox.checked) ? _readFileAsB64(_resFile) : Promise.resolve(null),
                ]).then(function (_imgs) {
                    var _fields = {
                        description:          document.getElementById('description').value || '',
                        observation_date:     document.getElementById('observation_date').value || '',
                        deadline_date:        document.getElementById('deadline_date').value || '',
                        responsible_id:       document.getElementById('responsible_id').value || '',
                        resolved:             resolvedCheckbox.checked ? 1 : 0,
                        resolved_by_id:       resolvedCheckbox.checked ? (document.getElementById('resolved_by_id').value || '') : '',
                        resolution_date:      resolvedCheckbox.checked ? (document.getElementById('resolution_date').value || '') : '',
                        resolution_comments:  resolvedCheckbox.checked ? (document.getElementById('resolution_comments').value || '') : '',
                        non_conform_image_b64:  _imgs[0] || null,
                        non_conform_image_name: _ncFile ? _ncFile.name : null,
                        resolved_image_b64:     _imgs[1] || null,
                        resolved_image_name:    _resFile ? _resFile.name : null,
                    };
                    _queueNc(detailId, url, csrfToken, _fields)
                        .then(function () { return _registerBgSync('sync-nc-updates'); })
                        .catch(function (e) { console.error('Offline queue NC error:', e); });
                });
                var _offlineIsConform = resolvedCheckbox.checked ? 1 : 0;
                _writeConformState(detailId, _offlineIsConform).catch(function () {});
                const _ncModal = bootstrap.Modal.getInstance(document.getElementById('nonConformityModal'));
                if (_ncModal) _ncModal.hide();
                updateConformStatusAfterSave(_offlineIsConform);
            } else {
                console.error('Error saving:', error);
            }
        })
        .finally(() => {
            // Réactiver le bouton
            saveButton.disabled = false;
            saveButton.textContent = '{{ __("app.save") }}';
        });
    }

    // Mettre à jour le statut après sauvegarde
    function updateConformStatusAfterSave(newStatus) {
        const form = document.getElementById('nonConformityForm');
        const detailId = form.getAttribute('data-detail-id');

        if (!detailId) {
            return;
        }

        // Trouver la ligne du tableau correspondante
        const detailRow = document.querySelector(`tr[data-detail-id="${detailId}"]`);
        if (!detailRow) {
            return;
        }

        let statusButton = detailRow.querySelector('.status-toggle-btn');
        const buttonContainer = detailRow.querySelector('.d-flex.align-items-center');

        // Mettre à jour le fond de la cellule task-name
        updateTaskNameBackground(detailRow, newStatus === 1);

        if (newStatus === 1) {
            // Si le status-toggle-btn n'existe pas (item non-conforme au chargement), le créer
            if (!statusButton) {
                statusButton = document.createElement('button');
                statusButton.type = 'button';
                statusButton.className = 'btn btn-link p-0 status-toggle-btn conform';
                statusButton.setAttribute('data-detail-id', detailId);
                statusButton.setAttribute('onclick', 'toggleConformStatus(this)');
                statusButton.setAttribute('title', '{{ __("inspection.table.conform") }}');
                statusButton.innerHTML = '<i class="ti ti-check fs-4"></i>';
                if (buttonContainer) {
                    buttonContainer.appendChild(statusButton);
                }
            } else {
                statusButton.style.display = '';
                const icon = statusButton.querySelector('i');
                icon.classList.remove('ti-x');
                icon.classList.add('ti-check');
                statusButton.classList.remove('non-conform');
                statusButton.classList.add('conform');
            }

            // Supprimer le bouton form car l'élément est maintenant conforme
            const formButton = detailRow.querySelector('.form-toggle-btn');
            if (formButton) {
                formButton.remove();
            }
        } else if (newStatus === 0) {
            if (statusButton) {
                // Cacher le status-toggle-btn
                statusButton.style.display = 'none';
                const icon = statusButton.querySelector('i');
                icon.classList.remove('ti-check');
                icon.classList.add('ti-x');
                statusButton.classList.remove('conform');
                statusButton.classList.add('non-conform');
            }

            // S'assurer que le bouton form existe pour permettre l'édition de la non-conformité
            let formButton = detailRow.querySelector('.form-toggle-btn');
            if (!formButton && buttonContainer) {
                formButton = document.createElement('button');
                formButton.type = 'button';
                formButton.className = 'btn btn-link p-0 form-toggle-btn';
                formButton.setAttribute('data-detail-id', detailId);
                formButton.setAttribute('onclick', 'openNonConformityFormFromButton(this)');
                formButton.setAttribute('title', '{{ __("inspection.fill_non_conformity_form") }}');
                formButton.innerHTML = '<i class="ti ti-file-text fs-4"></i>';
                buttonContainer.appendChild(formButton);
            }
        }

        // Mettre à jour l'état de la case à cocher après changement de statut
        updateCompletionCheckboxState();
    }

    // Fonction pour vérifier si tous les détails sont conformes
    function checkAllDetailsConform() {
        const allDetailRows = document.querySelectorAll('tr[data-detail-id]');

        // S'il n'y a aucun détail, retourner false (on ne peut pas compléter sans détails)
        if (allDetailRows.length === 0) {
            return false;
        }

        let allConform = true;

        for (const row of allDetailRows) {
            const statusButton = row.querySelector('.status-toggle-btn');
            if (!statusButton) {
                // Si une ligne avec data-detail-id n'a pas de bouton, considérer comme non conforme
                allConform = false;
                break;
            }

            // Vérifier si le bouton a la classe "conform" (et pas "non-conform")
            const hasConformClass = statusButton.classList.contains('conform');
            const hasNonConformClass = statusButton.classList.contains('non-conform');

            // Si le bouton n'a pas la classe "conform" OU a la classe "non-conform", c'est non conforme
            if (!hasConformClass || hasNonConformClass) {
                allConform = false;
                break;
            }
        }

        return allConform;
    }

    // Mettre à jour la couleur de fond de la cellule task-name selon la conformité
    function updateTaskNameBackground(detailRow, isConform) {
        const taskNameCell = detailRow.querySelector('.task-name');
        if (taskNameCell) {
            if (isConform) {
                taskNameCell.style.removeProperty('background-color');
            } else {
                taskNameCell.style.setProperty('background-color', 'rgba(222, 121, 131, 0.71)', 'important');
            }
        }
    }

    // Fonction pour mettre à jour l'état de la case à cocher selon la conformité
    function updateCompletionCheckboxState() {
        const checkbox = document.getElementById('inspectionCompleted');
        if (!checkbox) {
            console.log('Checkbox non trouvée');
            return;
        }

        const allConform = checkAllDetailsConform();
        console.log('updateCompletionCheckboxState - allConform:', allConform);

        if (allConform) {
            checkbox.disabled = false;
            checkbox.style.opacity = '1';
            checkbox.style.cursor = 'pointer';
            checkbox.title = '';
            console.log('Checkbox activée');
        } else {
            checkbox.disabled = true;
            checkbox.style.opacity = '0.5';
            checkbox.style.cursor = 'not-allowed';
            checkbox.title = '{{ __("inspection.all_details_must_be_conform") }}';
            // S'assurer que la case n'est pas cochée si tous ne sont pas conformes
            if (checkbox.checked) {
                checkbox.checked = false;
            }
            console.log('Checkbox désactivée');
        }
    }

    // Vérifie si le serveur est joignable via une requête HEAD (timeout 5s)
    async function _isServerReachable(url) {
        try {
            const controller = new AbortController();
            const timeout = setTimeout(() => controller.abort(), 5000);
            const response = await fetch(url, { method: 'HEAD', signal: controller.signal });
            clearTimeout(timeout);
            return response.ok || response.status < 500;
        } catch {
            return false;
        }
    }

    // Fonction pour gérer le checkbox de complétion de l'inspection
    async function handleInspectionCompletion(checkbox) {
        // Vérifier à nouveau que tous sont conformes avant de permettre la complétion
        if (!checkAllDetailsConform()) {
            alert('{{ __("inspection.all_details_must_be_conform") }}');
            checkbox.checked = false;
            return;
        }

        const completed = checkbox.checked;
        const inspectionId = {{ $inspection->id }};
        const locale = '{{ $locale }}';

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (!csrfToken) {
            alert('{{ __("inspection.error_saving") }}');
            checkbox.checked = !completed;
            return;
        }

        // Désactiver le checkbox pendant la requête
        checkbox.disabled = true;

        const url = '{{ route("inspections.complete", [":locale", ":inspection"]) }}'
            .replace(':locale', locale)
            .replace(':inspection', inspectionId);

        const offlineRedirectUrl = '{{ route("user-inspections.index", [$locale]) }}';

        // === Vérification connectivité : isOnline() + joignabilité serveur ===
        var _online = await isOnline();
        const serverReachable = _online && await _isServerReachable(url);

        if (!serverReachable && completed) {
            // Enregistrement offline puis redirection immédiate
            _queueComplete(url, csrfToken)
                .then(function () { return _registerBgSync('sync-complete-inspection'); })
                .catch(function (e) { console.error('Offline queue complete error:', e); });
            _savePendingComplete({
                key:               'pending_complete_' + {{ $userInspection->id }},
                userInspectionId:  {{ $userInspection->id }},
                inspectionName:    @js($inspection->inspection_name),
                assignedDate:      '{{ $userInspection->assigned_date ? $userInspection->assigned_date->format('Y-m-d') : '-' }}',
                expirationDate:    '{{ $userInspection->expiration_date ? $userInspection->expiration_date->format('Y-m-d') : '-' }}',
            }).catch(function () {});
            window.location.href = offlineRedirectUrl;
            return;
        }
        // === FIN vérification connectivité ===

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                completed: completed
            })
        })
        .then(async response => {
            if (!response.ok) {
                const errorData = await response.json().catch(() => ({ message: 'Error' }));
                throw new Error(errorData.message || 'Error');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                if (completed) {
                    const redirectUrl = '{{ route("user-inspections.index", [$locale]) }}?success='
                        + encodeURIComponent('{{ __("inspection.inspection_marked_completed") }}');
                    window.location.href = redirectUrl;
                } else {
                    // Si on décoche, réactiver le checkbox et vérifier l'état
                    checkbox.disabled = false;
                    updateCompletionCheckboxState();
                }
            } else {
                console.error('Error:', data.message || '{{ __("inspection.error_saving") }}');
                checkbox.checked = !completed;
                checkbox.disabled = false;
                updateCompletionCheckboxState();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            checkbox.checked = !completed;
            checkbox.disabled = false;
            updateCompletionCheckboxState();
        });
    }

    // Fonction pour sauvegarder tous les changements
    function saveAllChanges() {
        // Les changements sont déjà sauvegardés automatiquement via AJAX
        // Cette fonction affiche un message de confirmation et redirige
        const saveButton = event.target.closest('button');
        const originalText = saveButton.innerHTML;

        saveButton.disabled = true;
        saveButton.innerHTML = '<i class="ti ti-check fs-4"></i> Enregistré';
        saveButton.classList.remove('btn-success');
        saveButton.classList.add('btn-info');

        // Rediriger vers la page des inspections utilisateur après 1 seconde
        setTimeout(() => {
            window.location.href = '{{ route("user-inspections.index", $locale) }}';
        }, 1000);
    }

    let cameraStarted = false;
    let currentStream = null;

    // Accéder à la webcam
    async function startCamera(videoContainer, videoElement) {
        try {
            const stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    width: 1280,
                    height: 720,
                    facingMode: 'environment' // Utilise la caméra arrière sur mobile
                }
            });
            videoElement.srcObject = stream;
            currentStream = stream;
            cameraStarted = true;
            videoContainer.style.display = 'block'; // Afficher le container vidéo
        } catch (err) {
            console.error("Erreur d'accès à la webcam:", err);
            alert("Impossible d'accéder à la webcam. Veuillez vérifier les permissions.");
        }
    }

    // Arrêter la caméra
    function stopCamera() {
        if (currentStream) {
            currentStream.getTracks().forEach(track => track.stop());
            currentStream = null;
            cameraStarted = false;
        }
    }

    function initCamera(initCameraButton, image_display, videoElementContainer, videoElement, cameraInput, captureButton, cancelButton) {
        return async function (event) {
            event.preventDefault();
            // Démarrer la caméra
            await startCamera(videoElementContainer, videoElement);
            // Masquer le bouton "Prendre une photo"
            initCameraButton.classList.add('d-none');
            image_display.classList.add('d-none');
            videoElementContainer.classList.remove('d-none');
            cameraInput.value = '';
            // Afficher le bouton "Capture"
            captureButton.classList.remove('d-none');
            cancelButton.classList.remove('d-none');
        };
    }

    // Annuler la capture et arrêter la caméra
    function cancelCamera(initCameraButton, captureBtn, cancelBtn, videoContainer, imageDisplay) {
        stopCamera();
        initCameraButton.classList.remove('d-none');
        captureBtn.classList.add('d-none');
        cancelBtn.classList.add('d-none');
        videoContainer.style.display = 'none';
        imageDisplay.classList.remove('d-none');
    }

    // Capture la photo depuis la vidéo
    function capturePhoto(initCameraBtn, videoElement, imageInput, captureBtn, cancelBtn, imageDisplay) {
        if (!cameraStarted) return;

        // Créer un canvas pour capturer l'image
        const canvas = document.createElement('canvas');
        canvas.width = videoElement.videoWidth;
        canvas.height = videoElement.videoHeight;
        const context = canvas.getContext('2d');

        // Dessiner l'image de la vidéo sur le canvas
        context.drawImage(videoElement, 0, 0, canvas.width, canvas.height);

        // Convertir le canvas en Blob
        canvas.toBlob(function(blob) {
            // Créer un fichier File à partir du Blob
            const file = new File([blob], 'photo-' + Date.now() + '.jpg', {
                type: 'image/jpeg'
            });

            // Créer un DataTransfer pour assigner le fichier à l'input
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            imageInput.files = dataTransfer.files;

            // Déclencher l'événement change pour afficher le preview
            imageInput.dispatchEvent(new Event('change', { bubbles: true }));

            // Arrêter la caméra
            stopCamera();

            // Remettre les boutons à l'état initial
            videoElement.parentElement.style.display = 'none';
            initCameraBtn.classList.remove('d-none');
            captureBtn.classList.add('d-none');
            cancelBtn.classList.add('d-none');

            imageDisplay.classList.remove('d-none');
        }, 'image/jpeg', 0.95); // 0.95 = qualité JPEG
    }

    // === Initialisation PWA offline ===
    document.addEventListener('DOMContentLoaded',async function () {
        // Appliquer les états conform en attente de sync
        _applyOfflineConformStates();

        // Appliquer les détails en attente de sync (date + nom employé)
        _applyOfflineDetailsState();

        // Intercepter le formulaire d'édition des détails d'inspection
        var _detailsForm = document.querySelector('#editInspectionDetailsModal form');
        if (_detailsForm) {
            _detailsForm.addEventListener('submit', async function (e) {
                e.preventDefault(); // toujours intercepter en premier

                console.log('we are here');

                var _online = await isOnline();
                if (_online) {
                    // Connectivité confirmée → soumission normale
                    _detailsForm.submit();
                    return;
                }

                var _csrfToken      = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                var _inspectionDate = document.getElementById('inspection_date').value;
                var _employeeName   = document.getElementById('employee_name').value;
                var _url            = _detailsForm.action;

                _queueDetails(_url, _csrfToken, {
                    user_inspection_id: {{ $userInspection->id }},
                    inspection_date: _inspectionDate,
                    employee_name:   _employeeName,
                })
                .then(function () { return _registerBgSync('sync-details-updates'); })
                .catch(function (err) { console.error('Offline queue details error:', err); });

                // UI optimiste : mise à jour des cellules du panel
                var _dateCell = document.getElementById('detail-inspection-date');
                var _empCell  = document.getElementById('detail-employee-name');
                if (_dateCell) _dateCell.textContent = _inspectionDate || '-';
                if (_empCell)  _empCell.textContent  = _employeeName  || '-';

                // Fermer le modal
                var _modal = bootstrap.Modal.getInstance(document.getElementById('editInspectionDetailsModal'));
                if (_modal) _modal.hide();
            });
        }

        // Notification quand la sync PWA réussit
        window.addEventListener('pwa-sync-complete', function (e) {
            var detail = e.detail || {};
            if (detail.queue === 'conform' || detail.queue === 'details') {
                // Recharger la page pour obtenir les données fraîches du serveur
                window.location.reload();
            }
        });
    });

    // Restaurer l'affichage des détails en attente de sync
    async function _applyOfflineDetailsState() {
        try {
            var db = await _openOfflineDB();
            var items = await new Promise(function (resolve, reject) {
                var tx  = db.transaction('details_queue', 'readonly');
                var req = tx.objectStore('details_queue').getAll();
                req.onsuccess = function () { resolve(req.result); };
                req.onerror   = function () { reject(req.error); };
            });
            if (!items.length) return;
            // Prendre le dernier item en queue (le plus récent)
            var _currentId = {{ $userInspection->id }};
            var matching = items.filter(function(i) { return i.user_inspection_id === _currentId; });
            if (!matching.length) return;
            var last = matching[matching.length - 1];
            var _dateCell = document.getElementById('detail-inspection-date');
            var _empCell  = document.getElementById('detail-employee-name');
            if (_dateCell && last.inspection_date) _dateCell.textContent = last.inspection_date;
            if (_empCell  && last.employee_name)   _empCell.textContent  = last.employee_name;
        } catch (e) {
            // ignore
        }
    }

</script>
@endpush
@endsection


