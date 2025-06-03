@extends('layouts.app-bo')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('app.contractor_inventory') }}</h3>
                    <div class="card-tools">
                        <div class="input-group input-group-sm" style="width: 250px;">
                            <input type="text" id="searchInput" class="form-control float-right" placeholder="{{ __('app.search') }}">
                            <div class="input-group-append">
                                <button type="button" class="btn btn-default">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap" id="contractorTable">
                        <thead>
                            <tr>
                                <th>{{ __('app.company') }}</th>
                                <th>{{ __('app.last_name') }}</th>
                                <th>{{ __('app.first_name') }}</th>
                                <th>{{ __('app.training_service') }}</th>
                                <th>{{ __('app.competency') }}</th>
                                <th>{{ __('app.employer') }}</th>
                                <th>{{ __('app.date') }}</th>
                                <th>{{ __('app.validity') }}</th>
                                <th>{{ __('app.certificate') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($competencyUsers as $competency)
                            <tr>
                                <td>{{ optional($competency->company)->name }}</td>
                                <td>{{ optional($competency->user)->lname }}</td>
                                <td>{{ optional($competency->user)->fname }}</td>
                                <td>{{ optional($competency->service)->name }}</td>
                                <td>{{ optional($competency->competency)->name }}</td>
                                <td>{{ optional($competency->user->employer)->name }}</td>
                                <td>{{ $competency->date ? date('Y-m-d', strtotime($competency->date)) : '-' }}</td>
                                <td>
                                    @php
                                        $refreshDate = date('Y-m-d', strtotime('+'.$competency->validity.' years', strtotime($competency->date)));
                                    @endphp
                                    @if($competency->date)
                                        @if($refreshDate > date('Y-m-d'))
                                            <span class="badge bg-success">{{ __('app.valid') }}</span>
                                        @else
                                            <span class="badge bg-danger">{{ __('app.expired') }}</span>
                                        @endif
                                    @else
                                        <span class="badge badge-secondary">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($competency->certification)
                                        <span class="badge bg-success">{{ __('app.yes') }}</span>
                                    @else
                                        <span class="badge bg-danger">{{ __('app.no') }}</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable
    var table = $('#contractorTable').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json"
        }
    });

    // Custom search box
    $("#searchInput").on("keyup", function() {
        table.search(this.value).draw();
    });
});
</script>
@endpush

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap4.min.css">
<style>
    .table th {
        background-color: #f4f6f9;
    }
    .badge {
        font-size: 0.9em;
    }
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
</style>
@endpush
@endsection 