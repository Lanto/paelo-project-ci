<div class="card" id="{{ $training_name }}">
    <div class="card-body">
        <div class="d-md-flex align-items-center justify-content-between">
            <div class="mb-4 mb-md-0">
                <h4 class="card-title">
                    <iconify-icon icon="{{ $training_iconify_icon }}"></iconify-icon>
                    {{ __("menus.$training_name") }}
                </h4>
                <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($user_trainings) }}</b> {{ __('app.items') }}</div>
            </div>
            <div class="d-flex align-items-center justify-content-between gap-6">
                @if ($is_assign)
                <a href="{{ route('user-training.create', [$locale, $user->id, $category_id]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                    <i class="ti ti-plus fs-4"></i>
                    {{ __("app.add_new") }}
                </a>
                @endif
            </div>
        </div>
        <div class="{{ $setting->table_div_class }}">
            <table class="{{ $setting->table_class }}">
                <thead class="{{ $setting->table_thead_class }}">
                    <tr>
                        <th class="table-actions">{{ __("app.actions") }}</th>
                        <th>{{ __("app.attestation") }}</th>
                        <th>{{ __("app.certification") }}</th>
                        <th class="text-center">{{ __("app.score") }}</th>
                        <th>{{ __("app.department") }}</th>
                        <th>{{ __("app.sub_department") }}</th>
                        <th>{{ __("app.prefix") }}</th>
                        <th>{{ __("app.revision") }}</th>
                        <th>{{ __("app.name") }}</th>
                        @if (!$is_assign)
                        <th>{{ __("app.equipement") }}</th>
                        @endif
                        <th>{{ __("app.time_taken") }}</th>
                        <!-- <th>{{ __("app.refresh_date") }}</th> -->
                        @if ($category_id == 1)
                        <th>{{ __("app.completed") }}</th>
                        <th>{{ __("app.modules") }}</th>
                        @endif
                        @if ($category_id == 2)
                        <th>{{ __("app.checked") }}</th>
                        <th>{{ __("app.tasks") }}</th>
                        @endif
                        @if (in_array($category_id, array(3, 4)))
                        <th>{{ __("app.a") }}</th>
                        <th>{{ __("app.i") }}</th>
                        <th>{{ __("app.s") }}</th>
                        <th>{{ __("app.tasks") }}</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="{{ $setting->table_tbody_class }}">
                    @foreach ($user_trainings as $user_training)
                    @php
                    $action = route('user-training.destroy', [$locale]);
                    $id = $user_training->id;
                    $name = $user_training->training->name;
                    $message_question = __('message.confirmation_delete_item');
                    $message_warning = '';
                    
                    // Définir la couleur de fond en fonction du statut
                    $tr_color = '';
                    if ($user_training->attestation == 1 || $user_training->certification == 1) {
                        $tr_color = '--bs-table-bg:rgb(14, 199, 29);  color: var(--bs-table-color, #f8f9fa); '; // Vert très doux pour complété
                    } elseif ($user_training->refresh_date && strtotime($user_training->refresh_date) < strtotime('today')) {
                        $tr_color = '--bs-table-bg:rgb(255, 198, 12);  color: var(--bs-table-color, #f8f9fa); '; // Jaune très doux pour expiré
                    } else {
                        $tr_color = '--bs-table-bg:rgb(241, 70, 96);  color: var(--bs-table-color, #f8f9fa); '; // Rouge très doux pour non complété
                    }
                    $style_color = 'style="'.$tr_color.'"';
                    
                    $count_modules = count($user_training->training->modules);
                    $count_tasks = 0;
                    foreach ($user_training->training->modules as $module) $count_tasks += count($module->tasks);
                    $count_completed_module = 0;
                    foreach ($user_training->user_training_modules as $user_training_module) if ($user_training_module->score) $count_completed_module += 1;
                    $count_completed_task = 0;
                    foreach ($user_training->track_records as $track_record) 
                    {
                        if ($user_training->training->category_id == 2)
                        {
                            if ($track_record->trainee)
                            {
                                $count_completed_task++;
                            }
                        }
                        else 
                        {
                            if ($track_record->answer_points != -1) 
                            {
                                $count_completed_task++;
                            }
                        }
                    }
                    @endphp
                    <tr {!! $style_color !!}>
                        <td class="table-actions">
                            <a href="{{ route('user-training.view', [$locale, $user_training->id]) }}" class="text-primary view" data-bs-toggle="tooltip" title="{{ __('app.view') }}">
                                <i class="ti ti-eye fs-5"></i>
                            </a>
                            @if (isset($platform_id) && $platform_id == 2 && $user_training->category_id == 1)
                                <a href="{{ route('presentiel.view', [$locale, $user_training->training_id]) }}" class="text-success presentiel-view" data-bs-toggle="tooltip" title="{{ __('app.presentiel_view') }}">
                                    <i class="ti ti-device-desktop fs-5"></i>
                                </a>
                            @endif
                            @if ($is_assign)
                                @if(auth()->user()->role_user->role_id != 5)
                                    <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ $name }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" title="{{ __('app.delete') }}">
                                        <i class="ti ti-trash fs-5"></i>
                                    </a>
                                @endif
                                @if ($user_training->active)
                                <a href="{{ route('user-training.disable', [$locale, $user_training->id]) }}" class="text-warning edit" title="{{ __('app.disable') }}">
                                    <i class="ti ti-player-pause fs-5"></i>
                                </a>
                                @else
                                <a href="{{ route('user-training.enable', [$locale, $user_training->id]) }}" class="text-warning edit" title="{{ __('app.enable') }}">
                                    <i class="ti ti-player-play fs-5"></i>
                                </a>
                                @endif
                                @if ($user_training->training->result == 1)
                                    @if ($user_training->attestation)
                                    <a href="javascript:void(0)" class="text-success remove-result" data-id="{{ $user_training->id }}" data-type="attestation" data-bs-toggle="modal" data-bs-target="#modal-dialog-remove-result" title="{{ __('app.attestation') }}">
                                        <i class="ti ti-star fs-5"></i>
                                    </a>
                                    @else 
                                    <a href="javascript:void(0)" class="text-success add-result" data-id="{{ $user_training->id }}" data-type="attestation" data-bs-toggle="modal" data-bs-target="#modal-dialog-add-result" title="{{ __('app.attestation') }}">
                                        <i class="ti ti-star fs-5"></i>
                                    </a>
                                    @endif
                                @endif
                                @if ($user_training->training->result == 2)
                                    @if ($user_training->certification)
                                    <a href="javascript:void(0)" class="text-success remove-result" data-id="{{ $user_training->id }}" data-type="certification" data-bs-toggle="modal" data-bs-target="#modal-dialog-remove-result" title="{{ __('app.certification') }}">
                                        <i class="ti ti-circle-check fs-5"></i>
                                    </a>
                                    @else 
                                    <a href="javascript:void(0)" class="text-success add-result" data-id="{{ $user_training->id }}" data-type="certification" data-bs-toggle="modal" data-bs-target="#modal-dialog-add-result" title="{{ __('app.certification') }}">
                                        <i class="ti ti-circle-check fs-5"></i>
                                    </a>
                                    @endif
                                @endif
                                <a href="javascript:void(0)" class="text-primary assign-training" data-id="{{ $user_training->id }}" data-type="assign" data-bs-toggle="modal" data-bs-target="#modal-dialog-assignenment-date" title="{{ __('app.assigned_date') }}">
                                    <i class="ti ti-calendar fs-5"></i>
                                </a>
                                @if ($user_training->training->result == 1 && $user_training->attestation)
                                <a href="javascript:void(0)" class="text-primary reassign-training" data-id="{{ $user_training->id }}" data-type="reassign" data-bs-toggle="modal" data-bs-target="#modal-dialog-assignenment-date" title="{{ __('app.reassign') }}">
                                    <i class="ti ti-reload fs-5"></i>
                                </a>
                                @endif
                                @if(in_array(Auth::user()->role_user->role_id, [1, 2, 3, 5]))
                                    @if ($user_training->score() < 100/* && $user_training->progress == 100*/ && $user_training->attestation == 0 && $user_training->certification == 0)
                                    <a href="{{ route('user-training.retake-exam', [$locale, $user_training->id]) }}" class="text-primary retake-exam" title="{{ __('app.retake_exam') }}">
                                        <i class="ti ti-refresh-alert fs-5"></i>
                                    </a>
                                    @endif
                                @endif
                            @endif
                        </td>
                        <td>
                            <div class="text-center">
                            @for ($i = 0; $i < $user_training->attestation; $i++)
                                <i class="ti ti-star fs-5"></i>
                            @endfor
                            </div>
                            {{ $user_training->attestation ? $user_training->attest_date : '' }}
                        </td>
                        <td>
                            <div class="text-center">
                            @for ($i = 0; $i < $user_training->certification; $i++)
                                <i class="ti ti-circle-check fs-5"></i>
                            @endfor
                            </div>
                            {{ $user_training->certification ? $user_training->cert_date : '' }}
                        </td>
                        <td class="text-center">{{ $user_training->score() }}</td>
                        <td>{{ $user_training->training->department->name }}</td>
                        <td>{{ $user_training->training->subdepartment->name }}</td>
                        <td>{{ $user_training->training->prefix }}</td>
                        <td>{{ $user_training->training->rev }}</td>
                        <td>{{ $user_training->training->name }}</td>
                        @if (!$is_assign)
                        <td>{{ $user_training->training->equipement->name }}</td>
                        @endif
                        <td>{{ App\Helper\Times::sec_to_time_full($user_training->duration()) }}</td>
                        <!-- <td>{{ $user_training->refresh_date ? $user_training->refresh_date : '-' }}</td> -->
                        @if ($category_id == 1)
                        <td>{{ $count_completed_module }}</td>
                        <td>{{ $count_modules }}</td>
                        @endif
                        @if ($category_id == 2)
                        <td>{{ $count_completed_task }}</td>
                        <td>{{ $count_tasks }}</td>
                        @endif
                        @if (in_array($category_id, array(3, 4)))
                        <td>{{ $count_completed_task }}</td>
                        <td>{{ Auth()->user()->role_user->role_id == 3 ? $count_completed_task : 0 }}</td>
                        <td>{{ Auth()->user()->role_user->role_id == 2 ? $count_completed_task : 0 }}</td>
                        <td>{{ $count_tasks }}</td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal dialog assign/reassign -->
