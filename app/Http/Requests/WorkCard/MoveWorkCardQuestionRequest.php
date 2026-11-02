<?php

declare(strict_types=1);

namespace App\Http\Requests\WorkCard;

use App\Models\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MoveWorkCardQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $roleId = auth()->user()?->role_user?->role_id;

        return in_array($roleId, Role::CAN_ACCESS_WORK_CARD_ADMINISTRATION, true);
    }

    public function rules(): array
    {
        return [
            'direction' => ['required', Rule::in(['up', 'down'])],
        ];
    }
}
