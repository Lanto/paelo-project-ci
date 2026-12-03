@php
    $displayAnswer = $editable ? $answerValue : $saved?->answer;
    $displayComment = $editable ? $commentValue : $saved?->comment;
@endphp

@if ($question->type === \App\Models\WorkCardQuestion::TYPE_TEXT)
    @if ($editable)
        <textarea class="form-control" name="answers[{{ $question->id }}][answer]" rows="2">{{ $displayAnswer }}</textarea>
        <div class="text-danger small mt-1 d-none" data-error-for="answers.{{ $question->id }}.answer"></div>
    @else
        <p class="mb-0">{{ filled($displayAnswer) ? $displayAnswer : __('work_card.form.pending') }}</p>
    @endif
@else
    @if ($editable)
        @include('work-card.partials.yn-choice', [
            'name' => 'answers['.$question->id.'][answer]',
            'id' => 'inspection-answer-'.$question->id,
            'aria' => $question->label,
            'selected' => $displayAnswer,
            'feedback' => true,
            'nonConform' => $showComment,
        ])
        @include('work-card.partials.choice-feedback', [
            'show' => in_array((string) $displayAnswer, [\App\Models\WorkCards::FITNESS_YES, \App\Models\WorkCards::FITNESS_NO], true),
            'nonConform' => $showComment,
            'critical' => (bool) ($isHighlighted ?? false),
        ])
        <div class="text-danger small mt-1 d-none" data-error-for="answers.{{ $question->id }}.answer"></div>
        <div class="mt-2 {{ $showComment ? '' : 'd-none' }}" data-inspection-comment>
            <label class="form-label" for="inspection-comment-{{ $question->id }}">{{ __('work_card.inspection.comment') }}</label>
            <textarea class="form-control" id="inspection-comment-{{ $question->id }}" name="answers[{{ $question->id }}][comment]" rows="2" placeholder="{{ __('work_card.inspection.comment_placeholder') }}">{{ $displayComment }}</textarea>
            <div class="text-danger small mt-1 d-none" data-error-for="answers.{{ $question->id }}.comment"></div>
        </div>
    @else
        <p class="mb-0">
            @if ($displayAnswer === \App\Models\WorkCards::FITNESS_YES)
                {{ __('app.yes') }}
            @elseif ($displayAnswer === \App\Models\WorkCards::FITNESS_NO)
                {{ __('app.no') }}
            @else
                {{ __('work_card.form.pending') }}
            @endif
        </p>
        @if (filled($displayComment))
            <p class="small mb-0 mt-2">{{ $displayComment }}</p>
        @endif
    @endif
@endif
