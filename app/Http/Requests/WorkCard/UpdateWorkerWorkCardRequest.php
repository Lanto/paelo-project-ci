<?php

declare(strict_types=1);

namespace App\Http\Requests\WorkCard;

use App\Models\Role;
use App\Models\WorkCards;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWorkerWorkCardRequest extends FormRequest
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
        $this->merge([
            'fitness_worker' => $this->filled('fitness_worker') ? $this->input('fitness_worker') : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'fitness_worker' => [
                'nullable',
                Rule::in([WorkCards::FITNESS_YES, WorkCards::FITNESS_NO]),
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'fitness_worker' => __('work_card.form.fitness_worker'),
        ];
    }
}
