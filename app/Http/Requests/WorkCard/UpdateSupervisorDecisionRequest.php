<?php

declare(strict_types=1);

namespace App\Http\Requests\WorkCard;

use App\Models\Role;
use App\Models\WorkCards;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSupervisorDecisionRequest extends FormRequest
{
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
        $optional = [
            'decision_authorize_detail',
            'decision_conditions',
            'decision_actions',
            'decision_contact',
            'contact_radio_by',
            'contact_radio_time_am',
            'contact_radio_time_pm',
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

        $moment = $this->input('contact_radio_moment');
        $merged['contact_radio_moment'] = $moment === '' || $moment === null ? null : $moment;

        $this->merge($merged);
    }

    public function rules(): array
    {
        return [
            'decision_understanding' => ['required', Rule::in([WorkCards::FITNESS_YES, WorkCards::FITNESS_NO])],
            'decision_safety' => ['required', Rule::in([WorkCards::FITNESS_YES, WorkCards::FITNESS_NO])],
            'decision_authorize' => ['required', Rule::in([WorkCards::FITNESS_YES, WorkCards::FITNESS_NO])],
            'decision_authorize_detail' => ['nullable', 'string', 'max:5000'],
            'decision_conditions' => ['nullable', 'string', 'max:5000'],
            'decision_actions' => ['nullable', 'string', 'max:5000'],
            'decision_contact' => ['nullable', 'string', 'max:5000'],
            'contact_radio_moment' => ['nullable', Rule::in(['am', 'pm'])],
            'contact_radio_time_am' => ['nullable', 'date_format:H:i'],
            'contact_radio_time_pm' => ['nullable', 'date_format:H:i'],
            'contact_radio_by' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'decision_understanding' => __('work_card.decision.understanding'),
            'decision_safety' => __('work_card.decision.safety'),
            'decision_authorize' => __('work_card.decision.authorize'),
            'decision_authorize_detail' => __('work_card.form.explanations'),
            'decision_conditions' => __('work_card.decision.special_conditions'),
            'decision_actions' => __('work_card.decision.actions'),
            'decision_contact' => __('work_card.decision.contact_person'),
            'contact_radio_moment' => __('work_card.decision.radio_contact'),
            'contact_radio_time_am' => __('work_card.inspection.time'),
            'contact_radio_time_pm' => __('work_card.inspection.time'),
            'contact_radio_by' => __('work_card.decision.by'),
        ];
    }
}
