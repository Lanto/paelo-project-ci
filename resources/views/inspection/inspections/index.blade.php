@extends('layouts.app-bo')
@section('title', __('inspection.inspections_management'))

@section('content')

    <div class="main-content container-fluid">
        <section class="section">
            <div class="card" id="inspections">
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                <iconify-icon icon="material-symbols-light:inspection-outline"></iconify-icon>
                                {{ __("inspection.inspections_management") }}
                            </h4>
                            <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($inspections) }}</b> {{ __('inspection.inspection_items') }}</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-6 mb-2">
                            <a href="{{ route('inspection-assign-users.list', [$locale]) }}" class="btn btn-primary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <i class="ti ti-user-check fs-4"></i>
                                {{ __("inspection.assign_to_users") }}
                            </a>
                            <a href="{{ route('inspections.create', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <i class="ti ti-plus fs-4"></i>
                                {{ __("app.button.add") }}
                            </a>
                        </div>
                    </div>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                            <tr>                               
                                
                                <th>{{ __("inspection.table.inspection_name") }}</th>
                                <th class="sticky-search-button table-actions">{{ __("app.actions") }}</th>
                            </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                            @foreach ($inspections as $inspection)
                                <tr style="vertical-align: middle">
                                    <td>{{ $inspection->inspection_name }}</td>
                                    <td class="sticky-search-button">
                                        <a href="{{ route('inspections.show-all-details', [$locale, 'inspection' => $inspection]) }}" class="text-primary view" title="{{ __('inspection.inspection_all_details') }}">
                                            <i class="ti ti-list-check fs-5 text-info" title="{{ __('inspection.inspection_all_details') }}"></i>
                                        </a>
                                        <a href="{{ route('inspections.show', [$locale, 'inspection' => $inspection]) }}" class="text-primary view" title="{{ __('app.button.title.show') }}">
                                            <i class="ti ti-eye fs-5"></i>
                                        </a>
                                        <a href="{{ route('inspections.edit', [$locale, 'inspection' => $inspection]) }}" class="text-primary check" title="{{ __('app.button.title.edit') }}">
                                            <i class="ti ti-edit fs-5 text-success"></i>
                                        </a>
                                        <form action="{{ route('inspections.destroy', [$locale, 'inspection' => $inspection]) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link p-0" onclick="return confirm('{{ __('inspection.message.confirm.delete_inspection') }}')">
                                                <i class="ti ti-trash fs-5 text-danger" title="{{ __('app.button.title.delete') }}"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-3">
                            {{ $inspections->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

