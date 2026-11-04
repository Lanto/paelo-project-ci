<?php

declare(strict_types=1);

namespace App\Http\Requests\WorkCard;

use App\Http\Requests\WorkCard\Concerns\ValidatesInspectionAnswers;
use App\Models\Role;
use App\Models\WorkCards;
use Illuminate\Foundation\Http\FormRequest;

class UpdateWorkerInspectionRequest extends FormRequest
{
    use ValidatesInspectionAnswers;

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
        $places = collect($this->input('places', []))
            ->filter(function ($row): bool {
                if (! is_array($row)) {
                    return false;
                }

                $place = trim((string) ($row['place'] ?? ''));
                $time = trim((string) ($row['visited_at'] ?? ''));

                return $place !== '' || $time !== '';
            })
            ->map(function ($row): array {
                return [
                    'place' => trim((string) ($row['place'] ?? '')),
                    'visited_at' => trim((string) ($row['visited_at'] ?? '')),
                ];
            })
            ->values()
            ->all();

        $this->merge([
            'task_analyzed' => is_string($this->input('task_analyzed')) ? trim($this->input('task_analyzed')) : $this->input('task_analyzed'),
            'places' => $places,
        ]);
    }

    public function rules(): array
    {
        return [
            'task_analyzed' => ['required', 'string', 'max:5000'],
            'places' => ['nullable', 'array'],
            'places.*.place' => ['required', 'string', 'max:255'],
            'places.*.visited_at' => ['required', 'date_format:H:i'],
        ] + $this->answerRules();
    }

    public function attributes(): array
    {
        return [
            'task_analyzed' => __('work_card.inspection.task_analyzed'),
            'places' => __('work_card.inspection.places_title'),
            'places.*.place' => __('work_card.inspection.place'),
            'places.*.visited_at' => __('work_card.inspection.time'),
        ];
    }
}
