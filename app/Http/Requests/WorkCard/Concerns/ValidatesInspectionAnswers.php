<?php

declare(strict_types=1);

namespace App\Http\Requests\WorkCard\Concerns;

use App\Models\WorkCardQuestion;
use App\Models\WorkCards;
use Illuminate\Support\Collection;
use Illuminate\Validation\Validator;

trait ValidatesInspectionAnswers
{
    /**
     * @return Collection<int, WorkCardQuestion>
     */
    protected function inspectionQuestions(): Collection
    {
        $workCard = $this->route('workCard');
        if (! $workCard instanceof WorkCards) {
            return collect();
        }

        return WorkCardQuestion::query()
            ->where('company_id', $workCard->company_id)
            ->where('department_id', $workCard->department_id)
            ->orderBy('position')
            ->orderBy('id')
            ->get();
    }

    /**
     * @return array<string, mixed>
     */
    protected function answerRules(): array
    {
        return [
            'answers' => ['nullable', 'array'],
            'answers.*.answer' => ['nullable', 'string', 'max:5000'],
            'answers.*.comment' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            foreach ($this->inspectionQuestions() as $question) {
                $answer = $this->input('answers.'.$question->id.'.answer');
                $comment = $this->input('answers.'.$question->id.'.comment');
                $answer = is_string($answer) ? trim($answer) : null;
                $comment = is_string($comment) ? trim($comment) : null;
                if ($answer === '') {
                    $answer = null;
                }

                $answerKey = 'answers.'.$question->id.'.answer';
                $commentKey = 'answers.'.$question->id.'.comment';

                if ($question->type === WorkCardQuestion::TYPE_YES_NO && $answer !== null && ! in_array($answer, [WorkCards::FITNESS_YES, WorkCards::FITNESS_NO], true)) {
                    $validator->errors()->add($answerKey, __('validation.in', ['attribute' => $question->label]));

                    continue;
                }

                if ($question->is_required && $answer === null) {
                    $validator->errors()->add($answerKey, __('work_card.inspection.answer_required'));
                }

                if ($question->commentAppliesTo($answer) && ($comment === null || $comment === '')) {
                    $validator->errors()->add($commentKey, __('work_card.inspection.comment_required'));
                }
            }
        });
    }
}
