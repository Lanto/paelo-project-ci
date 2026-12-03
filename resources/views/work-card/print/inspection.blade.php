@php
    $groups = ($workCard->inspectionAnswers ?? collect())->groupBy(function ($answer) {
        $questionId = $answer->work_card_question_id;

        return filled($questionId) ? 'question:'.$questionId : 'label:'.$answer->question_label;
    });
@endphp

<div class="section section-inspection">
<h2>{{ __('work_card.inspection.title') }}</h2>

<table class="grid">
    <tr>
        <td>
            <div class="label">{{ __('work_card.inspection.task_analyzed') }}</div>
            <p class="value">{!! $printHtml($workCard->task_analyzed) !!}</p>
        </td>
        <td>
            <div class="label">{{ __('work_card.inspection.task_observed') }}</div>
            <p class="value">{!! $printHtml($workCard->task_observed) !!}</p>
        </td>
    </tr>
</table>

<h3>{{ __('work_card.inspection.risk_analysis') }}</h3>

@forelse ($groups as $group)
    @php
        $workerAnswer = $group->firstWhere('respondent', \App\Models\WorkCardInspectionAnswer::RESPONDENT_WORKER);
        $supervisorAnswer = $group->firstWhere('respondent', \App\Models\WorkCardInspectionAnswer::RESPONDENT_SUPERVISOR);
        $questionLabel = $workerAnswer?->question_label ?? $supervisorAnswer?->question_label;
        $questionType = $workerAnswer?->question_type ?? $supervisorAnswer?->question_type;
    @endphp
    <p class="question">{{ $loop->iteration }}. {{ $printText($questionLabel) }}</p>
    <table class="grid">
        <tr>
            <td>
                <div class="label">{{ __('work_card.worker') }}</div>
                <p class="value">{{ $printAnswer($workerAnswer?->answer, $questionType) }}</p>
                @if (filled($workerAnswer?->comment))
                    <p class="comment">{{ $workerAnswer->comment }}</p>
                @endif
            </td>
            <td>
                <div class="label">{{ __('work_card.supervisor') }}</div>
                <p class="value">{{ $printAnswer($supervisorAnswer?->answer, $questionType) }}</p>
                @if (filled($supervisorAnswer?->comment))
                    <p class="comment">{{ $supervisorAnswer->comment }}</p>
                @endif
            </td>
        </tr>
    </table>
@empty
    <p class="value">{{ $printText(null) }}</p>
@endforelse

<h3>{{ __('work_card.inspection.places_title') }}</h3>

@if ($workCard->places->isEmpty())
    <p class="value">{{ $printText(null) }}</p>
@else
    <table class="lines">
        <thead>
            <tr>
                <th scope="col">{{ __('work_card.inspection.place') }}</th>
                <th scope="col">{{ __('work_card.inspection.time') }}</th>
                <th scope="col">{{ __('work_card.inspection.initials') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($workCard->places as $place)
                <tr>
                    <td>{{ $printText($place->place) }}</td>
                    <td>{{ $printClock($place->visited_at) }}</td>
                    <td>{{ $printText($place->initials) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<h3>{{ __('work_card.inspection.safe_zone') }}</h3>
<p class="value">{{ $printChoice($workCard->safe_zone) }}</p>
@if (filled($workCard->safe_zone_comment))
    <p class="comment">{{ $workCard->safe_zone_comment }}</p>
@endif
</div>
