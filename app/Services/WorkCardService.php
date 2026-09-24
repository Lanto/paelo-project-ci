<?php

declare(strict_types=1);

namespace App\Services;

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
}
