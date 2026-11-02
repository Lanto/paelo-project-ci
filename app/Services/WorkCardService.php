<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\WorkCardInspectionAnswer;
use App\Models\WorkCardQuestion;
use App\Models\WorkCards;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WorkCardService
{
    public function createDraft(array $data): WorkCards
    {
        return DB::transaction(function () use ($data) {
            $workCard = WorkCards::create($this->mapAttributes($data) + [
                'company_id' => Auth::user()->company_id,
                'created_by' => Auth::id(),
                'status' => WorkCards::STATUS_DRAFT,
            ]);

            $this->syncToolsAndTasks($workCard, $data);

            return $workCard->load(['tools', 'tasks']);
        });
    }

    public function updateDraft(WorkCards $workCard, array $data): WorkCards
    {
        return DB::transaction(function () use ($workCard, $data) {
            $workCard->update($this->mapAttributes($data));

            $this->syncToolsAndTasks($workCard, $data);

            return $workCard->load(['tools', 'tasks']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateByWorker(WorkCards $workCard, array $data): WorkCards
    {
        $attributes = [];

        foreach (WorkCards::WORKER_ATTRIBUTES as $attribute) {
            $attributes[$attribute] = $data[$attribute] ?? null;
        }

        $workCard->update($attributes);

        return $workCard;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateInspectionBySupervisor(WorkCards $workCard, array $data): WorkCards
    {
        return DB::transaction(function () use ($workCard, $data) {
            $safeZone = $data['safe_zone'] ?? null;
            $workCard->update([
                'task_observed' => $data['task_observed'] ?? null,
                'safe_zone' => $safeZone,
                'safe_zone_comment' => $safeZone === WorkCards::FITNESS_NO
                    ? ($this->nullableString($data['safe_zone_comment'] ?? null))
                    : null,
            ]);

            $this->syncInspectionAnswers(
                $workCard,
                WorkCardInspectionAnswer::RESPONDENT_SUPERVISOR,
                is_array($data['answers'] ?? null) ? $data['answers'] : [],
            );

            return $workCard->load(['inspectionAnswers', 'places']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateInspectionByWorker(WorkCards $workCard, array $data): WorkCards
    {
        return DB::transaction(function () use ($workCard, $data) {
            $workCard->update([
                'task_analyzed' => $data['task_analyzed'] ?? null,
            ]);

            $this->syncInspectionAnswers(
                $workCard,
                WorkCardInspectionAnswer::RESPONDENT_WORKER,
                is_array($data['answers'] ?? null) ? $data['answers'] : [],
            );
            $this->syncPlaces($workCard, is_array($data['places'] ?? null) ? $data['places'] : []);

            return $workCard->load(['inspectionAnswers', 'places']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function mapAttributes(array $data): array
    {
        $hasVehicle = ! empty($data['equipement_mobile']);

        $mapped = [
            'date' => $data['date'],
            'quart' => $data['shift'],
            'department_id' => $data['department'],
            'subdepartment_id' => $data['subdepartment'],
            'affected_to' => $data['worker_name'],
            'current_situation' => $data['situation_actuelle'],
            'special_conditions' => $data['conditions_speciales'],
            'permit_id' => $data['permis_particulier'] ?? null,
            'vehicle_id' => $data['equipement_mobile'] ?? null,
            'parking_id' => $data['stationnement'] ?? null,
            'usage_state' => $hasVehicle ? ($data['usage_state'] ?? null) : null,
            'fitness_supervisor' => $data['fitness_supervisor'] ?? null,
        ];

        return array_intersect_key($mapped, array_flip(WorkCards::SUPERVISOR_ATTRIBUTES));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function syncToolsAndTasks(WorkCards $workCard, array $data): void
    {
        if (in_array('tools', WorkCards::SUPERVISOR_RELATIONS, true)) {
            $toolIds = array_values(array_unique(array_map('intval', $data['tools'] ?? [])));
            $workCard->tools()->sync($toolIds);
        }

        if (! in_array('tasks', WorkCards::SUPERVISOR_RELATIONS, true)) {
            return;
        }

        $workCard->tasks()->delete();

        foreach (array_values($data['tasks']) as $index => $description) {
            $workCard->tasks()->create([
                'description' => $description,
                'position' => $index,
            ]);
        }
    }

    /**
     * @param  array<int|string, mixed>  $answers
     */
    private function syncInspectionAnswers(WorkCards $workCard, string $respondent, array $answers): void
    {
        $provided = [];
        foreach ($answers as $questionId => $payload) {
            $provided[(int) $questionId] = is_array($payload) ? $payload : [];
        }

        $questions = WorkCardQuestion::query()
            ->where('company_id', $workCard->company_id)
            ->where('department_id', $workCard->department_id)
            ->orderBy('position')
            ->orderBy('id')
            ->get();

        foreach ($questions as $question) {
            $payload = $provided[$question->id] ?? [];
            $answer = $this->nullableString($payload['answer'] ?? null);
            if ($question->type === WorkCardQuestion::TYPE_YES_NO
                && ! in_array($answer, [WorkCards::FITNESS_YES, WorkCards::FITNESS_NO], true)) {
                $answer = null;
            }

            $comment = $question->commentAppliesTo($answer)
                ? $this->nullableString($payload['comment'] ?? null)
                : null;

            WorkCardInspectionAnswer::query()->updateOrCreate(
                [
                    'work_card_id' => $workCard->id,
                    'work_card_question_id' => $question->id,
                    'respondent' => $respondent,
                ],
                [
                    'company_id' => $workCard->company_id,
                    'answer' => $answer,
                    'comment' => $comment,
                    'question_label' => $question->label,
                    'question_type' => $question->type,
                    'is_highlighted' => $question->is_highlighted,
                    'position' => $question->position,
                ],
            );
        }
    }

    /**
     * @param  list<array<string, mixed>>  $places
     */
    private function syncPlaces(WorkCards $workCard, array $places): void
    {
        $workCard->places()->delete();

        $initials = $this->currentInitials();
        foreach (array_values($places) as $index => $place) {
            $name = $this->nullableString($place['place'] ?? null);
            $visitedAt = $this->nullableString($place['visited_at'] ?? null);
            if ($name === null || $visitedAt === null) {
                continue;
            }

            $workCard->places()->create([
                'company_id' => $workCard->company_id,
                'place' => $name,
                'visited_at' => $visitedAt,
                'initials' => $initials,
                'position' => $index,
            ]);
        }
    }

    private function currentInitials(): ?string
    {
        $user = Auth::user();
        $first = mb_substr(trim((string) ($user->fname ?? '')), 0, 1);
        $last = mb_substr(trim((string) ($user->lname ?? '')), 0, 1);
        $initials = mb_strtoupper($first.$last);

        return $initials === '' ? null : $initials;
    }

    private function nullableString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}
