<?php

declare(strict_types=1);

namespace App\Http\Requests\WorkCard;

use App\Models\Role;
use App\Models\WorkCards;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSupervisorPlanningRequest extends FormRequest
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
        $comment = $this->input('exchanges_comment');
        $ruleId = $this->input('rule_id');
        $planOnSite = $this->input('plan_on_site');

        $this->merge([
            'exchanges_comment' => is_string($comment) ? trim($comment) : $comment,
            'rule_id' => $ruleId === '' || $ruleId === null ? null : $ruleId,
            'plan_on_site' => $planOnSite === '' || $planOnSite === null
                ? WorkCards::PLAN_ON_SITE_NA
                : $planOnSite,
        ]);
    }

    public function rules(): array
    {
        $companyId = (int) auth()->user()->company_id;

        return [
            'exchanges' => ['required', Rule::in([WorkCards::FITNESS_YES, WorkCards::FITNESS_NO])],
            'exchanges_comment' => ['required', 'string', 'max:5000'],
            'rule_id' => [
                'nullable',
                'integer',
                Rule::exists('rules', 'id')->where(
                    fn ($query) => $query->where('company_id', $companyId)->whereNull('deleted_at')
                ),
            ],
            'plan_on_site' => ['required', Rule::in([
                WorkCards::FITNESS_YES,
                WorkCards::FITNESS_NO,
                WorkCards::PLAN_ON_SITE_NA,
            ])],
        ];
    }

    public function attributes(): array
    {
        return [
            'exchanges' => __('work_card.planning.exchanges'),
            'exchanges_comment' => __('work_card.planning.exchanges'),
            'rule_id' => __('work_card.planning.gold_rule'),
            'plan_on_site' => __('work_card.planning.plan_on_site'),
        ];
    }
}
