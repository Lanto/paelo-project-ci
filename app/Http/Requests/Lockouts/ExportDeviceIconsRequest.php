<?php

declare(strict_types=1);

namespace App\Http\Requests\Lockouts;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExportDeviceIconsRequest extends FormRequest
{
    public const COLUMNS = ['id', 'description_fr', 'description_en'];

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
            'description_fr' => ['nullable', 'string', 'max:255'],
            'description_en' => ['nullable', 'string', 'max:255'],
            'sort_by' => ['nullable', 'string', Rule::in(self::COLUMNS)],
            'sort_dir' => ['nullable', 'string', Rule::in(['asc', 'desc'])],
        ];
    }
}
