<?php

declare(strict_types=1);

namespace App\Http\Requests\Inspection;

use Illuminate\Foundation\Http\FormRequest;

class StoreInspectionAssignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'inspection_id' => ['required', 'integer', 'exists:inspections,id'],
            'periodicity' => ['required', 'in:1,3'],
            'assigned_date' => ['required', 'date'],
        ];
    }

    public function attributes(): array
    {
        return [
            'user_id' => __('users.user'),
            'inspection_id' => __('inspection.select_inspection'),
            'periodicity' => __('inspection.periodicity'),
            'assigned_date' => __('inspection.assigned_date'),
        ];
    }
}
