@extends('layouts.app-bo')
@section('title', __("app.expired_trainings"))
@section('content')

@php
$is_visible_training_list = App\Helper\TableView::is_visible_training('visible_folder');
$col_training_visible = 0;
foreach ($is_visible_training_list as $var => $val)
{
    $str = '$' . $var . ' = ' . $val . ';';
    eval($str);
    if ($val)
    {
        $col_training_visible++;
    }
}
$route = 'user-training.expired';
@endphp

@php use App\Helper\TableView; @endphp
@php $data_sort = ['route' => $route, 'sort_by' => $sort_by, 'sort_order' => $sort_order] @endphp;
<style>
    td {
        word-wrap: break-word;
        word-break: break-word;
        white-space: normal;
    }
</style>
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ __("app.expired_trainings") }}
                        </h4>
                        <div class="mb-3 card-subtitle">
                            <iconify-icon icon="{{ $training_iconify_icon }}"></iconify-icon>
                            {{ __("menus.$training_category_name") }} {{ $training_category_name == 'online_training_and_evaluation' ? 'LMS' : '' }}
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <button type="button" id="reassign" data-bs-toggle="modal" data-bs-target="#modal-dialog-assignenment-date" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9 d-none">
                            <i class="ti ti-refresh fs-4"></i>
                            {{ __("app.reassign") }}
                        </button>
                        <button type="button" id="hide" data-bs-toggle="modal" data-bs-target="#modal-dialog-hide-training" class="btn btn-danger d-flex align-items-center gap-1 fs-3 py-2 px-9 d-none">
                            <i class="ti ti-trash fs-4"></i>
                            {{ __("app.delete") }}
                        </button>
                        <a href="{{ route('user-training.expired', [$locale, 'lms']) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <iconify-icon icon="healthicons:i-training-class-outline"></iconify-icon>
                            {{ __('app.online_training_and_evaluation') }} LMS
                        </a>
                        <a href="{{ route('user-training.expired', [$locale, 'presentiel']) }}" class="btn btn-warning d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <iconify-icon icon="mdi:account-group"></iconify-icon>
                            {{ __('app.presentiel_trainings') }}
                        </a>
                        <a href="{{ route('user-training.expired', [$locale, 'procedure']) }}" class="btn btn-danger d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <iconify-icon icon="ant-design:delivered-procedure-outlined"></iconify-icon>
                            {{ __('app.online_reading_procedures') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @if ($type == 'presentiel')
        <div class="card">
            <div class="card-body">
                <i>{!! __('message.expired_training_presentiel_note') !!}</i>
            </div>
        </div>
        @endif
        <div class="card">
            <div class="card-body">
                <form action="{{ route('user-training.expired', [$locale]) }}" method="GET">
                    <input type="hidden" name="category_id" value="{{ $category_id }}" />
                    <input type="hidden" name="platform_id" value="{{ $platform_id }}" />
                    <input type="hidden" name="type" value="{{ $type }}" />
                    <div class="ms-2 me-2">
                        @if ($user_trainings->total() <= $user_trainings->perPage())
                            <p>{{ __('pagination.Showing') }} {{ $user_trainings->total() }} {{ __('pagination.results') }}</p>
                        @else
                            {{ $user_trainings->appends(request()->query())->links() }}
                        @endif
                    </div>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th>
                                        <input type="checkbox" id="select-all" class="form-check-input" data-bs-toggle-tooltip="{{ __('app.select_all') }}">
                                    </th>
                                    <th class="table-actions text-center">{{ __("app.actions") }}</th>
                                    <th class="text-center">
                                        {!! TableView::add_sort('user_training.attestation', 'app.attestation', $data_sort) !!}
                                    </th>
                                    <th class="text-center">
                                        {!! TableView::add_sort('user_training.certification', 'app.certification', $data_sort) !!}
                                    </th>
                                    @if ($is_visible_training_department_id)
                                    <th>
                                        {!! TableView::add_sort("$training_table.department_id", 'app.department', $data_sort) !!}
                                    </th>
                                    @endif
                                    @if ($is_visible_training_subdepartment_id)
                                    <th>
                                        {!! TableView::add_sort("$training_table.subdepartment_id", 'app.sub_department', $data_sort) !!}
                                    </th>
                                    @endif
                                    @if ($is_visible_training_location_id)
                                    <th>
                                        {!! TableView::add_sort("$training_table.location_id", 'app.location_division', $data_sort) !!}
                                    </th>
                                    @endif
                                    <th>
                                        {!! TableView::add_sort("$training_table.prefix", 'app.prefix', $data_sort) !!}
                                    </th>
                                    <th>
                                        {!! TableView::add_sort("$training_table.rev", 'app.revision', $data_sort) !!}
                                    </th>
                                    <th>
                                        {!! TableView::add_sort("users.fullnames", 'app.user', $data_sort) !!}
                                    </th>
                                    <th>
                                        {!! TableView::add_sort("$training_table.name", 'app.training', $data_sort) !!}
                                    </th>
                                    @if ($is_visible_equipement_id)
                                    <th>{{ __("app.equipement") }}</th>
                                    @endif
                                    <th class="text-center">
                                        {!! TableView::add_sort("user_training.refresh_date", 'app.expiry_date', $data_sort) !!}
                                    </th>
                                </tr>
                            </thead>
                            <thead class="thead-light">
                                <tr>
                                    <th></th>
                                    <th class="text-center">
                                        <a class="btn bg-danger-subtle text-danger" href="{{ route('user-training.expired', [$locale, $type]) }}" title="{{ __('app.reset_filter') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            <i class="ti ti-filter-off fs-4"></i>
                                        </a>
                                        <button class="btn bg-success-subtle text-success" type="submit" title="{{ __('app.search') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            <i class="ti ti-search fs-4"></i>
                                        </button>
                                    </th>
                                    <th>
                                        <select class="form-select" id="attestation" name="attestation">
                                            <option value="">&nbsp;</option>
                                            @foreach ($yes_or_no_lists as $yes_or_no)
                                            <option value="{{ $yes_or_no->id }}">{{ __("app.$yes_or_no->name") }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th>
                                        <select class="form-select" id="certification" name="certification">
                                            <option value="">&nbsp;</option>
                                            @foreach ($yes_or_no_lists as $yes_or_no)
                                            <option value="{{ $yes_or_no->id }}">{{ __("app.$yes_or_no->name") }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @if ($is_visible_training_department_id)
                                    <th>
                                        <select class="form-select" id="department_id" name="department_id">
                                            <option value="">&nbsp;</option>
                                            @foreach ($departments as $department)
                                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif
                                    @if ($is_visible_training_subdepartment_id)
                                    <th>
                                        <select class="form-select" id="subdepartment_id" name="subdepartment_id">
                                            <option value="">&nbsp;</option>
                                            @foreach ($subdepartments as $subdepartment)
                                            <option value="{{ $subdepartment->id }}">{{ $subdepartment->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif
                                    @if ($is_visible_training_location_id)
                                    <th>
                                        <select class="form-select" id="location_id" name="location_id">
                                            <option value="">&nbsp;</option>
                                            @foreach ($locations as $location)
                                            <option value="{{ $location->id }}">{{ $location->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif
                                    <th>
                                        <input type="text" class="form-control" id="prefix" name="prefix" />
                                    </th>
                                    <th>
                                        <input type="text" class="form-control" id="rev" name="rev" />
                                    </th>
                                    <th>
                                        <input type="text" class="form-control" id="user_name" name="user_name" />
                                    </th>
                                    <th>
                                        <input type="text" class="form-control" id="training_name" name="training_name" />
                                    </th>
                                    @if ($is_visible_equipement_id)
                                    <th>

                                    </th>
                                    @endif
                                    <th>
                                        <input type="date" class="form-control" id="refresh" name="refresh" />
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($user_trainings as $user_training)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="user_training_id[]" value="{{ $user_training->id }}" class="row-checkbox form-check-input" data-bs-toggle-tooltip="{{ __('app.select') }}">
                                    </td>
                                    <td class="table-actions">
                                        @if (in_array($type, ['lms', 'procedure']))
                                            @if (($user_training->training->result == 1 && $user_training->attestation) || ($user_training->training->result == 2 && $user_training->certification))
                                            <a href="javascript:void(0)" class="text-primary reassign-training" data-id="{{ $user_training->id }}" data-assigneddate="{{ $user_training->assigned_date ?? '' }}" data-duedate="{{ $user_training->due_date ?? '' }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-assignenment-date" title="{{ __('app.reassign') }}">
                                                <i class="ti ti-reload fs-5"></i>
                                            </a>
                                            @endif
                                        @else 
                                            <a href="javascript:void(0)" class="text-danger hide-training" data-id="{{ $user_training->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-hide-training" title="{{ __('app.delete') }}">
                                                <i class="ti ti-trash fs-5"></i>
                                            </a>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="text-center" data-bs-toggle-tooltip="{{ $user_training->attestation ? implode(', ', (@unserialize($user_training->prev_attestations ?: '')) ?: []) : '' }}">
                                            @for ($i = 0; $i < $user_training->attestation; $i++)
                                                <i class="ti ti-star fs-5"></i>
                                                @endfor
                                        </div>
                                        {{ $user_training->attestation ? $user_training->attest_date : '' }}
                                    </td>
                                    <td class="text-center">
                                        <div class="text-center" data-bs-toggle-tooltip="{{ $user_training->certification ? implode(', ', (@unserialize($user_training->prev_attestations ?: '')) ?: []) : '' }}">
                                            @for ($i = 0; $i < $user_training->certification; $i++)
                                                <i class="ti ti-circle-check fs-5"></i>
                                                @endfor
                                        </div>
                                        {{ $user_training->certification ? $user_training->cert_date : '' }}
                                    </td>
                                    @if ($is_visible_training_department_id)
                                    <td>{{ $user_training->training->department->name }}</td>
                                    @endif
                                    @if ($is_visible_training_subdepartment_id)
                                    <td>{{ $user_training->training->subdepartment->name }}</td>
                                    @endif
                                    @if ($is_visible_training_location_id)
                                    <td>{{ $user_training->training->location->name }}</td>
                                    @endif
                                    <td>{{ $user_training->training->prefix }}</td>
                                    <td>{{ $user_training->training->rev }}</td>
                                    <td>{{ $user_training->user->fullnames }}</td>
                                    <td>{{ $user_training->training->name }}</td>
                                    @if ($is_visible_equipement_id)
                                    <td class="text-center">{{ $user_training->training->equipement->name }}</td>
                                    @endif
                                    {{-- @endif --}}
                                    <td class="text-center">{{ $user_training->refresh_date ? $user_training->refresh_date : '' }}</td>
                                </tr>
                                @endforeach
                                @if (!count($user_trainings))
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

<!-- Modal dialog reassign -->
<form action="{{ route('user-training.bulk-action', [$locale]) }}" method="POST" id="modal-dialog-assignenment-date-form">
    @csrf
    <input type="hidden" name="bulk_action_type" id="bulk_action_type" value="reassign" />
    <input type="hidden" name="user_training_id" id="user_training_ids" value="" />
    <div id="modal-dialog-assignenment-date" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-assignenment-date-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-module-label">
                        {{ __('app.reassign') }} {{ __('app.trainings') }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="user_training_assigned_date" name="assigned_date" value="{{ date('Y-m-d') }}" placeholder="{{ __('app.assigned_date') }}" />
                                <label for="user_training_assigned_date">{{ __('app.assigned_date') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="user_training_due_date" name="due_date" value="" placeholder="{{ __('app.due_date') }}" />
                                <label for="user_training_due_date">{{ __('app.due_date') }}</label>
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
                        {{ __('app.submit') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Modal dialog hide training -->
<form action="{{ route('user-training.bulk-action', [$locale]) }}" method="POST" id="modal-dialog-hide-training-form">
    @csrf
    <input type="hidden" name="bulk_action_type" value="hide" />
    <input type="hidden" name="user_training_id" id="user_training_ids_hide" value="" />
    <div id="modal-dialog-hide-training" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-hide-training-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-warning text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-module-label">
                        {{ __('app.delete') }} {{ __('app.trainings') }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h5>
                                {{ __('message.confirmation_delete') }}
                            </h5>
                        </div>
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn bg-danger-subtle text-danger">
                        <i class="ti ti-check fs-4"></i>
                        {{ __('app.delete') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        <?php foreach ($parameters as $key => $val) { ?>
            $("#<?= $key ?>").val("<?= $val ?>").trigger("change");
            $("select#<?= $key ?>").change(function() {
                $("form#form-search").submit();
            });
        <?php } ?>

        $("#reassign").click(function() {
            let values = $('input[type="checkbox"].row-checkbox:checked')
                .map(function() {
                    return this.value;
                })
                .get()
                .join(',');
            $("#user_training_ids").val(values);
        });

        $(".reassign-training").click(function() {
            let value = $(this).data("id");
            $("#user_training_ids").val(value);
        });

        $("#hide").click(function() {
            let values = $('input[type="checkbox"].row-checkbox:checked')
                .map(function() {
                    return this.value;
                })
                .get()
                .join(',');
            $("#user_training_ids_hide").val(values);
        });

        $(".hide-training").click(function() {
            let value = $(this).data("id");
            $("#user_training_ids_hide").val(value);
        });
    });

    const select_all = document.getElementById('select-all');
    const checkboxes = document.querySelectorAll('.row-checkbox');
    const action_btn_reassign = document.getElementById('reassign');
    const action_btn_hide_training = document.getElementById('hide');

    select_all.addEventListener('change', function() {
        checkboxes.forEach(cb => cb.checked = this.checked);
        toggle_action_button();
    });

    checkboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            select_all.checked = [...checkboxes].every(c => c.checked);
            toggle_action_button();
        });
    });

    // toggle_action_button
    function toggle_action_button() {
        const any_checked = [...checkboxes].some(cb => cb.checked);
        <?php if ($type != 'presentiel') echo "action_btn_reassign.classList.toggle('d-none', !any_checked);"; ?>
        <?php if ($type == 'presentiel') echo "action_btn_hide_training.classList.toggle('d-none', !any_checked);"; ?>
    }
</script>
@endsection