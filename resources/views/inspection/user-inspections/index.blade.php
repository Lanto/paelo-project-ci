@extends('layouts.app-bo')
@section('title', __('inspection.my_inspections'))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card" id="user-inspections">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="material-symbols-light:inspection-outline"></iconify-icon>
                            {{ __("inspection.my_inspections") }}
                        </h4>
                        <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ $user_inspections->total() }}</b> {{ __('inspection.inspection_items') }}</div>
                    </div>
                </div>
                <div class="{{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }}">
                        <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th>{{ __("inspection.table.inspection_name") }}</th>
                                <th>{{ __("inspection.assigned_date") }}</th>
                                <th>{{ __("inspection.status") }}</th>
                                <th class="sticky-search-button table-actions">{{ __("app.actions") }}</th>
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @forelse ($user_inspections as $user_inspection)
                            <tr style="vertical-align: middle">
                                <td>{{ $user_inspection->inspection->inspection_name }}</td>
                                <td>{{ $user_inspection->assigned_date ? $user_inspection->assigned_date->format('Y-m-d') : '-' }}</td>
                                <td>
                                    <span class="badge 
                                        @if($user_inspection->status == 'Completed') bg-success
                                        @elseif($user_inspection->status == 'In Progress') bg-warning
                                        @else bg-info
                                        @endif">
                                        {{ $user_inspection->status }}
                                    </span>
                                </td>
                                <td class="sticky-search-button">
                                    <a href="{{ route('inspections.show-all-details', [$locale, 'inspection' => $user_inspection->inspection]) }}" class="text-primary view" title="{{ __('inspection.inspection_all_details') }}">
                                        <i class="ti ti-list-check fs-5 text-info" title="{{ __('inspection.inspection_all_details') }}"></i>
                                    </a>
                                    <a href="{{ route('inspections.show', [$locale, 'inspection' => $user_inspection->inspection]) }}" class="text-primary view" title="{{ __('app.button.title.show') }}">
                                        <i class="ti ti-eye fs-5"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">{{ __('inspection.no_inspections_assigned') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col-12 mt-3">
                        {{ $user_inspections->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

