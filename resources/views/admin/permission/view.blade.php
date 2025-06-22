@extends('layouts.app-bo')

@section('title', __('admin.permission') . ' : ' . $permission->name)

@section('content')
<div class="main-content container-fluid">
    <div class="page-title text-center fs-6 mb-1">
        <h3>{{ __('admin.permission') }}</h3>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            [{{ $permission->name }}] {{ $permission->description }}
                        </h4>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('admin-permission.index', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin-permission.store-roles', [$locale]) }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $permission->id }}" />
                    <div class="row">
                        <div class="col-md-5 border p-3">
                            <table id="available_roles" class="text-nowrap select-role" width="100%">
                                <thead>
                                    <tr>
                                        <th>
                                            <h5 class="mb-3">{{ __('admin.available_roles') }} : {{ count($available_roles) }}</h5>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($available_roles as $role)
                                    <tr>
                                        <td>
                                            <input type="checkbox" id="available_roles_{{ $role->id }}" name="available_roles[{{ $role->id }}]" value="{{ $role->id }}" class="form-check-input available_roles">
                                            <label class="form-check-label" for="available_roles_{{ $role->id }}">{{ $role->name }}</label>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-2 text-center">
                            <br /><br /><br /><br />
                            <button type="submit" name="action" class="btn btn-success" id="btn-add" value="add" style="width: 100px;">
                                {{ __('app.add') }}
                                <i class="ti ti-square-arrow-right fs-4"></i>
                            </button>
                            <br /><br /><br />
                            <button type="submit" name="action" class="btn btn-danger" id="btn-remove" value="remove" style="width: 100px;">
                                <i class="ti ti-square-arrow-left fs-4"></i>
                                {{ __('app.remove') }}
                            </button>
                        </div>
                        <div class="col-md-5 border p-3">
                            <table id="selected_roles" class="text-nowrap select-role" width="100%">
                                <thead>
                                    <tr>
                                        <th>
                                            <h5 class="mb-3">{{ __('admin.selected_roles') }} : {{ count($selected_roles) }}</h5>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($selected_roles as $role)
                                    <tr>
                                        <td>
                                            <input type="checkbox" id="selected_roles_{{ $role->id }}" name="selected_roles[{{ $role->id }}]" value="{{ $role->id }}" class="form-check-input selected_roles">
                                            <label class="form-check-label" for="selected_roles_{{ $role->id }}">{{ $role->name }}</label>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<!-- Javascript -->
<script type="text/javascript">
    $(document).ready(function() {
        const config = {
            responsive: true,
            scrollX: true,
            lengthChange: false,
            searching: true,
            paging: false,
            ordering: true,
            info: false,
            order: [
                [0, 'asc']
            ],
            language: {
                search: "",
                searchPlaceholder: "{{ __('app.search') }}"
            },
            scrollY: '400px',
            scrollCollapse: true,
            paging: false
        };
        $.noConflict();
        
        $('#available_roles').DataTable(config);
        $('#selected_roles').DataTable(config);
        $('.dataTables_filter label').addClass('w-100');
        $('.dataTables_filter input[type="search"]').addClass('form-control w-100');

        $('.available_roles').on('change', function() {
            if ($('.available_roles:checked').length > 0) {
                $('#btn-add').prop('disabled', false);
            } else {
                $('#btn-add').prop('disabled', true);
            }
        }).change();

        $('.selected_roles').on('change', function() {
            if ($('.selected_roles:checked').length > 0) {
                $('#btn-remove').prop('disabled', false);
            } else {
                $('#btn-remove').prop('disabled', true);
            }
        }).change();
    });
</script>
@endsection