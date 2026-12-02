@php
    $show = (bool) ($show ?? false);
    $nonConform = (bool) ($nonConform ?? false);
    $critical = (bool) ($critical ?? false);
    if (! $show) {
        $text = '';
        $class = 'text-success';
    } elseif ($nonConform && $critical) {
        $text = __('work_card.inspection.non_conformity_critical');
        $class = 'text-danger';
    } elseif ($nonConform) {
        $text = __('work_card.inspection.non_conformity');
        $class = 'text-danger';
    } else {
        $text = __('work_card.inspection.conformity_confirmed');
        $class = 'text-success';
    }
@endphp
<p class="small mt-2 mb-0 {{ $class }} {{ $show ? '' : 'd-none' }}" data-choice-feedback>{{ $text }}</p>
