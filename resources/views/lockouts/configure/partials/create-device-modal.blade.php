<div class="modal fade" id="modal-create-device" tabindex="-1" aria-labelledby="modal-create-device-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <form id="form-create-device-configuration" action="{{ route('devices.store-from-configuration', ['locale' => app()->getLocale()]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-create-device-label">{{ __('devices.modal.create_title') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('app.cancel') }}"></button>
                </div>
                <div class="modal-body">
                    <div id="new-device-form-error" class="alert alert-danger d-none" role="alert"></div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="new_device_device_id">{{ __('devices.form.label.device_id') }}</label>
                            <input type="text" class="form-control" id="new_device_device_id" name="device_id" required>
                            <div class="text-danger" data-error-for="device_id"></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="new_device_icon_id">{{ __('devices.form.label.icon') }}</label>
                            <select class="form-select" id="new_device_icon_id" name="icon_id" required>
                                <option value="">{{ __('app.select') }}</option>
                                @foreach ($icons as $icon)
                                    <option value="{{ $icon->id }}">{{ $icon->description }}</option>
                                @endforeach
                            </select>
                            <div class="text-danger" data-error-for="icon_id"></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="new_device_energy_id">{{ __('devices.form.label.energy') }}</label>
                            <select class="form-select" id="new_device_energy_id" name="energy_id">
                                <option value="">{{ __('devices.form.label.choose_energy') }}</option>
                                @foreach ($energies as $energy)
                                    <option value="{{ $energy->id }}">{{ $energy->label }}</option>
                                @endforeach
                            </select>
                            <div class="text-danger" data-error-for="energy_id"></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="new_device_position_id">{{ __('devices.table.position_cad') }}</label>
                            <select class="form-select" id="new_device_position_id" name="position_id" required>
                                <option value="">{{ __('devices.form.label.choose_position') }}</option>
                                @foreach ($positions as $position)
                                    <option value="{{ $position->id }}">{{ $position->label }}</option>
                                @endforeach
                            </select>
                            <div class="text-danger" data-error-for="position_id"></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="new_device_description">{{ __('devices.form.label.description') }}</label>
                            <textarea class="form-control" id="new_device_description" name="description" required></textarea>
                            <div class="text-danger" data-error-for="description"></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="new_device_emplacement">{{ __('devices.form.label.emplacement') }}</label>
                            <input type="text" class="form-control" id="new_device_emplacement" name="emplacement" required>
                            <div class="text-danger" data-error-for="emplacement"></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="new_device_instruction_id">{{ __('devices.form.label.instruction') }}</label>
                            <select class="form-select" id="new_device_instruction_id" name="instruction_id" required>
                                <option value="">{{ __('devices.form.label.choose_instruction') }}</option>
                                @foreach ($instructions as $instruction)
                                    <option value="{{ $instruction->id }}">{{ $instruction->label }}</option>
                                @endforeach
                            </select>
                            <div class="text-danger" data-error-for="instruction_id"></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="new_device_image">{{ __('devices.form.label.image') }}</label>
                            <input type="file" class="form-control" id="new_device_image" name="image" accept="image/jpeg,image/png,image/gif,image/svg+xml" required>
                            <div class="text-danger" data-error-for="image"></div>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="new_device_need_lockpad" name="need_lockpad" value="1">
                                <label class="form-check-label" for="new_device_need_lockpad">{{ __('devices.form.label.need_lockpad') }}</label>
                            </div>
                            <div class="text-danger" data-error-for="need_lockpad"></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="new_device_mechanism_id">{{ __('devices.form.label.mechanism') }}</label>
                            <select class="form-select" id="new_device_mechanism_id" name="mechanism_id">
                                <option value="">{{ __('devices.form.label.choose_mechanism') }}</option>
                                @foreach ($mechanisms as $mechanism)
                                    <option value="{{ $mechanism->id }}">{{ $mechanism->type }}</option>
                                @endforeach
                            </select>
                            <div class="text-danger" data-error-for="mechanism_id"></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="new_device_position_decad_id">{{ __('devices.form.label.position_decad') }}</label>
                            <select class="form-select" id="new_device_position_decad_id" name="position_decad_id" required>
                                <option value="">{{ __('devices.form.label.choose_position_decad') }}</option>
                                @foreach ($positions as $position)
                                    <option value="{{ $position->id }}">{{ $position->label }}</option>
                                @endforeach
                            </select>
                            <div class="text-danger" data-error-for="position_decad_id"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <iconify-icon icon="tabler:x"></iconify-icon>
                        <span class="d-none d-md-inline ms-2">{{ __('app.cancel') }}</span>
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <iconify-icon icon="tabler:device-floppy"></iconify-icon>
                        <span class="d-none d-md-inline ms-2">{{ __('app.save') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    #modal-create-device .modal-dialog {
        max-height: calc(100vh - 2rem);
        margin-top: 1rem;
        margin-bottom: 1rem;
    }

    #modal-create-device .modal-content,
    #modal-create-device #form-create-device-configuration {
        max-height: calc(100vh - 2rem);
        min-height: 0;
    }

    #modal-create-device #form-create-device-configuration {
        display: flex;
        flex-direction: column;
    }

    #modal-create-device .modal-header,
    #modal-create-device .modal-footer {
        flex-shrink: 0;
    }

    #modal-create-device .modal-body {
        overflow-y: auto;
        min-height: 0;
    }
</style>

<script>
    document.body.appendChild(document.getElementById('modal-create-device'));

    document.getElementById('form-create-device-configuration')?.addEventListener('submit', async function (event) {
        event.preventDefault();

        const form = event.currentTarget;
        const submitButton = form.querySelector('[type="submit"]');
        const alertBox = document.getElementById('new-device-form-error');
        const networkError = @json(__('devices.message.network_error'));

        submitButton.disabled = true;
        alertBox.classList.add('d-none');
        alertBox.textContent = '';
        form.querySelectorAll('[data-error-for]').forEach(function (element) {
            element.textContent = '';
        });

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value,
                },
                body: new FormData(form),
            });

            const payload = await response.json().catch(function () {
                return null;
            });

            if (response.status === 422 && payload && payload.errors) {
                Object.entries(payload.errors).forEach(function ([field, messages]) {
                    const target = form.querySelector('[data-error-for="' + field + '"]');
                    if (target) {
                        target.textContent = messages[0];
                    }
                });

                return;
            }

            if (!response.ok || !payload || !payload.id) {
                alertBox.textContent = networkError;
                alertBox.classList.remove('d-none');

                return;
            }

            const select = document.getElementById('device_id');
            let option = select.querySelector('option[value="' + payload.id + '"]');
            if (!option) {
                option = new Option(payload.label, payload.id);
                select.add(option);
            }
            select.value = String(payload.id);
            form.reset();
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modal-create-device')).hide();
        } catch (error) {
            alertBox.textContent = networkError;
            alertBox.classList.remove('d-none');
        } finally {
            submitButton.disabled = false;
        }
    });
</script>
