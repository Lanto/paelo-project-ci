@extends('layouts.app-bo')
@section('title', __("inspection.assign_inspections_by_users"))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ $user->fname }} {{ $user->lname }}
                        </h4>
                        <div class="mb-3 card-subtitle"><b> {{ __('users.id_matricule_num') }} : </b> {{ $user->uid }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('users.view', [$locale, $user->id]) }}" class="btn btn-primary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __('app.go_to_user_folder') }}
                        </a>
                        <button type="button" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9" data-bs-toggle="modal" data-bs-target="#assignInspectionModal">
                            <i class="ti ti-plus fs-4"></i>
                            {{ __('inspection.assign_inspection') }}
                        </button>
                        <a href="{{ route('inspection-assign-users.list', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">{{ __('inspection.assigned_inspections') }}</h4>
                <div class="{{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }}">
                        <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th>{{ __('inspection.inspection_name') }}</th>
                                <th>{{ __('inspection.assigned_date') }}</th>
                                <th>{{ __('inspection.status') }}</th>
                                <th class="table-actions">{{ __("app.actions") }}</th>
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @forelse ($user_inspections as $user_inspection)
                            <tr>
                                <td>
                                    <a href="{{ route('inspections.show-all-details', [$locale, 'inspection' => $user_inspection->inspection]) }}">
                                        {{ $user_inspection->inspection->inspection_name }}
                                    </a>
                                </td>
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
                                        <i class="ti ti-list-check fs-5 text-info"></i>
                                    </a>
                                    <form action="{{ route('inspection-assign-users.destroy', [$locale, $user_inspection->id]) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link p-0" onclick="return confirm('{{ __('inspection.message.confirm.unassign_inspection') }}')">
                                            <i class="ti ti-trash fs-5 text-danger" title="{{ __('app.button.title.delete') }}"></i>
                                        </button>
                                    </form>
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
            </div>
        </div>
    </section>
</div>

<!-- Modal pour assigner une inspection -->
<div class="modal fade" id="assignInspectionModal" tabindex="-1" aria-labelledby="assignInspectionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('inspection-assign-users.store', $locale) }}" method="POST">
                @csrf
                <input type="hidden" name="user_id" value="{{ $user->id }}">
                <div class="modal-header">
                    <h5 class="modal-title" id="assignInspectionModalLabel">{{ __('inspection.assign_inspection') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="inspection_id" class="form-label">{{ __('inspection.select_inspection') }}</label>
                        <select class="form-select" id="inspection_id" name="inspection_id" required>
                            <option value="">{{ __('inspection.select_inspection') }}</option>
                            @foreach (\App\Models\Inspection::all() as $inspection)
                                @php
                                    $alreadyAssigned = $user_inspections->contains(function($ui) use ($inspection) {
                                        return $ui->inspection_id == $inspection->id;
                                    });
                                @endphp
                                @if (!$alreadyAssigned)
                                <option value="{{ $inspection->id }}">{{ $inspection->inspection_name }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                    <button type="submit" class="btn btn-success">{{ __('inspection.assign') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

