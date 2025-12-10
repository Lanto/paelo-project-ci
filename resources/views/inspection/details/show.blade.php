@extends('layouts.app-bo')
@section('title', __('inspection.inspection_detail_details'))

@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="page-title text-center mb-4">
                    <h3>{{ __('inspection.inspection_detail_details') }}</h3>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <p><strong>{{ __('inspection.table.details_name') }}:</strong> {{ $inspectionDetail->details_name }}</p>
                                        <p><strong>{{ __('inspection.table.inspection_name') }}:</strong> {{ $inspection->inspection_name }}</p>
                                        <p><strong>{{ __('inspection.table.level_name') }}:</strong> {{ $inspectionLevel->level_name }}</p>
                                        <p><strong>{{ __('inspection.table.location_name') }}:</strong> {{ $inspectionLocation->location_name }}</p>
                                        <p><strong>{{ __('inspection.table.component_name') }}:</strong> {{ $inspectionComponent->component_name }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('inspection-components.show', [app()->getLocale(), $inspection, $inspectionLevel, $inspectionLocation, $inspectionComponent]) }}" class="btn btn-secondary">{{ __('app.button.back_to_list') }}</a>
                   
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

