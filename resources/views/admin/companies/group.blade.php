@extends('layouts.app-bo')
@section('title', __("menus.groups"))
@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6 text-start">
                        <div class="page-title">
                            <div class="row">
                                <div class="col-12 col-md-6 order-md-1 order-last">
                                    <h3>{{__("menus.groups")}}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <a class="btn btn-success create-group" data-bs-toggle="modal" data-bs-target="#modal-dialog-group">
                            <i class="ti ti-plus fs-4"></i>
                            {{__("company.create_group")}}
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table id="default_order" class="table table-striped table-bordered display text-nowrap">
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th>{{__("company.group_name")}}</th>
                            <!-- <th>{{__("company.parent_company")}}</th> -->
                            <th class="text-center">{{__("company.create_at")}}</th>
                            <th class="text-center">{{__("users.actions")}}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($groups as $group)
                        @php
                        $action = route('group.destroy', ['locale' => app()->getLocale(), 'id' => $group->id]);
                        $id = $group->id;
                        $name = $group->name;
                        $message_question = __('message.confirmation_delete_item');
                        $message_warning = '';
                        @endphp
                        <tr>
                            <td class="text-center">{{ $group->id }}</td>
                            <td>{{ $group->name }}</td>
                            <!-- <td>{{ $group->parent_company->name }}</td> -->
                            <td class="text-center">{{ $group->created_at }}</td>
                            <td class="text-center">
                                <div class="btn-group" role="group" aria-label="Company Actions">
                                    <a href="javascript:void(0)" class="btn icon btn-warning edit-group" data-id="{{ $group->id }}" data-name="{{ $group->name }}" data-parent_company_id="{{ $group->parent_company_id }}" data-bs-toggle-tooltip="{{ __('title.edit') }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-group">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                            <path d="M20.71 7.04l-3.75-3.75c-.78-.78-2.05-.78-2.83 0L2.29 16.29c-.39.39-.6.91-.6 1.46v4.25c0 .41.34.75.75.75h4.25c.55 0 1.07-.21 1.46-.6L20.71 9.87c.39-.39.6-.91.6-1.46v-4.25c0-.41-.34-.75-.75-.75zm-13.16 12.52l-1.85.62.62-1.85 9.33-9.33 1.23 1.23-9.33 9.33z" />
                                        </svg>
                                    </a>&nbsp;
                                    <a href="javascript:void(0)" class="btn icon btn-danger" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                            <path d="M19 5h-4.2l-.8-1H9.97l-.8 1H5v2h14V5zm-3 12H8l-.6-7.6h10.3L16 17zm-2.25-8.75c0 .41-.34.75-.75.75s-.75-.34-.75-.75V7c0-.41.34-.75.75-.75s.75.34.75.75v1.25zm-3.5 0c0 .41-.34.75-.75.75s-.75-.34-.75-.75V7c0-.41.34-.75.75-.75s.75.34.75.75v1.25zm6.5 0c0 .41-.34.75-.75.75s-.75-.34-.75-.75V7c0-.41.34-.75.75-.75s.75.34.75.75v1.25z" />
                                        </svg>
                                    </a>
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


<!-- Modal dialog edit -->
<form action="" method="POST" id="group-form">
    @csrf
    <input type="hidden" name="id" id="group-id" value="" />
    <div id="modal-dialog-group" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-edit-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white" id="group-title">
                        
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" id="group-name" class="form-control" name="name" maxlength="255" aria-required="true" required>
                                <label for="demand_date">{{ __('company.group_name') }}</label>
                                <div class="help-block"></div>
                                @error('name')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12" style="display: none;">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="group-parent_company_id" name="parent_company_id" aria-label="{{ __('company.company_parent') }}">
                                    <option value="0">{{ __('app.select') }} ...</option>
                                    @foreach ($companies as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                    @endforeach
                                </select>
                                <label for="parent_company_id">{{ __('company.parent_company') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.close') }}
                    </button>
                    <button type="submit" name="save" class="btn btn-success">
                        <i class="ti ti-check fs-4"></i>
                        {{ __('app.save') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        $("a.create-group").click(function() {
            $("#group-id").val("");
            $("#group-name").val("");
            $("#group-parent_company_id").val("");
            $("#group-form").attr("action", "{{ route('group.store',['locale' => app()->getLocale()]) }}");
            $("#group-form").attr("method", "post");
            $("#group-title").html('{{__("company.create_group") }}');
        });

        $("a.edit-group").click(function() {
            var id = $(this).data("id");
            var name = $(this).data("name");
            var parent_company_id = $(this).data("parent_company_id");
            $("#group-id").val(id);
            $("#group-name").val(name);
            $("#group-parent_company_id").val(parent_company_id);
            $("#group-form").attr("action", "{{ route('group.update',['locale' => app()->getLocale()]) }}");
            $("#group-form").attr("method", "post");
            $("#group-title").html('{{__("company.update_group") }}');
        });
    });
</script>

{{--
@foreach($groups as $group)
@include('admin.companies.groupcreate')
@include('admin.companies.updategroup')
@endforeach
--}}

@endsection
