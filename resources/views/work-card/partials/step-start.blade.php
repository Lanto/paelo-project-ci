<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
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

<h2 class="h5 my-3 pb-2 border-bottom border-3 border-secondary">{{ __('work_card.form.identification') }}</h2>

<div class="row g-3">
    <div class="col-12 col-md-6">
        <div class="mb-3">
            <label for="input-date" class="form-label">{{ __('work_card.date') }}</label>
            <input type="date" class="form-control" id="input-date" name="date" required>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="mb-3">
            <label class="form-label d-block">{{ __('work_card.shift_label') }}</label>
            <div class="btn-group flex-wrap" role="group" aria-label="{{ __('work_card.shift_label') }}">
                <input type="radio" class="btn-check" name="shift" id="shift-day" value="jour" autocomplete="off">
                <label class="btn btn-outline-secondary" for="shift-day">{{ __('work_card.shift.1') }}</label>
                <input type="radio" class="btn-check" name="shift" id="shift-night" value="nuit" autocomplete="off">
                <label class="btn btn-outline-secondary" for="shift-night">{{ __('work_card.shift.2') }}</label>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="mb-3">
            <label for="input-department" class="form-label">{{ __('work_card.department') }}</label>
            <select class="form-select" id="input-department" name="department" required>
                <option value="" selected disabled>{{ __('work_card.form.choose_department') }}</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="mb-3">
            <label for="input-subdepartment" class="form-label">{{ __('work_card.subdepartment') }}</label>
            <select class="form-select" id="input-subdepartment" name="subdepartment" required>
                <option value="" selected disabled>{{ __('work_card.form.choose_subdepartment') }}</option>
                @foreach ($subdepartments as $subdepartment)
                    <option value="{{ $subdepartment->id }}">{{ $subdepartment->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="mb-3">
            <label for="input-worker-name" class="form-label">{{ __('work_card.worker_name') }}</label>
            <select class="form-select" id="input-worker-name" name="worker_name" required>
                <option value="" selected disabled>{{ __('work_card.form.choose_worker') }}</option>
                @foreach ($workers as $worker)
                    <option value="{{ $worker->id }}">{{ $worker->fullname }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="mb-3">
            <label for="input-current-user" class="form-label">{{ __('work_card.supervisor_name') }}</label>
            <input type="text" class="form-control" id="input-current-user" name="current_user" value="{{ Auth::user()->name }}" disabled>
        </div>
    </div>
</div>

<h2 class="h5 my-3 pb-2 border-bottom border-3 border-secondary">{{ __('work_card.form.tasks') }}</h2>

<div class="row g-3">
    <div class="col-12">
        <div class="mb-3">
            <label for="input-situation-actuelle" class="form-label">{{ __('work_card.form.current_situation') }}</label>
            <textarea class="form-control" id="input-situation-actuelle" name="situation_actuelle" rows="2" placeholder="{{ __('work_card.form.current_situation_placeholder') }}"></textarea>
        </div>
    </div>
    <div class="col-12">
        <div class="mb-3">
            <label for="input-conditions-speciales" class="form-label">{{ __('work_card.form.special_conditions') }}</label>
            <textarea class="form-control" id="input-conditions-speciales" name="conditions_speciales" rows="2" placeholder="{{ __('work_card.form.special_conditions_placeholder') }}"></textarea>
        </div>
    </div>
    <div class="col-12">
        <div class="mb-3 position-relative">
            <label for="multiple-select-field" class="form-label">{{ __('work_card.form.required_tools') }}</label>
            <select class="form-select" id="multiple-select-field" data-placeholder="{{ __('work_card.form.choose_tools') }}" multiple>
                @foreach ($tools as $tool)
                    <option value="{{ $tool->id }}">{{ $tool->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-12">
        <div class="mb-3">
            <label for="input-permis-particulier" class="form-label">{{ __('work_card.form.required_permit') }}</label>
            <select class="form-select" id="input-permis-particulier" name="permis_particulier">
                <option value="" selected disabled>{{ __('work_card.form.choose_permit') }}</option>
                @foreach ($permits as $permit)
                    <option value="{{ $permit->id }}">{{ $permit->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label for="input-equipement-mobile" class="form-label">{{ __('work_card.form.mobile_equipment') }}</label>
                <select class="form-select" id="input-equipement-mobile" name="equipement_mobile">
                    <option value="" selected disabled>{{ __('work_card.form.choose_equipment') }}</option>
                    <option value="chariot_elevateur">{{ __('work_card.form.forklift') }}</option>
                    <option value="nacelle">{{ __('work_card.form.aerial_platform') }}</option>
                    <option value="transpalette">{{ __('work_card.form.pallet_truck') }}</option>
                    <option value="autre">{{ __('work_card.form.other') }}</option>
                </select>
            </div>
            <div class="col-12 col-md-6">
                <label for="input-stationnement" class="form-label">{{ __('work_card.form.parking') }}</label>
                <select class="form-select" id="input-stationnement" name="stationnement">
                    <option value="" selected disabled>{{ __('work_card.form.choose_option') }}</option>
                    <option value="interieur">{{ __('work_card.form.indoor') }}</option>
                    <option value="exterieur">{{ __('work_card.form.outdoor') }}</option>
                    <option value="reserve">{{ __('work_card.form.reserved') }}</option>
                    <option value="aucun">{{ __('work_card.form.none') }}</option>
                </select>
            </div>
            <div class="col-12">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 pt-3 border-top">
                    <label class="form-label mb-0">{{ __('work_card.form.usage_state') }}</label>
                    @include('work-card.partials.yn-choice', [
                        'name' => 'usage_state',
                        'id' => 'usage-state',
                        'aria' => __('work_card.form.usage_state'),
                        'yesLabel' => __('work_card.form.compliant_c'),
                        'noLabel' => __('work_card.form.non_compliant_nc'),
                        'yesValue' => 'C',
                        'noValue' => 'NC',
                    ])
                </div>
            </div>
        </div>
        <div class="border-top mt-3">
            @include('work-card.partials.yn-row', [
                'question' => __('work_card.form.fitness_worker'),
                'name' => 'fitness_worker',
                'id' => 'fitness-worker',
                'withDetail' => false,
            ])
            @include('work-card.partials.yn-row', [
                'question' => __('work_card.form.fitness_supervisor'),
                'name' => 'fitness_supervisor',
                'id' => 'fitness-supervisor',
                'withDetail' => false,
            ])
        </div>
    </div>
</div>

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
    $(document).ready(function() {
        const $field = $('#multiple-select-field');
        $field.select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: $field.data('placeholder'),
            closeOnSelect: false,
            dropdownParent: $field.parent(),
        });
    });
</script>
