<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\BelongsToCompany;
use App\Traits\HasHashidRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkCardQuestion extends Model
{
    use BelongsToCompany, HasHashidRouteKey, SoftDeletes;

    public const TYPE_YES_NO = 'yes_no';

    public const TYPE_TEXT = 'text';

    public const COMMENT_YES = 'yes';

    public const COMMENT_NO = 'no';

    public const COMMENT_NONE = 'none';

    protected $fillable = [
        'company_id',
        'department_id',
        'label',
        'type',
        'is_required',
        'comment_trigger',
        'is_highlighted',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
            'is_highlighted' => 'boolean',
            'position' => 'integer',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function commentAppliesTo(?string $answer): bool
    {
        if ($this->type !== self::TYPE_YES_NO) {
            return false;
        }

        return match ($this->comment_trigger) {
            self::COMMENT_YES => $answer === WorkCards::FITNESS_YES,
            self::COMMENT_NO => $answer === WorkCards::FITNESS_NO,
            default => false,
        };
    }

    public function move(string $direction): void
    {
        $questions = static::query()
            ->where('company_id', $this->company_id)
            ->where('department_id', $this->department_id)
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->values();

        $index = $questions->search(fn (self $question): bool => $question->id === $this->id);
        if ($index === false) {
            return;
        }

        $target = $direction === 'up' ? $index - 1 : $index + 1;
        if ($target < 0 || $target >= $questions->count()) {
            return;
        }

        $ordered = $questions->all();
        [$ordered[$index], $ordered[$target]] = [$ordered[$target], $ordered[$index]];

        foreach (array_values($ordered) as $position => $question) {
            if ((int) $question->position !== $position) {
                $question->update(['position' => $position]);
            }
        }
    }
}
