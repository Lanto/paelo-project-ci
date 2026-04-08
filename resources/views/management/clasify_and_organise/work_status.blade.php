@extends('layouts.app-bo')
@section('title', __('users.work_status'))
@section('content')
<div class="main-content container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>{{ __('users.work_status') }}</h3>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header">
                <a class="btn btn-outline-success" href="#" data-bs-toggle="modal" data-bs-target="#createWorkStatusModal">{{ __('users.create_work_status') }}</a>
            </div>
            <div class="card-body table-responsive">
                <table id="default_order" class="table table-striped table-bordered display text-nowrap">
                    <thead>
                        <tr>
                            <th style="display: none;">#</th>
                            <th>{{ __('users.work_status') }}</th>
                            <th style="display: none;">{{ __('users.company') }}</th>
                            <th class="text-center table-actions">{{ __('other.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($workStatuses as $workStatus)
                        <tr>
                            <td style="display: none;">{{ $workStatus->id }}</td>
                            <td>{{ __('app.' . $workStatus->name) }}</td>
                            <td style="display: none;">{{ $workStatus->company_id}}</td>
                            <td class="text-center table-actions">
                                <div class="btn-location" role="location" aria-label="Work Status Actions">
                                    <a href="javascript:void(0)" class="btn icon btn-warning" title="{{ __('other.edit') }}" data-bs-toggle="modal" data-bs-target="#edit-workstatus-modal-{{ $workStatus->id }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                            <path d="M20.71 7.04l-3.75-3.75c-.78-.78-2.05-.78-2.83 0L2.29 16.29c-.39.39-.6.91-.6 1.46v4.25c0 .41.34.75.75.75h4.25c.55 0 1.07-.21 1.46-.6L20.71 9.87c.39-.39.6-.91.6-1.46v-4.25c0-.41-.34-.75-.75-.75zm-13.16 12.52l-1.85.62.62-1.85 9.33-9.33 1.23 1.23-9.33 9.33z" />
                                        </svg>
                                    </a>&nbsp;
                                    <form action="{{ route('work-status.destroy', ['locale' => app()->getLocale(), 'id' => $workStatus->id]) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn icon btn-danger" title="{{ __('other.delete') }}" onclick="return confirm('{{ __('message.confirmation_remove') }}');">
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

<!-- Create Work Status Modal -->
<div class="modal fade text-left" id="createWorkStatusModal" tabindex="-1" role="dialog" aria-labelledby="createWorkStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title white" id="createWorkStatusModalLabel">
                {{ __('users.create_work_status') }}
                </h5>
                <button type="button" class="btn-close btn-close-red" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <form id="create-workstatus-form" action="{{ route('work-status.store', ['locale' => app()->getLocale()]) }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="container" style="margin-top:20px;">
                        <div class="company-create">
                            <div class="company-form">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group field-workstatus_company required">
                                            <label class="control-label" for="name">{{ __('users.name_work_status') }}</label>
                                            <input type="text" id="name" class="form-control" name="name" maxlength="255" aria-required="true" required>
                                            <div class="help-block"></div>
                                            @error('name')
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
                    {{ __('other.close') }}
                    </button>
                    <div class="form-group">
                        <button type="submit" id="create-workstatus-button" class="btn btn-success">{{ __('other.save') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@foreach($workStatuses as $workStatus)
<!-- Edit Work Status Modal -->
<div class="modal fade" id="edit-workstatus-modal-{{ $workStatus->id }}" tabindex="-1" role="dialog" aria-labelledby="editWorkStatusModalLabel-{{ $workStatus->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title white" id="editWorkStatusModalLabel-{{ $workStatus->id }}">
                {{ __('users.update_work_status') }}
                </h5>
                <button type="button" class="btn-close btn-close-red" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <form id="edit-workstatus-form-{{ $workStatus->id }}" action="{{ route('work-status.update', ['locale' => app()->getLocale(), 'id' => $workStatus->id]) }}" method="post">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="container" style="margin-top:20px;">
                        <div class="company-edit">
                            <div class="company-form">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group field-workstatus_company required">
                                            <label class="control-label" for="edit-workstatus-name-{{ $workStatus->id }}">{{ __('users.name_work_status') }}</label>
                                            <input type="text" id="edit-workstatus-name-{{ $workStatus->id }}" value="{{ old('name', $workStatus->name) }}" class="form-control" name="name" maxlength="255" aria-required="true" required>
                                            <div class="help-block"></div>
                                            @error('name')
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
                    {{ __('other.close') }}
                    </button>
                    <div class="form-group">
                        <button type="submit" class="btn btn-success update-workstatus-button" data-workstatus-id="{{ $workStatus->id }}">{{ __('other.save') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        if ($.fn.DataTable.isDataTable('#default_order')) {
            $('#default_order').DataTable().destroy();
        }
        
        var table = $('#default_order').DataTable({
            "order": [[1, "asc"]],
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
