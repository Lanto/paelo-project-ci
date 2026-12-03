<?php

declare(strict_types=1);

namespace App\Http\Requests\WorkCard;

use App\Http\Requests\WorkCard\Concerns\ValidatesInspectionAnswers;
use App\Models\Role;
use App\Models\WorkCards;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSupervisorInspectionRequest extends FormRequest
{
    use ValidatesInspectionAnswers;

    public function authorize(): bool
    {
        $user = auth()->user();
        $workCard = $this->route('workCard');
        $roleId = $user?->role_user?->role_id;

        return $user !== null
            && $workCard instanceof WorkCards
            && in_array($roleId, Role::CAN_ACCESS_WORK_CARD_ADMINISTRATION, true)
            && (int) $workCard->company_id === (int) $user->company_id;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'task_observed' => is_string($this->input('task_observed')) ? trim($this->input('task_observed')) : $this->input('task_observed'),
            'safe_zone_comment' => is_string($this->input('safe_zone_comment')) ? trim($this->input('safe_zone_comment')) : $this->input('safe_zone_comment'),
        ]);
    }

    public function rules(): array
    {
        $strict = ! $this->expectsJson();

        return [
            'task_observed' => [$strict ? 'required' : 'nullable', 'string', 'max:5000'],
            'safe_zone' => [$strict ? 'required' : 'nullable', Rule::in([WorkCards::FITNESS_YES, WorkCards::FITNESS_NO])],
            'safe_zone_comment' => array_values(array_filter([
                'nullable',
                'string',
                'max:5000',
                $strict ? 'required_if:safe_zone,'.WorkCards::FITNESS_NO : null,
            ])),
        ] + $this->answerRules();
    }

    /**
     * @return array<string, list<string>>
     */
    public function completenessErrors(): array
    {
        $errors = $this->answerCompletenessErrors();

        if (! filled($this->input('task_observed'))) {
            $errors['task_observed'][] = __('validation.required', [
                'attribute' => __('work_card.inspection.task_observed'),
            ]);
        }

        if (! filled($this->input('safe_zone'))) {
            $errors['safe_zone'][] = __('validation.required', [
                'attribute' => __('work_card.inspection.safe_zone'),
            ]);
        }

        if ($this->input('safe_zone') === WorkCards::FITNESS_NO && ! filled($this->input('safe_zone_comment'))) {
            $errors['safe_zone_comment'][] = __('validation.required_if', [
                'attribute' => __('work_card.inspection.safe_zone_comment'),
                'other' => __('work_card.inspection.safe_zone'),
                'value' => WorkCards::FITNESS_NO,
            ]);
        }

        return $errors;
    }

    public function attributes(): array
    {
        return [
            'task_observed' => __('work_card.inspection.task_observed'),
            'safe_zone' => __('work_card.inspection.safe_zone'),
            'safe_zone_comment' => __('work_card.inspection.safe_zone_comment'),
        ];
    }
}
