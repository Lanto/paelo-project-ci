<div class="section section-planning">
<h2>{{ __('work_card.planning.title') }}</h2>

<div class="label">{{ __('work_card.planning.exchanges') }}</div>
<p class="value">{{ $printChoice($workCard->exchanges) }}</p>
@if (filled($workCard->exchanges_comment))
    <p class="comment">{!! $printHtml($workCard->exchanges_comment) !!}</p>
@endif

<table class="grid">
    <tr>
        <td>
            <div class="label">{{ __('work_card.planning.gold_rule') }}</div>
            <p class="value">{{ $printText($workCard->rule?->name) }}</p>
        </td>
        <td>
            <div class="label">{{ __('work_card.planning.plan_on_site') }}</div>
            <p class="value">{{ $printChoice($workCard->plan_on_site) }}</p>
        </td>
    </tr>
</table>

@if ($workCard->planningLines->isEmpty())
    <p class="value">{{ $printText(null) }}</p>
@else
    <table class="lines">
        <thead>
            <tr>
                <th scope="col">{{ __('work_card.planning.task_number') }}</th>
                <th scope="col">{{ __('work_card.planning.risk_number') }}</th>
                <th scope="col">{{ __('work_card.risks.title') }}</th>
                <th scope="col">{{ __('work_card.control-ways.title') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($workCard->planningLines as $line)
                <tr>
                    <td>{{ filled($line->task_number) ? 'T'.$line->task_number : $printText(null) }}</td>
                    <td>{{ filled($line->question_number) ? 'R'.$line->question_number : $printText(null) }}</td>
                    <td>{{ $printText($line->risk_name) }}</td>
                    <td>{{ $printText($line->control_way_name) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
</div>
