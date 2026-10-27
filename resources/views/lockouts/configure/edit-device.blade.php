@extends('layouts.app-bo')
@section('title', __('lockouts.device_override.title'))
@section('content')
    @php
        $device = $item->itemable;
        $inherit = fn (?string $value) => __('lockouts.device_override.use_device', [
            'value' => $value ?: __('lockouts.device_override.empty'),
        ]);
    @endphp

    <div class="main-content container-fluid">
        <section class="section">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
                        <div>
                            <h4 class="card-title mb-1">{{ __('lockouts.device_override.title') }}</h4>
                            <p class="mb-0 text-muted">{{ $device->device_id }}</p>
                        </div>
                        <a href="{{ route('lockouts.configure', ['locale' => app()->getLocale(), 'lockout' => $lockout]) }}#lockout"
                            class="btn btn-secondary">
                            <iconify-icon icon="tabler:arrow-left"></iconify-icon>
                            <span class="d-none d-md-inline ms-2">{{ __('app.back') }}</span>
                        </a>
                    </div>

                    <form action="{{ route('lockouts.configure.items.update', [$locale, $lockout, $item]) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="position_cad_id">{{ __('devices.table.position_cad') }}</label>
                                <select class="form-select" id="position_cad_id" name="position_cad_id">
                                    <option value="" @selected($item->position_cad_id === null)>{{ $inherit($device->position?->label) }}</option>
                                    @foreach ($positions as $position)
                                        <option value="{{ $position->id }}" @selected($item->position_cad_id !== null && (int) $item->position_cad_id === $position->id)>{{ $position->label }}</option>
                                    @endforeach
                                </select>
                                @error('position_cad_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label" for="position_operation_id">{{ __('lockouts.device_override.position_operation') }}</label>
                                <select class="form-select" id="position_operation_id" name="position_operation_id">
                                    <option value="" @selected($item->position_operation_id === null)>{{ $inherit($device->position_decad?->label) }}</option>
                                    @foreach ($positions as $position)
                                        <option value="{{ $position->id }}" @selected($item->position_operation_id !== null && (int) $item->position_operation_id === $position->id)>{{ $position->label }}</option>
                                    @endforeach
                                </select>
                                @error('position_operation_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label" for="instruction_id">{{ __('devices.form.label.instruction') }}</label>
                                <select class="form-select" id="instruction_id" name="instruction_id">
                                    <option value="" @selected($item->instruction_id === null)>{{ $inherit($device->instruction?->label) }}</option>
                                    @foreach ($instructions as $instruction)
                                        <option value="{{ $instruction->id }}" @selected($item->instruction_id !== null && (int) $item->instruction_id === $instruction->id)>{{ $instruction->label }}</option>
                                    @endforeach
                                </select>
                                @error('instruction_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label" for="mechanism_id">{{ __('devices.form.label.mechanism') }}</label>
                                <select class="form-select" id="mechanism_id" name="mechanism_id">
                                    <option value="" @selected($item->mechanism_id === null)>{{ $inherit($device->mechanism?->type) }}</option>
                                    @foreach ($mechanisms as $mechanism)
                                        <option value="{{ $mechanism->id }}" @selected($item->mechanism_id !== null && (int) $item->mechanism_id === $mechanism->id)>{{ $mechanism->type }}</option>
                                    @endforeach
                                </select>
                                @error('mechanism_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <iconify-icon icon="tabler:device-floppy"></iconify-icon>
                                <span class="d-none d-md-inline ms-2">{{ __('app.save') }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
