@extends('layouts.app-bo')
@section('title', __('app.training_demand_levels'))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card" id="training-demand">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="solar:book-bookmark-minimalistic-outline"></iconify-icon>
                            {{ __("app.training_demand_levels") }}
                        </h4>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        @if ($training_demand_level2 || $training_demand_level3 || $training_demand_level4)
                            <a href="{{ route('training-demand-level.create', [$locale, 1]) }}" class="btn btn-warning d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <i class="ti ti-edit fs-4"></i>
                                {{ __("app.edit_supervisor_users_1st_level") }}
                            </a>
                            @if ($training_demand_level3 || $training_demand_level4)
                                <a href="{{ route('training-demand-level.create', [$locale, 2]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                    <i class="ti ti-edit fs-4"></i>
                                    {{ __("app.edit_general_foreman_users_2nd_Level") }}
                                </a>
                                <a href="{{ route('training-demand-level.create', [$locale, 3]) }}" class="btn btn-danger d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                    <i class="ti ti-edit fs-4"></i>
                                    {{ __("app.edit_training_department_users_3rd_level") }}
                                </a>
                            @endif
                        @endif
                        <a href="{{ route('training-demand.list', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
                <div class="mt-3">
                    {{ $training_demand_levels->appends(request()->query())->links() }}
                </div>
                <div class="{{ $setting->table_div_class }}">
                    <table class="table mb-0 table-hover display">
                        <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <!-- <th class="table-reference">#</th> -->
                                <th class="align-middle">{{ __("app.user") }}</th>
                                <th class="align-middle">{{ __("app.level") }}</th>
                                <th class="text-center">{{ __("app.training_request_step_1_notification") }}</th>
                                <th class="text-center">{{ __("app.training_request_step_2_notification") }}</th>
                                <th class="text-center">{{ __("app.training_request_step_3_notification") }}</th>
                                @if ($training_demand_level3)
                                <th class="table-actions sticky-search-button align-middle">{{ __("app.actions") }}</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @foreach ($training_demand_levels as $training_demand_level)
                            @php
                            $action = route('training-demand-level.destroy', [$locale]);
                            $id = $training_demand_level->id;
                            $name = $training_demand_level->user->fname . ' ' . $training_demand_level->user->lname;
                            $message_question = __('message.confirmation_delete_item');
                            $message_warning = '';
                            $hide = auth()->user()->id != $training_demand_level->user_id ? 'disabled readonly' : '';
                            $hide = in_array(auth()->user()->role_user->role->id, [1]) || $training_demand_level3 ? '' : $hide;
                            @endphp
                            <tr>
                                <!-- <td class="table-reference">{{ $training_demand_level->id }}</td> -->
                                <td nowrap>{{ $training_demand_level->user->fname }} {{ $training_demand_level->user->lname }}</td>
                                <td nowrap>{{ $levels[$training_demand_level->level] ?? '' }}</td>
                                <td class="text-center">
                                    <div class="form-switch">
                                        <input class="form-check-input success switch-checkbox-visible-step-notification" {{ $hide }} 
                                            data-bs-toggle="tooltip" title="{{ __('app.training_request_step_1_notification') }}"
                                            type="checkbox" name="req_step1_notification" data-id="{{ $training_demand_level->id }}" {{ $training_demand_level->req_step1_notification ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="form-switch">
                                        <input class="form-check-input success switch-checkbox-visible-step-notification" {{ $hide }} 
                                            data-bs-toggle="tooltip" title="{{ __('app.training_request_step_2_notification') }}"
                                            type="checkbox" name="req_step2_notification" data-id="{{ $training_demand_level->id }}" {{ $training_demand_level->req_step2_notification ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="form-switch">
                                        <input class="form-check-input success switch-checkbox-visible-step-notification" {{ $hide }} 
                                            data-bs-toggle="tooltip" title="{{ __('app.training_request_step_3_notification') }}"
                                            type="checkbox" name="req_step3_notification" data-id="{{ $training_demand_level->id }}" {{ $training_demand_level->req_step3_notification ? 'checked' : '' }}>
                                    </div>
                                </td> 
                                @if ($training_demand_level3)
                                <td class="table-actions sticky-search-button">
                                    <a href="javascript:void(0)" class="text-danger delete" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                                        <i class="ti ti-trash fs-5"></i>
                                    </a>
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    $(document).ready(function() {
        $("input.switch-checkbox-visible-step-notification").change(function() {
            var checkbox = $(this);
            var id = $(this).data('id');
            var name = $(this).attr("name");
            var is_checked = $(this).is(':checked');
            $.ajax({
                url: '{{ route("training-demand-level.store-step-notification", [$locale]) }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    name: name,
                    is_checked: is_checked ? 1 : 0
                },
                dataType: 'json',
                success: function(data) {
                    if (!data) {
                        if (is_checked) {
                            checkbox.prop('checked', false);
                        } else {
                            checkbox.prop('checked', true);
                        }
                    }
                }
            });
        });
    });
</script>

@endsection