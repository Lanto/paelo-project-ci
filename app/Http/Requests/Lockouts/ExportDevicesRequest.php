<?php

declare(strict_types=1);

namespace App\Http\Requests\Lockouts;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExportDevicesRequest extends FormRequest
{
    public const COLUMNS = [
        'id',
        'device_id',
        'description',
        'emplacement',
        'icon',
        'energy',
        'position',
        'instruction',
        'position_decad',
        'need_lockpad',
        'mechanism',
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
            'device_id' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'emplacement' => ['nullable', 'string', 'max:255'],
            'icon_id' => ['nullable', 'integer'],
            'energy_id' => ['nullable', 'integer'],
            'position_id' => ['nullable', 'integer'],
            'instruction_id' => ['nullable', 'integer'],
            'mechanism_id' => ['nullable', 'integer'],
            'position_decad_id' => ['nullable', 'integer'],
            'need_lockpad' => ['nullable', 'string', Rule::in(['0', '1'])],
            'sort_by' => ['nullable', 'string', Rule::in([
                'id', 'device_id', 'description', 'emplacement', 'need_lockpad',
                'icon_id', 'energy_id', 'position_id', 'instruction_id', 'mechanism_id', 'position_decad_id',
            ])],
            'sort_dir' => ['nullable', 'string', Rule::in(['asc', 'desc'])],
        ];
    }
}
