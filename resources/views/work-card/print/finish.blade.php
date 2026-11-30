@php
    $finishRows = [
        ['label' => __('work_card.finish.message_next_shift'), 'value' => $workCard->message_next_shift, 'detail' => $workCard->message_next_shift_detail],
        ['label' => __('work_card.finish.workplace_safe'), 'value' => $workCard->workplace_safe, 'detail' => $workCard->workplace_safe_detail],
        ['label' => __('work_card.finish.incident'), 'value' => $workCard->incident, 'detail' => $workCard->incident_detail],
        ['label' => __('work_card.finish.notified_supervisor'), 'value' => $workCard->notified_supervisor, 'detail' => $workCard->notified_supervisor_detail],
    ];
    $closingRows = [
        ['label' => __('work_card.finish.tablet_returned'), 'value' => $workCard->tablet_returned, 'detail' => $workCard->tablet_returned_detail],
        ['label' => __('work_card.finish.lock_removed'), 'value' => $workCard->lock_removed, 'detail' => $workCard->lock_removed_detail],
    ];
@endphp

<div class="section section-finish">
<h2>{{ __('work_card.finish.title') }}</h2>

@foreach ($finishRows as $row)
    <div class="label">{{ $row['label'] }}</div>
    <p class="value">{{ $printChoice($row['value']) }}</p>
    @if (filled($row['detail']))
        <p class="comment">{!! $printHtml($row['detail']) !!}</p>
    @endif
@endforeach

<div class="label">{{ __('work_card.finish.daily_report') }}</div>
<p class="value">{!! $printHtml($workCard->daily_report) !!}</p>

@foreach ($closingRows as $row)
    <div class="label">{{ $row['label'] }}</div>
    <p class="value">{{ $printChoice($row['value']) }}</p>
    @if (filled($row['detail']))
        <p class="comment">{!! $printHtml($row['detail']) !!}</p>
    @endif
@endforeach

<div class="label">{{ __('work_card.finish.sst_comments') }}</div>
<p class="value">{!! $printHtml($workCard->sst_comments) !!}</p>

<div class="label">{{ __('work_card.finish.met_supervisor') }}</div>
<p class="value">{{ $printChoice($workCard->met_supervisor) }}</p>
</div>
