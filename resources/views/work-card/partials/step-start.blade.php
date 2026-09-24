<link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<style>
    /*
     * Le thème force `body .select2-container { display: inline }`,
     * ce qui fausse outerHeight() et décale le dropdown (~25px).
     */
    .select2-container.select2-container--bootstrap-5 {
        display: block !important;
    }

    /* Aligner Select2 sur les form-control / form-select du thème */
    .select2-container--bootstrap-5 .select2-selection {
        background-color: transparent !important;
        border: var(--bs-border-width) solid #e0e6eb !important;
        border-radius: 8px;
        color: var(--bs-heading-color);
        font-size: .875rem;
        min-height: calc(1.5em + 16px + 2px);
        padding: 4px 12px;
    }

    .select2-container--bootstrap-5.select2-container--focus .select2-selection {
        border-color: #80cffd !important;
        box-shadow: var(--bs-box-shadow-inset), 0 0 0 .25rem rgba(0, 158, 251, .25);
    }

    /* Coller la liste à l'input (dessus ou dessous) */
    .select2-container--bootstrap-5.select2-container--open .select2-selection {
        border-color: #80cffd !important;
        box-shadow: none;
    }

    .select2-container--bootstrap-5:has(.select2-dropdown--below) .select2-selection {
        border-bottom-left-radius: 0;
        border-bottom-right-radius: 0;
        border-bottom-color: transparent !important;
    }

    .select2-container--bootstrap-5:has(.select2-dropdown--above) .select2-selection {
        border-top-left-radius: 0;
        border-top-right-radius: 0;
        border-top-color: transparent !important;
    }

    .select2-container--bootstrap-5 .select2-dropdown {
        background-color: var(--bs-body-bg);
        border-color: #80cffd !important;
        border-radius: 8px;
        box-shadow: none;
    }

    .select2-container--bootstrap-5 .select2-dropdown.select2-dropdown--below {
        border-top: 0 !important;
        border-top-left-radius: 0 !important;
        border-top-right-radius: 0 !important;
    }

    .select2-container--bootstrap-5 .select2-dropdown.select2-dropdown--above {
        border-bottom: 0 !important;
        border-bottom-left-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
    }

    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice {
        background-color: var(--bs-tertiary-bg);
        border-color: #e0e6eb;
        color: var(--bs-heading-color);
        font-size: .875rem;
    }
</style>

@php
    $isEditing = $workCard !== null;
    $defaultDate = $workCard?->date?->format('Y-m-d') ?? now()->format('Y-m-d');
    $defaultShift = $workCard?->quart;
    $defaultDepartment = $workCard?->department_id;
    $defaultSubdepartment = $workCard?->subdepartment_id;
    $defaultWorker = $workCard?->affected_to;
    $defaultSituation = $workCard?->current_situation;
    $defaultConditions = $workCard?->special_conditions;
    $defaultTools = $workCard?->tools?->pluck('id')->all() ?? [];
    $defaultTasks = $workCard?->tasks?->pluck('description')->values()->all() ?? [];
    $defaultPermit = $workCard?->permit_id;
    $defaultVehicle = $workCard?->vehicle_id;
    $defaultParking = $workCard?->parking_id;
    $defaultUsageState = $workCard?->usage_state;
    $defaultFitnessWorker = $workCard?->fitness_worker;
    $defaultFitnessSupervisor = $workCard?->fitness_supervisor;
@endphp

<h2 class="h5 my-3 pb-2 border-bottom border-3 border-secondary">{{ __('work_card.form.identification') }}</h2>

@if ($canEditSupervisorFields)
@if ($isEditing)
    <form action="{{ route('work-card.update', ['locale' => app()->getLocale(), 'workCard' => $workCard]) }}" method="POST">
        @csrf
        @method('PUT')
