@extends('layouts.app-bo')
@section('title', __('inspection.inspection_details'))

@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="page-title text-center mb-4">
                    <h3>{{ __('inspection.inspection_details') }}</h3>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <p><strong>{{ __('inspection.inspections') }}:</strong> {{ $inspection->inspection_name }}</p>
                                        <p><strong>{{ __('inspection.level') }}:</strong> {{ $inspectionLevel->level_name }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Liste des locations -->
                <div class="card mt-4" id="inspection-locations">
                    <div class="card-body">
                        <div class="d-md-flex align-items-center justify-content-between mb-4">
                            <div class="mb-4 mb-md-0">
                                <h4 class="card-title">
                                    <iconify-icon icon="material-symbols-light:location-on-outline"></iconify-icon>
                                    {{ __("inspection.locations_management") }}
                                </h4>
                                <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ $inspectionLocations->total() }}</b> {{ __('inspection.location_items') }}</div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between gap-6 mb-2">
                                <a href="{{ route('inspections.show', [app()->getLocale(), $inspection]) }}" class="btn btn-secondary">{{ __('app.button.back_to_list') }}</a>
                                <a href="{{ route('inspection-locations.create', [$locale, $inspection, $inspectionLevel]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                    <i class="ti ti-plus fs-4"></i>
                                    {{ __("inspection.add_location") }}
                                </a>
                            </div>
                        </div>
                        <div class="{{ $setting->table_div_class }}">
                            <table class="{{ $setting->table_class }}">
                                <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th>{{ __("inspection.inspections") }}</th>
                                    <th>{{ __("inspection.level") }}</th>
                                    <th>{{ __("inspection.table.location_name") }}</th>
                                    <th class="sticky-search-button table-actions">{{ __("app.actions") }}</th>
                                </tr>
                                </thead>
                                <tbody class="{{ $setting->table_tbody_class }}">
                                @forelse ($inspectionLocations as $inspectionLocation)
                                    <tr style="vertical-align: middle">
                                        <td>{{ $inspection->inspection_name }}</td>
                                        <td>{{ $inspectionLevel->level_name }}</td>
                                        <td>{{ $inspectionLocation->location_name }}</td>
                                        <td class="sticky-search-button">
                                            <a href="{{ route('inspection-locations.show', [$locale, $inspection, $inspectionLevel, $inspectionLocation]) }}" class="text-primary view" title="{{ __('app.button.title.show') }}">
                                                <i class="ti ti-eye fs-5"></i>
                                            </a>
                                            <a href="{{ route('inspection-locations.edit', [$locale, $inspection, $inspectionLevel, $inspectionLocation]) }}" class="text-primary check" title="{{ __('app.button.title.edit') }}">
                                                <i class="ti ti-edit fs-5 text-success"></i>
                                            </a>
                                            <form action="{{ route('inspection-locations.destroy', [$locale, $inspection, $inspectionLevel, $inspectionLocation]) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link p-0" onclick="return confirm('{{ __('inspection.message.confirm.delete_location') }}')">
                                                    <i class="ti ti-trash fs-5 text-danger" title="{{ __('app.button.title.delete') }}"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">{{ __('inspection.no_locations') }}</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="row">
                            <div class="col-12 mt-3">
                                {{ $inspectionLocations->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

