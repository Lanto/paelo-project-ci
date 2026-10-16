<?php

declare(strict_types=1);

namespace App\Http\Requests\Lockouts;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDeviceFromConfigurationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'energy_id' => $this->input('energy_id') ?: null,
            'mechanism_id' => $this->input('mechanism_id') ?: null,
            'need_lockpad' => $this->boolean('need_lockpad'),
        ]);
    }

    public function rules(): array
    {
        $companyId = auth()->user()->company_id;

        return [
            'device_id' => [
                'required',
                'string',
                'max:255',
                Rule::unique('devices', 'device_id')->where(fn ($query) => $query
                    ->where('company_id', $companyId)
                    ->whereNull('deleted_at')),
            ],
            'icon_id' => [
                'required',
                'integer',
                Rule::exists('device_icons', 'id')->where(fn ($query) => $query
                    ->where('company_id', $companyId)
                    ->whereNull('deleted_at')),
            ],
            'energy_id' => [
                'nullable',
                'integer',
                Rule::exists('energies', 'id')->where(fn ($query) => $query
                    ->where('company_id', $companyId)
                    ->whereNull('deleted_at')),
            ],
            'position_id' => [
                'required',
                'integer',
                Rule::exists('positions', 'id')->where(fn ($query) => $query
                    ->where('company_id', $companyId)
                    ->whereNull('deleted_at')),
            ],
            'description' => ['required', 'string', 'max:255'],
            'emplacement' => ['required', 'string', 'max:255'],
            'instruction_id' => [
                'required',
                'integer',
                Rule::exists('instructions', 'id')->where(fn ($query) => $query
                    ->where('company_id', $companyId)
                    ->whereNull('deleted_at')),
            ],
            'mechanism_id' => [
                'nullable',
                'integer',
                Rule::exists('mechanisms', 'id')->where(fn ($query) => $query->where('company_id', $companyId)),
            ],
            'position_decad_id' => [
                'required',
                'integer',
                Rule::exists('positions', 'id')->where(fn ($query) => $query
                    ->where('company_id', $companyId)
                    ->whereNull('deleted_at')),
            ],
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'need_lockpad' => ['required', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'device_id' => __('devices.form.label.device_id'),
            'icon_id' => __('devices.form.label.icon'),
            'energy_id' => __('devices.form.label.energy'),
            'position_id' => __('devices.table.position_cad'),
            'description' => __('devices.form.label.description'),
            'emplacement' => __('devices.form.label.emplacement'),
            'instruction_id' => __('devices.form.label.instruction'),
            'mechanism_id' => __('devices.form.label.mechanism'),
            'position_decad_id' => __('devices.form.label.position_decad'),
            'image' => __('devices.form.label.image'),
            'need_lockpad' => __('devices.form.label.need_lockpad'),
        ];
    }
}
