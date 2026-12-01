<?php

declare(strict_types=1);

namespace App\Http\Requests\WorkCard;

use App\Models\Role;
use App\Models\WorkCards;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSupervisorExecutionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = auth()->user();
        $workCard = $this->route('workCard');
        $roleId = $user?->role_user?->role_id;

        return $user !== null
            && $workCard instanceof WorkCards
            && $workCard->status !== WorkCards::STATUS_LOCKED
            && in_array($roleId, Role::CAN_ACCESS_WORK_CARD_ADMINISTRATION, true)
            && (int) $workCard->company_id === (int) $user->company_id;
    }

    public function rules(): array
    {
        return [
            'execution_compliant' => ['required', Rule::in([WorkCards::FITNESS_YES, WorkCards::FITNESS_NO])],
            'execution_methods_safe' => ['required', Rule::in([WorkCards::FITNESS_YES, WorkCards::FITNESS_NO])],
        ];
    }

    public function attributes(): array
    {
        return [
            'execution_compliant' => __('work_card.execution.compliant_decisions'),
            'execution_methods_safe' => __('work_card.execution.methods_safe'),
        ];
    }
}
