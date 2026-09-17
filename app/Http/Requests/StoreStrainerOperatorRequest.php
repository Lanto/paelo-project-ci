<?php

namespace App\Http\Requests;

use App\Models\StrainerOperator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStrainerOperatorRequest extends FormRequest
{
    /**
     * L'autorisation est gérée par le middleware role:7 sur la route.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(StrainerOperator::class, 'email')],
            'is_admin' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
            // Date d'expiration du code (optionnelle). Doit être dans le futur.
            'code_expires_at' => ['nullable', 'date', 'after:now'],
        ];
    }
}
