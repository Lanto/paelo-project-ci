<?php

declare(strict_types=1);

namespace App\Http\Requests\WorkCard;

use App\Models\Role;
use App\Models\WorkCards;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWorkerPlanningRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = auth()->user();
        $workCard = $this->route('workCard');

        if ($user === null || ! $workCard instanceof WorkCards) {
            return false;
        }

        $roleId = $user->role_user?->role_id;
        if (in_array($roleId, Role::CAN_ACCESS_WORK_CARD_ADMINISTRATION, true)) {
            return false;
        }

        return (int) $workCard->company_id === (int) $user->company_id
            && (int) $workCard->affected_to === (int) $user->id;
    }

    protected function prepareForValidation(): void
    {
        $lines = collect($this->input('lines', []))
            ->filter(function ($row): bool {
                if (! is_array($row)) {
                    return false;
                }

                $name = is_string($row['control_way_name'] ?? null) ? trim($row['control_way_name']) : '';

                return filled($row['task_id'] ?? null)
                    || filled($row['question_id'] ?? null)
                    || filled($row['risk_id'] ?? null)
                    || filled($row['control_way_id'] ?? null)
                    || $name !== '';
            })
            ->map(function ($row): array {
                $name = is_string($row['control_way_name'] ?? null) ? trim($row['control_way_name']) : '';
                $controlWayId = $row['control_way_id'] ?? null;
                if ($name !== '' || $controlWayId === '' || $controlWayId === 'autre') {
                    $controlWayId = null;
                }

                return [
                    'task_id' => $row['task_id'] ?? null,
                    'question_id' => $row['question_id'] ?? null,
                    'risk_id' => $row['risk_id'] ?? null,
                    'control_way_id' => $controlWayId,
                    'control_way_name' => $name === '' ? null : $name,
                ];
            })
            ->values()
            ->all();

        $this->merge(['lines' => $lines]);
    }

    public function rules(): array
    {
        $workCard = $this->route('workCard');
        $companyId = (int) auth()->user()->company_id;
        $departmentId = $workCard instanceof WorkCards ? (int) $workCard->department_id : 0;
        $workCardId = $workCard instanceof WorkCards ? (int) $workCard->id : 0;

        return [
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.task_id' => [
                'required',
                'integer',
                Rule::exists('work_card_tasks', 'id')->where(
                    fn ($query) => $query->where('work_card_id', $workCardId)->whereNull('deleted_at')
                ),
            ],
            'lines.*.question_id' => [
                'required',
                'integer',
                Rule::exists('work_card_questions', 'id')->where(
                    fn ($query) => $query
                        ->where('company_id', $companyId)
                        ->where('department_id', $departmentId)
                        ->whereNull('deleted_at')
                ),
            ],
            'lines.*.risk_id' => [
                'required',
                'integer',
                Rule::exists('risks', 'id')->where(
                    fn ($query) => $query->where('company_id', $companyId)->whereNull('deleted_at')
                ),
            ],
            'lines.*.control_way_id' => [
                'nullable',
                'integer',
                Rule::exists('control_ways', 'id')->where(
                    fn ($query) => $query->where('company_id', $companyId)->whereNull('deleted_at')
                ),
            ],
            'lines.*.control_way_name' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            foreach ($this->input('lines', []) as $index => $line) {
                if (! is_array($line)) {
                    continue;
                }

                if (! filled($line['control_way_id'] ?? null) && ! filled($line['control_way_name'] ?? null)) {
                    $validator->errors()->add(
                        'lines.'.$index.'.control_way_id',
                        __('work_card.planning.rows_required'),
                    );
                }
            }
        });
    }

    public function attributes(): array
    {
        return [
            'lines' => __('work_card.planning.title'),
            'lines.*.task_id' => __('work_card.planning.task_number'),
            'lines.*.question_id' => __('work_card.planning.risk_number'),
            'lines.*.risk_id' => __('work_card.risks.title'),
            'lines.*.control_way_id' => __('work_card.control-ways.title'),
            'lines.*.control_way_name' => __('work_card.control-ways.title'),
        ];
    }

    public function messages(): array
    {
        return [
            'lines.required' => __('work_card.planning.rows_required'),
            'lines.min' => __('work_card.planning.rows_required'),
        ];
    }
}