@else
        <form action="{{ route('work-card.store', ['locale' => app()->getLocale()]) }}" method="POST">
            @csrf
    @endif
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <div class="mb-3">
                    <label for="input-date" class="form-label">{{ __('work_card.date') }}</label>
                    <input type="date" class="form-control @error('date') is-invalid @enderror" id="input-date"
                        name="date" value="{{ old('date', $defaultDate) }}" required>
                    @error('date')
                    <div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="mb-3">
                    <label class="form-label d-block">{{ __('work_card.shift_label') }}</label>
                    <div class="btn-group flex-wrap" role="group" aria-label="{{ __('work_card.shift_label') }}">
                        <input type="radio" class="btn-check" name="shift" id="shift-day" value="jour"
                            autocomplete="off" required @checked(old('shift', $defaultShift) === 'jour')>
                        <label class="btn btn-outline-secondary" for="shift-day">{{ __('work_card.shift.1') }}</label>
                        <input type="radio" class="btn-check" name="shift" id="shift-night" value="nuit"
                            autocomplete="off" @checked(old('shift', $defaultShift) === 'nuit')>
                        <label class="btn btn-outline-secondary" for="shift-night">{{ __('work_card.shift.2') }}</label>
                    </div>
                    @error('shift')
                    <div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="mb-3">
                    <label for="input-department" class="form-label">{{ __('work_card.department') }}</label>
                    <select class="form-select" id="input-department" name="department" required>
                        <option value="" disabled @selected(!old('department', $defaultDepartment))>
                            {{ __('work_card.form.choose_department') }}
                        </option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" @selected((string) old('department', $defaultDepartment) === (string) $department->id)>{{ $department->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="mb-3">
                    <label for="input-subdepartment" class="form-label">{{ __('work_card.subdepartment') }}</label>
                    <select class="form-select" id="input-subdepartment" name="subdepartment" required>
                        <option value="" disabled @selected(!old('subdepartment', $defaultSubdepartment))>
                            {{ __('work_card.form.choose_subdepartment') }}
                        </option>
                        @foreach ($subdepartments as $subdepartment)
                            <option value="{{ $subdepartment->id }}" @selected((string) old('subdepartment', $defaultSubdepartment) === (string) $subdepartment->id)>{{ $subdepartment->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="mb-3 position-relative">
                    <label for="input-worker-name" class="form-label">{{ __('work_card.worker_name') }}</label>
                    <select class="form-select" id="input-worker-name" name="worker_name"
                        data-placeholder="{{ __('work_card.form.choose_worker') }}" required>
                        <option value=""></option>
                        @foreach ($workers as $worker)
                            <option value="{{ $worker->id }}" @selected((string) old('worker_name', $defaultWorker) === (string) $worker->id)>{{ $worker->fullname }} [{{ $worker->uid }}]
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="mb-3">
                    <label for="input-current-user" class="form-label">{{ __('work_card.supervisor_name') }}</label>
                    <input type="text" class="form-control" id="input-current-user" name="current_user"
                        value="{{ Auth::user()->name }}" disabled>
                </div>
            </div>
        </div>

        <h2 class="h5 my-3 pb-2 border-bottom border-3 border-secondary">{{ __('work_card.form.tasks') }}</h2>

        <div class="mb-4" id="work-card-tasks">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md">
                    <label for="input-task-draft" class="form-label">{{ __('work_card.form.tasks') }}</label>
                    <input type="text" id="input-task-draft" class="form-control"
                        placeholder="{{ __('work_card.form.task_placeholder') }}" autocomplete="off">
                </div>
                <div class="col-12 col-md-auto">
                    <button type="button" class="btn btn-outline-primary w-100" id="btn-add-task">
                        <iconify-icon icon="tabler:plus"></iconify-icon>
                        <span class="d-none d-md-inline ms-2">{{ __('work_card.form.task_add') }}</span>
                    </button>
                </div>
            </div>

            <ul class="list-group mt-3 d-none" id="work-card-tasks-list"></ul>
            <p class="text-muted small mt-2 mb-0" id="work-card-tasks-empty">{{ __('work_card.form.tasks_empty') }}</p>
            @error('tasks')
            <div class="text-danger small mt-1">{{ $message }}</div>@enderror
            @error('tasks.*')
            <div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="row g-3">
            <div class="col-12">
                <div class="mb-3">
                    <label for="input-situation-actuelle"
                        class="form-label">{{ __('work_card.form.current_situation') }}</label>
                    <textarea class="form-control @error('situation_actuelle') is-invalid @enderror"
                        id="input-situation-actuelle" name="situation_actuelle" rows="2"
                        placeholder="{{ __('work_card.form.current_situation_placeholder') }}"
                        required>{{ old('situation_actuelle', $defaultSituation) }}</textarea>
                    @error('situation_actuelle')
                    <div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-12">
                <div class="mb-3">
                    <label for="input-conditions-speciales"
                        class="form-label">{{ __('work_card.form.special_conditions') }}</label>
                    <textarea class="form-control @error('conditions_speciales') is-invalid @enderror"
                        id="input-conditions-speciales" name="conditions_speciales" rows="2"
                        placeholder="{{ __('work_card.form.special_conditions_placeholder') }}"
                        required>{{ old('conditions_speciales', $defaultConditions) }}</textarea>
                    @error('conditions_speciales')
                    <div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-12">
                <div class="mb-3 position-relative">
                    <label for="multiple-select-field"
                        class="form-label">{{ __('work_card.form.required_tools') }}</label>
                    <select class="form-select" id="multiple-select-field" name="tools[]"
                        data-placeholder="{{ __('work_card.form.choose_tools') }}" multiple>
                        @foreach ($tools as $tool)
                            <option value="{{ $tool->id }}" @selected(collect(old('tools', $defaultTools))->contains($tool->id))>{{ $tool->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-12">
                <div class="mb-3">
                    <label for="input-permis-particulier"
                        class="form-label">{{ __('work_card.form.required_permit') }}</label>
                    <select class="form-select" id="input-permis-particulier" name="permis_particulier">
                        <option value="">{{ __('work_card.form.choose_permit') }}</option>
                        @foreach ($permits as $permit)
                            <option value="{{ $permit->id }}" @selected((string) old('permis_particulier', $defaultPermit) === (string) $permit->id)>{{ $permit->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="input-equipement-mobile"
                            class="form-label">{{ __('work_card.form.mobile_equipment') }}</label>
                        <select class="form-select" id="input-equipement-mobile" name="equipement_mobile">
                            <option value="">{{ __('work_card.form.choose_equipment') }}</option>
                            @foreach ($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}" @selected((string) old('equipement_mobile', $defaultVehicle) === (string) $vehicle->id)>{{ $vehicle->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="input-stationnement" class="form-label">{{ __('work_card.form.parking') }}</label>
                        <select class="form-select" id="input-stationnement" name="stationnement">
                            <option value="">{{ __('work_card.form.choose_option') }}</option>
                            @foreach ($parkings as $parking)
                                <option value="{{ $parking->id }}" @selected((string) old('stationnement', $defaultParking) === (string) $parking->id)>{{ $parking->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 d-none" id="usage-state-wrap">
                        <div
                            class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 pt-3 border-top">
                            <label class="form-label mb-0">{{ __('work_card.form.usage_state') }}</label>
                            <div class="btn-group flex-wrap" role="group"
                                aria-label="{{ __('work_card.form.usage_state') }}">
                                <input type="radio" class="btn-check" name="usage_state" id="usage-state-yes"
                                    value="conforme" autocomplete="off" disabled @checked(old('usage_state', $defaultUsageState) === 'conforme')>
                                <label class="btn btn-outline-success"
                                    for="usage-state-yes">{{ __('work_card.form.compliant_c') }}</label>
                                <input type="radio" class="btn-check" name="usage_state" id="usage-state-no"
                                    value="non_conforme" autocomplete="off" disabled @checked(old('usage_state', $defaultUsageState) === 'non_conforme')>
                                <label class="btn btn-outline-danger"
                                    for="usage-state-no">{{ __('work_card.form.non_compliant_nc') }}</label>
                            </div>
                        </div>
                        @error('usage_state')
                        <div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="border-top mt-3">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 py-3 border-bottom">
                        <div class="flex-grow-1">{{ __('work_card.form.fitness_worker') }}</div>
                        <div>
                            @if ($defaultFitnessWorker === \App\Models\WorkCards::FITNESS_YES)
                                {{ __('app.yes') }}
                            @elseif ($defaultFitnessWorker === \App\Models\WorkCards::FITNESS_NO)
                                {{ __('app.no') }}
                            @else
                                {{ __('work_card.form.pending') }}
                            @endif
                        </div>
                    </div>
                    @include('work-card.partials.yn-row', [
                        'question' => __('work_card.form.fitness_supervisor'),
                        'name' => 'fitness_supervisor',
                        'id' => 'fitness-supervisor',
                        'withDetail' => false,
                        'selected' => $defaultFitnessSupervisor,
                    ])
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>
        </div>
    </form>
    {{-- <div class="row g-3 mt-2">
        <div class="col-12 col-md-6">
            @include('work-card.partials.signature-box', [
            'title' => __('work_card.form.signature_worker'),
            ])
        </div>
        <div class="col-12 col-md-6">
            @include('work-card.partials.signature-box', [
            'title' => __('work_card.form.signature_supervisor'),
            ])
        </div>
    </div> --}}

    <script>
        $(document).ready(function () {
            const $field = $('#multiple-select-field');
            $field.select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: $field.data('placeholder'),
                closeOnSelect: false,
                dropdownParent: $field.parent(),
            });

            const $worker = $('#input-worker-name');
            $worker.select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: $worker.data('placeholder'),
                allowClear: true,
                dropdownParent: $worker.parent(),
            });

            const initialTasks = @json(old('tasks', $defaultTasks));
            const removeLabel = @json(__('work_card.form.task_remove'));
            const $draft = $('#input-task-draft');
            const $list = $('#work-card-tasks-list');
            const $empty = $('#work-card-tasks-empty');
            let tasks = Array.isArray(initialTasks) ? initialTasks.slice() : [];

            function renderTasks() {
                $list.empty();
                if (tasks.length === 0) {
                    $list.addClass('d-none');
                    $empty.removeClass('d-none');
                    return;
                }

                $empty.addClass('d-none');
                $list.removeClass('d-none');
                tasks.forEach(function (task, index) {
                    const $item = $('<li class="list-group-item d-flex align-items-center justify-content-between gap-2"></li>');
                    const $text = $('<span class="flex-grow-1"></span>');
                    $text.append($('<span class="text-muted me-2"></span>').text((index + 1) + '.'));
                    $text.append($('<span></span>').text(task));
                    $item.append($text);
                    $item.append($('<input type="hidden" name="tasks[]">').val(task));
                    const $remove = $('<button type="button" class="btn btn-sm btn-outline-danger"></button>')
                        .attr('aria-label', removeLabel)
                        .attr('data-index', index)
                        .html('<iconify-icon icon="tabler:trash"></iconify-icon>');
                    $item.append($remove);
                    $list.append($item);
                });
            }

            function addTask() {
                const value = ($draft.val() || '').trim();
                if (!value) {
                    return;
                }
                tasks.push(value);
                $draft.val('');
                renderTasks();
                $draft.trigger('focus');
            }

            $('#btn-add-task').on('click', addTask);
            $draft.on('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    addTask();
                }
            });
            $list.on('click', 'button[data-index]', function () {
                const index = Number($(this).attr('data-index'));
                tasks.splice(index, 1);
                renderTasks();
            });
            renderTasks();

            const $vehicle = $('#input-equipement-mobile');
            const $usageWrap = $('#usage-state-wrap');
            const $usageRadios = $usageWrap.find('input[name="usage_state"]');

            function syncUsageState() {
                const hasVehicle = Boolean($vehicle.val());
                $usageWrap.toggleClass('d-none', !hasVehicle);
                $usageRadios.prop('disabled', !hasVehicle);
                if (!hasVehicle) {
                    $usageRadios.prop('checked', false);
                }
            }

            $vehicle.on('change', syncUsageState);
            syncUsageState();
        });
    </script>
@else
    @php
        $pending = __('work_card.form.pending');
        $displayText = function (?string $value) use ($pending): string {
            $trimmed = trim((string) $value);

            return $trimmed === '' ? $pending : $trimmed;
        };
        $fitnessLabel = function (?string $value) use ($pending): string {
            return match ($value) {
                \App\Models\WorkCards::FITNESS_YES => __('app.yes'),
                \App\Models\WorkCards::FITNESS_NO => __('app.no'),
                default => $pending,
            };
        };
        $shiftLabel = match ($workCard?->quart) {
            \App\Models\WorkCards::QUART_DAY => __('work_card.shift.1'),
            \App\Models\WorkCards::QUART_NIGHT => __('work_card.shift.2'),
            default => $pending,
        };
        $usageLabel = match ($workCard?->usage_state) {
            \App\Models\WorkCards::USAGE_COMPLIANT => __('work_card.form.compliant'),
            \App\Models\WorkCards::USAGE_NON_COMPLIANT => __('work_card.form.non_compliant_nc'),
            default => $pending,
        };
    @endphp

    <div class="row g-3">
        <div class="col-12 col-md-6">
            <div class="mb-3">
                <div class="form-label">{{ __('work_card.date') }}</div>
                <p class="mb-0">{{ $workCard?->date?->format('Y-m-d') ? $workCard->date->format('Y-m-d') : $pending }}</p>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="mb-3">
                <div class="form-label">{{ __('work_card.shift_label') }}</div>
                <p class="mb-0">{{ $shiftLabel }}</p>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="mb-3">
                <div class="form-label">{{ __('work_card.department') }}</div>
                <p class="mb-0">{{ $displayText($workCard?->department?->name) }}</p>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="mb-3">
                <div class="form-label">{{ __('work_card.subdepartment') }}</div>
                <p class="mb-0">{{ $displayText($workCard?->subdepartment?->name) }}</p>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="mb-3">
                <div class="form-label">{{ __('work_card.worker_name') }}</div>
                <p class="mb-0">{{ $displayText($workCard?->affectedTo?->full_name) }}</p>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="mb-3">
                <div class="form-label">{{ __('work_card.supervisor_name') }}</div>
                <p class="mb-0">{{ $displayText($workCard?->createdBy?->full_name) }}</p>
            </div>
        </div>
    </div>

    <h2 class="h5 my-3 pb-2 border-bottom border-3 border-secondary">{{ __('work_card.form.tasks') }}</h2>

    @if ($workCard?->tasks?->isNotEmpty())
        <ol class="mb-4">
            @foreach ($workCard->tasks as $task)
                <li>{{ $task->description }}</li>
            @endforeach
        </ol>
    @else
        <p class="text-muted small mb-4">{{ __('work_card.form.tasks_empty') }}</p>
    @endif

    <div class="row g-3">
        <div class="col-12">
            <div class="mb-3">
                <div class="form-label">{{ __('work_card.form.current_situation') }}</div>
                <p class="mb-0">{!! nl2br(e($displayText($workCard?->current_situation))) !!}</p>
            </div>
        </div>
        <div class="col-12">
            <div class="mb-3">
                <div class="form-label">{{ __('work_card.form.special_conditions') }}</div>
                <p class="mb-0">{!! nl2br(e($displayText($workCard?->special_conditions))) !!}</p>
            </div>
        </div>
        <div class="col-12">
            <div class="mb-3">
                <div class="form-label">{{ __('work_card.form.required_tools') }}</div>
                @if ($workCard?->tools?->isNotEmpty())
                    <ul class="mb-0">
                        @foreach ($workCard->tools as $tool)
                            <li>{{ $tool->name }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="mb-0">{{ $pending }}</p>
                @endif
            </div>
        </div>
        <div class="col-12">
            <div class="mb-3">
                <div class="form-label">{{ __('work_card.form.required_permit') }}</div>
                <p class="mb-0">{{ $displayText($workCard?->permit?->name) }}</p>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <div class="form-label">{{ __('work_card.form.mobile_equipment') }}</div>
                    <p class="mb-0">{{ $displayText($workCard?->vehicle?->name) }}</p>
                </div>
                <div class="col-12 col-md-6">
                    <div class="form-label">{{ __('work_card.form.parking') }}</div>
                    <p class="mb-0">{{ $displayText($workCard?->parking?->name) }}</p>
                </div>
                @if ($workCard?->vehicle_id)
                    <div class="col-12">
                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 pt-3 border-top">
                            <div class="form-label mb-0">{{ __('work_card.form.usage_state') }}</div>
                            <div>{{ $usageLabel }}</div>
                        </div>
                    </div>
                @endif
            </div>
            <div class="border-top mt-3">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 py-3 border-bottom">
                    <div class="flex-grow-1">{{ __('work_card.form.fitness_supervisor') }}</div>
                    <div>{{ $fitnessLabel($workCard?->fitness_supervisor) }}</div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <form action="{{ route('work-card.update-worker', ['locale' => app()->getLocale(), 'workCard' => $workCard]) }}" method="POST">
                @csrf
                @method('PUT')
                @include('work-card.partials.yn-row', [
                    'question' => __('work_card.form.fitness_worker'),
                    'name' => 'fitness_worker',
                    'id' => 'fitness-worker',
                    'withDetail' => false,
                    'selected' => $defaultFitnessWorker,
                ])
                @error('fitness_worker')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
                <button type="submit" class="btn btn-primary mt-3">{{ __('app.save') }}</button>
            </form>
        </div>
    </div>
@endif