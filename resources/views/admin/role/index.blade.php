@extends('layouts.app-bo')

@section('title', __('admin.roles'))

@section('content')
<div class="main-content container-fluid">
    <div class="page-title"></div>
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ __('admin.roles') }}
                        </h4>
                        <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($roles) }}</b> {{ __('app.items') }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="#" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9 edit-role" data-id="" data-name="" data-bs-toggle="modal" data-bs-target="#modal-dialog-role">
                            <i class="ti ti-plus fs-4"></i>
                            {{ __("app.create") }}
                        </a>
                    </div>
                </div>
                <form action="{{ route('admin-roles.index', [$locale]) }}" method="GET">
                    <div class="mt-3">
                        {{ $roles->appends(request()->query())->links() }}
                    </div>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th class="table-reference">#</th>
                                    <th>{{ __('app.name') }}</th>
                                    <th class="table-actions sticky-search-button">{{ __('app.actions') }}</th>
                                </tr>
                            </thead>
                            <thead class="thead-light">
                                <tr>
                                    <th class="table-reference"></th>
                                    <th>
                                        <input type="text" class="form-control" name="search[name]" value="{{ $name ?? '' }}" onchange="this.form.submit()"/>
                                    </th>
                                    <th class="table-actions sticky-search-button">
                                        <a class="btn bg-danger-subtle text-danger" href="{{ route('admin-roles.index', [$locale]) }}" title="{{ __('app.reset_filter') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            <i class="ti ti-filter-off fs-4"></i>
                                        </a>
                                        <button class="btn bg-success-subtle text-success" type="submit" title="{{ __('app.search') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            <i class="ti ti-search fs-4"></i>
                                        </button>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($roles as $role)
                                @php
                                $action = route('admin-roles.destroy', [$locale]);
                                $id = $role->id;
                                $name = $role->name;
                                $message_question = __('message.confirmation_delete_item');
                                $message_warning = '';
                                @endphp
                                <tr>
                                    <td class="table-reference">{{ $role->id }}</td>
                                    <td>{{ $role->name }}</td>
                                    <td class="table-actions sticky-search-button">
                                        <a href="{{ route('admin-roles.view', [$locale, $role->id]) }}" class="text-primary view">
                                            <i class="ti ti-eye fs-5"></i>
                                        </a>
                                        <a href="javascript:void(0)" data-id="{{ $role->id }}" data-name="{{ $role->name }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-role" class="text-primary edit-role">
                                            <i class="ti ti-edit fs-5"></i>
                                        </a>
                                        <a href="javascript:void(0)" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete">
                                            <i class="ti ti-trash fs-5 text-danger"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                                @if (!count($roles))
                                <tr>
                                    <td colspan="3">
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

<!-- Modal dialog role -->
<form action="{{ route('admin-roles.store', $locale) }}" method="POST" id="modal-dialog-role-form">
    @csrf
    <input type="hidden" name="id" id="id" value="" />
    <div id="modal-dialog-role" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-role-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-role-label">
                        {{ __('admin.create_role') }}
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
    $("a.edit-role").click(function() {
        var id = $(this).data("id");
        var name = $(this).data("name");
        if (id) {
            $("#modal-dialog-role-form #modal-dialog-role-label").html("{{ __('admin.update_role') }}");
        } else {
            $("#modal-dialog-role-form #modal-dialog-role-label").html("{{ __('admin.create_role') }}");
        }
        $("#modal-dialog-role-form #id").val(id);
        $("#modal-dialog-role-form #name").val(name);
    });
});
</script>
@endsection