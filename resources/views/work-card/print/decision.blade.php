<div class="section section-decision">
<h2>{{ __('work_card.decision.title') }}</h2>

<div class="label">{{ __('work_card.decision.understanding') }}</div>
<p class="value">{{ $printChoice($workCard->decision_understanding) }}</p>

<div class="label">{{ __('work_card.decision.safety') }}</div>
<p class="value">{{ $printChoice($workCard->decision_safety) }}</p>

<div class="label">{{ __('work_card.decision.authorize') }}</div>
<p class="value">{{ $printChoice($workCard->decision_authorize) }}</p>
@if (filled($workCard->decision_authorize_detail))
    <p class="comment">{!! $printHtml($workCard->decision_authorize_detail) !!}</p>
@endif

<div class="label">{{ __('work_card.decision.special_conditions') }}</div>
<p class="value">{!! $printHtml($workCard->decision_conditions) !!}</p>

<div class="label">{{ __('work_card.decision.actions') }}</div>
<p class="value">{!! $printHtml($workCard->decision_actions) !!}</p>

<div class="label">{{ __('work_card.decision.contact_person') }}</div>
<p class="value">{!! $printHtml($workCard->decision_contact) !!}</p>

<h3>{{ __('work_card.decision.radio_contact') }}</h3>
<table class="grid">
    <tr>
        <td>
            <div class="label">{{ __('work_card.decision.am') }}</div>
            <p class="value">{{ $workCard->contact_radio_moment === 'am' ? __('app.yes') : $printText(null) }}</p>
            <div class="label">{{ __('work_card.inspection.time') }}</div>
            <p class="value">{{ $printClock($workCard->contact_radio_time_am) }}</p>
        </td>
        <td>
            <div class="label">{{ __('work_card.decision.pm') }}</div>
            <p class="value">{{ $workCard->contact_radio_moment === 'pm' ? __('app.yes') : $printText(null) }}</p>
            <div class="label">{{ __('work_card.inspection.time') }}</div>
            <p class="value">{{ $printClock($workCard->contact_radio_time_pm) }}</p>
        </td>
    </tr>
</table>
<div class="label">{{ __('work_card.decision.by') }}</div>
<p class="value">{{ $printText($workCard->contact_radio_by) }}</p>
</div>
