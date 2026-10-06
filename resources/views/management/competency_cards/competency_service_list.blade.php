@extends('layouts.app-bo')

@section('title', __('users.training_services'))

@section('content')
<div class="main-content container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>{{ __('users.training_services') }}</h3>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-12">
                        <a href="{{ route('competency.list', [$locale]) }}" class="btn btn-info">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left-circle me-1" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8zm15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-4.5-.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5z"/>
                            </svg>
                            {{ __("app.back") }}
                        </a>
                        @if(in_array(auth()->user()->role_user->role_id, [1, 5]))
                            <a href="{{ route('competencyservice.create', [$locale]) }}" class="btn btn-success">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle me-1" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                                </svg>
                                {{ __("app.create") }}
                            </a>
                        @endif
                       
                    </div>
                </div>
            </div>
            <div class="card-body table-responsive">
                <form action="{{ route('competencyservice.list', ['locale' => app()->getLocale()]) }}" method="GET" id="form-search">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by', 'service_name') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir', 'asc') }}">
                    <table id="default_order" class="table table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th style="display: none;">#</th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'service_name', 'sort_dir' => (request('sort_by', 'service_name') === 'service_name' && request('sort_dir', 'asc') === 'asc') ? 'desc' : 'asc', 'page' => null]) }}" class="text-decoration-none text-dark">
                                        {{ __('users.service_name') }}
                                        @if(request('sort_by', 'service_name') === 'service_name')
                                            <i class="fas fa-sort-{{ request('sort_dir', 'asc') === 'asc' ? 'up' : 'down' }}"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'competency', 'sort_dir' => (request('sort_by') === 'competency' && request('sort_dir', 'asc') === 'asc') ? 'desc' : 'asc', 'page' => null]) }}" class="text-decoration-none text-dark">
                                        {{ __('users.competency') }}
                                        @if(request('sort_by') === 'competency')
                                            <i class="fas fa-sort-{{ request('sort_dir', 'asc') === 'asc' ? 'up' : 'down' }}"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>{{ __('other.action') }}</th>
                            </tr>
                            <tr>
                                <th style="display: none;"></th>
                                <th>
                                    <input type="text"
                                           name="service_name"
                                           class="form-control form-control-sm"
                                           value="{{ request('service_name') }}"
                                           placeholder="{{ __('users.service_name') }}">
                                </th>
                                <th>
                                    <input type="text"
                                           name="competency"
                                           class="form-control form-control-sm"
                                           value="{{ request('competency') }}"
                                           placeholder="{{ __('users.competency') }}">
                                </th>
                                <th>
                                    <div class="d-flex gap-1">
                                        <button type="submit" class="btn btn-primary btn-sm" title="{{ __('app.search') }}">
                                            <i class="fas fa-search"></i>
                                        </button>
                                        @if(request()->hasAny(['service_name', 'competency']))
                                            <a href="{{ route('competencyservice.list', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary btn-sm" title="{{ __('groups.clear') }}">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        @endif
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($services as $location)
                            <tr>
                                <td style="display: none;">{{ $location->id }}</td>
                                <td>{{ $location->name }}</td>
                                <td>{{ $location->competencies ? $location->competencies->name : 'No Competency' }}</td>
                                <td>
                                    <div class="btn-location" role="group" aria-label="Service Actions">
                                        @if($location->curriculum)
                                            <a href="{{ route('competencyservice.download', ['locale' => app()->getLocale(), 'id' => $location->id]) }}" class="btn icon btn-info" data-bs-toggle-tooltip="{{ __('title.download') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                                    <path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/>
                                                </svg>
                                            </a>&nbsp;
                                        @endif
                                        @if(in_array(auth()->user()->role_user->role_id, [1, 5]))
                                        <a href="#" class="btn icon btn-warning" data-bs-toggle-tooltip="{{ __('title.edit') }}" data-bs-toggle="modal" data-bs-target="#edit-location-modal-{{ $location->id }}">
                                            <!-- Icone de modification -->
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                                <path d="M20.71 7.04l-3.75-3.75c-.78-.78-2.05-.78-2.83 0L2.29 16.29c-.39.39-.6.91-.6 1.46v4.25c0 .41.34.75.75.75h4.25c.55 0 1.07-.21 1.46-.6L20.71 9.87c.39-.39.6-.91.6-1.46v-4.25c0-.41-.34-.75-.75-.75zm-13.16 12.52l-1.85.62.62-1.85 9.33-9.33 1.23 1.23-9.33 9.33z" />
                                            </svg>
                                            </a>&nbsp;
                                            <button type="button"
                                                class="btn icon btn-danger btn-delete-competency-service"
                                                data-bs-toggle-tooltip="{{ __('title.delete') }}"
                                                data-action="{{ route('competencyservice.destroy', ['locale' => app()->getLocale(), 'id' => $location->id]) }}"
                                                data-confirm="{{ __('users.delete_service_confirm', ['name' => $location->name]) }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modal-delete-competency-service">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                                    <path d="M19 5h-4.2l-.8-1H9.97l-.8 1H5v2h14V5zm-3 12H8l-.6-7.6h10.3L16 17zm-2.25-8.75c0 .41-.34.75-.75.75s-.75-.34-.75-.75V7c0-.41.34-.75.75-.75s.75.34.75.75v1.25zm-3.5 0c0 .41-.34.75-.75.75s-.75-.34-.75-.75V7c0-.41.34-.75.75-.75s.75.34.75.75v1.25zm6.5 0c0 .41-.34.75-.75.75s-.75-.34-.75-.75V7c0-.41.34-.75.75-.75s.75.34.75.75v1.25z" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">{{ __('other.no_results_found') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </form>
            </div>
        </div>
    </section>

