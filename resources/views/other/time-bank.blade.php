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
                        <a href="{{ route('time-bank.export', [$locale]) }}"
                            class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-file-export fs-4"></i>
                            {{ __('app.export') }}
                        </a>
                        @if(auth()->user()->username == 'strainer1')
                        <a href="{{ route('training-demand.create', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9 time-bank-add" data-bs-toggle="modal" data-bs-target="#modal-dialog-time-bank">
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
                    @if ($time_banks->total() <= $time_banks->perPage())
                    <p class="small text-muted">{{ __('pagination.Showing') }} {{ $time_banks->total() }} {{ __('pagination.results') }}</p>
                    @else
                    {{ $time_banks->appends(request()->query())->links() }}
                    @endif
                </div>
                <form action="{{ route('time-bank.index', $locale) }}" method="GET">
                    <div class="{{ $setting->table_div_class }}">
                        <table class="table mb-0 table-hover display">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th class="align-middle">{{ __('other.task_name') }}</th>
                                    <th class="align-middle">{{ __('other.state') }}</th>
                                    <th class="text-center">{{ __("other.time_spent") }}</th>
                                    <th class="text-center">{{ __("other.estimated_time") }}</th>
                                    @if(auth()->user()->username == 'strainer1')
                                    <th class="table-actions sticky-search-button align-middle">{{ __("app.actions") }}</th>
                                    @endif
                                </tr>
                            </thead>
                            <thead class="thead-light">
                                <th>
                                    <input type="text" class="form-control" name="name" value="{{ $name }}"/>
                                </th>
                                <th>
                                    <select class="form-select" name="state" aria-label="{{ __('other.state') }}" onchange="this.form.submit()">
                                        <option value="">&nbsp;</option>
                                        @foreach ($states as $key => $val)
                                        <option value="{{ $key }}" {{ $state == $key ? 'selected' : '' }}>{{ $val }}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th></th>
                                <th></th>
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
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($time_banks as $time_bank)
                                @php
                                $action = route('time-bank.destroy', [$locale]);
                                $id = $time_bank->id;
                                $name = $time_bank->name;
                                $message_question = __('message.confirmation_delete_item');
                                $message_warning = '';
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
                            </tbody>
                            <tfoot class="table-secondary fw-bold">
                                <th colspan="2" class="text-start">{{ strtoupper(__('app.total')) }}</th>
                                <th class="text-center">{{ $total_spent }}</th>
                                <th class="text-center">{{ $total_estimated }}</th>
                                @if(auth()->user()->username == 'strainer1')
                                <th></th>
                                @endif
                            </tfoot>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<!-- Modal dialog time-bank -->
<form action="{{route('time-bank.store', $locale) }}" method="POST" id="modal-dialog-time-bank-form">
    @csrf
    <input type="hidden" name="id" id="id" value="" />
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
        $("a.time-bank-add").click(function() {
            $("#id").val("");
            $("#modal-dialog-time-bank-label").html("{{ __('other.time_bank_add') }}");
            $("#name").val("");
            $("#state").val("1");
            $("#spent").val("0");
            $("#estimated").val("0");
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
                }
            });
        });
    });
</script>

@endsection