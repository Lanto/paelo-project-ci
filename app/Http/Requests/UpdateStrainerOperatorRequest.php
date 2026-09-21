<?php

namespace App\Http\Requests;

use App\Models\StrainerOperator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStrainerOperatorRequest extends FormRequest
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
        // L'id de l'opérateur est passé dans le paramètre de route {strainer_operator}.
        $operatorId = $this->route('strainer_operator');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(StrainerOperator::class, 'email')->ignore($operatorId)],
            'is_admin' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
            // Date d'expiration du code (optionnelle). Peut être dans le passé lors
            // d'une édition pour forcer l'expiration immédiate d'un code.
            'code_expires_at' => ['nullable', 'date'],
        ];
    }
}
