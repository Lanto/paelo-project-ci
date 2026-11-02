<?php

declare(strict_types=1);

namespace App\Http\Requests\WorkCard;

use App\Models\Department;
use App\Models\Role;
use App\Models\WorkCardQuestion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WorkCardQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $roleId = auth()->user()?->role_user?->role_id;

        return in_array($roleId, Role::CAN_ACCESS_WORK_CARD_ADMINISTRATION, true);
    }

    protected function prepareForValidation(): void
    {
        $type = $this->input('type');
        $commentTrigger = $type === WorkCardQuestion::TYPE_TEXT
            ? WorkCardQuestion::COMMENT_NONE
            : $this->input('comment_trigger', WorkCardQuestion::COMMENT_NONE);

        $this->merge([
            'is_required' => $this->boolean('is_required'),
            'is_highlighted' => $this->boolean('is_highlighted'),
            'comment_trigger' => $commentTrigger,
            'label' => is_string($this->input('label')) ? trim($this->input('label')) : $this->input('label'),
        ]);
    }

    public function rules(): array
    {
        $companyId = auth()->user()->company_id;

        return [
            'department_id' => [
                'required',
                'integer',
                Rule::exists(Department::class, 'id')->where('company_id', $companyId),
            ],
            'label' => ['required', 'string', 'max:5000'],
            'type' => ['required', Rule::in([WorkCardQuestion::TYPE_YES_NO, WorkCardQuestion::TYPE_TEXT])],
            'is_required' => ['required', 'boolean'],
            'comment_trigger' => ['required', Rule::in([
                WorkCardQuestion::COMMENT_YES,
                WorkCardQuestion::COMMENT_NO,
                WorkCardQuestion::COMMENT_NONE,
            ])],
            'is_highlighted' => ['required', 'boolean'],
            'position' => ['required', 'integer', 'min:0'],
        ];
    }

    public function attributes(): array
    {
        return [
            'department_id' => __('work_card.questions.department'),
            'label' => __('work_card.questions.label'),
            'type' => __('work_card.questions.type'),
            'is_required' => __('work_card.questions.is_required'),
            'comment_trigger' => __('work_card.questions.comment_trigger'),
            'is_highlighted' => __('work_card.questions.is_highlighted'),
            'position' => __('work_card.questions.position'),
        ];
    }
}
