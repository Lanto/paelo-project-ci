@php
    $editableAnswer = $isSupervisor ? $supervisorAnswer : $workerAnswer;
    $answerValue = old('answers.'.$question->id.'.answer', $editableAnswer?->answer);
    $commentValue = old('answers.'.$question->id.'.comment', $editableAnswer?->comment);
    $showComment = $question->commentAppliesTo(is_string($answerValue) ? $answerValue : null);
    $highlightClass = $question->is_highlighted ? 'bg-danger-subtle border-danger-subtle' : '';
@endphp

<div class="card mb-3 {{ $highlightClass }}"
    data-inspection-question
    data-choice-feedback-root
    data-comment-trigger="{{ $question->comment_trigger }}"
    data-highlighted="{{ $question->is_highlighted ? '1' : '0' }}"
    data-question-id="{{ $question->id }}">
    <div class="card-body">
        <div class="fw-semibold mb-3">
            <span class="text-muted me-2">{{ $number }}.</span>{{ $question->label }}
            @if ($question->is_required)
                <span class="text-danger">*</span>
            @endif
        </div>
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <div class="small text-muted mb-2">{{ __('work_card.worker') }}</div>
                @include('work-card.partials.inspection-party', [
                    'question' => $question,
                    'saved' => $workerAnswer,
                    'editable' => ! $isSupervisor,
                    'answerValue' => $answerValue,
                    'commentValue' => $commentValue,
                    'showComment' => $showComment,
                    'isHighlighted' => $question->is_highlighted,
                ])
            </div>
            <div class="col-12 col-md-6">
                <div class="small text-muted mb-2">{{ __('work_card.supervisor') }}</div>
                @include('work-card.partials.inspection-party', [
                    'question' => $question,
                    'saved' => $supervisorAnswer,
                    'editable' => $isSupervisor,
                    'answerValue' => $answerValue,
                    'commentValue' => $commentValue,
                    'showComment' => $showComment,
                    'isHighlighted' => $question->is_highlighted,
                ])
            </div>
        </div>
        @error('answers.'.$question->id.'.answer')
            <div class="text-danger small mt-2">{{ $message }}</div>
        @enderror
        @error('answers.'.$question->id.'.comment')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>
