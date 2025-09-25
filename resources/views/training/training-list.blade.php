<div class="card" id="{{ $training_name }}">
    <div class="card-body">
        <div class="d-md-flex align-items-center justify-content-between">
            <div class="mb-4 mb-md-0">
                <h4 class="card-title">
                    <iconify-icon icon="{{ $training_iconify_icon }}"></iconify-icon>
                    {{ __("menus.$training_name") }}
                </h4>
                <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($trainings) }}</b> {{ __('app.items') }}</div>
            </div>
            <div class="d-flex align-items-center justify-content-between gap-6">
                @if ($category_id == 2)
                <a href="#" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9" data-bs-toggle="modal" data-bs-target="#modal-dialog-choose-procedure-type" id="choose-procedure-type">
                    <i class="ti ti-plus fs-4"></i>
                    {{ __("app.$training_button_create") }}
                </a>
                @else
                <a href="{{ route('training.create', [$locale, $category_id]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                    <i class="ti ti-plus fs-4"></i>
                    {{ __("app.$training_button_create") }}
                </a>
                @endif
            </div>
        </div>
        <div class="{{ $setting->table_div_class }}">
            <table class="{{ $setting->table_class }}">
                <thead class="{{ $setting->table_thead_class }}">
                    <tr>
                        <th class="table-actions sticky-search-button">{{ __("app.actions") }}</th>  
                        <th class="table-reference" style="display: none;">#</th>
                        <th>{{ __("app.platform") }}</th>
                        <th>{{ __("app.department") }}</th>
                        <th>{{ __("app.sub_department") }}</th>
                        <th>{{ __("app.prefix") }}</th>
                        <th>{{ __("app.revision") }}</th>
                        <th>{{ __("app.training_name") }}</th>
                        <th>{{ __("app.equipment") }}</th>
                        <th>{{ __("app.duration_theory_practice") }}</th>
                        <th>{{ __("app.credits") }}</th>
                        <th>{{ __("app.paid_training") }}</th>
                        <th>{{ __("app.refresh") }}</th>
                        <th class="table-reference" style="display: none;">#</th>
                    </tr>
                </thead>
                <tbody class="{{ $setting->table_tbody_class }}">
                    @foreach ($trainings as $training)
                    @php
                    $action = route('training.destroy', [$locale]);
                    $id = $training->id;
                    $name = $training->name;
                    $message_question = __('message.confirmation_delete_item');
                    $message_warning = __('message.confirmation_delete_item_training');
                    $class_training = $training->active == 0 ? $class_disable_training : ($training->is_immutable ? $class_immutable_training : ($training->paid ? $class_paid_training : ''));
                    $count_task = 0;
                    foreach ($training->modules as $module) $count_task += count($module->tasks);
                    @endphp
                    <tr class="{{ $class_training }}"> 
                        <td class="table-actions sticky-search-button">
                            @if (!$group_company_id)
                                @if (!$training->company->is_admin_paid_training || ($training->company->is_admin_paid_training && $training->company->id == $company->id))
                                    @if (!$training->is_archived)
                                        @if (count($training->training_logs))
                                            @if (!$training->is_immutable || $user->username == 'strainer1')
                                            <a href="javascript:void(0)" class="text-info edit training-log" data-id="{{ $training->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-training-log">
                                                <i class="ti ti-info-circle fs-5"></i>
                                            </a>
                                            @endif
                                        @endif
                                        @if ($count_task)
                                        <a href="{{ route('training.preview', [$locale, $training->id]) }}" class="text-success edit">
                                            <i class="ti ti-player-track-next fs-5"></i>
                                        </a>
                                        @endif
                                        @if ($training->active == 0)
                                            @if (!$training->is_immutable || $user->username == 'strainer1')
                                            <a href="{{ route('training.enable.get', ['locale' => $locale, 'training_id' => $training->id]) }}" class="text-warning edit">
                                                <i class="ti ti-player-play fs-5"></i>
                                            </a>
                                            @endif
                                        @endif
                                        @if (!$training->is_immutable || $user->username == 'strainer1')
                                        <a href="#" class="text-primary view" data-id="{{ $training->id }}" data-name="{{ $training->name }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-training-confirmation-disable" onclick="open_dialig_disable(this)">
                                            <i class="ti ti-eye fs-5"></i>
                                        </a>
                                        <a href="{{ route('training.edit', [$locale, $training->id]) }}" class="text-primary edit">
                                            <i class="ti ti-edit fs-5"></i>
                                        </a>
                                        @if(Auth::user()->role_user->role_id != 5)                                 
                                            <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ $name }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete">
                                                <i class="ti ti-trash fs-5"></i>
                                            </a>
                                        @endif
                                        <a href="#" class="text-dark view" data-id="{{ $training->id }}" data-name="{{ $training->name }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-training-confirmation-archive" onclick="open_dialig_archive(this)">
                                            <i class="ti ti-file-zip fs-5"></i>
                                        </a>
                                        @endif
                                    @else
                                        @if (!$training->is_immutable || $user->username == 'strainer1')
                                        <a href="#" class="text-primary view" data-id="{{ $training->id }}" data-name="{{ $training->name }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-training-confirmation-unarchive" onclick="open_dialig_unarchive(this)">
                                            <i class="ti ti-file-zip fs-5"></i>
                                        </a>
                                        @endif
                                    @endif
                                @else
                                
                                @endif
                            @else
                                <a href="#" class="text-warning view" title="{{ __('app.duplicate') }}" data-source-company="{{ $training->company->name }}" data-id="{{ $training->id }}" data-name="{{ $training->name }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-training-duplicate" onclick="open_dialig_duplicate(this)">
                                    <i class="ti ti-copy fs-5"></i>
                                </a>
                            @endif
                        </td>
                        <td class="table-reference" style="display: none;">{{ $training->id }}</td>
                        <td>{{ $training->platform->type }}</td>
                        <td>{{ $training->department->name }}</td>
                        <td>{{ $training->subdepartment->name }}</td>
                        <td>{{ $training->prefix }}</td>
                        <td>{{ $training->rev }}</td>
                        <td>{{ $training->name }}</td>
                        <td>{{ $training->equipement->name }}</td>
                        <td>{{ $training->duration_th }} / {{ $training->duration_pr }}</td>
                        <td class="text-center">{{ $training->cost }}</td>
                        <td class="text-center">
                            @if ($training->paid)
                            <i class="ti ti-square-check fs-5 text-success"></i>
                            @else
                            <i class="ti ti-square-x fs-5 text-danger"></i>
                            @endif
                        </td>
                        <td class="text-center">{{ $training->refresh }}</td>
                        <td class="table-reference" style="display: none;">{{ $training->id }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal dialog training log  -->
<div id="modal-dialog-training-log" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-training-log-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary text-white">
                <h4 class="modal-title text-white">
                    {{ __('message.update_history') }} : <span id="training-log-name"></span>
                </h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-body-content-training-log">
                {{ __('message.loading_please_wait') }}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="ti ti-circle-x fs-4"></i>
                    {{ __('app.close') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        $("a.training-log").click(function() {
            var id = $(this).data("id");
            $.ajax({
                url: '{{ route("training.log-list", [$locale]) }}',
                type: 'GET',
                data: {
                    training_id: id
                },
                dataType: 'html',
                success: function(response) {
                    $("#modal-body-content-training-log").html(response);
                }
            });
        });
    });
</script>