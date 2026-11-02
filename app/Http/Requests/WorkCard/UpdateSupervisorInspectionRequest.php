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
        return [
            'task_observed' => ['required', 'string', 'max:5000'],
            'safe_zone' => ['required', Rule::in([WorkCards::FITNESS_YES, WorkCards::FITNESS_NO])],
            'safe_zone_comment' => ['nullable', 'string', 'max:5000', 'required_if:safe_zone,'.WorkCards::FITNESS_NO],
        ] + $this->answerRules();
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
