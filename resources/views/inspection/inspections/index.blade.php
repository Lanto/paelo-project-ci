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
                                {{ __("inspection.add_inspection") }}
                            </a>
                            <a href="{{ route('user-inspections.index', [$locale]) }}" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                {{ __("app.back") }}
                            </a>
                        </div>
                    </div>
                    <form method="GET" action="{{ route('inspections.index', [$locale]) }}" class="row g-4 align-items-end mb-3">
                        <div class="col-auto">
                            <label class="form-label mb-1">{{ __('inspection.inspection_name') }}</label>
                            <input type="text" name="search" class="form-control" value="{{ $search ?? '' }}" placeholder="{{ __('app.search') }}">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-search"></i> {{ __('app.search') }}
                            </button>
                        </div>
                        @if($search)
                        <div class="col-auto">
                            <a href="{{ route('inspections.index', [$locale]) }}" class="btn btn-outline-secondary">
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
                                <th class="sticky-search-button table-actions">{{ __("app.actions") }}</th>
                            </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                            @forelse ($inspections as $inspection)
                                <tr style="vertical-align: middle">
                                    <td>{{ $inspection->inspection_name }}</td>
                                    <td class="sticky-search-button">
                                        <a href="{{ route('inspections.duplicate', [$locale, 'inspection' => $inspection]) }}" class="text-primary" title="{{ __('app.button.title.duplicate') }}">
                                            <i class="ti ti-copy fs-5 text-warning"></i>
                                        </a>
                                        <a href="{{ route('inspections.show', [$locale, 'inspection' => $inspection]) }}" class="text-primary view" title="{{ __('app.button.title.show') }}">
                                            <i class="ti ti-eye fs-5"></i>
                                        </a>
                                        <a href="{{ route('inspections.edit', [$locale, 'inspection' => $inspection]) }}" class="text-primary check" title="{{ __('app.button.title.edit') }}">
                                            <i class="ti ti-edit fs-5 text-success"></i>
                                        </a>
                                        <a href="#" class="btn btn-link p-0" title="{{ __('app.button.title.delete') }}"
                                        onclick="set_data_delete(
                                            '{{ route('inspections.destroy', [$locale, 'inspection' => $inspection]) }}',
                                            '{{ $inspection->id }}',
                                            '{{ addslashes($inspection->inspection_name) }}',
                                            '',
                                            '{{ addslashes(__('inspection.message.confirm.delete_inspection')) }}'
                                        ); return false;"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modal-dialog-delete">
                                            <i class="ti ti-trash fs-5 text-danger"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center">
                                        {{ __('inspection.no_inspections_found') }}
                                    </td>
                                </tr>
                            @endforelse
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

