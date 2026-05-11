@extends('layouts.app-bo')
@section('title', __('other.time_banks'))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card" id="training-demand">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="material-symbols:av-timer-rounded"></iconify-icon>
                            {{ __("other.time_banks") }}
                        </h4>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <div class="d-flex gap-2">
                            <a href="{{ route('time-bank.export', [$locale]) }}?format=xlsx"
                                class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <i class="ti ti-file-spreadsheet fs-4"></i>
                                Excel
                            </a>
                            <a href="{{ route('time-bank.export', [$locale]) }}?format=csv"
                                class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <i class="ti ti-file-export fs-4"></i>
                                CSV
                            </a>
                        </div>
                        @if(auth()->user()->username == 'strainer1')
                        <a href="javascript:void()" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9 time-bank-group-add" data-bs-toggle="modal" data-bs-target="#modal-dialog-time-bank-group">
                            <i class="ti ti-plus fs-4"></i>
                            {{ __("app.add") }}
                        </a>
                        @endif
                        <a href="{{ route('other.info', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
                <div class="mt-3">
                    @if ($time_banks_groups->total() <= $time_banks_groups->perPage())
                    <p class="small text-muted">{{ __('pagination.Showing') }} {{ $time_banks_groups->total() }} {{ __('pagination.results') }}</p>
                    @else
                    {{ $time_banks_groups->appends(request()->query())->links() }}
                    @endif
                </div>
                <form action="{{ route('time-bank.index', $locale) }}" method="GET">
                    <div class="{{ $setting->table_div_class }}">
                        <table class="table mb-0 table-hover display">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th class="align-middle" width="30%">{{ __('other.parent_task') }}</th>
                                    <th class="text-center" width="15%">{{ __("other.global_time") }} ({{ __("app.total") }})</th>
                                    <th class="text-center" width="15%">{{ __("other.remaining_time") }} ({{ __("app.total") }})</th>
                                    <th class="text-center" width="15%">{{ __("other.time_spent") }} ({{ __("app.total") }})</th>
                                    <th class="text-center" width="15%">{{ __("other.estimated_time") }} ({{ __("app.total") }})</th>
                                    @if(auth()->user()->username == 'strainer1')
                                    <th class="table-actions sticky-search-button align-middle" width="10%">{{ __("app.actions") }}</th>
                                    @endif
                                </tr>
                            </thead>
                            <thead class="thead-light">
                                <th>
                                    <input type="text" class="form-control" name="name" value="{{ $name }}"/>
                                </th>
                                <th class="text-center">{{ $total_global }}</th>
                                <th class="text-center">{{ $total_remaining }}</th>
                                <th class="text-center">{{ $total_spent }}</th>
                                <th class="text-center">{{ $total_estimated }}</th>
                                @if(auth()->user()->username == 'strainer1')
                                <th class="text-center">
                                    <a class="btn bg-danger-subtle text-danger" href="{{ route('time-bank.index', $locale) }}" title="{{ __('app.reset_filter') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                        <i class="ti ti-filter-off fs-4"></i>
                                    </a>
                                    <button class="btn bg-success-subtle text-success" type="submit" title="{{ __('app.search') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                        <i class="ti ti-search fs-4"></i>
                                    </button>
                                </th>
                                @endif
                            </thead>
                        </table>
                    </div>
                    <div class="accordion accordion-flush" id="accordionFlushTimeBank">
                        @foreach ($time_banks_groups as $time_bank_group)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-heading-{{ $time_bank_group->id }}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#flush-collapse-{{ $time_bank_group->id }}" aria-expanded="false" aria-controls="flush-collapse-{{ $time_bank_group->id }}">
                                    <h5>{{ $time_bank_group->name }}</h5>
                                </button>
                            </h2>
                            <div id="flush-collapse-{{ $time_bank_group->id }}" class="accordion-collapse collapse" aria-labelledby="flush-heading-{{ $time_bank_group->id }}"
                                data-bs-parent="#accordionFlushTimeBank">
                                <div class="accordion-body">
                                    <div class="row mb-3">
                                        <div class="col-md-9">
                                            {{ $time_bank_group->description }}
                                        </div>
                                        <div class="col-md-3 text-end">
                                            @php
                                            $action = route('time-bank-group.destroy', [$locale]);
                                            $id = $time_bank_group->id;
                                            $name = $time_bank_group->name;
                                            $message_question = __('message.confirmation_delete_item');
                                            $message_warning = __('other.message_warning_delete_parent_task');
                                            @endphp
                                            @if(auth()->user()->username == 'strainer1')
                                            <a href="javascript:void(0)" class="btn btn-primary edit time-bank-group-edit" data-id="{{ $time_bank_group->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-time-bank-group" data-bs-toggle-tooltip="{{ __('title.edit') }}">
                                                <i class="ti ti-edit fs-4"></i>
                                                {{ __("app.edit") }}
                                            </a>
                                            <a href="javascript:void(0)" class="btn btn-danger delete" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                                                <i class="ti ti-trash fs-4"></i>
                                                {{ __("app.delete") }}
                                            </a>
                                            <a href="javascript:void()" class="btn btn-success gap-1 fs-3 py-2 px-9 time-bank-add" data-group-id="{{ $time_bank_group->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-time-bank">
                                                <i class="ti ti-plus fs-4"></i>
                                                {{ __("app.add") }}
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="{{ $setting->table_div_class }}">
                                        <table class="table mb-0 table-hover display">
                                            <thead class="{{ $setting->table_thead_class }}">
                                                <tr>
                                                    <th class="align-middle" width="40%">{{ __('other.task_name') }}</th>
                                                    <th class="align-middle" width="20%">{{ __('other.state') }}</th>
                                                    <th class="text-center" width="15%">{{ __("other.time_spent") }}</th>
                                                    <th class="text-center" width="15%">{{ __("other.estimated_time") }}</th>
                                                    @if(auth()->user()->username == 'strainer1')
                                                    <th class="table-actions sticky-search-button align-middle" width="10%">{{ __("app.actions") }}</th>
                                                    @endif
                                                </tr>
                                            </thead>
                                            <tbody class="{{ $setting->table_tbody_class }}">
                                                @php 
                                                $total_spent = 0;
                                                $total_estimated = 0;
                                                @endphp 
                                                @foreach ($time_bank_group->time_banks as $time_bank)
                                                @php
                                                $action = route('time-bank.destroy', [$locale]);
                                                $id = $time_bank->id;
                                                $name = $time_bank->name;
                                                $message_question = __('message.confirmation_delete_item');
                                                $message_warning = '';
                                                $total_spent += $time_bank->spent;
                                                $total_estimated += $time_bank->estimated;
                                                @endphp
                                                <tr>
                                                    <td nowrap>{{ $time_bank->name }}</td>
                                                    <td nowrap>
                                                        <span class="badge bg-{{ $time_bank->state == 1 ? 'danger' : ($time_bank->state == 2 ? 'warning' : 'success') }}">
                                                            {{ $states[$time_bank->state] ?? '' }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">{{ $time_bank->spent }}</td>
                                                    <td class="text-center">{{ $time_bank->estimated }}</td>
                                                    @if(auth()->user()->username == 'strainer1')
                                                    <td class="table-actions sticky-search-button">
                                                        <a href="javascript:void(0)" class="text-primary edit time-bank-edit" data-id="{{ $time_bank->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-time-bank" data-bs-toggle-tooltip="{{ __('title.edit') }}">
                                                            <i class="ti ti-edit fs-5"></i>
                                                        </a>
                                                        <a href="javascript:void(0)" class="text-danger delete" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                                                            <i class="ti ti-trash fs-5"></i>
                                                        </a>
                                                    </td>
                                                    @endif
                                                </tr>
                                                @endforeach
                                                @if (!count($time_bank_group->time_banks))
                                                <tr>
                                                    <td colspan="4">
                                                        {{ __('other.no_results_found') }}
                                                    </td>
                                                </tr>
                                                @endif
                                            </tbody>
                                            <tfoot class="table-secondary fw-bold">
                                                <th class="text-start">{{ strtoupper(__('app.total')) }}</th>
                                                <th class="text-start">
                                                    {{ __("other.global_time") }} : {{ $time_bank_group->global }} 
                                                     | 
                                                    {{ __("other.remaining_time") }} : {{ $time_bank_group->global - $total_spent }} 
                                                </th>
                                                <th class="text-center">{{ $total_spent }}</th>
                                                <th class="text-center">{{ $total_estimated }}</th>
                                                @if(auth()->user()->username == 'strainer1')
                                                <th></th>
                                                @endif
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>	
                            </div>
                        </div>
                        @endforeach
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<!-- Modal dialog time-bank-group -->
<form action="{{route('time-bank-group.store', $locale) }}" method="POST" id="modal-dialog-time-bank-group-form">
    @csrf
    <input type="hidden" name="id" id="id_group" value="" />
    <div id="modal-dialog-time-bank-group" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-time-bank-group-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-time-bank-group-label">
                        {{ __('other.time_bank') }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="name_group" name="name" value="" placeholder="{{ __('other.parent_task') }}" required />
                                <label for="name_group">{{ __('other.parent_task') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="global" name="global" value="0" min="0" placeholder="{{ __('other.global_time') }}" />
                                <label for="global">{{ __('other.global_time') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="description" name="description" placeholder="{{ __('app.description') }}" style="height: 115px;"></textarea>
                                <label for="description">{{ __('app.description') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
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

<!-- Modal dialog time-bank -->
<form action="{{route('time-bank.store', $locale) }}" method="POST" id="modal-dialog-time-bank-form">
    @csrf
    <input type="hidden" name="id" id="id" value="" />
    <input type="hidden" name="group_id" id="group_id" value="" />
    <div id="modal-dialog-time-bank" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-time-bank-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-time-bank-label">
                        {{ __('other.time_bank') }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="name_group_display" value="" placeholder="{{ __('other.parent_task') }}" disabled readonly/>
                                <label for="name_group">{{ __('other.parent_task') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="name" name="name" value="" placeholder="{{ __('other.task_name') }}" required />
                                <label for="name">{{ __('other.task_name') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="state" name="state" aria-label="{{ __('other.state') }}">
                                    @foreach ($states as $key => $val)
                                    <option value="{{ $key }}">{{ $val }}</option>
                                    @endforeach
                                </select>
                                <label for="type">{{ __('other.state') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="spent" name="spent" value="0" min="0" placeholder="{{ __('other.time_spent') }}" />
                                <label for="spent">{{ __('other.time_spent') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="estimated" name="estimated" value="0" min="0" placeholder="{{ __('other.estimated_time') }}" />
                                <label for="estimated">{{ __('other.estimated_time') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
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
<script>
    $(document).ready(function() {
        $("a.time-bank-group-add").click(function() {
            $("#id_name").val("");
            $("#modal-dialog-time-bank-group-label").html("{{ __('other.time_bank_group_add') }}");
            $("#name_group").val("");
            $("#global").val("0");
        });

        $("a.time-bank-add").click(function() {
            var group_id = $(this).data("group-id");
            $("#group_id").val(group_id);
            $("#id").val("");
            $("#modal-dialog-time-bank-label").html("{{ __('other.time_bank_add') }}");
            $("#name").val("");
            $("#state").val("1");
            $("#spent").val("0");
            $("#estimated").val("0");
            $("#name_group_display").val("");
            $.ajax({
                url: '{{ route("time-bank-group.edit", [$locale]) }}',
                type: 'GET',
                data: {
                    id: group_id
                },
                dataType: 'json',
                success: function(time_bank_group) {
                    $("#name_group_display").val(time_bank_group.name);
                }
            });
        });

        $("a.time-bank-group-edit").click(function() {
            var id = $(this).data("id");
            $.ajax({
                url: '{{ route("time-bank-group.edit", [$locale]) }}',
                type: 'GET',
                data: {
                    id: id
                },
                dataType: 'json',
                success: function(time_bank_group) {
                    $("#id_group").val(id);
                    $("#modal-dialog-time-bank-group-label").html("{{ __('other.time_bank_grou_edit') }}");
                    $("#name_group").val(time_bank_group.name);
                    $("#description").val(time_bank_group.description);
                    $("#global").val(time_bank_group.global);
                }
            });
        });

        $("a.time-bank-edit").click(function() {
            var id = $(this).data("id");
            $.ajax({
                url: '{{ route("time-bank.edit", [$locale]) }}',
                type: 'GET',
                data: {
                    id: id
                },
                dataType: 'json',
                success: function(time_bank) {
                    $("#id").val(id);
                    $("#modal-dialog-time-bank-label").html("{{ __('other.time_bank_edit') }}");
                    $("#name").val(time_bank.name);
                    $("#state").val(time_bank.state);
                    $("#spent").val(time_bank.spent);
                    $("#estimated").val(time_bank.estimated);
                    $("#name_group_display").val(time_bank.name_group);
                }
            });
        });
    });
</script>

@endsection