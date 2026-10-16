<?php

declare(strict_types=1);

namespace App\Http\Requests\Lockouts;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLockoutItemDeviceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'position_cad_id' => $this->input('position_cad_id') ?: null,
            'position_operation_id' => $this->input('position_operation_id') ?: null,
            'instruction_id' => $this->input('instruction_id') ?: null,
            'mechanism_id' => $this->input('mechanism_id') ?: null,
        ]);
    }

    public function rules(): array
    {
        $companyId = auth()->user()->company_id;

        return [
            'position_cad_id' => [
                'nullable',
                'integer',
                Rule::exists('positions', 'id')->where(fn ($query) => $query
                    ->where('company_id', $companyId)
                    ->whereNull('deleted_at')),
            ],
            'position_operation_id' => [
                'nullable',
                'integer',
                Rule::exists('positions', 'id')->where(fn ($query) => $query
                    ->where('company_id', $companyId)
                    ->whereNull('deleted_at')),
            ],
            'instruction_id' => [
                'nullable',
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
        ];
    }

    public function attributes(): array
    {
        return [
            'position_cad_id' => __('devices.table.position_cad'),
            'position_operation_id' => __('lockouts.device_override.position_operation'),
            'instruction_id' => __('devices.form.label.instruction'),
            'mechanism_id' => __('devices.form.label.mechanism'),
        ];
    }
}