</div>

@foreach($services as $location)
<!-- Edit Location Modal -->
<div class="modal fade" id="edit-location-modal-{{ $location->id }}" tabindex="-1" role="dialog" aria-labelledby="editLocationModalLabel-{{ $location->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title white" id="editLocationModalLabel-{{ $location->id }}">
                    {{ __('users.update_service') }}
                </h5>
                <button type="button" class="btn-close btn-close-red" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="{{ route('competencyservice.update', ['locale' => app()->getLocale(), 'id' => $location->id]) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="competence" class="form-label">{{ __('users.competency') }}</label>
                        <select class="form-select" name="competence" aria-describedby="competenceHelp">
                            @foreach($competencies as $competency)
                            <option value="{{ $competency->id }}" {{ $location->competency_id == $competency->id ? 'selected' : '' }}>
                                {{ $competency->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="existingService" class="form-label">{{ __('users.select_formation_exist') }}</label>
                        <select class="form-select" name="existingService">
                            <option {{ $location->id == null ? 'selected' : '' }}>Select a service</option>
                            @foreach(($allServices ?? $services) as $service)
                            <option value="{{ $service->id }}" {{ $location->id == $service->id ? 'selected' : '' }}>
                                {{ $service->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="newService" class="form-label">{{ __('users.service_name') }}</label>
                        <input type="text" class="form-control" name="newService" value="{{ $location->name }}">
                    </div>
                    <div class="mb-3">
                        <label for="coursePlan" class="form-label">{{ __('users.coursePlan') }}</label>
                        <input type="file" class="form-control" name="coursePlan">
                    </div>
                    <div class="form-group d-flex justify-content-between">
                        <a href="{{ route('competencyservice.list', ['locale' => app()->getLocale()]) }}" class="btn btn-info">
                            <i class="bi bi-arrow-left-circle"></i> {{ __('users.back') }}
                        </a>
                        <button type="submit" class="btn btn-success">{{ __('other.update') }}</button>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">{{ __('other.close') }}</button>
            </div>
        </div>
    </div>
</div>
@endforeach

@if(in_array(auth()->user()->role_user->role_id, [1, 5]))
<form action="#" method="POST" id="form-delete-competency-service">
    @csrf
    @method('DELETE')
    <div class="modal fade" id="modal-delete-competency-service" tabindex="-1" aria-labelledby="modal-delete-competency-service-title" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title" id="modal-delete-competency-service-title">{{ __('title.delete') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modal-delete-competency-service-message">
                    {{ __('other.confirm_delete') }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('other.delete') }}</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endif

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof $ === 'undefined') {
        return;
    }

    $('.btn-delete-competency-service').on('click', function () {
        $('#form-delete-competency-service').attr('action', $(this).data('action'));
        $('#modal-delete-competency-service-message').text($(this).data('confirm'));
    });
});
</script>
@endpush