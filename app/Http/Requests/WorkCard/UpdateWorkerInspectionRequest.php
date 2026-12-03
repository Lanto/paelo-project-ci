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

    /**
     * @var array<string, list<string>>
     */
    private array $incompletePlaceErrors = [];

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
        $this->incompletePlaceErrors = [];
        $places = [];

        foreach ($this->input('places', []) as $index => $row) {
            if (! is_array($row)) {
                continue;
            }

            $place = trim((string) ($row['place'] ?? ''));
            $time = trim((string) ($row['visited_at'] ?? ''));
            if ($place === '' && $time === '') {
                continue;
            }

            $timeIsInvalid = $time !== '' && preg_match('/^\d{2}:\d{2}$/', $time) !== 1;
            if ($this->expectsJson() && ($place === '' || $time === '') && ! $timeIsInvalid) {
                if ($place === '') {
                    $this->incompletePlaceErrors['places.'.$index.'.place'][] = __('validation.required', [
                        'attribute' => __('work_card.inspection.place'),
                    ]);
                }
                if ($time === '') {
                    $this->incompletePlaceErrors['places.'.$index.'.visited_at'][] = __('validation.required', [
                        'attribute' => __('work_card.inspection.time'),
                    ]);
                }

                continue;
            }

            $places[$index] = [
                'place' => $place,
                'visited_at' => $time,
            ];
        }

        $this->merge([
            'task_analyzed' => is_string($this->input('task_analyzed')) ? trim($this->input('task_analyzed')) : $this->input('task_analyzed'),
            'places' => $places,
        ]);
    }

    public function rules(): array
    {
        $strict = ! $this->expectsJson();

        return [
            'task_analyzed' => [$strict ? 'required' : 'nullable', 'string', 'max:5000'],
            'places' => ['nullable', 'array'],
            'places.*.place' => [$strict ? 'required' : 'nullable', 'string', 'max:255'],
            'places.*.visited_at' => [$strict ? 'required' : 'nullable', 'date_format:H:i'],
        ] + $this->answerRules();
    }

    /**
     * @return array<string, list<string>>
     */
    public function completenessErrors(): array
    {
        $errors = $this->answerCompletenessErrors();

        if (! filled($this->input('task_analyzed'))) {
            $errors['task_analyzed'][] = __('validation.required', [
                'attribute' => __('work_card.inspection.task_analyzed'),
            ]);
        }

        foreach ($this->incompletePlaceErrors as $key => $messages) {
            foreach ($messages as $message) {
                $errors[$key][] = $message;
            }
        }

        return $errors;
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
