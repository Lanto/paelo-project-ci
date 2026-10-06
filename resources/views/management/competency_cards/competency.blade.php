
@extends('layouts.app-bo')
@section('title', __('users.competency') )
@section('content')
<div class="main-content container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>{{ __('users.competency') }}</h3>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    @if(in_array(auth()->user()->role_user->role_id, [1, 5]))
                        <div class="col-md-6 text-start">
                            <a class="btn btn-outline-success" href="#" data-bs-toggle="modal" data-bs-target="#createLocationModal">{{ __('menus.create_competency') }}</a>
                        </div>
                    @endif
                    <div class="col-md-6 text-start">
                        <a href="{{ route('competency.list', [$locale]) }}" class="btn btn-info">
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body table-responsive">
                <form action="{{ route('competency.index', ['locale' => app()->getLocale()]) }}" method="GET" id="form-search">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by', 'name') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir', 'asc') }}">
                    <table id="default_order" class="table table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th style="display: none;">#</th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'name', 'sort_dir' => (request('sort_by', 'name') === 'name' && request('sort_dir', 'asc') === 'asc') ? 'desc' : 'asc', 'page' => null]) }}" class="text-decoration-none text-dark">
                                        {{ __('users.competency') }}
                                        @if(request('sort_by', 'name') === 'name')
                                            <i class="fas fa-sort-{{ request('sort_dir', 'asc') === 'asc' ? 'up' : 'down' }}"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'prefix', 'sort_dir' => (request('sort_by') === 'prefix' && request('sort_dir', 'asc') === 'asc') ? 'desc' : 'asc', 'page' => null]) }}" class="text-decoration-none text-dark">
                                        {{ __('users.prefix') }}
                                        @if(request('sort_by') === 'prefix')
                                            <i class="fas fa-sort-{{ request('sort_dir', 'asc') === 'asc' ? 'up' : 'down' }}"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>{{ __('users.actions') }}</th>
                            </tr>
                            <tr>
                                <th style="display: none;"></th>
                                <th>
                                    <input type="text"
                                           name="name"
                                           class="form-control form-control-sm"
                                           value="{{ request('name') }}"
                                           placeholder="{{ __('users.competency') }}">
                                </th>
                                <th>
                                    <input type="text"
                                           name="prefix"
                                           class="form-control form-control-sm"
                                           value="{{ request('prefix') }}"
                                           placeholder="{{ __('users.prefix') }}">
                                </th>
                                <th>
                                    <div class="d-flex gap-1">
                                        <button type="submit" class="btn btn-primary btn-sm" title="{{ __('app.search') }}">
                                            <i class="fas fa-search"></i>
                                        </button>
                                        @if(request()->hasAny(['name', 'prefix']))
                                            <a href="{{ route('competency.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary btn-sm" title="{{ __('groups.clear') }}">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        @endif
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($competencys as $location)
                            <tr>
                                <td style="display: none;">{{ $location->id }}</td>
                                <td>{{ $location->name }}</td>
                                <td>{{ $location->prefix}}</td>
                                
                                <td>
                                    <div class="btn-location" role="location" aria-label="Company Actions">
                                        @if(in_array(auth()->user()->role_user->role_id, [1, 5]))
                                            <a href="javascript:void(0)" class="btn icon btn-warning" data-bs-toggle-tooltip="{{ __('title.edit') }}" data-bs-toggle="modal" data-bs-target="#edit-location-modal-{{ $location->id }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                                    <path d="M20.71 7.04l-3.75-3.75c-.78-.78-2.05-.78-2.83 0L2.29 16.29c-.39.39-.6.91-.6 1.46v4.25c0 .41.34.75.75.75h4.25c.55 0 1.07-.21 1.46-.6L20.71 9.87c.39-.39.6-.91.6-1.46v-4.25c0-.41-.34-.75-.75-.75zm-13.16 12.52l-1.85.62.62-1.85 9.33-9.33 1.23 1.23-9.33 9.33z" />
                                                </svg>
                                            </a>&nbsp;
                                            <button type="button"
                                                class="btn icon btn-danger btn-delete-competency"
                                                data-bs-toggle-tooltip="{{ __('title.delete') }}"
                                                data-action="{{ route('competency.destroy', ['locale' => app()->getLocale(), 'id' => $location->id]) }}"
                                                data-confirm="{{ __('users.delete_competency_confirm', ['name' => $location->name]) }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modal-delete-competency">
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

