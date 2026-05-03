@extends('layouts.app-bo')
@section('title', __('inspection.inspection_location_details'))

@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="page-title text-center mb-4">
                    <h3>{{ __('inspection.inspection_location_details') }}</h3>
                </div>

                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb bg-transparent px-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('inspections.index', [$locale]) }}">{{ __('inspection.inspections_management') }}</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('inspections.show', [$locale, $inspection]) }}">{{ $inspection->inspection_name }}</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('inspection-levels.show', [$locale, $inspection, $inspectionLevel]) }}">{{ $inspectionLevel->level_name }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            {{ $inspectionLocation->location_name }}
                        </li>
                    </ol>
                </nav>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <p><strong>{{ __('inspection.inspections') }}:</strong> {{ $inspection->inspection_name }}</p>
                                        <p><strong>{{ __('inspection.level') }}:</strong> {{ $inspectionLevel->level_name }}</p>
                                        <p><strong>{{ __('inspection.table.location_name') }}:</strong> {{ $inspectionLocation->location_name }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Liste des components -->
                <div class="card mt-4" id="inspection-components">
                    <div class="card-body">
                        <div class="d-md-flex align-items-center justify-content-between mb-4">
                            <div class="mb-4 mb-md-0">
                                <h4 class="card-title">
                                    <iconify-icon icon="material-symbols-light:settings-outline"></iconify-icon>
                                    {{ __("inspection.components_management") }}
                                </h4>
                                <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ $inspectionComponents->count() }}</b> {{ __('inspection.component_items') }}</div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between gap-6 mb-2">
                                <a href="{{ route('inspection-levels.show', [app()->getLocale(), $inspection, $inspectionLevel]) }}" class="btn btn-secondary">{{ __('app.button.back_to_list') }}</a>
                                <a href="{{ route('inspection-components.create', [$locale, $inspection, $inspectionLevel, $inspectionLocation]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                    <i class="ti ti-plus fs-4"></i>
                                    {{ __("inspection.add_component") }}
                                </a>
                            </div>
                        </div>
                        <div class="{{ $setting->table_div_class }}">
                            <table class="{{ $setting->table_class }}" id="inspection-component-list">
                                <thead class="{{ $setting->table_thead_class }}">
                                    <tr>
                                        <th>{{ __("inspection.inspections") }}</th>
                                        <th>{{ __("inspection.level") }}</th>
                                        <th>{{ __("inspection.table.location_name") }}</th>
                                        <th style="width: 60px;"></th> {{-- Colonne drag handle --}}
                                        <th>{{ __("inspection.table.component_name") }}</th>
                                        <th class="sticky-search-button table-actions">{{ __("app.actions") }}</th>
                                    </tr>
                                </thead>
                                <tbody class="{{ $setting->table_tbody_class }}">
                                    @forelse ($inspectionComponents as $inspectionComponent)
                                        <tr data-id="{{ $inspectionComponent->id }}" class="line" style="vertical-align: middle">
                                            <td>{{ $inspection->inspection_name }}</td>
                                            <td>{{ $inspectionLevel->level_name }}</td>
                                            <td>{{ $inspectionLocation->location_name }}</td>
                                            <td class="table-reference drag-handle" style="cursor: move;" data-bs-toggle="tooltip" title="{{ __('app.drag_to_reorder') }}">
                                                <i class="ti ti-arrows-up-down fs-5"></i>
                                            </td>
                                            <td>{{ $inspectionComponent->component_name }}</td>
                                            <td class="sticky-search-button">
                                                <a href="{{ route('inspection-components.show', [$locale, $inspection, $inspectionLevel, $inspectionLocation, $inspectionComponent]) }}" class="text-primary view" title="{{ __('app.button.title.show') }}">
                                                    <i class="ti ti-eye fs-5"></i>
                                                </a>
                                                <a href="{{ route('inspection-components.edit', [$locale, $inspection, $inspectionLevel, $inspectionLocation, $inspectionComponent]) }}" class="text-primary check" title="{{ __('app.button.title.edit') }}">
                                                    <i class="ti ti-edit fs-5 text-success"></i>
                                                </a>
                                                <a href="#" class="btn btn-link p-0" title="{{ __('app.button.title.delete') }}"
                                                onclick="set_data_delete(
                                                    '{{ route('inspection-components.destroy', [$locale, $inspection, $inspectionLevel, $inspectionLocation, $inspectionComponent]) }}',
                                                    '{{ $inspectionComponent->id }}',
                                                    '{{ addslashes($inspectionComponent->component_name) }}',
                                                    '',
                                                    '{{ addslashes(__('inspection.message.confirm.delete_component')) }}'
                                                ); return false;"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modal-dialog-delete">
                                                    <i class="ti ti-trash fs-5 text-danger"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">{{ __('inspection.no_components') }}</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $("table#inspection-component-list tbody").sortable({
            handle: ".drag-handle",
            items: "tr.line",
            cursor: "move",
            placeholder: "ui-state-highlight",
            axis: "y",
            start: function(e, ui) {
                ui.placeholder.height(ui.item.height());
            },
            update: function(event, ui) {
                var elements = $(this).sortable('toArray', {
                    attribute: 'data-id'
                });
                
                $.ajax({
                    url: '{{ route("inspection-components.update-order", ["inspection" => $inspection->id, "inspectionLevel" => $inspectionLevel->id, "inspectionLocation" => $inspectionLocation->id, "locale" => $locale]) }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        location_id: '{{ $inspectionLocation->id }}',
                        ids: elements
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (typeof toastr !== 'undefined') {
                            toastr.success(
                                "{{ __('inspection.components_reordered_success') }}", 
                                "{{ __('app.success') }}", {
                                    showMethod: "fadeIn",
                                    hideMethod: "fadeOut",
                                    timeOut: 2000,
                                    closeButton: true
                                }
                            );
                        } else {
                            console.log('✅ ' + response.message);
                        }
                    },
                    error: function(xhr) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(
                                "{{ __('app.error_occurred') }}", 
                                "{{ __('app.error') }}", {
                                    showMethod: "fadeIn",
                                    hideMethod: "fadeOut",
                                    timeOut: 3000,
                                    closeButton: true
                                }
                            );
                        } else {
                            console.error('❌ Erreur:', xhr.responseText);
                        }
                    }
                });
            }
        });
        
        // Initialiser les tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
    </script>

    <style>
    .ui-state-highlight {
        height: 50px;
        background-color: #f0f0f0;
        border: 2px dashed #ccc;
    }

    .ui-sortable-helper {
        opacity: 0.8;
        background-color: #fff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .drag-handle {
        cursor: move !important;
        user-select: none;
        color: #6c757d;
        transition: all 0.2s;
    }

    .drag-handle:hover {
        color: #495057;
        background-color: #f8f9fa;
    }
    </style>
@endpush

@endsection

