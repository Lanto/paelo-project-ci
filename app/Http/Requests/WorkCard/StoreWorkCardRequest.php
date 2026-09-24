<?php

declare(strict_types=1);

namespace App\Http\Requests\WorkCard;

use App\Models\Role;
use App\Models\User;
use App\Models\WorkCards;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWorkCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        $roleId = auth()->user()?->role_user?->role_id;

        return in_array($roleId, Role::CAN_ACCESS_WORK_CARD_ADMINISTRATION, true);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'permis_particulier' => $this->filled('permis_particulier') ? $this->input('permis_particulier') : null,
            'equipement_mobile' => $this->filled('equipement_mobile') ? $this->input('equipement_mobile') : null,
            'stationnement' => $this->filled('stationnement') ? $this->input('stationnement') : null,
            'usage_state' => $this->filled('usage_state') ? $this->input('usage_state') : null,
            'fitness_supervisor' => $this->filled('fitness_supervisor') ? $this->input('fitness_supervisor') : null,
            'tools' => $this->input('tools', []),
        ]);
    }

    public function rules(): array
    {
        $companyId = auth()->user()->company_id;

        return [
            'date' => ['required', 'date'],
            'shift' => ['required', Rule::in([WorkCards::QUART_DAY, WorkCards::QUART_NIGHT])],
            'department' => [
                'required',
                'integer',
                Rule::exists('departments', 'id')->where('company_id', $companyId),
            ],
            'subdepartment' => [
                'required',
                'integer',
                Rule::exists('subdepartments', 'id')->where('company_id', $companyId),
            ],
            'worker_name' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(function ($query) use ($companyId) {
                    $query->where('company_id', $companyId)
                        ->where('is_deleted', 0)
                        ->whereIn('status', [
                            User::STATUS_ACTIVE,
                            User::STATUS_PASSWORDRESET,
                            User::STATUS_PASSWORDCHANGE,
                        ]);
                }),
            ],
            'situation_actuelle' => ['required', 'string'],
            'conditions_speciales' => ['required', 'string'],
            'tasks' => ['required', 'array', 'min:1'],
            'tasks.*' => ['required', 'string', 'max:1000'],
            'tools' => ['nullable', 'array'],
            'tools.*' => [
                'integer',
                Rule::exists('tools', 'id')->where(function ($query) use ($companyId) {
                    $query->where('company_id', $companyId)->whereNull('deleted_at');
                }),
            ],
            'permis_particulier' => [
                'nullable',
                'integer',
                Rule::exists('permits', 'id')->where(function ($query) use ($companyId) {
                    $query->where('company_id', $companyId)->whereNull('deleted_at');
                }),
            ],
            'equipement_mobile' => [
                'nullable',
                'integer',
                Rule::exists('vehicles', 'id')->where(function ($query) use ($companyId) {
                    $query->where('company_id', $companyId)->whereNull('deleted_at');
                }),
            ],
            'stationnement' => [
                'nullable',
                'integer',
                Rule::exists('parkings', 'id')->where(function ($query) use ($companyId) {
                    $query->where('company_id', $companyId)->whereNull('deleted_at');
                }),
            ],
            'usage_state' => [
                'nullable',
                'required_with:equipement_mobile',
                Rule::in([WorkCards::USAGE_COMPLIANT, WorkCards::USAGE_NON_COMPLIANT]),
            ],
            'fitness_supervisor' => [
                'nullable',
                Rule::in([WorkCards::FITNESS_YES, WorkCards::FITNESS_NO]),
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'date' => __('work_card.date'),
            'shift' => __('work_card.shift_label'),
            'department' => __('work_card.department'),
            'subdepartment' => __('work_card.subdepartment'),
            'worker_name' => __('work_card.worker_name'),
            'situation_actuelle' => __('work_card.form.current_situation'),
            'conditions_speciales' => __('work_card.form.special_conditions'),
            'tasks' => __('work_card.form.tasks'),
            'tasks.*' => __('work_card.form.task_item'),
            'tools' => __('work_card.form.required_tools'),
            'permis_particulier' => __('work_card.form.required_permit'),
            'equipement_mobile' => __('work_card.form.mobile_equipment'),
            'stationnement' => __('work_card.form.parking'),
            'usage_state' => __('work_card.form.usage_state'),
            'fitness_supervisor' => __('work_card.form.fitness_supervisor'),
        ];
    }

    public function messages(): array
    {
        return [
            'tasks.required' => __('work_card.form.tasks_required'),
            'tasks.min' => __('work_card.form.tasks_required'),
        ];
    }
}
