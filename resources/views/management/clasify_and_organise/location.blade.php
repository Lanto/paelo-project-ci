@extends('layouts.app-bo')
@section('title', __('users.location_division'))
@section('content')
<div class="main-content container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>{{ __('users.location_division') }}</h3>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header">
                <a class="btn btn-outline-success" href="#" data-bs-toggle="modal" data-bs-target="#info">{{ __('users.name_division_location') }}</a>
            </div>
            <div class="card-body table-responsive">
                <table id="default_order" class="table table-striped table-bordered display text-nowrap">
                    <thead>
                        <tr>
                            <th style="display: none;">#</th>
                            <th>{{ __('other.name') }}</th>
                            <th>{{ __('other.code') }}</th>
                            <th class="text-center table-actions">{{ __('users.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($locations as $location)
                        <tr>
                            <td style="display: none;">{{ $location->id }}</td>
                            <td>{{ $location->name }}</td>
                            <td >{{ $location->code}}</td>
                            <td class="text-center table-actions">
                                <div class="btn-location" role="location" aria-label="Company Actions">
                                    <a href="javascript:void(0)" class="btn icon btn-warning" data-bs-toggle-tooltip="{{ __('title.edit') }}" data-bs-toggle="modal" data-bs-target="#edit-location-modal-{{ $location->id }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                            <path d="M20.71 7.04l-3.75-3.75c-.78-.78-2.05-.78-2.83 0L2.29 16.29c-.39.39-.6.91-.6 1.46v4.25c0 .41.34.75.75.75h4.25c.55 0 1.07-.21 1.46-.6L20.71 9.87c.39-.39.6-.91.6-1.46v-4.25c0-.41-.34-.75-.75-.75zm-13.16 12.52l-1.85.62.62-1.85 9.33-9.33 1.23 1.23-9.33 9.33z" />
                                        </svg>
                                    </a>&nbsp;
                                    <form action="{{ route('location.destroy', ['locale' => app()->getLocale(), 'id' => $location->id])  }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn icon btn-danger" data-bs-toggle-tooltip="{{ __('title.delete') }}" onclick="return confirm('{{ __('message.confirmation_remove') }}');">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                                <path d="M19 5h-4.2l-.8-1H9.97l-.8 1H5v2h14V5zm-3 12H8l-.6-7.6h10.3L16 17zm-2.25-8.75c0 .41-.34.75-.75.75s-.75-.34-.75-.75V7c0-.41.34-.75.75-.75s.75.34.75.75v1.25zm-3.5 0c0 .41-.34.75-.75.75s-.75-.34-.75-.75V7c0-.41.34-.75.75-.75s.75.34.75.75v1.25zm6.5 0c0 .41-.34.75-.75.75s-.75-.34-.75-.75V7c0-.41.34-.75.75-.75s.75.34.75.75v1.25z" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
@foreach($locations as $location)
<!-- Create location Modal -->

<!-- Edit location Modal -->
<div class="modal fade" id="edit-location-modal-{{ $location->id }}" tabindex="-1" role="dialog" aria-labelledby="editlocationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title white" id="editlocationModalLabel">
                    <h2>{{ __('users.update_division_location') }}</h2>
                </h5>
                <button type="button" class="btn-close btn-close-red" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <div class="container" style="margin-top:20px;">
                    <div class="company-edit">

                        <div class="company-form">
                            <form id="edit-location-form-{{ $location->id }}" action="{{ route('location.update',['locale' => app()->getLocale(), 'id' => $location->id]) }}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group field-location_company required">
                                            <label class="control-label" for="edit-location-name-{{ $location->id }}">{{ __('users.name_division_location') }}</label>
                                            <input type="text" id="edit-location-name-{{ $location->id }}" value="{{ old('name', $location->name) }}" class="form-control" name="name" maxlength="255" aria-required="true">
                                            <label class="control-label" for="edit-location-name-{{ $location->id }}">Code</label>
                                            <input type="text" id="edit-location-name-{{ $location->id }}" value="{{ old('code', $location->code) }}" class="form-control" name="code" maxlength="255" aria-required="false">
                                           
                                            <div class="help-block"></div>
                                            @error('location_name')
                                            <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    @endif

                                </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                    <i class="bx bx-x d-block d-sm-none"></i>
                    <span class="d-none d-sm-block">{{ __('other.close') }}</span>
                </button>
                <div class="form-group">
                    <button type="submit" class="btn btn-success update-location-button" data-location-id="{{ $location->id }}">{{ __('other.save') }}</button>
                </div>
            </div>
            </form>
        </div>
    </div>
</div>
@endforeach
<!-- Create Location Modal -->
<div class="modal fade text-left" id="info" tabindex="-1" role="dialog" aria-labelledby="myModalLabel120" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title white" id="myModalLabel120">
                    <h2>{{ __('users.create_division_location') }}</h2>
                </h5>
                <button type="button" class="btn-close btn-close-red" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="create-location-form" action="{{ route('location.store', ['locale' => app()->getLocale()]) }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="container mt-3">
                        <div class="company-create">
                            <div class="company-form">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group field-location_company required">
                                            <label for="location_name" class="control-label">
                                                {{ __('users.name_division_location') }}
                                            </label>
                                            <input type="text" id="location_name" class="form-control" name="name" maxlength="255" aria-required="true" value="{{ old('name') }}">
                                            
                                            <label for="code" class="control-label mt-2">Code</label>
                                            <input type="text" id="code" class="form-control" name="code" maxlength="255" aria-required="true" value="{{ old('code') }}">

                                            @error('name')
                                                <div class="text-danger mt-1">{{ $message }}</div>
                                            @enderror
                                            @error('code')
                                                <div class="text-danger mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    @if ($errors->any())
                                        <div class="col-12">
                                            <div class="alert alert-danger">
                                                <ul class="mb-0">
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                        {{ __('other.close') }}
                    </button>
                    <button type="submit" id="create-location-button" class="btn btn-success">
                        {{ __('other.save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        if ($.fn.DataTable.isDataTable('#default_order')) {
            $('#default_order').DataTable().destroy();
        }
        
        var table = $('#default_order').DataTable({
            "order": [[1, "asc"], [2, "asc"]],
            "pageLength": 25,
            "language": {
                "search": "{{ __('app.search') }}",
                "lengthMenu": "{{ __('app.show') }} _MENU_ {{ __('app.entries') }}",
                "info": "{{ __('app.showing') }} _START_ {{ __('app.to') }} _END_ {{ __('app.of') }} _TOTAL_ {{ __('app.entries') }}",
                "infoEmpty": "{{ __('app.showing') }} 0 {{ __('app.to') }} 0 {{ __('app.of') }} 0 {{ __('app.entries') }}",
                "infoFiltered": "({{ __('app.filtered_from') }} _MAX_ {{ __('app.total_entries') }})",
                "zeroRecords": "{{ __('app.no_matching_records_found') }}",
                "paginate": {
                    "first": "{{ __('app.first') }}",
                    "last": "{{ __('app.last') }}",
                    "next": "{{ __('app.next') }}",
                    "previous": "{{ __('app.previous') }}"
                }
            }
        });
    });
</script>
@endpush 