<form action="" method="POST" id="modal-dialog-assignenment-date-form">
    @csrf
    <input type="hidden" name="id" id="user_training_id" value="" />
    <div id="modal-dialog-assignenment-date" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-assignenment-date-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-module-label">
                        {{ __('message.assignenment_date') }} : <span id="training-name"></span> <span id="training-result"></span>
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

<!-- Modal add result -->
<form action="{{ route('user-training.add-result', [$locale]) }}" method="POST" id="modal-dialog-add-result-form">
    @csrf
    <input type="hidden" name="id" id="add_result_user_training_id" value="" />
    <div id="modal-dialog-add-result" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-add-result-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-module-label">
                        <span id="add-result"></span> : <span id="add-result-training-name"></span>
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="user_training_date" name="date" value="{{ date('Y-m-d') }}" placeholder="{{ __('app.date') }}" />
                                <label for="user_training_date">{{ __('app.date') }}</label>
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

<!-- Modal remove result -->
<form action="{{ route('user-training.remove-result', [$locale]) }}" method="POST" id="modal-dialog-remove-result-form">
    @csrf
    <input type="hidden" name="id" id="remove_result_user_training_id" value="" />
    <div id="modal-dialog-remove-result" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-remove-result-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-warning text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-module-label">
                        {{ __('message.confirmation') }} <span id="remove-result"></span> : <span id="remove-result-training-name"></span>
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 id="remove-result-message"></h5>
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

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        $("a.assign-training, a.reassign-training").click(function() {
            $("#training-name").html("");
            $("#training-result").html("");
            $("#user_training_id").val("");
            $("#user_training_assigned_date").val("");
            $("#user_training_due_date").val("");
            var id = $(this).data("id");
            var type = $(this).data("type");
            if (type == "assign") {
                $("#modal-dialog-assignenment-date-form").attr("action", '{{ route("user-training.assign", [$locale]) }}');
            } else {
                $("#modal-dialog-assignenment-date-form").attr("action", '{{ route("user-training.reassign", [$locale]) }}');
            }
            $.ajax({
                url: '{{ route("user-training.get-full", [$locale]) }}',
                type: 'GET',
                data: {
                    id: id,
                    model: 'UserTraining'
                },
                dataType: 'json',
                success: function(user_training) {
                    if (user_training) {
                        $("#user_training_id").val(user_training.id);
                        $("#user_training_assigned_date").val("{{ date('Y-m-d') }}");
                        if (user_training.due_date) {
                            $("#user_training_due_date").val(user_training.due_date);
                        }
                        $("#training-name").html(user_training.training.name);
                        if (user_training.training.result == "1") {
                            $("#training-result").html("({{ __('app.attestation') }})");
                        } else if (user_training.training.result == "2") {
                            $("#training-result").html("({{ __('app.certification') }})");
                        }
                    }
                }
            });
        });

        $("a.add-result").click(function() {
            $("#add-result-training-name").html("");
            $("#add-result").html("");
            $("#add_result_user_training_id").val("");
            var id = $(this).data("id");
            var type = $(this).data("type");
            if (type == "attestation") {
                $("#add-result").html("{{ __('message.attestation_date') }}");
            } else if (type == "certification") {
                $("#add-result").html("{{ __('message.certification_date') }}");
            }
            $.ajax({
                url: '{{ route("user-training.get-full", [$locale]) }}',
                type: 'GET',
                data: {
                    id: id,
                    model: 'UserTraining'
                },
                dataType: 'json',
                success: function(user_training) {
                    if (user_training) {
                        $("#add_result_user_training_id").val(user_training.id);
                        $("#add-result-training-name").html(user_training.training.name);
                    }
                }
            });
        });

        $("a.remove-result").click(function() {
            $("#remove-result-training-name").html("");
            $("#remove-result").html("");
            $("#remove_result_user_training_id").val("");
            var id = $(this).data("id");
            var type = $(this).data("type");
            if (type == "attestation") {
                $("#remove-result").html("{{ __('app.attestation') }}");
                $("#remove-result-message").html("{{ __('message.confirmation_remove_attestation') }}");
            } else if (type == "certification") {
                $("#remove-result").html("{{ __('app.certification') }}");
                $("#remove-result-message").html("{{ __('message.confirmation_remove_certification') }}");
            }
            $.ajax({
                url: '{{ route("user-training.get-full", [$locale]) }}',
                type: 'GET',
                data: {
                    id: id,
                    model: 'UserTraining'
                },
                dataType: 'json',
                success: function(user_training) {
                    if (user_training) {
                        $("#remove_result_user_training_id").val(user_training.id);
                        $("#remove-result-training-name").html(user_training.training.name);
                    }
                }
            });
        });
    });
</script>