<!-- Create Location Modal -->
<div class="modal fade text-left" id="createLocationModal" tabindex="-1" role="dialog" aria-labelledby="createLocationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title white" id="createLocationModalLabel">
                {{ __('menus.create_competency') }}
                </h5>
                <button type="button" class="btn-close btn-close-red" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <div class="container" style="margin-top:20px;">
                    <div class="company-create">
                        <div class="company-form">
                            <form id="create-location-form" action="{{ route('competency.store', ['locale' => app()->getLocale()]) }}" method="post">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group field-location_company required">
                                            <label class="control-label" for="name">{{ __('menus.competency_name') }}</label>
                                            <input type="text" id="name" class="form-control @if(old('_method') !== 'PUT') @error('name') is-invalid @enderror @endif" name="name" value="{{ old('_method') !== 'PUT' ? old('name') : '' }}" maxlength="255" aria-required="true">
                                            @if(old('_method') !== 'PUT')
                                                @error('name')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            @endif
                                        </div>
                                        <div class="form-group field-location_company required">
                                            <label class="control-label" for="prefix">Prefix</label>
                                            <input type="text" id="prefix" class="form-control @if(old('_method') !== 'PUT') @error('prefix') is-invalid @enderror @endif" name="prefix" value="{{ old('_method') !== 'PUT' ? old('prefix') : '' }}" maxlength="255" aria-required="true">
                                            @if(old('_method') !== 'PUT')
                                                @error('prefix')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                {{ __('other.close') }}
                </button>
                <div class="form-group">
                    <button type="submit" id="create-location-button" class="btn btn-success">{{ __('other.save') }}</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

@foreach($competencys as $location)
<!-- Edit Location Modal -->
<div class="modal fade" id="edit-location-modal-{{ $location->id }}" tabindex="-1" role="dialog" aria-labelledby="editLocationModalLabel-{{ $location->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title white" id="editLocationModalLabel-{{ $location->id }}">
               {{ __('menus.competency_update') }}
                </h5>
                <button type="button" class="btn-close btn-close-red" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <div class="container" style="margin-top:20px;">
                    <div class="company-edit">
                        <div class="company-form">
                            <form id="edit-location-form-{{ $location->id }}" action="{{ route('competency.update', ['locale' => app()->getLocale(), 'id' => $location->id]) }}" method="post">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="competency_id" value="{{ $location->id }}">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group field-location_company required">
                                            <label class="control-label" for="edit-location-name-{{ $location->id }}">{{ __('menus.competency_name') }}</label>
                                            <input type="text" id="edit-location-name-{{ $location->id }}" value="{{ old('competency_id') == $location->id ? old('name', $location->name) : $location->name }}" class="form-control @if(old('competency_id') == $location->id) @error('name') is-invalid @enderror @endif" name="name" maxlength="255" aria-required="true">
                                            @if(old('competency_id') == $location->id)
                                                @error('name')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            @endif
                                        </div>
                                        <div class="form-group field-location_company required">
                                            <label class="control-label" for="edit-location-prefix-{{ $location->id }}">Prefix</label>
                                            <input type="text" id="edit-location-prefix-{{ $location->id }}" value="{{ old('competency_id') == $location->id ? old('prefix', $location->prefix) : $location->prefix }}" class="form-control @if(old('competency_id') == $location->id) @error('prefix') is-invalid @enderror @endif" name="prefix" maxlength="255" aria-required="true">
                                            @if(old('competency_id') == $location->id)
                                                @error('prefix')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                {{ __('other.close') }}
                </button>
                <div class="form-group">
                    <button type="submit" class="btn btn-success update-location-button" data-location-id="{{ $location->id }}">{{ __('other.save') }}</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

@if(in_array(auth()->user()->role_user->role_id, [1, 5]))
<form action="#" method="POST" id="form-delete-competency">
    @csrf
    @method('DELETE')
    <div class="modal fade" id="modal-delete-competency" tabindex="-1" aria-labelledby="modal-delete-competency-title" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title" id="modal-delete-competency-title">{{ __('title.delete') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modal-delete-competency-message">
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
    @if ($errors->any())
        @if (old('_method') === 'PUT' && old('competency_id'))
            var editModal = document.getElementById('edit-location-modal-{{ old('competency_id') }}');
            if (editModal) {
                new bootstrap.Modal(editModal).show();
            }
        @else
            var createModal = document.getElementById('createLocationModal');
            if (createModal) {
                new bootstrap.Modal(createModal).show();
            }
        @endif
    @endif

    $('.btn-delete-competency').on('click', function () {
        $('#form-delete-competency').attr('action', $(this).data('action'));
        $('#modal-delete-competency-message').text($(this).data('confirm'));
    });
});
</script>
@endpush