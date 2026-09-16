<?php

declare(strict_types=1);

namespace App\Http\Requests\Lockouts;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExportLockoutsUsersRequest extends FormRequest
{
    public const COLUMNS = [
        'uid',
        'name',
        'fname',
        'lname',
        'is_lockout_resp',
        'lockout_role',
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
            'uid' => ['nullable', 'string', 'max:255'],
            'fname' => ['nullable', 'string', 'max:255'],
            'lname' => ['nullable', 'string', 'max:255'],
            'is_lockout_resp' => ['nullable', 'string', Rule::in(['0', '1'])],
            'lockout_role' => ['nullable', 'string', Rule::in([
                User::LOCKOUT_ROLE_CHECKER,
                User::LOCKOUT_ROLE_APPROVER,
                'none',
            ])],
            'sort_by' => ['nullable', 'string', Rule::in(['uid', 'fname', 'lname', 'is_lockout_resp', 'lockout_role'])],
            'sort_dir' => ['nullable', 'string', Rule::in(['asc', 'desc'])],
        ];
    }
}
