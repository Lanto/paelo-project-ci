<div class="section section-execution">
<h2>{{ __('work_card.execution.title') }}</h2>

<div class="label">{{ __('work_card.execution.compliant_decisions') }}</div>
<p class="value">{{ $printChoice($workCard->execution_compliant) }}</p>

<div class="label">{{ __('work_card.execution.methods_safe') }}</div>
<p class="value">{{ $printChoice($workCard->execution_methods_safe) }}</p>
</div>
