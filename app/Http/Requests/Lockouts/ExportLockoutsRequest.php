<?php

declare(strict_types=1);

namespace App\Http\Requests\Lockouts;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExportLockoutsRequest extends FormRequest
{
    public const COLUMNS = [
        'id',
        'code',
        'version',
        'equipment_id',
        'equipment_description',
        'equipment_location',
        'title',
        'status',
        'created_at',
        'location',
        'department',
        'sub_department',
        'created_by',
    ];

    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'format' => ['required', 'string', Rule::in(['csv', 'xlsx'])],
            'columns' => ['required', 'array', 'min:1'],
            'columns.*' => ['required', 'string', Rule::in(self::COLUMNS)],
            'id' => ['nullable', 'integer'],
            'equipment_id' => ['nullable', 'string', 'max:255'],
            'equipment_description' => ['nullable', 'string', 'max:255'],
            'equipment_location' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:50'],
            'created_at' => ['nullable', 'string', 'max:50'],
            'location_id' => ['nullable', 'integer'],
            'department_id' => ['nullable', 'integer'],
            'sub_department_id' => ['nullable', 'integer'],
            'created_by' => ['nullable', 'integer'],
        ];
    }
}
