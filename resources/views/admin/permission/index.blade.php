@extends('layouts.app-bo')

@section('title', __('admin.permissions'))

@section('content')
<div class="main-content container-fluid">
    <div class="page-title"></div>
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ __('admin.permissions') }}
                        </h4>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="#" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9 edit-permission" data-id="" data-name="" data-bs-toggle="modal" data-bs-target="#modal-dialog-permission">
                            <i class="ti ti-plus fs-4"></i>
                            {{ __("app.create") }}
                        </a>
                    </div>
                </div>
                <form action="{{ route('admin-permission.index', [$locale]) }}" method="GET">
                    <div class="mt-3">
                        {{ $permissions->appends(request()->query())->links() }}
                    </div>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th class="table-reference">#</th>
                                    <th>{{ __('app.name') }}</th>
                                    <th>{{ __('app.description') }}</th>
                                    <th>{{ __('admin.roles') }}</th>
                                    <th class="table-actions sticky-search-button">{{ __('app.actions') }}</th>
                                </tr>
                            </thead>
                            <thead class="thead-light">
                                <tr>
                                    <th class="table-reference"></th>
                                    <th>
                                        <input type="text" class="form-control" name="search[name]" value="{{ $name ?? '' }}" onchange="this.form.submit()"/>
                                    </th>
                                    <th>
                                        <input type="text" class="form-control" name="search[description]" value="{{ $description ?? '' }}" onchange="this.form.submit()"/>
                                    </th>
                                    <th>
                                        <select class="form-select" id="role_id" name="search[role_id]" onchange="this.form.submit()">
                                            <option value="" {{ '' == $role_id ? 'selected' : ''}}></option>
                                            <option value="0" {{ '0' == $role_id ? 'selected' : ''}}>[{{ __('admin.none') }}]</option>
                                            @foreach ($roles as $role)
                                            <option value="{{ $role->id }}" {{ $role->id == $role_id ? 'selected' : ''}}>{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th class="table-actions sticky-search-button">
                                        <a class="btn bg-danger-subtle text-danger" href="{{ route('admin-permission.index', [$locale]) }}" title="{{ __('app.reset_filter') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            <i class="ti ti-filter-off fs-4"></i>
                                        </a>
                                        <button class="btn bg-success-subtle text-success" type="submit" title="{{ __('app.search') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            <i class="ti ti-search fs-4"></i>
                                        </button>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($permissions as $permission)
                                @php
                                $action = route('admin-permission.destroy', [$locale]);
                                $id = $permission->id;
                                $name = $permission->name;
                                $message_question = __('message.confirmation_delete_item');
                                $message_warning = '';
                                @endphp
                                <tr>
                                    <td class="table-reference">{{ $permission->id }}</td>
                                    <td>{{ $permission->name }}</td>
                                    <td>{{ $permission->description }}</td>
                                    <td>
                                        @foreach($permission->roles as $i => $role)
                                            <div>{{ $role->name }}</div>
                                        @endforeach
                                    </td>
                                    <td class="table-actions sticky-search-button">
                                        <a href="{{ route('admin-permission.view', [$locale, $permission->id]) }}" class="text-primary view" data-bs-toggle-tooltip="{{ __('title.view') }}">
                                            <i class="ti ti-eye fs-5"></i>
                                        </a>
                                        <a href="javascript:void(0)" data-id="{{ $permission->id }}" data-name="{{ $permission->name }}" data-description="{{ $permission->description }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-permission" class="text-primary edit-permission" data-bs-toggle-tooltip="{{ __('title.edit') }}">
                                            <i class="ti ti-edit fs-5"></i>
                                        </a>
                                        <a href="javascript:void(0)" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                                            <i class="ti ti-trash fs-5 text-danger"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                                @if (!count($permissions))
                                <tr>
                                    <td colspan="5">
                                        {{ __('app.no_results_found') }}
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<!-- Modal dialog permission -->
<form action="{{ route('admin-permission.store', $locale) }}" method="POST" id="modal-dialog-permission-form">
    @csrf
    <input type="hidden" name="id" id="id" value="" />
    <div id="modal-dialog-permission" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-permission-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-permission-label">
                        {{ __('admin.create_permission') }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="name" name="name" value="" placeholder="{{ __('app.name') }}" required />
                                <label for="name">{{ __('app.name') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="description" name="description" value="" placeholder="{{ __('app.description') }}" />
                                <label for="description">{{ __('app.description') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn bg-primary-subtle text-primary">
                        <i class="ti ti-device-floppy fs-4"></i>
                        {{ __('app.save') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Javascript -->
<script type="text/javascript">
$(document).ready(function(){
    $("a.edit-permission").click(function() {
        var id = $(this).data("id");
        var name = $(this).data("name");
        var description = $(this).data("description");
        if (id) {
            $("#modal-dialog-permission-form #modal-dialog-permission-label").html("{{ __('admin.update_permission') }}");
        } else {
            $("#modal-dialog-permission-form #modal-dialog-permission-label").html("{{ __('admin.create_permission') }}");
        }
        $("#modal-dialog-permission-form #id").val(id);
        $("#modal-dialog-permission-form #name").val(name);
        $("#modal-dialog-permission-form #description").val(description);
    });
});
</script>
@endsection