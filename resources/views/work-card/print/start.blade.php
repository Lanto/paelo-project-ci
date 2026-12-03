<div class="section section-start">
<h2>{{ __('work_card.steps.start') }}</h2>

<div class="label">{{ __('work_card.form.current_situation') }}</div>
<p class="value">{!! $printHtml($workCard->current_situation) !!}</p>

<div class="label">{{ __('work_card.form.special_conditions') }}</div>
<p class="value">{!! $printHtml($workCard->special_conditions) !!}</p>

<table class="grid">
    <tr>
        <td>
            <div class="label">{{ __('work_card.form.fitness_worker') }}</div>
            <p class="value">{{ $printChoice($workCard->fitness_worker) }}</p>
        </td>
        <td>
            <div class="label">{{ __('work_card.form.fitness_supervisor') }}</div>
            <p class="value">{{ $printChoice($workCard->fitness_supervisor) }}</p>
        </td>
    </tr>
</table>

<div class="label">{{ __('work_card.form.tasks') }}</div>
@if ($workCard->tasks->isEmpty())
    <p class="value">{{ $printText(null) }}</p>
@else
    <ol>
        @foreach ($workCard->tasks as $task)
            <li>{{ $task->description }}</li>
        @endforeach
    </ol>
@endif

<div class="label">{{ __('work_card.form.required_tools') }}</div>
@if ($workCard->tools->isEmpty())
    <p class="value">{{ $printText(null) }}</p>
@else
    <ul>
        @foreach ($workCard->tools as $tool)
            <li>{{ $tool->name }}</li>
        @endforeach
    </ul>
@endif

<table class="grid">
    <tr>
        <td>
            <div class="label">{{ __('work_card.form.required_permit') }}</div>
            <p class="value">{{ $printText($workCard->permit?->name) }}</p>
        </td>
        <td>
            <div class="label">{{ __('work_card.form.mobile_equipment') }}</div>
            <p class="value">{{ $printText($workCard->vehicle?->name) }}</p>
        </td>
    </tr>
    <tr>
        <td>
            <div class="label">{{ __('work_card.form.parking') }}</div>
            <p class="value">{{ $printText($workCard->parking?->name) }}</p>
        </td>
        <td>
            <div class="label">{{ __('work_card.form.usage_state') }}</div>
            <p class="value">{{ $printUsage($workCard->usage_state) }}</p>
        </td>
    </tr>
</table>
</div>
