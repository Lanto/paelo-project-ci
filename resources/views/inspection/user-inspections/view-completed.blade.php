@extends('layouts.app-bo')
@section('title', __('inspection.view_completed_inspection'))

@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between mb-4">
                    <div class="mb-4 mb-md-0">
                        <div class="mb-3 card-subtitle">
                            <strong>{{ __('inspection.inspections') }}:</strong> {{ $inspection->inspection_name }}
                        </div>
                        <div class="mb-3 card-subtitle">
                            {{ __('inspection.assigned_date') }}: <b>{{ $userInspection->assigned_date ? $userInspection->assigned_date->format('Y-m-d') : '-' }}</b>
                        </div>
                        <div class="mb-3 card-subtitle">
                            {{ __('app.Total') }} <b>{{ $totalDetails }}</b> {{ __('inspection.elements') }}
                        </div>
                    </div>
                    <a href="{{ route('user-inspections.index', $locale) }}" class="btn btn-secondary">
                        <i class="ti ti-arrow-left fs-4"></i>
                        {{ __('app.button.back_to_list') }}
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>{{ __("inspection.level") }}</th>
                                <th>{{ __("inspection.location") }}</th>
                                <th>{{ __("inspection.component") }}</th>
                                <th>{{ __("inspection.specific_point") }}</th>
                                <th>{{ __("inspection.table.conform") }}</th>
                                <th>{{ __("inspection.non_conformity_details") }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $levelIndex = 0;
                            @endphp
                            @foreach($inspection->levels as $level)
                                @php
                                    $levelRowspan = 0;
                                    foreach($level->locations as $location) {
                                        foreach($location->components as $component) {
                                            $detailCount = $component->details->count();
                                            if($detailCount > 0) {
                                                $levelRowspan += $detailCount;
                                            } else {
                                                $levelRowspan += 1;
                                            }
                                        }
                                        if($location->components->count() == 0) {
                                            $levelRowspan += 1;
                                        }
                                    }
                                    if($level->locations->count() == 0) {
                                        $levelRowspan = 1;
                                    }
                                @endphp
                                
                                    @foreach($level->locations as $locationIndex => $location)
                                    @php
                                        $locationRowspan = 0;
                                        foreach($location->components as $component) {
                                            $detailCount = $component->details->count();
                                            if($detailCount > 0) {
                                                $locationRowspan += $detailCount;
                                            } else {
                                                $locationRowspan += 1;
                                            }
                                        }
                                        if($location->components->count() == 0) {
                                            $locationRowspan = 1;
                                        }
                                        $isFirstLocationInLevel = $locationIndex === 0;
                                    @endphp
                                    
                                    @foreach($location->components as $componentIndex => $component)
                                        @php
                                            $componentRowspan = $component->details->count() > 0 ? $component->details->count() : 1;
                                            $isFirstComponentInLocation = $componentIndex === 0;
                                        @endphp
                                        
                                        @if($component->details->count() > 0)
                                            @foreach($component->details as $detailIndex => $detail)
                                                <tr>
                                                    @if($detailIndex === 0)
                                                        @if($isFirstLocationInLevel && $loop->parent->parent->parent->index === 0)
                                                            <td rowspan="{{ $levelRowspan }}" class="align-middle">
                                                                <strong>{{ $level->level_name }}</strong>
                                                            </td>
                                                        @endif
                                                        @if($isFirstComponentInLocation)
                                                            <td rowspan="{{ $locationRowspan }}" class="align-middle">
                                                                <strong>{{ $location->location_name }}</strong>
                                                            </td>
                                                        @endif
                                                        <td rowspan="{{ $componentRowspan }}" class="align-middle">
                                                            <strong>{{ $component->component_name }}</strong>
                                                        </td>
                                                    @endif
                                                    <td>{{ $detail->details_name }}</td>
                                                    <td class="text-center">
                                                        @php
                                                            // Récupérer la valeur is_conform depuis userInspectionDetailsMap
                                                            $isConformValue = isset($userInspectionDetailsMap[$detail->id]) ? $userInspectionDetailsMap[$detail->id] : 1;
                                                            $isConform = $isConformValue == 1 || $isConformValue === true || $isConformValue === '1';
                                                        @endphp
                                                        @if($isConform)
                                                            <span class="badge bg-secondary">
                                                                <i class="ti ti-check"></i> {{ __('inspection.table.conform') }}
                                                            </span>
                                                        @else
                                                            <span class="badge bg-dark">
                                                                <i class="ti ti-x"></i> {{ __('inspection.table.non_conform') }}
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @php
                                                            // Récupérer la valeur is_conform depuis userInspectionDetailsMap
                                                            $isConformValue = isset($userInspectionDetailsMap[$detail->id]) ? $userInspectionDetailsMap[$detail->id] : 1;
                                                            $isConform = $isConformValue == 1 || $isConformValue === true || $isConformValue === '1';
                                                        @endphp
                                                        @if($detail->nonConformity)
                                                            @php
                                                                $nonConformity = $detail->nonConformity;
                                                                // Vérifier si le formulaire contient des données réelles
                                                                $hasRealData = $nonConformity->description 
                                                                    || $nonConformity->observation_date 
                                                                    || $nonConformity->deadline_date 
                                                                    || $nonConformity->responsible_id 
                                                                    || $nonConformity->non_conform_image
                                                                    || $nonConformity->resolved
                                                                    || $nonConformity->resolution_date
                                                                    || $nonConformity->resolved_by_id
                                                                    || $nonConformity->resolution_comments
                                                                    || $nonConformity->resolved_image;
                                                            @endphp
                                                            @if($hasRealData || !$isConform)
                                                                <div class="non-conformity-details">
                                                                @if($nonConformity->description)
                                                                    <p><strong>{{ __('inspection.description_comment') }}:</strong> {{ $nonConformity->description }}</p>
                                                                @endif
                                                                @if($nonConformity->observation_date)
                                                                    <p><strong>{{ __('inspection.observation_date') }}:</strong> {{ $nonConformity->observation_date->format('Y-m-d') }}</p>
                                                                @endif
                                                                @if($nonConformity->deadline_date)
                                                                    <p><strong>{{ __('inspection.deadline_date') }}:</strong> {{ $nonConformity->deadline_date->format('Y-m-d') }}</p>
                                                                @endif
                                                                @if($nonConformity->responsible)
                                                                    <p><strong>{{ __('inspection.responsible') }}:</strong> {{ $nonConformity->responsible->fname }} {{ $nonConformity->responsible->lname }}</p>
                                                                @endif
                                                                @if($nonConformity->non_conform_image)
                                                                    <p>
                                                                        <strong>{{ __('inspection.non_conform_image') }}:</strong>
                                                                        <a href="{{ asset('storage/' . $nonConformity->non_conform_image) }}" target="_blank" class="ms-2">
                                                                            <i class="ti ti-photo"></i> {{ __('inspection.view_image') }}
                                                                        </a>
                                                                    </p>
                                                                @endif
                                                                @if($nonConformity->resolved)
                                                                    <div class="mt-2 p-2 bg-light rounded">
                                                                        <p class="mb-1"><strong>{{ __('inspection.resolved') }}:</strong> <span class="text-success">{{ __('app.yes') }}</span></p>
                                                                        @if($nonConformity->resolution_date)
                                                                            <p class="mb-1"><strong>{{ __('inspection.resolution_date') }}:</strong> {{ $nonConformity->resolution_date->format('Y-m-d') }}</p>
                                                                        @endif
                                                                        @if($nonConformity->resolvedBy)
                                                                            <p class="mb-1"><strong>{{ __('inspection.resolved_by') }}:</strong> {{ $nonConformity->resolvedBy->fname }} {{ $nonConformity->resolvedBy->lname }}</p>
                                                                        @endif
                                                                        @if($nonConformity->resolution_comments)
                                                                            <p class="mb-1"><strong>{{ __('inspection.resolve_comments') }}:</strong> {{ $nonConformity->resolution_comments }}</p>
                                                                        @endif
                                                                        @if($nonConformity->resolved_image)
                                                                            <p class="mb-0">
                                                                                <strong>{{ __('inspection.resolved_image') }}:</strong>
                                                                                <a href="{{ asset('storage/' . $nonConformity->resolved_image) }}" target="_blank" class="ms-2">
                                                                                    <i class="ti ti-photo"></i> {{ __('inspection.view_image') }}
                                                                                </a>
                                                                            </p>
                                                                        @endif
                                                                    </div>
                                                                @else
                                                                    <p class="text-warning"><strong>{{ __('inspection.resolved') }}:</strong> <span class="text-danger">{{ __('app.no') }}</span></p>
                                                                @endif
                                                            </div>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                @if($loop->index === 0)
                                                    @if($loop->parent->index === 0)
                                                        <td rowspan="{{ $levelRowspan }}" class="align-middle">
                                                            <strong>{{ $level->level_name }}</strong>
                                                        </td>
                                                    @endif
                                                    @if($loop->parent->index === 0)
                                                        <td rowspan="{{ $locationRowspan }}" class="align-middle">
                                                            <strong>{{ $location->location_name }}</strong>
                                                        </td>
                                                    @endif
                                                @endif
                                                <td class="align-middle">
                                                    <strong>{{ $component->component_name }}</strong>
                                                </td>
                                                <td class="text-center"><span class="text-muted">-</span></td>
                                                <td class="text-center">
                                                    <span class="text-muted">-</span>
                                                </td>
                                                <td><span class="text-muted">-</span></td>
                                            </tr>
                                        @endif
                                    @endforeach
                                    
                                    @if($location->components->count() == 0)
                                        <tr>
                                            @if($loop->index === 0)
                                                <td rowspan="{{ $levelRowspan }}" class="align-middle">
                                                    <strong>{{ $level->level_name }}</strong>
                                                </td>
                                            @endif
                                            <td class="align-middle">
                                                <strong>{{ $location->location_name }}</strong>
                                            </td>
                                            <td class="text-center"><span class="text-muted">-</span></td>
                                            <td class="text-center"><span class="text-muted">-</span></td>
                                            <td class="text-center"><span class="text-muted">-</span></td>
                                            <td><span class="text-muted">-</span></td>
                                        </tr>
                                    @endif
                                @endforeach
                                
                                @if($level->locations->count() == 0)
                                    <tr>
                                        <td class="align-middle">
                                            <strong>{{ $level->level_name }}</strong>
                                        </td>
                                        <td class="text-center"><span class="text-muted">-</span></td>
                                        <td class="text-center"><span class="text-muted">-</span></td>
                                        <td class="text-center"><span class="text-muted">-</span></td>
                                        <td class="text-center"><span class="text-muted">-</span></td>
                                        <td><span class="text-muted">-</span></td>
                                    </tr>
                                @endif
                                
                                @php
                                    $levelIndex++;
                                @endphp
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

@push('styles')
<style>
    .non-conformity-details {
        font-size: 0.9rem;
    }
    .non-conformity-details p {
        margin-bottom: 0.5rem;
    }
    table td {
        vertical-align: top;
    }
    table thead th {
        color: white !important;
        text-align: center !important;
    }
</style>
@endpush
@endsection

