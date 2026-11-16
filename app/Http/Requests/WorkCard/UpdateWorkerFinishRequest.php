<?php

declare(strict_types=1);

namespace App\Http\Requests\WorkCard;

use App\Models\Role;
use App\Models\WorkCards;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWorkerFinishRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = auth()->user();
        $workCard = $this->route('workCard');

        if ($user === null || ! $workCard instanceof WorkCards) {
            return false;
        }

        if ($workCard->status === WorkCards::STATUS_LOCKED) {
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
        $optional = [
            'message_next_shift_detail',
            'workplace_safe_detail',
            'incident_detail',
            'notified_supervisor_detail',
            'daily_report',
            'tablet_returned_detail',
            'lock_removed_detail',
            'sst_comments',
        ];
        $merged = [];

        foreach ($optional as $key) {
            $value = $this->input($key);
            if (! is_string($value)) {
                $merged[$key] = $value;

                continue;
            }

            $trimmed = trim($value);
            $merged[$key] = $trimmed === '' ? null : $trimmed;
        }

        $this->merge($merged);
    }

    public function rules(): array
    {
        $yesNo = ['required', Rule::in([WorkCards::FITNESS_YES, WorkCards::FITNESS_NO])];

        return [
            'message_next_shift' => $yesNo,
            'message_next_shift_detail' => ['nullable', 'string', 'max:5000'],
            'workplace_safe' => $yesNo,
            'workplace_safe_detail' => ['nullable', 'string', 'max:5000'],
            'incident' => $yesNo,
            'incident_detail' => ['nullable', 'string', 'max:5000'],
            'notified_supervisor' => $yesNo,
            'notified_supervisor_detail' => ['nullable', 'string', 'max:5000'],
            'daily_report' => ['nullable', 'string', 'max:5000'],
            'tablet_returned' => $yesNo,
            'tablet_returned_detail' => ['nullable', 'string', 'max:5000'],
            'lock_removed' => $yesNo,
            'lock_removed_detail' => ['nullable', 'string', 'max:5000'],
            'sst_comments' => ['nullable', 'string', 'max:5000'],
            'met_supervisor' => $yesNo,
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $required = [
                'message_next_shift_detail' => $this->input('message_next_shift') === WorkCards::FITNESS_YES,
                'workplace_safe_detail' => $this->input('workplace_safe') === WorkCards::FITNESS_NO,
                'incident_detail' => $this->input('incident') === WorkCards::FITNESS_YES,
                'tablet_returned_detail' => $this->input('tablet_returned') === WorkCards::FITNESS_NO,
                'lock_removed_detail' => $this->input('lock_removed') === WorkCards::FITNESS_NO,
            ];

            foreach ($required as $field => $isRequired) {
                if ($isRequired && ! filled($this->input($field))) {
                    $validator->errors()->add($field, __('validation.required', [
                        'attribute' => $this->attributes()[$field] ?? $field,
                    ]));
                }
            }
        });
    }

    public function attributes(): array
    {
        return [
            'message_next_shift' => __('work_card.finish.message_next_shift'),
            'message_next_shift_detail' => __('work_card.form.explanations'),
            'workplace_safe' => __('work_card.finish.workplace_safe'),
            'workplace_safe_detail' => __('work_card.form.explanations'),
            'incident' => __('work_card.finish.incident'),
            'incident_detail' => __('work_card.form.explanations'),
            'notified_supervisor' => __('work_card.finish.notified_supervisor'),
            'notified_supervisor_detail' => __('work_card.form.explanations'),
            'daily_report' => __('work_card.finish.daily_report'),
            'tablet_returned' => __('work_card.finish.tablet_returned'),
            'tablet_returned_detail' => __('work_card.form.explanations'),
            'lock_removed' => __('work_card.finish.lock_removed'),
            'lock_removed_detail' => __('work_card.form.explanations'),
            'sst_comments' => __('work_card.finish.sst_comments'),
            'met_supervisor' => __('work_card.finish.met_supervisor'),
        ];
    }
}
